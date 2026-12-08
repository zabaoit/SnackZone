<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\CatalogService;

class HomeController extends Controller
{
    public function __invoke(CatalogService $catalog)
    {
        [$bestSellers, $bestMonth] = $catalog->bestSellers(5);

        $categories = Category::active()->whereNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('id')->get();

        return view('shop.home', [
            'categories' => $categories,
            'newest' => $catalog->newest(8),
            'bestSellers' => $bestSellers,
            'bestMonth' => $bestMonth,
            'topRated' => $catalog->topRated(6)->load(['approvedReviews' => fn ($q) => $q->whereNotNull('comment')->latest()->with('user')]),
            'promotions' => Promotion::running()->orderBy('ends_at')->limit(3)->get(),
            'productTotal' => Product::active()->count(),
        ]);
    }
}
