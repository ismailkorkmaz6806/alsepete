<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Observers\BannerObserver;
use App\Observers\CategoryObserver;
use App\Observers\ProductObserver;
use App\Observers\ProductVariantObserver;
use App\Services\MarketplaceCacheService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // API Rate Limiting
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('api-auth', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        // Model Observers (Cache Invalidation & Price Drop Email Alarm)
        Product::observe(ProductObserver::class);
        Category::observe(CategoryObserver::class);
        Banner::observe(BannerObserver::class);
        ProductVariant::observe(ProductVariantObserver::class);

        // Cached Global Category Tree for Navigation / Mega Menu
        View::composer(['layouts.navigation', 'layouts.app', 'welcome'], function ($view) {
            try {
                if (Schema::hasTable('categories')) {
                    $view->with('globalCategories', MarketplaceCacheService::getCategoryTree());
                }
            } catch (\Throwable $e) {
                // Ignore during early setup
            }
        });
    }
}
