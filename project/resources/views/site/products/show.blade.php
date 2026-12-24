<x-layouts.site :title="$product['name']" :description="$product['short']">
    {{-- 1. Hero Showcase --}}
    <section class="-mt-[4.75rem] px-2 sm:px-3">
        <div class="hero-light relative overflow-hidden rounded-b-[2rem] pt-[4.75rem] pb-14 sm:rounded-b-[2.5rem] sm:pb-20">
            <div class="bg-lines-soft absolute inset-0" aria-hidden="true"></div>
            <div class="glow-orange pointer-events-none absolute -top-56 right-0 size-[40rem] opacity-20" aria-hidden="true"></div>

            <div class="container-site relative grid items-center gap-10 pt-10 sm:pt-14 lg:grid-cols-[1.05fr_1fr] lg:gap-14">
                <div>
                    <nav aria-label="{{ __('Breadcrumb') }}" class="mb-5 text-sm text-muted">
                        <ol class="inline-flex flex-wrap items-center gap-1.5 rounded-full bg-white/80 px-3.5 py-1.5 ring-1 ring-line/80 backdrop-blur">
                            <li><a href="{{ lroute('home') }}" class="hover:text-navy-900">{{ __('Home') }}</a></li>
                            <li aria-hidden="true" class="text-line">/</li>
                            <li><a href="{{ lroute('products.index') }}" class="hover:text-navy-900">{{ __('Products') }}</a></li>
                            <li aria-hidden="true" class="text-line">/</li>
                            <li aria-current="page" class="font-medium text-navy-900">{{ $product['name'] }}</li>
                        </ol>
                    </nav>

                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge tone="brand">{{ $product['category_name'] }}</x-ui.badge>
                        @if ($product['starting_price'])
                            <x-ui.badge>{{ __('One-time payment') }}</x-ui.badge>
                        @endif
                        @if ($product['sample'])
                            <x-site.sample-flag />
                        @endif
                    </div>

                    <h1 class="mt-4 text-[2.35rem] leading-[1.08] font-semibold tracking-tight text-navy-900 sm:text-[3.35rem]">
                        {{ $product['name'] }}
                    </h1>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-muted sm:text-lg">
                        {{ $product['intro'] }}
                    </p>

                    @if ($product['starting_price'])
                        <div class="mt-6 inline-flex flex-wrap items-baseline gap-x-3 gap-y-1 rounded-2xl bg-white px-5 py-3.5 shadow-card ring-1 ring-line/70">
                            <span class="text-xs font-medium tracking-wide text-muted uppercase">{{ __('Starting from') }}</span>
                            <span class="text-3xl font-semibold tracking-tight text-navy-900">৳{{ number_format($product['starting_price']) }}</span>
                            <span class="text-sm text-muted">{{ __('one-time') }}</span>
                        </div>
                    @endif

                    {{-- Buy first: the demo links are there to support the purchase, not compete with it. --}}
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        @if ($product['starting_price'])
                            <x-ui.button href="#packages" variant="primary" size="lg" icon="arrow-up-right">{{ app()->getLocale() === 'bn' ? 'এখনই অর্ডার করুন' : __('Buy Now') }}</x-ui.button>
                        @endif
                        @if ($product['demo_url'])
                            <x-ui.button :href="$product['demo_url']" variant="secondary" size="lg" icon="external" external>{{ __('Live Demo') }}</x-ui.button>
                        @endif
                        @if (! empty($product['admin_demo_url']))
                            <x-ui.button :href="$product['admin_demo_url']" variant="secondary" size="lg" icon="external" external>{{ __('Admin Panel') }}</x-ui.button>
                        @endif
                        @unless ($product['starting_price'])
                            <x-ui.button :href="lroute('contact')" :variant="$product['demo_url'] ? 'secondary' : 'primary'" size="lg">{{ __('Request Quote') }}</x-ui.button>
                        @endunless
                    </div>

                    @if (count($product['tags']))
                        <ul class="mt-7 flex flex-wrap gap-2">
                            @foreach ($product['tags'] as $tag)
                                <li><x-ui.badge>{{ $tag }}</x-ui.badge></li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- Browser-framed product visual --}}
                <div class="relative">
                    <div class="overflow-hidden rounded-[2rem] bg-white p-2.5 shadow-hero ring-1 ring-line/80 sm:p-3.5">
                        <div class="mb-2.5 flex items-center justify-between gap-3 px-2 pt-1">
                            <div class="flex items-center gap-1.5" aria-hidden="true">
                                <span class="size-2.5 rounded-full bg-line"></span>
                                <span class="size-2.5 rounded-full bg-line"></span>
                                <span class="size-2.5 rounded-full bg-line"></span>
                            </div>
                            @if ($product['demo_url'])
                                <span class="truncate rounded-full bg-surface px-3 py-1 text-xs font-medium text-muted">
                                    {{ parse_url($product['demo_url'], PHP_URL_HOST) ?: $product['demo_url'] }}
                                </span>
                            @endif
                            <span class="w-8" aria-hidden="true"></span>
                        </div>
                        @if (! empty($product['image']))
                            <x-site.screenshot :src="$product['image']" :small="$product['image_small']" :alt="__(':name screenshot', ['name' => $product['name']])" eager class="!rounded-[1.35rem]" />
                        @else
                            <x-site.mock-screen :variant="$product['mock']" class="!rounded-[1.35rem] !border-0" />
                        @endif
                    </div>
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
</x-layouts.site>
