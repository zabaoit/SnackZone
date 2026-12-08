<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists((string) $request->input('status', 'pending'), Review::STATUSES) ? $request->input('status', 'pending') : 'pending';
        $reviews = Review::with(['user', 'product', 'orderItem'])->where('status', $status)->latest()->paginate(12)->withQueryString();
        $counts = Review::selectRaw('status, COUNT(*) n')->groupBy('status')->pluck('n', 'status');

        return view('admin.reviews.index', compact('reviews', 'status', 'counts'));
    }

    public function update(Request $request, Review $review)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Review::STATUSES))]]);
        $review->update($data);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'status' => $review->status, 'label' => Review::STATUSES[$review->status]])
            : back()->with('toast', 'Đánh giá: '.Review::STATUSES[$review->status].'.');
    }
}
