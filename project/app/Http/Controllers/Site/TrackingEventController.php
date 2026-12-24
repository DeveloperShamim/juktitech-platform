<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Jobs\SendServerMetaEvent;
use App\Services\ServerTracking;
use App\Support\TrackingConfig;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

/**
 * Receives browser pixel events (PageView, ViewContent, Contact) with their
 * pixel event_id and forwards the matching copy to Meta Conversions API from
 * the server after the response is flushed.
 */
class TrackingEventController extends Controller
{
    public function __invoke(Request $request, ServerTracking $tracking): Response
    {
        if (! TrackingConfig::metaCapiReady() || ServerTracking::isBot($request->userAgent())) {
            return response()->noContent();
        }

        $data = $request->validate([
            'event' => ['required', Rule::in(ServerTracking::META_BROWSER_EVENTS)],
            'event_id' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9._-]+$/'],
            'url' => ['nullable', 'string', 'max:1000'],
            'custom' => ['nullable', 'array'],
            'custom.value' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'custom.currency' => ['nullable', 'string', 'max:10'],
            'custom.content_name' => ['nullable', 'string', 'max:200'],
            'custom.content_category' => ['nullable', 'string', 'max:100'],
            'custom.content_type' => ['nullable', 'string', 'max:60'],
            'custom.content_ids' => ['nullable', 'array', 'max:50'],
            'custom.content_ids.*' => ['string', 'max:64'],
        ]);

        $context = ServerTracking::context($request);
        $url = (string) ($data['url'] ?? '');
        $context['url'] = str_starts_with($url, url('/')) ? $url : url('/');

        $event = $tracking->metaBrowserEvent(
            $data['event'],
            $data['event_id'],
            $data['custom'] ?? [],
            $context,
        );

        SendServerMetaEvent::dispatchAfterResponse($event);

        return response()->noContent();
    }
}
