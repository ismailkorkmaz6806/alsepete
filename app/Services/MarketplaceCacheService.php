<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class MarketplaceCacheService
{
    public const TTL_SECONDS = 3600;

    public const KEY_CATEGORIES_TREE = 'marketplace:categories_tree';

    public const KEY_HOME_BESTSELLERS = 'marketplace:home_bestsellers';

    public const KEY_HOME_NEW_ARRIVALS = 'marketplace:home_new_arrivals';

    public const KEY_HOME_BANNERS = 'marketplace:home_banners';

    public const KEY_HOME_FLASH_DEALS = 'marketplace:home_flash_deals';

    public static function getCategoryTree(): Collection
    {
        return Cache::remember(self::KEY_CATEGORIES_TREE, self::TTL_SECONDS, function () {
            return Category::whereNull('parent_id')
                ->with(['children' => fn ($q) => $q->orderBy('sort')])
                ->orderBy('sort')
                ->get();
        });
    }

    public static function getHomeBestsellers(): Collection
    {
        return Cache::remember(self::KEY_HOME_BESTSELLERS, self::TTL_SECONDS, function () {
            return Product::with(['seller', 'category', 'brand', 'variants', 'media'])
                ->where('status', 'aktif')
                ->orderByDesc('id')
                ->take(8)
                ->get();
        });
    }

    public static function getHomeNewArrivals(): Collection
    {
        return Cache::remember(self::KEY_HOME_NEW_ARRIVALS, self::TTL_SECONDS, function () {
            return Product::with(['seller', 'category', 'brand', 'variants', 'media'])
                ->where('status', 'aktif')
                ->latest()
                ->take(8)
                ->get();
        });
    }

    public static function getHomeBanners(): Collection
    {
        return Cache::remember(self::KEY_HOME_BANNERS, self::TTL_SECONDS, function () {
            return Banner::where('is_active', true)->orderBy('sort')->get();
        });
    }

    public static function getHomeFlashDeals(): Collection
    {
        return Cache::remember(self::KEY_HOME_FLASH_DEALS, self::TTL_SECONDS, function () {
            $discounted = Product::with(['seller', 'category', 'brand', 'variants', 'media'])
                ->where('status', 'aktif')
                ->whereHas('variants', fn ($q) => $q->whereNotNull('discount_price')->where('stock', '>', 0))
                ->orderByDesc('id')
                ->take(4)
                ->get();

            if ($discounted->count() < 4) {
                $fallback = Product::with(['seller', 'category', 'brand', 'variants', 'media'])
                    ->where('status', 'aktif')
                    ->whereNotIn('id', $discounted->pluck('id'))
                    ->orderByDesc('id')
                    ->take(4 - $discounted->count())
                    ->get();

                return $discounted->concat($fallback);
            }

            return $discounted;
        });
    }

    public static function clearProductCaches(): void
    {
        Cache::forget(self::KEY_HOME_BESTSELLERS);
        Cache::forget(self::KEY_HOME_NEW_ARRIVALS);
        Cache::forget(self::KEY_HOME_FLASH_DEALS);
    }

    public static function clearCategoryCaches(): void
    {
        Cache::forget(self::KEY_CATEGORIES_TREE);
    }

    public static function clearBannerCaches(): void
    {
        Cache::forget(self::KEY_HOME_BANNERS);
    }

    public static function clearAll(): void
    {
        self::clearProductCaches();
        self::clearCategoryCaches();
        self::clearBannerCaches();
    }
}
