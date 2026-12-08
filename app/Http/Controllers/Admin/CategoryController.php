<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $categories = Category::with('parent')->withCount('products')
            ->when($q !== '', fn ($w) => $w->where('name', 'like', "%{$q}%"))
            ->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories', 'q'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true]), 'parents' => $this->parents()]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('toast', 'Đã thêm danh mục.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', ['category' => $category, 'parents' => $this->parents($category)]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('toast', 'Đã lưu danh mục “'.$category->name.'”.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->with('toast_error', 'Danh mục còn sản phẩm. Hãy chuyển sản phẩm sang danh mục khác hoặc ẩn danh mục.');
        }
        $category->children()->update(['parent_id' => null]);
        $category->delete();

        return back()->with('toast', 'Đã xoá danh mục.');
    }

    private function parents(?Category $except = null)
    {
        return Category::whereNull('parent_id')->when($except?->id, fn ($q) => $q->where('id', '!=', $except->id))->orderBy('name')->get();
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', Rule::notIn([$category?->id])],
            'description' => ['nullable', 'string', 'max:2000'],
        ], ['slug.unique' => 'Đường dẫn này đã được dùng cho danh mục khác.']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
