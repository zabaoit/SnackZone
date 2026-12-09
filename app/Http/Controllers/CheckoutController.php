<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\User;
use App\Services\CartService;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public const FREE_SHIP_FROM = 300000;

    public const SHIPPING_FEE = 25000;

    public static function shippingFor(int $subtotal): int
    {
        return $subtotal >= self::FREE_SHIP_FROM || $subtotal === 0 ? 0 : self::SHIPPING_FEE;
    }

    public function show(CartService $cart)
    {
        if ($cart->lines()->isEmpty()) {
            return redirect()->route('cart.index');
        }
        $user = auth()->user();

        return view('shop.checkout', [
            'lines' => $cart->lines(),
            'subtotal' => $cart->subtotal(),
            'shipping' => self::shippingFor($cart->subtotal()),
            'hasProblems' => $cart->hasProblems(),
            'addresses' => $user->addresses()->orderByDesc('is_default')->get(),
            'user' => $user,
        ]);
    }

    public function promo(Request $request, CartService $cart)
    {
        $code = Str::upper(trim((string) $request->input('code')));
        $subtotal = $cart->subtotal();
        $promo = $code !== '' ? Promotion::where('code', $code)->first() : null;
        if (! $promo) {
            return response()->json(['ok' => false, 'message' => 'Không tìm thấy mã “'.$code.'”.'], 422);
        }
        [$discount, $error] = $promo->discountFor($subtotal);
        if ($error) {
            return response()->json(['ok' => false, 'message' => $error], 422);
        }
        $shipping = self::shippingFor($subtotal);

        return response()->json([
            'ok' => true,
            'code' => $promo->code,
            'message' => $promo->name.': giảm '.Money::vnd($discount).'.',
            'discount' => Money::vnd($discount),
            'total' => Money::vnd($subtotal - $discount + $shipping),
        ]);
    }

    public function place(Request $request, CartService $cart)
    {
        $user = $request->user();
        $request->merge(['recipient_phone' => User::normalizePhone($request->input('recipient_phone'))]);
        $data = $request->validate([
            'address_id' => ['nullable', 'integer'],
            'recipient_name' => ['required_without:address_id', 'nullable', 'string', 'max:120'],
            'recipient_phone' => ['required_without:address_id', 'nullable', 'regex:'.User::PHONE_REGEX],
            'address_line' => ['required_without:address_id', 'nullable', 'string', 'max:255'],
            'ward' => ['required_without:address_id', 'nullable', 'string', 'max:120'],
            'district' => ['required_without:address_id', 'nullable', 'string', 'max:120'],
            'province' => ['required_without:address_id', 'nullable', 'string', 'max:120'],
            'save_address' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'in:cod,bank_transfer'],
            'promo_code' => ['nullable', 'string', 'max:40'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'recipient_phone.regex' => User::PHONE_MESSAGE,
        ]);

        $lines = $cart->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $address = null;
        if (! empty($data['address_id'])) {
            $address = $user->addresses()->find($data['address_id']);
            if (! $address) {
                throw ValidationException::withMessages(['address_id' => 'Địa chỉ không hợp lệ.']);
            }
        }

        $order = DB::transaction(function () use ($user, $data, $lines, $address, $cart) {
            // Lock the variants so two checkouts cannot sell the same stock.
            $variants = ProductVariant::with('product')->whereIn('id', $lines->pluck('variant.id'))->lockForUpdate()->get()->keyBy('id');
            $subtotal = 0;
            foreach ($lines as $line) {
                $v = $variants[$line->variant->id];
                if (! $v->is_active || $v->stock_quantity < $line->quantity) {
                    throw ValidationException::withMessages(['cart' => "“{$v->product->name} – {$v->label()}” chỉ còn {$v->stock_quantity} sản phẩm. Vui lòng cập nhật giỏ hàng."]);
                }
                $subtotal += $v->price * $line->quantity;
            }

            $promotion = null;
            $discount = 0;
            if (! empty($data['promo_code'])) {
                $promotion = Promotion::where('code', Str::upper($data['promo_code']))->lockForUpdate()->first();
                if (! $promotion) {
                    throw ValidationException::withMessages(['promo_code' => 'Mã giảm giá không tồn tại.']);
                }
                [$discount, $error] = $promotion->discountFor($subtotal);
                if ($error) {
                    throw ValidationException::withMessages(['promo_code' => $error]);
                }
                $promotion->increment('used_count');
            }

            if (! $address && ! empty($data['save_address'])) {
                $address = $user->addresses()->create([
                    'receiver_name' => $data['recipient_name'],
                    'receiver_phone' => $data['recipient_phone'],
                    'address_line' => $data['address_line'],
                    'ward' => $data['ward'],
                    'district' => $data['district'],
                    'province' => $data['province'],
                    'is_default' => ! $user->addresses()->exists(),
                ]);
            }

            $shipping = self::shippingFor($subtotal);
            $order = Order::create([
                'order_code' => 'AV-'.now()->format('ymd').'-'.Str::upper(Str::random(5)),
                'user_id' => $user->id,
                'address_id' => $address?->id,
                'promotion_id' => $promotion?->id,
                'promotion_code_snapshot' => $promotion?->code,
                'recipient_name' => $address?->receiver_name ?? $data['recipient_name'],
                'recipient_phone' => $address?->receiver_phone ?? $data['recipient_phone'],
                'shipping_address_line' => $address?->address_line ?? $data['address_line'],
                'shipping_ward' => $address?->ward ?? $data['ward'],
                'shipping_district' => $address?->district ?? $data['district'],
                'shipping_province' => $address?->province ?? $data['province'],
                'order_status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_fee' => $shipping,
                'grand_total' => $subtotal - $discount + $shipping,
                'note' => $data['note'] ?? null,
                'placed_at' => now(),
            ]);

            foreach ($lines as $line) {
                $v = $variants[$line->variant->id];
                $order->items()->create([
                    'variant_id' => $v->id,
                    'product_name_snapshot' => $v->product->name,
                    'sku_snapshot' => $v->sku,
                    'variant_label_snapshot' => $v->label(),
                    'unit_price' => $v->price,
                    'quantity' => $line->quantity,
                    'line_total' => $v->price * $line->quantity,
                ]);
                $v->decrement('stock_quantity', $line->quantity);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $data['payment_method'],
                'amount' => $order->grand_total,
                'status' => 'pending',
            ]);

            $cart->clear();

            return $order;
        });

        return redirect()->route('account.orders.show', $order)->with('placed', true);
    }
}
