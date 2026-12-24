@php
    $contact = array_filter([
        'phone' => \App\Models\Setting::get('contact.phone') ?: config('site.contact.phone'),
        'email' => \App\Models\Setting::get('contact.email') ?: config('site.contact.email'),
        'whatsapp' => \App\Models\Setting::get('contact.whatsapp') ?: config('site.contact.whatsapp'),
        'address' => \App\Models\Setting::get('contact.address') ?: config('site.contact.address'),
    ]);
    $social = array_filter([
        'facebook' => \App\Models\Setting::get('social.facebook') ?: config('site.social.facebook'),
        'linkedin' => \App\Models\Setting::get('social.linkedin') ?: config('site.social.linkedin'),
        'youtube' => \App\Models\Setting::get('social.youtube') ?: config('site.social.youtube'),
    ]);
    $services = \App\Support\SiteContent::services();
@endphp
<footer class="px-2 pb-2 sm:px-3 sm:pb-3">
    <div class="relative overflow-hidden rounded-[2rem] bg-white text-muted ring-1 ring-line/60 sm:rounded-[2.5rem]">
        <div class="glow-orange pointer-events-none absolute -top-56 -right-48 size-[36rem] opacity-20" aria-hidden="true"></div>

        <div class="container-site relative pt-16 pb-8 sm:pt-20">
            {{-- Big call to action --}}
            <div class="flex flex-col gap-8 border-b border-line pb-14 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl" data-reveal>
                    <p class="eyebrow bg-surface">{{ __('Start a project') }}</p>
                    <h2 class="display-lg mt-5">
                        {{ __('Have an idea?') }} <span class="accent">{{ __('Let\'s build it.') }}</span>
                    </h2>
                </div>
                <a href="{{ lroute('contact') }}" class="group relative inline-flex size-36 shrink-0 items-center justify-center self-start rounded-full bg-brand-600 text-center text-base font-semibold text-white transition duration-300 hover:scale-105 hover:shadow-glow sm:size-44 lg:self-auto" data-reveal="zoom">
                    <span class="absolute inset-0 animate-ping-slow rounded-full bg-brand-600" aria-hidden="true"></span>
                    <span class="relative flex flex-col items-center gap-1.5">
                        <x-ui.icon name="arrow-up-right" class="arrow-nudge size-7" />
                        {{ __('Let\'s Talk') }}
                    </span>
                </a>
            </div>

            <div class="grid gap-10 pt-14 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
                <div class="sm:col-span-2 lg:col-span-4">
                    <x-ui.logo />
                    <p class="mt-5 max-w-sm text-[0.9375rem] leading-relaxed">
                        {{ __(config('site.description')) }}
                    </p>
                    @if ($social)
                        <ul class="mt-6 flex gap-2">
                            @foreach ($social as $network => $url)
                                <li>
                                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"
                                       class="inline-flex size-10 items-center justify-center rounded-full bg-surface text-navy-900 transition hover:bg-brand-600 hover:text-white">
                                        <x-ui.icon :name="$network" class="size-[1.125rem]" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <nav aria-label="{{ __('Quick links') }}" class="lg:col-span-2">
                    <h2 class="text-sm font-medium tracking-wide text-navy-900 uppercase">{{ __('Company') }}</h2>
                    <ul class="mt-5 space-y-3 text-[0.9375rem]">
                        <li><a class="transition hover:text-brand-600" href="{{ lroute('about') }}">{{ __('About') }}</a></li>
                        <li><a class="transition hover:text-brand-600" href="{{ lroute('portfolio') }}">{{ __('Our Work') }}</a></li>
                        <li><a class="transition hover:text-brand-600" href="{{ lroute('pricing') }}">{{ __('Pricing') }}</a></li>
                        <li><a class="transition hover:text-brand-600" href="{{ lroute('campaign') }}">{{ __('Free Website Campaign') }}</a></li>
                        <li><a class="transition hover:text-brand-600" href="{{ lroute('faq') }}">{{ __('FAQ') }}</a></li>
                    </ul>
                </nav>

                <nav aria-label="{{ __('Products and services') }}" class="lg:col-span-3">
                    <h2 class="text-sm font-medium tracking-wide text-navy-900 uppercase">{{ __('Products & Services') }}</h2>
                    <ul class="mt-5 space-y-3 text-[0.9375rem]">
                        <li><a class="transition hover:text-brand-600" href="{{ lroute('products.index') }}">{{ __('All Products') }}</a></li>
                        @foreach (array_slice($services, 0, 5) as $service)
                            <li><a class="transition hover:text-brand-600" href="{{ lroute('services') }}#{{ $service['slug'] }}">{{ $service['name'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="lg:col-span-3">
                    <h2 class="text-sm font-medium tracking-wide text-navy-900 uppercase">{{ __('Contact') }}</h2>
                    <ul class="mt-5 space-y-3.5 text-[0.9375rem]">
                        @isset($contact['phone'])
                            <li class="flex gap-3"><x-ui.icon name="phone" class="mt-0.5 size-[1.125rem] text-brand-600" /><a class="transition hover:text-navy-900" href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></li>
                        @endisset
                        @isset($contact['email'])
                            <li class="flex gap-3"><x-ui.icon name="mail" class="mt-0.5 size-[1.125rem] text-brand-600" /><a class="transition hover:text-navy-900" href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                        @endisset
                        @isset($contact['whatsapp'])
                            <li class="flex gap-3"><x-ui.icon name="message" class="mt-0.5 size-[1.125rem] text-brand-600" /><a class="transition hover:text-navy-900" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact['whatsapp']) }}">{{ __('WhatsApp') }}</a></li>
                        @endisset
                        @isset($contact['address'])
                            <li class="flex gap-3"><x-ui.icon name="map-pin" class="mt-0.5 size-[1.125rem] text-brand-600" /><span>{{ $contact['address'] }}</span></li>
                        @endisset
                    </ul>
                </div>
            </div>

            {{-- Giant outlined wordmark --}}
            <p class="text-outline-dark pointer-events-none mt-16 text-center text-[17vw] leading-[0.8] font-bold tracking-[-0.06em] select-none lg:text-[13.5rem]" aria-hidden="true">JuktiTech</p>

            <div class="mt-8 flex flex-col gap-4 border-t border-line pt-6 text-sm sm:flex-row sm:items-center sm:justify-between">
                <p>{{ __('© :year :name. All rights reserved.', ['year' => date('Y'), 'name' => config('site.name')]) }}</p>
                <ul class="flex gap-6">
                    <li><a class="transition hover:text-navy-900" href="{{ lroute('privacy') }}">{{ __('Privacy Policy') }}</a></li>
                    <li><a class="transition hover:text-navy-900" href="{{ lroute('terms') }}">{{ __('Terms and Conditions') }}</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
