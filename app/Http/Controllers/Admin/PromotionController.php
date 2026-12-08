<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::orderByDesc('ends_at')->paginate(15);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.form', ['promotion' => new Promotion([
            'discount_type' => 'percent', 'is_active' => true, 'min_order_amount' => 0,
            'starts_at' => now()->startOfDay(), 'ends_at' => now()->addMonth()->endOfDay(),
        ])]);
    }

    public function store(Request $request)
    {
        Promotion::create($this->validated($request));

        return redirect()->route('admin.promotions.index')->with('toast', 'Đã tạo chương trình khuyến mãi.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $promotion->update($this->validated($request, $promotion));

        return redirect()->route('admin.promotions.index')->with('toast', 'Đã lưu mã '.$promotion->code.'.');
    }

    public function destroy(Promotion $promotion)
    {
        if ($promotion->used_count > 0 || Order::where('promotion_id', $promotion->id)->exists()) {
            $promotion->update(['is_active' => false]);

            return back()->with('toast', 'Mã đã được dùng trong đơn hàng nên được tắt thay vì xoá.');
        }
        $promotion->delete();

        return back()->with('toast', 'Đã xoá mã khuyến mãi.');
    }

    private function validated(Request $request, ?Promotion $promotion = null): array
    {
        $request->merge(['code' => Str::upper(trim((string) $request->input('code')))]);
        $data = $request->validate([
            'code' => ['required', 'alpha_num:ascii', 'max:40', Rule::unique('promotions', 'code')->ignore($promotion?->id)],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => array_merge(['required', 'numeric', 'gt:0'], $request->input('discount_type') === 'percent' ? ['max:100'] : []),
            'max_discount_amount' => ['nullable', 'integer', 'min:0'],
            'min_order_amount' => ['required', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ], [
            'code.alpha_num' => 'Mã chỉ gồm chữ không dấu và số, không có dấu cách.',
            'ends_at.after' => 'Ngày kết thúc phải sau ngày bắt đầu.',
            'discount_value.max' => 'Giảm theo phần trăm tối đa 100%.',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
