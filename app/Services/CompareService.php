<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CompareService
{
    public const SESSION_KEY = 'compare_product_ids';

    public const MAX_ITEMS = 4;

    /**
     * @return array<int>
     */
    public static function getIds(): array
    {
        $ids = session(self::SESSION_KEY, []);

        return array_values(array_unique(array_map('intval', is_array($ids) ? $ids : [])));
    }

    public static function has(int $productId): bool
    {
        return in_array($productId, self::getIds(), true);
    }

    /**
     * @return array{added: bool, full: bool, count: int}
     */
    public static function toggle(int $productId): array
    {
        $ids = self::getIds();

        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$productId]));
            session([self::SESSION_KEY => $ids]);

            return ['added' => false, 'full' => false, 'count' => count($ids)];
        }

        if (count($ids) >= self::MAX_ITEMS) {
            return ['added' => false, 'full' => true, 'count' => count($ids)];
        }

        $ids[] = $productId;
        session([self::SESSION_KEY => $ids]);

        return ['added' => true, 'full' => false, 'count' => count($ids)];
    }

    public static function remove(int $productId): void
    {
        $ids = array_values(array_diff(self::getIds(), [$productId]));
        session([self::SESSION_KEY => $ids]);
    }

    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function getProducts(): Collection
    {
        $ids = self::getIds();
        if (empty($ids)) {
            return collect();
        }

        $products = Product::with(['seller', 'category', 'brand', 'variants', 'media'])
            ->withAvg(['reviews as avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)])
            ->where('status', 'aktif')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return collect($ids)->map(fn ($id) => $products->get($id))->filter()->values();
    }
}
