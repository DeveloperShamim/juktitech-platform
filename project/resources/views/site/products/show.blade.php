<x-layouts.site :title="$product['name']" :description="$product['short']">
    @php
        $isBn = app()->getLocale() === 'bn';
        $buyLabel = $isBn ? 'এখনই অর্ডার করুন' : __('Buy Now');
        $whatsappDigits = preg_replace('/\D/', '', (string) (\App\Models\Setting::get('contact.whatsapp') ?: config('site.contact.whatsapp')));
        $nameWords = explode(' ', $product['name'], 2);

        // Hero gallery: the storefront, the admin panel and the phone view, where the product has them.
        $views = [];
        if (! empty($product['image'])) {
            $views[] = ['label' => __('Storefront'), 'src' => $product['image'], 'phone' => false];
        }
        $adminShot = collect($product['screenshots'])->first(fn ($s) => str_contains(strtolower((string) $s['label']), 'admin'));
        if ($adminShot) {
            $views[] = ['label' => __('Admin Panel'), 'src' => $adminShot['src'], 'phone' => false];
        }
        if (! empty($product['mobile_screenshots'])) {
            $views[] = ['label' => __('On a phone'), 'src' => $product['mobile_screenshots'][0]['src'], 'phone' => true];
        }

        $buyPackages = array_values($packages);
        $defaultPackage = collect($buyPackages)->search(fn ($p) => ! empty($p['highlighted']));
        $defaultPackage = $defaultPackage === false ? 0 : $defaultPackage;
        $checkoutUrls = array_map(fn ($p) => lroute('checkout', ['slug' => $p['slug'], 'product' => $product['slug']]), $buyPackages);
        $packagePrices = array_map(fn ($p) => '৳'.number_format($p['price']), $buyPackages);
        $canBuy = $product['starting_price'] && count($buyPackages);
        $buyBoxState = $canBuy ? json_encode(['pkg' => $defaultPackage, 'urls' => $checkoutUrls, 'prices' => $packagePrices], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT) : null;
    @endphp

    @push('tracking-head')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jtTrack) {
            window.jtTrack('view_item', {
                content_name: @json($product['name']),
                content_category: 'product',
                content_ids: [@json((string) $product['slug'])],
                value: {{ (int) ($product['starting_price'] ?? 0) }}
            });
        }
    });
    </script>
    @endpush

    {{-- 1. Hero: the store on the left, a buy box with the package choice on the right. --}}
    <section class="-mt-[4.75rem] px-2 sm:px-3">
        <div class="hero-light relative overflow-hidden rounded-b-[2rem] pt-[4.75rem] pb-14 sm:rounded-b-[2.5rem] sm:pb-20">
            <div class="bg-lines-soft absolute inset-0" aria-hidden="true"></div>

            <div class="container-site relative pt-8 sm:pt-12">
                <nav aria-label="{{ __('Breadcrumb') }}" class="text-sm text-muted">
                    <ol class="inline-flex flex-wrap items-center gap-1.5 rounded-full bg-white/80 px-3.5 py-1.5 ring-1 ring-line/80 backdrop-blur">
                        <li><a href="{{ lroute('home') }}" class="hover:text-navy-900">{{ __('Home') }}</a></li>
                        <li aria-hidden="true" class="text-line">/</li>
                        <li><a href="{{ lroute('products.index') }}" class="hover:text-navy-900">{{ __('Products') }}</a></li>
                        <li aria-hidden="true" class="text-line">/</li>
                        <li aria-current="page" class="font-medium text-navy-900">{{ $product['name'] }}</li>
                    </ol>
                </nav>

                <div class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_25rem] lg:gap-10 xl:grid-cols-[minmax(0,1fr)_27rem]">
                    {{-- Left: the story and the screens --}}
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($product['category_name'])<x-ui.badge tone="brand">{{ $product['category_name'] }}</x-ui.badge>@endif
                            @if ($product['sample'])<x-site.sample-flag />@endif
                        </div>
                        <h1 class="mt-4 text-[2.35rem] leading-[1.08] font-semibold tracking-tight text-navy-900 sm:text-[3.35rem]">
                            {{ $nameWords[0] }}@if (isset($nameWords[1])) <span class="accent">{{ $nameWords[1] }}</span>@endif
                        </h1>
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-muted sm:text-lg">{{ $product['intro'] }}</p>

                        @if (count($views))
                            <div class="mt-7 rounded-[1.75rem] bg-white p-2.5 shadow-hero ring-1 ring-line/80" x-data="{ view: 0 }">
                                <div class="relative overflow-hidden rounded-[1.35rem] bg-brand-50">
                                    @foreach ($views as $i => $view)
                                        <div x-show="view === {{ $i }}" @if ($i) x-cloak @endif role="tabpanel"
                                             @class(['flex h-[15rem] items-start justify-center sm:h-[26rem]', 'pt-5' => $view['phone']])>
                                            <img src="{{ asset($view['src']) }}" alt="{{ $product['name'] }}: {{ $view['label'] }}" @if ($i) loading="lazy" @else fetchpriority="high" @endif decoding="async"
                                                 @class(['block', 'h-full w-full object-contain object-top' => ! $view['phone'], 'h-[150%] w-auto rounded-t-3xl shadow-card' => $view['phone']])>
                                        </div>
                                    @endforeach
                                    @if ($product['demo_url'])
                                        <a href="{{ $product['demo_url'] }}" target="_blank" rel="noopener"
                                           class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 shadow-card transition hover:bg-brand-50 sm:text-sm">
                                            {{ __('Open live demo') }} <x-ui.icon name="external" class="size-4" />
                                        </a>
                                    @endif
                                </div>
                                @if (count($views) > 1)
                                    <div role="tablist" aria-label="{{ __('Screens') }}" class="flex flex-wrap gap-2 px-1 pt-3 pb-1">
                                        @foreach ($views as $i => $view)
                                            <button type="button" role="tab" @click="view = {{ $i }}" :aria-selected="(view === {{ $i }}).toString()"
                                                    class="rounded-full px-4 py-2 text-sm font-semibold transition"
                                                    :class="view === {{ $i }} ? 'bg-navy-900 text-white' : 'bg-surface text-navy-900 hover:bg-brand-50'">{{ $view['label'] }}</button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            @if (! empty($product['admin_demo_url']))
                                <a href="{{ $product['admin_demo_url'] }}" target="_blank" rel="noopener" class="group rounded-2xl bg-white p-4 ring-1 ring-line/70 transition hover:ring-brand-300">
                                    <span class="flex items-center justify-between font-semibold text-navy-900">{{ __('Try the admin panel') }} <x-ui.icon name="external" class="size-4 text-brand-600" /></span>
                                    <span class="mt-1 block text-sm leading-relaxed text-muted">{{ __('See how you add products and manage orders.') }}</span>
                                </a>
                            @endif
                            <div class="rounded-2xl bg-white p-4 ring-1 ring-line/70">
                                <p class="font-semibold text-navy-900">{{ __('Installed for you') }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted">{{ __('From the Business package we set it up on your hosting and domain.') }}</p>
                            </div>
                            <div class="rounded-2xl bg-white p-4 ring-1 ring-line/70">
                                <p class="font-semibold text-navy-900">{{ __('What you get') }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted">{{ __('Full source code, admin panel and installation guide.') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Right: buy box --}}
                    <aside id="buy" class="scroll-mt-28 rounded-[1.75rem] bg-white p-5 shadow-hero ring-1 ring-line/80 sm:p-7 lg:sticky lg:top-28"
                           aria-label="{{ __('Buy :name', ['name' => $product['name']]) }}"
                           @if ($canBuy) x-data="{{ $buyBoxState }}" @endif>
                        @if ($canBuy)
                            <p class="text-xs font-semibold tracking-wide text-muted uppercase">{{ __('One-time price') }}</p>
                            <p class="mt-1 flex flex-wrap items-baseline gap-x-2.5">
                                <span class="text-4xl font-bold tracking-tight text-navy-900 sm:text-[2.75rem]" x-text="prices[pkg]">৳{{ number_format($buyPackages[$defaultPackage]['price']) }}</span>
                                <span class="text-sm text-muted">{{ __('no monthly fee') }}</span>
                            </p>

                            <fieldset class="mt-5">
                                <legend class="mb-2.5 text-sm font-semibold text-navy-900">{{ __('How much should we do for you?') }}</legend>
                                <div class="space-y-2.5">
                                    @foreach ($buyPackages as $i => $package)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl p-3.5 ring-1 ring-line transition hover:ring-brand-300 has-[:checked]:bg-brand-50 has-[:checked]:ring-2 has-[:checked]:ring-brand-600">
                                            <input type="radio" name="package" value="{{ $i }}" x-model.number="pkg" @checked($i === $defaultPackage) class="mt-1 size-4 shrink-0 accent-brand-600">
                                            <span class="min-w-0 flex-1">
                                                <span class="flex items-baseline justify-between gap-2 font-semibold text-navy-900">
                                                    <span>{{ __($package['name']) }}@if (! empty($package['highlighted'])) <span class="ml-1 rounded-full bg-brand-600 px-2 py-0.5 align-middle text-[0.625rem] font-semibold text-white">{{ __('Popular') }}</span>@endif</span>
                                                    <span class="shrink-0">৳{{ number_format($package['price']) }}</span>
                                                </span>
                                                @if (! empty($package['summary']))
                                                    <span class="mt-1 block text-[0.8125rem] leading-relaxed text-muted">{{ $package['summary'] }}</span>
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>

                            <a href="{{ $checkoutUrls[$defaultPackage] }}" :href="urls[pkg]"
                               class="mt-5 flex h-14 items-center justify-center gap-2 rounded-full bg-brand-600 text-base font-semibold text-white transition hover:bg-brand-700 hover:shadow-glow">
                                {{ $buyLabel }} · <span x-text="prices[pkg]">৳{{ number_format($buyPackages[$defaultPackage]['price']) }}</span>
                            </a>
                            @if ($whatsappDigits)
                                <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener"
                                   class="mt-2.5 flex h-12 items-center justify-center gap-2 rounded-full bg-white font-semibold text-navy-900 ring-1 ring-line transition hover:bg-navy-50">
                                    <x-ui.icon name="message" class="size-[1.125rem] text-emerald-600" /> {{ __('Ask on WhatsApp') }}
                                </a>
                            @endif
                            <ul class="mt-5 space-y-2 border-t border-line pt-4 text-sm text-navy-900">
                                @foreach ([__('Pay after a free consultation call'), __('Live on your domain in 3–5 days'), __('0% sales commission, you own the code')] as $point)
                                    <li class="flex gap-2.5"><x-ui.icon name="check" class="size-[1.125rem] shrink-0 text-brand-600" />{{ $point }}</li>
                                @endforeach
                            </ul>
                            <p class="mt-4 text-center text-sm"><a href="#packages" class="font-medium text-brand-600 hover:text-brand-700">{{ __('Compare what each package includes') }}</a></p>
                        @else
                            <p class="text-lg font-semibold text-navy-900">{{ __('Pricing') }}: {{ __('On request') }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('Try the live demo, or contact us to confirm the right package and scope for your business.') }}</p>
                            <div class="mt-5 grid gap-2.5">
                                <x-ui.button :href="lroute('contact')" size="lg">{{ __('Request Quote') }}</x-ui.button>
                                @if ($product['demo_url'])
                                    <x-ui.button :href="$product['demo_url']" variant="secondary" size="lg" icon="external" external>{{ __('Live Demo') }}</x-ui.button>
                                @endif
                            </div>
                        @endif
                    </aside>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sticky In-page Navigation --}}
    <div class="sticky top-[5.25rem] z-30 -mt-6 hidden md:block">
        <nav aria-label="{{ __('On this page') }}" class="container-site text-center">
            <ul class="inline-flex gap-1 rounded-full bg-white/95 p-1.5 text-sm font-medium text-slate-600 shadow-card ring-1 ring-line/80 backdrop-blur">
                @php
                    $sections = ['screenshots' => __('Screenshots'), 'features' => __('Features'), 'benefits' => __('Benefits'), 'technical' => __('Technical')];
                    if ($product['starting_price']) {
                        $sections['packages'] = __('Packages');
                    }
                    $sections['faq'] = __('FAQ');
                @endphp
                @foreach ($sections as $id => $label)
                    <li><a href="#{{ $id }}" class="inline-block rounded-full px-4 py-2 transition hover:bg-surface hover:text-navy-900">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
    </div>

    {{-- 3. Interactive Screenshots --}}
    <section id="screenshots" class="section scroll-mt-32">
        <div class="container-site" x-data="{ shot: 0 }">
            @if (count($product['screenshots']))
                <x-site.section-heading align="left" :eyebrow="__('Screenshots')" :title="__('See it before you buy')" :text="__('Real screens from the live demo store. Open the demo to try every page yourself.')" />
                <div class="mt-10 grid gap-5 lg:grid-cols-[1fr_14.5rem]">
                    <div class="rounded-card bg-white p-3 shadow-card ring-1 ring-line/60 sm:p-5">
                        @foreach ($product['screenshots'] as $i => $screenshot)
                            <div x-show="shot === {{ $i }}" @if ($i) x-cloak @endif role="tabpanel">
                                <x-site.screenshot :src="$screenshot['src']" :small="$screenshot['small']" :alt="$product['name'].': '.$screenshot['label']" :eager="$i === 0" class="!rounded-[1.25rem]" />
                            </div>
                        @endforeach
                    </div>
                    <ul class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-1 lg:gap-3" role="tablist" aria-label="{{ __('Screenshots') }}">
                        @foreach ($product['screenshots'] as $i => $screenshot)
                            <li>
                                <button type="button" role="tab" @click="shot = {{ $i }}" :aria-selected="(shot === {{ $i }}).toString()"
                                        class="block w-full rounded-2xl bg-white p-1.5 text-left shadow-sm ring-1 transition"
                                        :class="shot === {{ $i }} ? 'ring-2 ring-brand-600 shadow-card' : 'ring-line/60 hover:ring-navy-900/30'">
                                    <img src="{{ asset($screenshot['small']) }}" alt="" width="800" height="500" loading="lazy" decoding="async" class="block h-auto w-full rounded-xl">
                                    <span class="mt-1.5 block truncate px-1.5 pb-1 text-xs font-medium text-navy-900">{{ $screenshot['label'] }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if (count($product['mobile_screenshots']))
                    <div class="mt-6 grid items-center gap-8 overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-600 to-brand-700 p-7 text-white shadow-glow sm:p-10 lg:grid-cols-[0.75fr_1.25fr]">
                        <div>
                            <span class="inline-flex size-11 items-center justify-center rounded-2xl bg-white/15 text-white">
                                <x-ui.icon name="phone" />
                            </span>
                            <h3 class="mt-5 text-2xl font-semibold text-white">{{ __('Designed for mobile shoppers') }}</h3>
                            <p class="mt-2.5 text-[0.9375rem] leading-relaxed text-white/85">
                                {{ __('The storefront adapts to phones with a bottom navigation bar, large product photos and a quick order flow.') }}
                            </p>
                        </div>
                        <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-4 sm:gap-4">
                            @foreach ($product['mobile_screenshots'] as $screenshot)
                                <div class="text-center">
                                    <img src="{{ asset($screenshot['src']) }}" alt="{{ $product['name'].': '.$screenshot['label'] }}" width="390" height="844" loading="lazy" decoding="async"
                                         class="mx-auto h-auto w-full max-w-[10.5rem] rounded-[1.35rem] border-4 border-white/15 bg-white shadow-hero">
                                    <span class="mt-2 block truncate text-xs font-medium text-white/70">{{ $screenshot['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <x-site.section-heading align="left" :eyebrow="__('Screenshots')" :title="__('See it before you buy')" :text="__('Illustrative previews are shown until real screenshots are uploaded from the admin dashboard.')" />
                <div class="mt-10 grid gap-5 lg:grid-cols-[1fr_15rem]">
                    <div class="rounded-card bg-white p-4 shadow-card ring-1 ring-line/60 sm:p-8">
                        @foreach (['store', 'dashboard', 'site'] as $i => $variant)
                            <div x-show="shot === {{ $i }}" @if ($i) x-cloak @endif>
                                <x-site.mock-screen :variant="$variant" />
                            </div>
                        @endforeach
                    </div>
                    <ul class="grid grid-cols-3 gap-3 lg:grid-cols-1" role="tablist" aria-label="{{ __('Screenshots') }}">
                        @foreach ([__('Storefront') => 'store', __('Admin dashboard') => 'dashboard', __('Product page') => 'site'] as $label => $variant)
                            <li>
                                <button type="button" role="tab" @click="shot = {{ $loop->index }}" :aria-selected="(shot === {{ $loop->index }}).toString()"
                                        class="block w-full rounded-2xl p-1.5 text-left ring-1 transition"
                                        :class="shot === {{ $loop->index }} ? 'bg-white ring-2 ring-brand-600 shadow-card' : 'bg-white ring-line/60 hover:ring-navy-900/30'">
                                    <x-site.mock-screen :variant="$variant" class="pointer-events-none rounded-lg" />
                                    <span class="mt-1.5 block px-1 pb-0.5 text-xs font-medium text-navy-900">{{ $label }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. Key Features --}}
    <section id="features" class="section scroll-mt-32">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Key features')" :title="__('Everything you need to run the store')" />
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($product['features'] as $feature)
                    <li class="card group p-7 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                        <span class="icon-tile transition group-hover:bg-brand-600 group-hover:text-white"><x-ui.icon :name="$feature['icon']" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-navy-900">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-[0.9375rem] leading-relaxed text-muted">{{ $feature['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- 5. Benefits + Technical Stack --}}
    <section class="section">
        <div class="container-site grid items-start gap-10 lg:grid-cols-2 lg:gap-14">
            <div id="benefits" class="card scroll-mt-32 p-7 sm:p-9">
                <x-site.section-heading align="left" :eyebrow="__('Benefits')" :title="__('Why businesses choose it')" />
                <ul class="mt-8 space-y-4">
                    @foreach ($product['benefits'] as $benefit)
                        <li class="flex gap-3.5">
                            <span class="mt-0.5 inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600 ring-1 ring-brand-200">
                                <x-ui.icon name="check" class="size-3.5" />
                            </span>
                            <span class="text-base leading-relaxed text-ink">{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div id="technical" class="scroll-mt-32 overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-brand-600 to-brand-700 p-7 text-white shadow-glow sm:p-9">
                <p class="eyebrow !text-brand-200">{{ __('Technical information') }}</p>
                <h2 class="mt-3 text-2xl font-semibold tracking-tight text-white sm:text-3xl">{{ __('Built on a stack you can trust') }}</h2>
                <dl class="mt-7 divide-y divide-white/15">
                    @foreach ($product['tech'] as $label => $value)
                        <div class="grid grid-cols-[8.5rem_1fr] gap-4 py-3.5 text-[0.9375rem]">
                            <dt class="font-medium text-white/75">{{ __($label) }}</dt>
                            <dd class="font-medium text-white">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- 6. Packages --}}
    @if ($product['starting_price'])
        <section id="packages" class="section scroll-mt-32">
            <div class="container-site">
                <x-site.section-heading :eyebrow="__('Package options')" :title="__('Choose how much we do for you')" :text="__('One-time prices. Domain, hosting and third-party service charges are separate.')" />
                <div class="mt-10 sm:mt-14">
                    <x-site.packages-showcase :packages="$packages" :product="$product['slug']" />
                </div>
                <p class="mt-10 text-center text-[0.9375rem] text-muted">
                    {{ __('Need a detailed comparison?') }} <a href="{{ lroute('pricing') }}" class="font-semibold text-brand-600 hover:text-brand-700">{{ __('See full pricing') }}</a>
                </p>
            </div>
        </section>
    @endif

    {{-- 7. FAQ --}}
    <section id="faq" class="section scroll-mt-32">
        <div class="container-site max-w-3xl">
            <x-site.section-heading :eyebrow="__('FAQ')" :title="__('Frequently asked questions')" />
            <x-site.faq-list :faqs="$product['faqs']" class="mt-10" />
        </div>
    </section>

    <x-site.cta-band :title="__('Interested in :name?', ['name' => $product['name']])" :text="__('Try the live demo, or contact us to confirm the right package and scope for your business.')" />
    <x-slot:mobileBar>
        @if ($product['starting_price'])
            {{-- Phones: an order bar in place of the general quick-actions bar. --}}
            <div class="fixed inset-x-3 bottom-3 z-40 sm:hidden">
                <div class="mx-auto flex max-w-md items-center gap-2 rounded-[1.375rem] bg-navy-900 p-2 pl-4 text-white shadow-lift">
                    <div class="min-w-0 flex-1 leading-tight">
                        <span class="block text-[0.6875rem] text-white/65">{{ __('Starting from') }}</span>
                        <span class="block text-lg font-bold">৳{{ number_format($product['starting_price']) }}</span>
                    </div>
                    @if ($whatsappDigits)
                        <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener" aria-label="{{ __('Ask on WhatsApp') }}"
                           class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-emerald-400 transition hover:bg-white/20">
                            <x-ui.icon name="message" class="size-5" />
                        </a>
                    @endif
                    <a href="#buy" class="inline-flex h-12 shrink-0 items-center rounded-2xl bg-brand-600 px-5 text-[0.9375rem] font-semibold text-white transition hover:bg-brand-700">{{ $buyLabel }}</a>
                </div>
            </div>
        @endif
    </x-slot:mobileBar>
</x-layouts.site>
