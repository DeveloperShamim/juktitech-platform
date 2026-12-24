<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Captures UTM campaign parameters and ad click IDs (fbclid, gclid) into the
 * visitor session so server-side Meta CAPI and GA4 events keep full attribution.
 */
class TrackUtmSource
{
    public function handle(Request $request, Closure $next): Response
    {
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $param) {
            if ($request->has($param)) {
                $value = substr(trim((string) $request->query($param)), 0, 80);
                if ($value !== '') {
                    session([$param => $value]);
                }
            }
        }

        $fbclid = (string) $request->query('fbclid', '');
        if ($fbclid !== '' && preg_match('/^[A-Za-z0-9_\-]{10,500}$/', $fbclid)) {
            // Meta wants the time of the click in _fbc, so keep it with the click ID.
            if ($fbclid !== session('fbclid')) {
                session(['fbclid' => $fbclid, 'fbclid_at' => (int) (microtime(true) * 1000)]);
            }
        }

        $gclid = (string) $request->query('gclid', '');
        if ($gclid !== '' && preg_match('/^[A-Za-z0-9_\-]{10,500}$/', $gclid)) {
            session(['gclid' => $gclid]);
        }

        return $next($request);
    }
}
