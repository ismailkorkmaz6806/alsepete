<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\MarketplaceCacheService;

class ProductObserver
{
    public function saved(Product $product): void
    {
        MarketplaceCacheService::clearProductCaches();
    }

    public function deleted(Product $product): void
    {
        MarketplaceCacheService::clearProductCaches();
    }
}
