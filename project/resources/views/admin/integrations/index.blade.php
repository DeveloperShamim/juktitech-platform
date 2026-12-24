@php
    use App\Support\TrackingConfig;
    $val = fn (string $field) => old($field, $settings->get("tracking.{$field}")?->value ?? '');
    $canManage = auth()->user()?->can('settings.manage');
    $metaPixelActive = (bool) TrackingConfig::metaPixelId();
    $ga4Active = (bool) TrackingConfig::ga4Id();
    $gtmActive = (bool) TrackingConfig::gtmId();
    $tiktokActive = (bool) TrackingConfig::tiktokPixelId();
@endphp

<x-layouts.admin title="Tracking & Integrations">
    <div class="mx-auto max-w-5xl space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Tracking &amp; Integrations</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">
                    Manage Meta Pixel + Server-Side CAPI, Google Analytics 4, Tag Manager, Google Ads, TikTok Pixel, and domain verifications.
                </p>
            </div>
            @if ($canManage)
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('admin.integrations.test-meta') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-navy-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-navy-800">
                            Test Meta CAPI
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.integrations.check-gtm') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-navy-900 ring-1 ring-line transition hover:bg-surface">
                            Check GTM Overlap
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Responsive Status Overview Strip --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="card flex items-center justify-between p-4">
                <div>
                    <p class="text-xs font-medium text-muted">Meta Pixel + CAPI</p>
                    <p class="mt-0.5 text-sm font-bold text-navy-900">
                        {{ $metaCapiReady ? 'Browser + Server' : ($metaPixelActive ? 'Browser Only' : 'Not Connected') }}
                    </p>
                </div>
                <span class="inline-flex size-3 rounded-full {{ $metaCapiReady ? 'bg-emerald-500 ring-4 ring-emerald-100' : ($metaPixelActive ? 'bg-amber-400 ring-4 ring-amber-100' : 'bg-slate-300 ring-4 ring-slate-100') }}"></span>
            </div>

            <div class="card flex items-center justify-between p-4">
                <div>
                    <p class="text-xs font-medium text-muted">Google Analytics 4</p>
                    <p class="mt-0.5 text-sm font-bold text-navy-900">
                        {{ $ga4ServerReady ? 'Browser + Server' : ($ga4Active ? 'Browser Only' : 'Not Connected') }}
                    </p>
                </div>
                <span class="inline-flex size-3 rounded-full {{ $ga4ServerReady ? 'bg-emerald-500 ring-4 ring-emerald-100' : ($ga4Active ? 'bg-amber-400 ring-4 ring-amber-100' : 'bg-slate-300 ring-4 ring-slate-100') }}"></span>
            </div>

            <div class="card flex items-center justify-between p-4">
                <div>
                    <p class="text-xs font-medium text-muted">Google Tag Manager</p>
                    <p class="mt-0.5 text-sm font-bold text-navy-900">{{ $gtmActive ? TrackingConfig::gtmId() : 'Not Connected' }}</p>
                </div>
                <span class="inline-flex size-3 rounded-full {{ $gtmActive ? 'bg-emerald-500 ring-4 ring-emerald-100' : 'bg-slate-300 ring-4 ring-slate-100' }}"></span>
            </div>

            <div class="card flex items-center justify-between p-4">
                <div>
                    <p class="text-xs font-medium text-muted">TikTok Pixel</p>
                    <p class="mt-0.5 text-sm font-bold text-navy-900">{{ $tiktokActive ? 'Active' : 'Not Connected' }}</p>
                </div>
                <span class="inline-flex size-3 rounded-full {{ $tiktokActive ? 'bg-emerald-500 ring-4 ring-emerald-100' : 'bg-slate-300 ring-4 ring-slate-100' }}"></span>
            </div>
        </div>

        {{-- GTM Overlap Warning Banner --}}
        @if ($gtmOverlap && ! empty($gtmOverlap['duplicates']))
            <div class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                <p class="font-semibold">Also found inside {{ $gtmOverlap['container'] }}</p>
                <p class="mt-1 text-xs leading-relaxed text-amber-800">
                    Your GTM container already fires
                    <strong>{{ implode(', ', array_map(fn ($d) => $d['tool'].' ('.$d['id'].')', $gtmOverlap['duplicates'])) }}</strong>.
                    Tools set to <strong>Automatic</strong> below now load only through Tag Manager, and the website's own copy is switched off, so nothing is counted twice.
                </p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.integrations.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- 0. One loader per tag, so nothing is counted twice --}}
            <section class="card p-5 sm:p-6">
                <div class="border-b border-line pb-4">
                    <h2 class="text-base font-bold text-navy-900">Stop double counting</h2>
                    <p class="mt-0.5 text-xs text-muted">Each tag runs only once. On <strong>Automatic</strong>, if Tag Manager or your Custom Scripts already load a tag with the same ID, this website switches its own copy off. The browser Pixel and the server-side Conversions API still work together, matched by event ID.</p>
                </div>

                <div class="mt-4 divide-y divide-line">
                    @foreach (TrackingConfig::LOADABLE as $tool => $label)
                        @php
                            $loader = TrackingConfig::activeLoader($tool);
                            $twice = TrackingConfig::loadedTwice($tool);
                            $field = "{$tool}_source";
                            $current = old($field, TrackingConfig::sourceFor($tool));
                            $status = match ($loader) {
                                'site' => 'Active: this website',
                                'gtm' => 'Active: Tag Manager (website copy off)',
                                'custom' => 'Active: Custom Scripts (website copy off)',
                                default => 'No ID saved',
                            };
                        @endphp
                        <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-medium text-navy-900">{{ $label }}</p>
                                <p class="text-xs {{ $twice ? 'font-semibold text-danger-600' : ($loader ? 'text-emerald-700' : 'text-muted') }}">
                                    {{ $twice ? 'Counting twice: also in Tag Manager or Custom Scripts' : $status }}
                                </p>
                            </div>
                            <select name="{{ $field }}" aria-label="Who loads {{ $label }}" class="form-input w-full sm:w-64">
                                <option value="auto" @selected($current === 'auto')>Automatic (recommended)</option>
                                <option value="site" @selected($current === 'site')>This website only</option>
                                <option value="gtm" @selected($current === 'gtm')>Tag Manager only</option>
                            </select>
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-xs text-muted">Tag Manager is checked when you save and when you click <em>Check GTM Overlap</em>. A tag added in Tag Manager under a different ID cannot be detected. If you pick <em>Tag Manager only</em>, add that tag in Tag Manager yourself.</p>
            </section>

            {{-- 1. Meta Pixel + Server-Side CAPI --}}
            <section class="card p-5 sm:p-6">
                <div class="flex flex-col gap-2 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-navy-900">Meta (Facebook) Pixel &amp; Server-Side CAPI</h2>
                        <p class="mt-0.5 text-xs text-muted">Sends browser Pixel + server-side Conversions API with matching <code>event_id</code> deduplication.</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $metaCapiReady ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-surface text-muted ring-1 ring-line' }}">
                        {{ $metaCapiReady ? 'CAPI Active' : 'CAPI Pending' }}
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="meta_pixel_id" class="block text-sm font-medium text-navy-900">Meta Pixel / Dataset ID</label>
                        <input id="meta_pixel_id" name="meta_pixel_id" type="text" value="{{ $val('meta_pixel_id') }}" placeholder="e.g. 123456789012345" class="form-input mt-1.5 w-full">
                        <p class="mt-1.5 text-xs text-muted">Events Manager → Data Sources → Settings → Dataset ID.</p>
                        @error('meta_pixel_id') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="meta_domain_verification" class="block text-sm font-medium text-navy-900">Meta Domain Verification Code</label>
                        <input id="meta_domain_verification" name="meta_domain_verification" type="text" value="{{ $val('meta_domain_verification') }}" placeholder="e.g. abc123xyz456..." class="form-input mt-1.5 w-full">
                        <p class="mt-1.5 text-xs text-muted">Paste only the <code>content</code> token from Meta's verification tag.</p>
                        @error('meta_domain_verification') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2" x-data="{ show: false }">
                        <div class="flex items-center justify-between">
                            <label for="meta_capi_token" class="block text-sm font-medium text-navy-900">Conversions API Access Token (Server-Side)</label>
                            <button type="button" @click="show = !show" class="text-xs font-semibold text-brand-600 hover:underline" x-text="show ? 'Hide token' : 'Show token'"></button>
                        </div>
                        <input id="meta_capi_token" name="meta_capi_token" :type="show ? 'text' : 'password'" autocomplete="new-password" value="{{ $val('meta_capi_token') }}" placeholder="EAA..." class="form-input mt-1.5 w-full">
                        <p class="mt-1.5 text-xs text-muted">Events Manager → Settings → Conversions API → Generate access token. Keeps conversions accurate even when ad-blockers or iOS block browser pixels.</p>
                        @error('meta_capi_token') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="meta_capi_test_code" class="block text-sm font-medium text-navy-900">Test Event Code <span class="font-normal text-muted">(Optional)</span></label>
                        <input id="meta_capi_test_code" name="meta_capi_test_code" type="text" value="{{ $val('meta_capi_test_code') }}" placeholder="e.g. TEST12345" class="form-input mt-1.5 w-full">
                        <p class="mt-1.5 text-xs text-muted">Use temporarily in Events Manager → Test Events, then clear for live ads.</p>
                    </div>
                </div>

                <details class="mt-5 rounded-xl bg-surface px-4 py-3 text-xs text-slate-600 ring-1 ring-line/60">
                    <summary class="cursor-pointer font-semibold text-navy-900">Setup Guide: Meta Pixel + Server-Side CAPI</summary>
                    <ol class="mt-2 list-decimal space-y-1.5 pl-4 leading-relaxed">
                        <li>Open <strong>Meta Events Manager → Data Sources</strong> and create or select your <strong>JuktiTech</strong> Dataset.</li>
                        <li>Copy the <strong>Dataset ID</strong> into <em>Meta Pixel / Dataset ID</em> above.</li>
                        <li>Scroll to <strong>Conversions API → Set up direct integration</strong>, click <strong>Generate access token</strong>, and paste it above.</li>
                        <li>Click <strong>Save Tracking Settings</strong>, then click <strong>Test Meta CAPI</strong> at the top of this page to verify server delivery.</li>
                    </ol>
                </details>
            </section>

            {{-- 2. Google Analytics 4, Tag Manager, Ads & Search Console --}}
            <section class="card p-5 sm:p-6">
                <div class="flex flex-col gap-2 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-navy-900">Google Analytics 4, Tag Manager, Ads &amp; Search Console</h2>
                        <p class="mt-0.5 text-xs text-muted">Browser + server-side GA4 Measurement Protocol Lead tracking, Google Ads conversions, and GTM overlap detection.</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $ga4ServerReady ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-surface text-muted ring-1 ring-line' }}">
                        {{ $ga4ServerReady ? 'GA4 Server Active' : ($ga4Active ? 'GA4 Browser Only' : 'Not Set') }}
                    </span>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="ga4_id" class="block text-sm font-medium text-navy-900">GA4 Measurement ID</label>
                        <input id="ga4_id" name="ga4_id" type="text" value="{{ $val('ga4_id') }}" placeholder="G-XXXXXXXXXX" class="form-input mt-1.5 w-full">
                        @error('ga4_id') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between">
                            <label for="ga4_api_secret" class="block text-sm font-medium text-navy-900">GA4 API Secret (Server-Side)</label>
                            <button type="button" @click="show = !show" class="text-xs font-semibold text-brand-600 hover:underline" x-text="show ? 'Hide' : 'Show'"></button>
                        </div>
                        <input id="ga4_api_secret" name="ga4_api_secret" :type="show ? 'text' : 'password'" autocomplete="new-password" value="{{ $val('ga4_api_secret') }}" placeholder="Measurement Protocol API secret" class="form-input mt-1.5 w-full">
                        <p class="mt-1.5 text-xs text-muted">GA4 Admin → Data Streams → Measurement Protocol API secrets.</p>
                    </div>

                    <div>
                        <label for="gtm_id" class="block text-sm font-medium text-navy-900">Google Tag Manager Container ID</label>
                        <input id="gtm_id" name="gtm_id" type="text" value="{{ $val('gtm_id') }}" placeholder="GTM-XXXXXXX" class="form-input mt-1.5 w-full">
                        @error('gtm_id') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="google_site_verification" class="block text-sm font-medium text-navy-900">Google Search Console Verification</label>
                        <input id="google_site_verification" name="google_site_verification" type="text" value="{{ $val('google_site_verification') }}" placeholder="Meta tag content token" class="form-input mt-1.5 w-full">
                    </div>

                    <div>
                        <label for="google_ads_id" class="block text-sm font-medium text-navy-900">Google Ads ID</label>
                        <input id="google_ads_id" name="google_ads_id" type="text" value="{{ $val('google_ads_id') }}" placeholder="AW-123456789" class="form-input mt-1.5 w-full">
                        @error('google_ads_id') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="google_ads_lead_label" class="block text-sm font-medium text-navy-900">Google Ads Lead Conversion Label</label>
                        <input id="google_ads_lead_label" name="google_ads_lead_label" type="text" value="{{ $val('google_ads_lead_label') }}" placeholder="e.g. AbCdEfGhIjK" class="form-input mt-1.5 w-full">
                        <p class="mt-1.5 text-xs text-muted">Fires automatically on Contact &amp; Free Website Campaign forms.</p>
                    </div>
                </div>
            </section>

            {{-- 3. TikTok Pixel & Custom Scripts --}}
            <section class="card p-5 sm:p-6">
                <div class="border-b border-line pb-4">
                    <h2 class="text-base font-bold text-navy-900">TikTok Pixel &amp; Custom Scripts</h2>
                    <p class="mt-0.5 text-xs text-muted">Optional TikTok ad tracking and custom verification or live chat scripts injected into public pages.</p>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tiktok_pixel_id" class="block text-sm font-medium text-navy-900">TikTok Pixel ID</label>
                        <input id="tiktok_pixel_id" name="tiktok_pixel_id" type="text" value="{{ $val('tiktok_pixel_id') }}" placeholder="e.g. CXXXXXXXXXXXXXXX" class="form-input mt-1.5 w-full">
                        @error('tiktok_pixel_id') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5">
                    <div>
                        <label for="custom_head" class="block text-sm font-medium text-navy-900">Custom Head Scripts</label>
                        <textarea id="custom_head" name="custom_head" rows="4" placeholder="Paste custom meta tags or scripts for the page head section..." class="form-input mt-1.5 w-full rounded-2xl font-mono text-xs">{{ $val('custom_head') }}</textarea>
                    </div>

                    <div>
                        <label for="custom_body" class="block text-sm font-medium text-navy-900">Custom Body Scripts</label>
                        <textarea id="custom_body" name="custom_body" rows="4" placeholder="Paste custom scripts for the opening page body section..." class="form-input mt-1.5 w-full rounded-2xl font-mono text-xs">{{ $val('custom_body') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- Sticky Responsive Footer Action Bar --}}
            <div class="flex flex-col gap-3 rounded-2xl bg-white p-4 ring-1 ring-line/70 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-muted">
                    Auto-tracked events: <strong class="text-navy-900">PageView</strong>, <strong class="text-navy-900">ViewContent</strong>, <strong class="text-navy-900">Contact</strong> (WhatsApp/Call), and <strong class="text-navy-900">Lead</strong> (Forms).
                </p>
                @if ($canManage)
                    <button type="submit" class="btn-primary w-full justify-center sm:w-auto">
                        Save Tracking Settings
                    </button>
                @endif
            </div>
        </form>
    </div>
</x-layouts.admin>
