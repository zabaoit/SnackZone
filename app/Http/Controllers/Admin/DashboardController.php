<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $month = $request->filled('month') ? max(1, min(12, (int) $request->input('month'))) : null;
        $from = CarbonImmutable::create($year, $month ?? 1, 1)->startOfDay();
        $to = $month ? $from->endOfMonth() : $from->endOfYear();

        $years = Order::selectRaw('DISTINCT YEAR(placed_at) y')->pluck('y')->push(now()->year)->unique()->sortDesc()->values();

        $valid = fn ($q) => $q->where('order_status', '!=', 'cancelled');

        // Revenue counts only money actually collected: COD orders become paid when delivered,
        // bank transfers when the admin records the payment. Unpaid live orders are "awaiting".
        $paid = fn ($q) => $q->where('order_status', '!=', 'cancelled')->where('payment_status', 'paid');

        $kpi = Order::where($valid)->whereBetween('placed_at', [$from, $to])
            ->selectRaw("COUNT(*) orders,
                COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN grand_total END),0) revenue,
                COALESCE(AVG(CASE WHEN payment_status = 'paid' THEN grand_total END),0) aov,
                COALESCE(SUM(CASE WHEN payment_status = 'unpaid' THEN grand_total END),0) awaiting,
                COUNT(CASE WHEN payment_status = 'unpaid' THEN 1 END) awaiting_orders")->first();
        $kpi->customers = User::where('role', 'customer')->whereBetween('created_at', [$from, $to])->count();
        $kpi->pending = Order::where('order_status', 'pending')->count();
        $kpi->pendingReviews = Review::where('status', 'pending')->count();

        // Revenue for each month of the chosen year.
        $byMonth = Order::where($paid)->whereYear('placed_at', $year)
            ->selectRaw('MONTH(placed_at) m, SUM(grand_total) revenue, COUNT(*) orders')->groupBy('m')->get()->keyBy('m');
        $series = collect(range(1, 12))->map(fn ($m) => [
            'm' => $m,
            'revenue' => (int) ($byMonth[$m]->revenue ?? 0),
            'orders' => (int) ($byMonth[$m]->orders ?? 0),
        ]);

        $bestSellers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('orders.order_status', '!=', 'cancelled')
            ->whereBetween('orders.placed_at', [$from, $to])
            ->groupBy('products.id', 'products.name', 'products.slug')
            ->selectRaw('products.id, products.name, products.slug, SUM(order_items.quantity) qty, SUM(order_items.line_total) revenue')
            ->orderByDesc('qty')->limit(8)->get();

        $topRated = Product::query()->select('products.*')->withShopStats()
            ->having('review_count', '>', 0)->orderByDesc('avg_rating')->orderByDesc('review_count')->limit(6)->get();

        $unsold = Product::query()->select('products.*')->withShopStats()->where('products.is_active', true)
            ->whereNotExists(fn ($q) => $q->select(DB::raw(1))->from('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
                ->whereColumn('product_variants.product_id', 'products.id')
                ->where('orders.order_status', '!=', 'cancelled')
                ->whereBetween('orders.placed_at', [$from, $to]))
            ->orderBy('products.name')->limit(10)->get();

        $lowStock = ProductVariant::with('product')->where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')->limit(10)->get();

        $recentOrders = Order::with('user')->orderByDesc('placed_at')->limit(6)->get();

        return view('admin.dashboard', compact('year', 'month', 'years', 'kpi', 'series', 'bestSellers', 'topRated', 'unsold', 'lowStock', 'recentOrders', 'from', 'to'));
    }
}
