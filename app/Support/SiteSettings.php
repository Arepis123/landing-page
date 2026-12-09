<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Company and business card details edited in admin. They are laid over
 * config('site') on every request, so pages keep reading config('site').
 */
class SiteSettings
{
    public const KEY = 'site';

    public static function apply(): void
    {
        // config/site.php as shipped, kept so a later request in the same app starts from it again.
        if (! app()->bound('site.defaults')) {
            app()->instance('site.defaults', config('site'));
        }
        $defaults = app('site.defaults');

        // Before the first migration there is no settings table yet: keep the defaults.
        $saved = rescue(fn () => Setting::get(self::KEY), null, false);

        config(['site' => is_array($saved) ? array_replace_recursive($defaults, $saved) : $defaults]);
    }

    public static function save(array $values): void
    {
        Setting::put(self::KEY, $values);
        self::apply();
    }
}
