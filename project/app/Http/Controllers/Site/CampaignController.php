<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignApplicationRequest;
use App\Jobs\SendServerLeadEvent;
use App\Models\CampaignApplication;
use App\Services\ServerTracking;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function show(): View
    {
        return view('site.campaign', ['campaign' => SiteContent::campaign()]);
    }

    public function store(CampaignApplicationRequest $request): RedirectResponse
    {
        $back = redirect()->to(lroute('campaign').'#apply');

        // Honeypot: real visitors never fill this hidden field. Pretend success, store nothing.
        if ($request->filled('website')) {
            return $back->with('application_reference', 'FW-'.Str::upper(Str::random(8)));
        }

        $application = CampaignApplication::create([
            ...$request->safe()->except('terms'),
            'reference' => CampaignApplication::newReference(),
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
        ]);

        $eventId = 'lead-campaign-'.$application->reference;
        SendServerLeadEvent::dispatchAfterResponse(
            $eventId,
            [
                'name' => $application->name ?? null,
                'email' => $application->email ?? null,
                'phone' => $application->phone ?? null,
                'source' => 'Free Website Campaign',
                'category' => 'campaign',
                'external_id' => 'campaign-'.$application->reference,
            ],
            ServerTracking::context($request),
        );

        return $back
            ->with('application_reference', $application->reference)
            ->with('tracking_lead_event', [
                'event_id' => $eventId,
                'content_name' => 'Free Website Campaign',
                'content_category' => 'campaign',
            ]);
    }
}
