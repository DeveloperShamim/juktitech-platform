<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Set the application language for the request.
     * The language comes from the route group (never from user input).
     */
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        abort_unless(array_key_exists($locale, config('site.locales')), 404);

        app()->setLocale($locale);

        return $next($request);
    }
}
