<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists((string) $request->input('status'), Order::STATUSES) ? $request->input('status') : null;
        $q = trim((string) $request->input('q'));
        $orders = Order::with('user')->withCount('items')
            ->when($status, fn ($w) => $w->where('order_status', $status))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('order_code', 'like', "%{$q}%")
                ->orWhere('recipient_name', 'like', "%{$q}%")->orWhere('recipient_phone', 'like', "%{$q}%")))
            ->when($request->filled('from'), fn ($w) => $w->whereDate('placed_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($w) => $w->whereDate('placed_at', '<=', $request->input('to')))
            ->orderByDesc('placed_at')->paginate(15)->withQueryString();
        $counts = Order::selectRaw('order_status, COUNT(*) n')->groupBy('order_status')->pluck('n', 'order_status');

        return view('admin.orders.index', compact('orders', 'status', 'q', 'counts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.variant.product', 'payments', 'promotion']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['nullable', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
        ]);
        // The status buttons and the payment form each send one field; keep the other as it is.
        $data['order_status'] ??= $order->order_status;
        $data['payment_status'] ??= $order->payment_status;
        $from = $order->order_status;
        $to = $data['order_status'];
        if ($from !== $to && ! in_array($to, Order::FLOW[$from], true)) {
            return back()->with('toast_error', 'Không thể chuyển đơn từ “'.Order::STATUSES[$from].'” sang “'.Order::STATUSES[$to].'”.');
        }

        DB::transaction(function () use ($order, $data, $from, $to) {
            if ($to === 'cancelled' && $from !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->variant()->increment('stock_quantity', $item->quantity);
                }
                if ($order->promotion_id) {
                    $order->promotion()->where('used_count', '>', 0)->decrement('used_count');
                }
                $order->cancelled_at = now();
                $order->payments()->where('status', 'pending')->update(['status' => 'failed']);
            }
            if ($to === 'delivered' && $from !== 'delivered') {
                $order->delivered_at = now();
                if ($order->payment_method === 'cod') {
                    $data['payment_status'] = 'paid';
                }
            }
            $order->fill($data)->save();
            if ($data['payment_status'] === 'paid') {
                $order->payments()->where('status', 'pending')->update(['status' => 'success', 'paid_at' => now()]);
            }
        });

        return back()->with('toast', 'Đơn '.$order->order_code.': '.$order->statusLabel().' · '.$order->paymentStatusLabel().'.');
    }
}
