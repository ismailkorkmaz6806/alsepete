<?php

namespace App\Observers;

use App\Models\Banner;
use App\Services\MarketplaceCacheService;

class BannerObserver
{
    public function saved(Banner $banner): void
    {
        MarketplaceCacheService::clearBannerCaches();
    }

    public function deleted(Banner $banner): void
    {
        MarketplaceCacheService::clearBannerCaches();
    }
}
