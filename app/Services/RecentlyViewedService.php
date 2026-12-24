<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class RecentlyViewedService
{
    public const SESSION_KEY = 'recently_viewed_product_ids';

    public const MAX_ITEMS = 8;

    public static function record(int $productId): void
    {
        $ids = self::getIds();
        $ids = array_values(array_filter($ids, fn ($id) => $id !== $productId));
        array_unshift($ids, $productId);
        $ids = array_slice($ids, 0, self::MAX_ITEMS);

        session([self::SESSION_KEY => $ids]);
    }

    /**
     * @return array<int>
     */
    public static function getIds(): array
    {
        $ids = session(self::SESSION_KEY, []);

        return array_values(array_unique(array_map('intval', is_array($ids) ? $ids : [])));
    }

    public static function getProducts(?int $excludeId = null, int $limit = 4): Collection
    {
        $ids = self::getIds();
        if ($excludeId !== null) {
            $ids = array_values(array_filter($ids, fn ($id) => $id !== $excludeId));
        }

        $ids = array_slice($ids, 0, $limit);
        if (empty($ids)) {
            return collect();
        }

        $products = Product::with(['seller', 'category', 'brand', 'variants', 'media'])
            ->where('status', 'aktif')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return collect($ids)->map(fn ($id) => $products->get($id))->filter()->values();
    }
}
