<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Team;
use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        View::composer(['store.partials.header', 'store.partials.footer', 'store.partials.drawers'], function ($view) {
            $view->with('navCategories', Cache::remember('nav.categories', 600, fn () => Category::orderBy('sort_order')->get()));
            $view->with('navBrands', Cache::remember('nav.brands', 600, fn () => Brand::orderBy('name')->get()));
            $view->with('navTeams', Cache::remember('nav.teams', 600, fn () => Team::orderBy('type')->orderBy('sort_order')->get()));
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
