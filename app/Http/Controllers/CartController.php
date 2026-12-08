<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Services\CartService;
use App\Support\Money;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cart)
    {
        return view('shop.cart', ['lines' => $cart->lines(), 'subtotal' => $cart->subtotal(), 'hasProblems' => $cart->hasProblems()]);
    }

    public function add(Request $request, CartService $cart)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $variant = ProductVariant::with('product')->findOrFail($data['variant_id']);
        $qty = $data['quantity'] ?? 1;

        if (! $variant->is_active || ! $variant->product->is_active || $variant->stock_quantity <= 0) {
            return $this->fail($request, 'Phân loại này đã hết hàng.');
        }
        $already = $cart->quantityOf($variant->id);
        if ($already + $qty > $variant->stock_quantity) {
            $left = max(0, $variant->stock_quantity - $already);

            return $this->fail($request, $left > 0
                ? "Chỉ thêm được {$left} sản phẩm nữa (kho còn {$variant->stock_quantity})."
                : "Giỏ hàng đã có toàn bộ {$variant->stock_quantity} sản phẩm còn trong kho.");
        }

        $cart->add($variant->id, $qty);
        $message = 'Đã thêm '.$variant->product->name.' ('.$variant->label().') vào giỏ.';

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message, 'count' => $cart->count(), 'inCart' => $cart->quantityOf($variant->id)]);
        }

        return back()->with('toast', $message);
    }

    public function update(Request $request, CartService $cart, ProductVariant $variant)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);
        $qty = min((int) $data['quantity'], max(0, (int) $variant->stock_quantity));
        $cart->set($variant->id, $qty);

        $line = $cart->lines()->firstWhere('variant.id', $variant->id);
        $payload = [
            'ok' => true,
            'quantity' => $qty,
            'clamped' => $qty !== (int) $data['quantity'],
            'line_total' => $line ? Money::vnd($line->line_total) : null,
            'subtotal' => Money::vnd($cart->subtotal()),
            'subtotal_raw' => $cart->subtotal(),
            'count' => $cart->count(),
            'message' => $qty !== (int) $data['quantity'] ? "Kho chỉ còn {$variant->stock_quantity} sản phẩm." : null,
        ];

        return $request->expectsJson() ? response()->json($payload) : back();
    }

    public function remove(Request $request, CartService $cart, ProductVariant $variant)
    {
        $cart->set($variant->id, 0);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'count' => $cart->count(), 'subtotal' => Money::vnd($cart->subtotal()), 'subtotal_raw' => $cart->subtotal()])
            : back()->with('toast', 'Đã bỏ sản phẩm khỏi giỏ.');
    }

    private function fail(Request $request, string $message)
    {
        return $request->expectsJson()
            ? response()->json(['ok' => false, 'message' => $message], 422)
            : back()->with('toast_error', $message);
    }
}
