<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Services\GtmOverlapCheck;
use App\Services\ServerTracking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class TrackingIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        foreach (['settings.view', 'settings.manage'] as $perm) {
            Permission::findOrCreate($perm, 'web');
            $user->givePermissionTo($perm);
        }

        return $user;
    }

    public function test_admin_can_view_and_save_tracking_integrations(): void
    {
        Http::fake([
            'https://www.googletagmanager.com/gtm.js*' => Http::response('// empty gtm container', 200),
        ]);

        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->get(route('admin.integrations.index'))
            ->assertOk()
            ->assertSee('Tracking &amp; Integrations', false);

        $this->actingAs($admin)
            ->put(route('admin.integrations.update'), [
                'meta_pixel_id' => '123456789012345',
                'meta_capi_token' => 'EAAtesttoken123',
                'meta_capi_test_code' => 'TEST999',
                'meta_domain_verification' => 'fbverifytoken123',
                'ga4_id' => 'G-TEST123456',
                'ga4_api_secret' => 'ga4secret123',
                'gtm_id' => 'GTM-ABC1234',
                'google_ads_id' => 'AW-987654321',
                'google_ads_lead_label' => 'leadLabelXYZ',
                'google_site_verification' => 'gscverify456',
                'tiktok_pixel_id' => 'CTIKTOK12345',
                'custom_head' => '<!-- custom-head-marker -->',
                'custom_body' => '<!-- custom-body-marker -->',
            ])
            ->assertRedirect(route('admin.integrations.index'));

        $this->assertSame('123456789012345', Setting::get('tracking.meta_pixel_id'));
        $this->assertSame('G-TEST123456', Setting::get('tracking.ga4_id'));
        $this->assertSame('GTM-ABC1234', Setting::get('tracking.gtm_id'));

        $this->get('/?utm_source=facebook&fbclid=IwAR1234567890abcdef')
            ->assertOk()
            ->assertSee('123456789012345')
            ->assertSee('G-TEST123456')
            ->assertSee('GTM-ABC1234')
            ->assertSee('AW-987654321')
            ->assertSee('CTIKTOK12345')
            ->assertSee('fbverifytoken123')
            ->assertSee('gscverify456')
            ->assertSee('custom-head-marker', false)
            ->assertSee('custom-body-marker', false)
            ->assertSessionHas('utm_source', 'facebook')
            ->assertSessionHas('fbclid', 'IwAR1234567890abcdef');
    }

    public function test_meta_capi_endpoint_forwards_human_events_and_drops_bots(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);

        Setting::updateOrCreate(['key' => 'tracking.meta_pixel_id'], ['group' => 'tracking', 'value' => '123456789012345']);
        Setting::updateOrCreate(['key' => 'tracking.meta_capi_token'], ['group' => 'tracking', 'value' => 'EAAtesttoken123']);
        Cache::forget(Setting::CACHE_KEY);

        // Bot user-agent is silently dropped
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])
            ->postJson(route('tracking.meta'), [
                'event' => 'PageView',
                'event_id' => 'pv-bot-1',
            ])
            ->assertNoContent();

        Http::assertNothingSent();

        // Real browser forwards to Meta CAPI
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0'])
            ->postJson(route('tracking.meta'), [
                'event' => 'Contact',
                'event_id' => 'contact-human-1',
                'url' => url('/'),
                'custom' => ['content_name' => 'WhatsApp Click'],
            ])
            ->assertNoContent();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'graph.facebook.com/v21.0/123456789012345/events')
                && ($request->data()['data'][0]['event_name'] ?? null) === 'Contact'
                && ($request->data()['data'][0]['event_id'] ?? null) === 'contact-human-1';
        });
    }

    public function test_gtm_overlap_check_detects_duplicate_tags(): void
    {
        Http::fake([
            'https://www.googletagmanager.com/gtm.js*' => Http::response('var id="123456789012345"; var g="G-TEST123456";', 200),
        ]);

        Setting::updateOrCreate(['key' => 'tracking.gtm_id'], ['group' => 'tracking', 'value' => 'GTM-DUP9999']);
        Setting::updateOrCreate(['key' => 'tracking.meta_pixel_id'], ['group' => 'tracking', 'value' => '123456789012345']);
        Setting::updateOrCreate(['key' => 'tracking.ga4_id'], ['group' => 'tracking', 'value' => 'G-TEST123456']);
        Cache::forget(Setting::CACHE_KEY);

        $result = app(GtmOverlapCheck::class)->result(true);

        $this->assertNotNull($result);
        $this->assertNull($result['error']);
        $this->assertCount(2, $result['duplicates']);
    }

    public function test_phone_and_ga_helpers_normalize_properly(): void
    {
        $this->assertSame('8801410017015', ServerTracking::phoneE164('01410-017015'));
        $this->assertSame('8801410017015', ServerTracking::phoneE164('+880 1410-017015'));
        $this->assertSame('123456.1700000000', ServerTracking::gaClientId('GA1.1.123456.1700000000'));
    }
}
