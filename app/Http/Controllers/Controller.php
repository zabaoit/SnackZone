<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('keyword', ''));
        $categoryId = $request->query('category_id');

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::with([
                'category',
                'variants' => function ($query) {
                    $query->where('is_active', true)
                          ->orderBy('price');
                }
            ])
            ->where('is_active', true)
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('products.index', compact(
            'products',
            'categories',
            'keyword',
            'categoryId'
        ));
    }
}
