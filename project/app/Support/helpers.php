<?php

/*
| Locale-aware helpers for the public website.
| Bangla (default) lives at "/", English lives under "/en".
*/

if (! function_exists('lroute')) {
    /** route() for the current site language, or for an explicit one. */
    function lroute(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route(($locale === config('site.default_locale') ? '' : $locale.'.').$name, $parameters);
    }
}

if (! function_exists('lroute_is')) {
    /** routeIs() that matches the same page in every language. */
    function lroute_is(string $pattern): bool
    {
        $patterns = [$pattern];

        foreach (array_keys(config('site.locales')) as $locale) {
            $patterns[] = $locale.'.'.$pattern;
        }

        return request()->routeIs(...$patterns);
    }
}

if (! function_exists('locale_url')) {
    /** URL of the current page in another language (falls back to that language's homepage). */
    function locale_url(string $locale): string
    {
        $route = request()->route();
        $name = $route?->getName();

        if (! $name) {
            return lroute('home', [], $locale);
        }

        foreach (array_keys(config('site.locales')) as $prefix) {
            if (str_starts_with($name, $prefix.'.')) {
                $name = substr($name, strlen($prefix) + 1);
                break;
            }
        }

        $target = ($locale === config('site.default_locale') ? '' : $locale.'.').$name;

        if (! \Illuminate\Support\Facades\Route::has($target)) {
            return lroute('home', [], $locale);
        }

        return route($target, array_merge($route->parameters(), request()->query()));
    }
}
