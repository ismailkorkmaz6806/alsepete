<?php

namespace App\Observers;

use App\Models\Category;
use App\Services\MarketplaceCacheService;

class CategoryObserver
{
    public function saved(Category $category): void
    {
        MarketplaceCacheService::clearCategoryCaches();
    }

    public function deleted(Category $category): void
    {
        MarketplaceCacheService::clearCategoryCaches();
    }
}
