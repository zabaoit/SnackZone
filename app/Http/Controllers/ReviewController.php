<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'order_item_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], ['rating.required' => 'Hãy chọn số sao.']);

        $item = OrderItem::with(['order', 'variant', 'review'])->findOrFail($data['order_item_id']);
        abort_unless($item->order->user_id === $request->user()->id, 403);

        if ($item->order->order_status !== 'delivered') {
            return back()->with('toast_error', 'Bạn chỉ có thể đánh giá sau khi đã nhận hàng.');
        }
        if ($item->review) {
            return back()->with('toast_error', 'Sản phẩm này trong đơn đã được bạn đánh giá.');
        }

        Review::create([
            'user_id' => $request->user()->id,
            'product_id' => $item->variant->product_id,
            'order_item_id' => $item->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('toast', 'Cảm ơn bạn! Đánh giá sẽ hiển thị sau khi cửa hàng duyệt.');
    }
}
