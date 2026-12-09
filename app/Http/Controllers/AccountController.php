<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function orders(Request $request)
    {
        $status = array_key_exists($request->input('status'), Order::STATUSES) ? $request->input('status') : null;
        $orders = $request->user()->orders()
            ->when($status, fn ($q) => $q->where('order_status', $status))
            ->withCount('items')->with(['items' => fn ($q) => $q->limit(50)])
            ->orderByDesc('placed_at')->paginate(8)->withQueryString();
        $counts = $request->user()->orders()->selectRaw('order_status, COUNT(*) n')->groupBy('order_status')->pluck('n', 'order_status');

        return view('account.orders', compact('orders', 'status', 'counts'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load(['items.review', 'items.variant.product.coverImage', 'items.variant.product.category']);

        return view('account.order', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        if (! $order->canBeCancelledByCustomer()) {
            return back()->with('toast_error', 'Đơn đã được xác nhận nên không thể tự huỷ. Vui lòng liên hệ cửa hàng.');
        }
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->variant()->increment('stock_quantity', $item->quantity);
            }
            if ($order->promotion_id) {
                $order->promotion()->where('used_count', '>', 0)->decrement('used_count');
            }
            $order->update(['order_status' => 'cancelled', 'cancelled_at' => now()]);
            $order->payments()->where('status', 'pending')->update(['status' => 'failed']);
        });

        return back()->with('toast', 'Đã huỷ đơn '.$order->order_code.'.');
    }

    public function receive(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        if (! $order->canBeReceivedByCustomer()) {
            return back()->with('toast_error', 'Chỉ xác nhận đã nhận hàng khi đơn đang được giao.');
        }
        DB::transaction(function () use ($order) {
            $data = ['order_status' => 'delivered', 'delivered_at' => now()];
            if ($order->payment_method === 'cod') {
                $data['payment_status'] = 'paid';
                $order->payments()->where('status', 'pending')->update(['status' => 'success', 'paid_at' => now()]);
            }
            $order->update($data);
        });

        return back()->with('toast', 'Cảm ơn bạn! Đơn '.$order->order_code.' đã được ghi nhận là đã giao. Giờ bạn có thể đánh giá món đã mua.');
    }
}
