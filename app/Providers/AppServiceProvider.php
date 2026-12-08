<?php

namespace App\Providers;

use App\Services\CartService;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CartService::class);
    }

    public function boot(): void
    {
        App::setLocale('vi');
        Carbon::setLocale('vi');
        Paginator::defaultView('partials.pagination');

        View::composer(['layouts.shop'], function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
        });
    }
}
