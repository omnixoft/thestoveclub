<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class WebsiteCache
{
    public static function homepageKey(string $restaurantId): string
    {
        return 'website.home.' . $restaurantId;
    }

    public static function clearHomepage(?string $restaurantId): void
    {
        if ($restaurantId) {
            Cache::forget(self::homepageKey($restaurantId));
        }
    }
}
