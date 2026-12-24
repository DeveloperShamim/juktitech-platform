@use('App\Support\HomeText')
@php
    $showcase = \App\Support\SiteContent::showcase();
    $stack = \App\Support\SiteContent::stack();
    $text = fn (string $key): string => HomeText::get($key);
    $rich = fn (string $key) => HomeText::rich($key);
@endphp
<x-layouts.site>
    {{-- 1. Hero --}}
    <section class="-mt-[5.25rem]">
        <div class="hero-light relative overflow-hidden rounded-b-[2rem] pt-[5.25rem] sm:rounded-b-[2.5rem]">
            <div class="hero-rays pointer-events-none absolute -inset-24" aria-hidden="true"></div>
            <div class="bg-lines-soft absolute inset-0" aria-hidden="true"></div>
            <img src="{{ asset('images/brand/tj-icon-3d.jpg') }}" alt="" aria-hidden="true"
                 class="hero-3d-mark pointer-events-none absolute -right-28 top-32 hidden size-[21rem] object-contain lg:block xl:-right-24 xl:top-28 xl:size-[24rem] 2xl:-right-16 2xl:size-[27rem]">

            <div class="container-site relative z-10 pt-16 text-center sm:pt-24 lg:pt-28">
                <p class="eyebrow shadow-sm ring-1 ring-line" data-reveal>{{ $text('hero.eyebrow') }}</p>

                <h1 class="display-xl mx-auto mt-7 max-w-5xl" data-reveal data-reveal-delay="80">
                    {{ $rich('hero.headline') }}
                </h1>

                <p class="mx-auto mt-7 max-w-2xl text-lg leading-relaxed text-muted sm:text-xl" data-reveal data-reveal-delay="160">
                    {{ $text('hero.text') }}
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row" data-reveal data-reveal-delay="240">
                    <x-ui.button :href="lroute('contact')" size="lg" icon="arrow-up-right">{{ __('Let\'s Talk') }}</x-ui.button>
                    <x-ui.button href="#work" variant="secondary" size="lg">{{ __('See our work') }}</x-ui.button>
                </div>

                <ul class="mx-auto mt-12 flex max-w-3xl flex-wrap items-center justify-center gap-x-8 gap-y-4 text-sm text-muted" data-reveal data-reveal-delay="320">
                    <li class="flex items-center gap-2.5">
                        <span class="text-2xl font-semibold text-navy-900" @if (is_numeric($text('hero.stat1_number'))) data-count="{{ $text('hero.stat1_number') }}" @endif>{{ $text('hero.stat1_number') }}</span> {{ $text('hero.stat1_label') }}
                    </li>
                    <li class="hidden h-5 w-px bg-line sm:block" aria-hidden="true"></li>
                    <li class="flex items-center gap-2.5">
                        <span class="text-2xl font-semibold text-navy-900" @if (is_numeric($text('hero.stat2_number'))) data-count="{{ $text('hero.stat2_number') }}" @endif>{{ $text('hero.stat2_number') }}</span> {{ $text('hero.stat2_label') }}
                    </li>
                    <li class="hidden h-5 w-px bg-line sm:block" aria-hidden="true"></li>
                    <li class="flex items-center gap-2.5">
                        <x-ui.icon name="globe" class="size-5 text-brand-500" /> {{ $text('hero.stat3_label') }}
                    </li>
                </ul>
            </div>

            {{-- Project strip: uniform portfolio cards with lavender preview stage and clean footer --}}
            <div class="relative mt-14 pb-8 sm:mt-16 sm:pb-12" data-reveal="fade" data-reveal-delay="400" data-scroll-scrub>
                <div class="marquee pt-4 pb-10" style="--marquee-duration: 60s">
                    @foreach ([0, 1] as $copy)
                        <div class="marquee-track !gap-5 pr-5" @if ($copy) aria-hidden="true" @endif>
                            @foreach ([...$showcase, ...$showcase] as $project)
                                @php($tile = $project['image_small'] ?? $project['image'])
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener" @if ($copy) tabindex="-1" @endif
                                   class="showcase-tile group"
                                   style="--tile: {{ $project['color'] ?? '#eeebff' }}">
                                    <span class="relative flex aspect-[16/10] w-full items-center justify-center overflow-hidden bg-brand-50/75 p-4 sm:p-5"
                                          style="background: radial-gradient(120% 90% at 50% 0%, rgb(109 91 255 / 0.08), transparent 70%), var(--tile);">
                                        @if ($tile && is_file(public_path($tile)))
                                            <img src="{{ asset($tile) }}" alt="" loading="lazy" decoding="async"
                                                 class="max-h-full w-full rounded-xl object-contain drop-shadow-[0_12px_20px_rgb(13_13_20/0.12)] transition duration-700 ease-out group-hover:scale-[1.03]">
                                        @else
                                            <x-site.work-visual :project="$project" small class="w-full" />
                                        @endif
                                    </span>
                                    <span class="flex items-center gap-3 border-t border-brand-100 bg-white px-4 py-3.5 sm:px-5 sm:py-4">
                                        <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-xs font-bold text-white shadow-sm transition duration-300 group-hover:bg-brand-700">
                                            {{ mb_substr($project['name'], 0, 1) }}
                                        </span>
                                        <span class="min-w-0 flex-1 text-left leading-tight">
                                            <span class="block truncate text-sm font-semibold text-navy-900">{{ $project['name'] }}</span>
                                            <span class="mt-0.5 block truncate text-xs text-muted">{{ __($project['sector']) }}</span>
                                        </span>
                                        <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700 ring-1 ring-brand-200 transition duration-300 group-hover:bg-brand-600 group-hover:text-white group-hover:ring-brand-600">
                                            <x-ui.icon name="arrow-up-right" class="arrow-nudge size-4" />
                                        </span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Stack and integrations marquee --}}
    <section class="pt-16 sm:pt-20">
        <div class="container-site text-center">
            <p class="text-sm font-medium tracking-wide text-muted uppercase" data-reveal>{{ $text('stack.title') }}</p>
        </div>
        <div class="mt-8 space-y-3" data-reveal="fade">
            @foreach ([array_slice($stack, 0, (int) ceil(count($stack) / 2)), array_slice($stack, (int) ceil(count($stack) / 2))] as $row => $items)
                <div class="marquee" style="--marquee-duration: {{ $row ? 38 : 32 }}s">
                    @foreach ([0, 1] as $copy)
                        <ul @class(['marquee-track pr-4', 'is-reverse' => $row]) @if ($copy) aria-hidden="true" @endif>
                            @foreach ([...$items, ...$items] as $item)
                                <li class="flex h-16 shrink-0 items-center gap-3 rounded-2xl bg-white pr-7 pl-4 text-base font-semibold tracking-tight text-navy-900 shadow-[0_1px_2px_rgb(23_24_26/0.04)] ring-1 ring-line/60">
                                    <span class="inline-flex size-10 items-center justify-center rounded-xl bg-surface">
                                        @if ($item['icon'])
                                            <img src="{{ asset($item['icon']) }}" alt="" width="22" height="22" loading="lazy" class="size-[1.375rem] object-contain">
                                        @else
                                            <span class="text-sm font-bold text-brand-600">{{ mb_substr($item['name'], 0, 1) }}</span>
                                        @endif
                                    </span>
                                    {{ $item['name'] }}
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    {{-- 3. Selected work (stacked cards) --}}
    <section id="work" class="section scroll-mt-24">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl" data-reveal>
                    <p class="eyebrow">{{ $text('work.eyebrow') }}</p>
                    <h2 class="display-lg mt-5">{{ $rich('work.title') }}</h2>
                </div>
                <p class="max-w-md text-lg leading-relaxed text-muted" data-reveal data-reveal-delay="120">
                    {{ $text('work.text') }}
                </p>
            </div>

            {{-- Stacked project cards: on wide, tall screens each card sticks a little lower than the
                 one before. Smaller screens get a plain list (see .stack-card in app.css) so a card
                 never covers the buttons of the one before it. --}}
            <div class="mt-8 space-y-4 sm:mt-14 sm:space-y-5 lg:space-y-8">
                @foreach ($showcase as $i => $project)
                    <article class="stack-card overflow-hidden rounded-[1.5rem] p-4 shadow-[0_-12px_30px_-18px_rgb(23_24_26/0.25)] sm:rounded-[1.75rem] sm:p-7 lg:px-10 lg:py-8"
                             style="background-color: {{ $project['color'] ?? '#ffe5d5' }}; --card-top-lg: {{ 6.5 + $i * 2.5 }}rem;">
                        <div class="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-[5fr_7fr] lg:items-center lg:gap-10">
                            <div class="flex min-w-0 flex-col">
                                <p class="accent !text-navy-900 text-lg leading-snug font-semibold sm:text-2xl sm:leading-[2.25rem]">{{ __($project['strip']) }}</p>
                                <h3 class="mt-2 text-2xl leading-tight sm:mt-4 sm:text-4xl">{{ __($project['headline']) }}</h3>
                                <p class="mt-2.5 max-w-lg text-sm leading-relaxed text-navy-900/70 sm:mt-4 sm:text-base">{{ __($project['summary']) }}</p>

                                <dl class="mt-7 hidden grid-cols-2 gap-6 sm:grid">
                                    @foreach ($project['stats'] as $stat)
                                        <div>
                                            <dt class="text-sm text-navy-900/60">{{ __($stat[0]) }}</dt>
                                            <dd class="mt-1 text-lg leading-snug font-semibold text-navy-900 sm:text-xl">{{ __($stat[1]) }}</dd>
                                        </div>
                                    @endforeach
                                </dl>

                                @if ($project['type'] === 'product')
                                    <div class="mt-7 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white px-4 py-3.5 shadow-sm">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-600 text-base font-bold text-white">{{ mb_substr($project['name'], 0, 1) }}</span>
                                            <div class="min-w-0">
                                                <span class="block font-semibold text-navy-900">{{ $project['name'] }}</span>
                                                <span class="block truncate text-sm text-muted">{{ __($project['kind']) }} · {{ parse_url($project['url'], PHP_URL_HOST) }}</span>
                                            </div>
                                        </div>
                                        <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto sm:flex-wrap sm:items-center">
                                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener"
                                               class="group inline-flex items-center justify-center gap-1.5 rounded-full bg-brand-600 px-3.5 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-700 sm:py-2 sm:text-sm">
                                                <span>{{ __('Live Demo') }}</span>
                                                <x-ui.icon name="arrow-up-right" class="arrow-nudge size-4 text-white" />
                                            </a>
                                            <a href="{{ $project['admin_url'] }}" target="_blank" rel="noopener"
                                               class="group inline-flex items-center justify-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3.5 py-2.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 sm:py-2 sm:text-sm">
                                                <span>{{ __('Admin Panel') }}</span>
                                                <x-ui.icon name="arrow-up-right" class="arrow-nudge size-4 text-brand-600" />
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener"
                                       class="group mt-7 flex items-center gap-4 rounded-2xl bg-white px-4 py-3.5 shadow-sm transition hover:shadow-lift">
                                        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-600 text-base font-bold text-white">{{ mb_substr($project['name'], 0, 1) }}</span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block font-semibold text-navy-900">{{ $project['name'] }}</span>
                                            <span class="block truncate text-sm text-muted">{{ __($project['kind']) }} · {{ parse_url($project['url'], PHP_URL_HOST) }}</span>
                                        </span>
                                        <span class="text-sm font-medium text-navy-900 max-sm:hidden">{{ __('Visit live site') }}</span>
                                        <x-ui.icon name="arrow-up-right" class="arrow-nudge size-5 text-brand-600" />
                                    </a>
                                @endif
                            </div>

                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true" class="group block w-full overflow-hidden rounded-2xl max-lg:order-first">
                                @if ($project['image'] && is_file(public_path($project['image'])))
                                    <img src="{{ asset($project['image']) }}" alt="" width="1440" height="900" loading="lazy" decoding="async"
                                         class="h-auto max-h-[32rem] w-full object-contain transition duration-700 group-hover:scale-[1.02]">
                                @else
                                    <x-site.work-visual :project="$project" />
                                @endif
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-12 text-center" data-reveal>
                <x-ui.button :href="lroute('portfolio')" variant="navy" size="lg" icon="arrow-right">{{ __('See all projects') }}</x-ui.button>
            </div>
        </div>
    </section>

    {{-- 4. Services --}}
    <section class="section pt-0">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl" data-reveal>
                    <p class="eyebrow">{{ $text('services.eyebrow') }}</p>
                    <h2 class="display-lg mt-5">{{ $rich('services.title') }}</h2>
                </div>
                <x-ui.button :href="lroute('services')" variant="secondary" icon="arrow-right" class="shrink-0 self-start lg:self-auto" data-reveal>{{ __('All services') }}</x-ui.button>
            </div>
            <div class="mt-8 grid auto-rows-fr grid-cols-2 gap-3 sm:mt-14 sm:gap-4 lg:grid-cols-3">
                @foreach ($services as $i => $service)
                    <a href="{{ lroute('services') }}#{{ $service['slug'] }}" class="group relative flex h-full flex-col overflow-hidden rounded-2xl bg-white p-4 ring-1 ring-line/50 transition duration-500 hover:-translate-y-1 hover:shadow-lift hover:ring-brand-200 sm:min-h-[17rem] sm:rounded-card sm:p-8 sm:ring-transparent" data-reveal data-reveal-delay="{{ ($i % 3) * 90 }}">
                        <div class="flex items-start justify-between">
                            <span class="icon-tile size-10 transition-colors duration-500 group-hover:bg-brand-600 group-hover:text-white sm:size-12"><x-ui.icon :name="$service['icon']" class="size-5 sm:size-6" /></span>
                            <span class="text-xs font-medium text-muted transition-colors duration-500 group-hover:text-brand-600 sm:text-sm">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3 class="mt-4 text-sm leading-snug font-semibold sm:mt-10 sm:text-2xl">{{ $service['name'] }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-muted sm:mt-2.5 sm:line-clamp-none sm:text-[0.9375rem]">{{ $service['summary'] }}</p>
                        <span class="absolute right-6 bottom-6 hidden size-10 translate-y-3 items-center justify-center rounded-full bg-brand-600 text-white opacity-0 transition duration-500 group-hover:translate-y-0 group-hover:opacity-100 sm:inline-flex" aria-hidden="true">
                            <x-ui.icon name="arrow-up-right" class="size-5" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Process --}}
    <section class="px-2 sm:px-3">
        <div class="tint-panel relative overflow-hidden rounded-[2rem] py-20 sm:rounded-[2.5rem] lg:py-28">
            <div class="bg-dots-soft absolute inset-0" aria-hidden="true"></div>
            <div class="container-site relative">
                <div class="mx-auto max-w-3xl text-center" data-reveal>
                    <p class="eyebrow">{{ $text('process.eyebrow') }}</p>
                    <h2 class="display-lg mt-5">{{ $rich('process.title') }}</h2>
                    <p class="mx-auto mt-5 max-w-xl text-lg text-muted">{{ $text('process.text') }}</p>
                </div>

                <ol class="relative mt-10 grid grid-cols-2 gap-3 sm:mt-16 sm:gap-5 lg:grid-cols-4">
                    <span class="absolute top-[2.375rem] right-[12%] left-[12%] hidden h-px bg-gradient-to-r from-transparent via-brand-600/60 to-transparent lg:block" aria-hidden="true"></span>
                    @foreach ([
                        ['icon' => 'compass', 'title' => $text('process.step1_title'), 'text' => $text('process.step1_text'), 'gets' => HomeText::list('process.step1_gets')],
                        ['icon' => 'image', 'title' => $text('process.step2_title'), 'text' => $text('process.step2_text'), 'gets' => HomeText::list('process.step2_gets')],
                        ['icon' => 'code', 'title' => $text('process.step3_title'), 'text' => $text('process.step3_text'), 'gets' => HomeText::list('process.step3_gets')],
                        ['icon' => 'headset', 'title' => $text('process.step4_title'), 'text' => $text('process.step4_text'), 'gets' => HomeText::list('process.step4_gets')],
                    ] as $i => $step)
                        <li class="card relative rounded-2xl p-4 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-lift sm:rounded-card sm:p-7" data-reveal data-reveal-delay="{{ $i * 110 }}">
                            <div class="flex items-center justify-between">
                                <span class="relative inline-flex size-9 items-center justify-center rounded-full bg-brand-600 text-white shadow-glow sm:size-12"><x-ui.icon :name="$step['icon']" class="size-4 sm:size-5" /></span>
                                <span class="text-2xl font-semibold tracking-tight text-navy-900/10 sm:text-4xl">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h3 class="mt-4 text-sm leading-snug font-semibold sm:mt-7 sm:text-xl">{{ $step['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-muted sm:mt-2.5 sm:text-[0.9375rem]">{{ $step['text'] }}</p>
                            <div class="mt-6 hidden border-t border-line pt-5 sm:block">
                                <p class="text-xs font-medium tracking-wide text-muted uppercase">{{ __('You get') }}</p>
                                <ul class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($step['gets'] as $get)
                                        <li class="rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-700">{{ $get }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- 6. Ready-made products --}}
    @if (count($products))
        <section class="section">
            <div class="container-site">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl" data-reveal>
                        <p class="eyebrow">{{ $text('products.eyebrow') }}</p>
                        <h2 class="display-lg mt-5">{{ $rich('products.title') }}</h2>
                        <p class="mt-5 max-w-xl text-lg text-muted">{{ $text('products.text') }}</p>
                    </div>
                    <x-ui.button :href="lroute('products.index')" variant="secondary" icon="arrow-right" class="shrink-0 self-start lg:self-auto" data-reveal>{{ __('All products') }}</x-ui.button>
                </div>
                <div class="mt-8 grid auto-rows-fr gap-5 sm:mt-14 md:grid-cols-2 lg:grid-cols-3">
                    @foreach (array_values($products) as $i => $product)
                        <div class="h-full" data-reveal data-reveal-delay="{{ ($i % 3) * 90 }}"><x-site.product-card :product="$product" /></div>
                    @endforeach
                    @if (count($products) % 3 !== 0)
                        {{-- Fills the empty grid slot with a path for buyers who need a different kind of store. --}}
                        <div @class(['h-full', 'md:col-span-2 lg:col-span-1' => count($products) % 2 === 0, 'lg:col-span-2' => count($products) % 3 === 1]) data-reveal data-reveal-delay="180">
                            <article class="card flex h-full flex-col justify-between gap-8 overflow-hidden bg-gradient-to-br from-brand-600 to-brand-700 p-7 text-white sm:p-8">
                                <div>
                                    <span class="inline-flex size-12 items-center justify-center rounded-2xl bg-white/15"><x-ui.icon name="cart" class="size-6 text-white" /></span>
                                    <h3 class="mt-6 text-2xl text-white">{{ __('Need a different kind of store?') }}</h3>
                                    <p class="mt-3 text-[0.9375rem] leading-relaxed text-white/80">{{ __('Fashion, pharmacy, furniture or something else: we adapt a ready-made store to your products, or build one from scratch.') }}</p>
                                </div>
                                <div class="flex flex-wrap gap-2.5">
                                    <x-ui.button :href="lroute('contact')" variant="light" icon="arrow-up-right">{{ __('Tell us what you sell') }}</x-ui.button>
                                </div>
                            </article>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Why us (bento) --}}
    <section @class(['section', 'pt-0' => count($products)])>
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center" data-reveal>
                <p class="eyebrow">{{ $text('why.eyebrow') }}</p>
                <h2 class="display-lg mt-5">{{ $rich('why.title') }}</h2>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-3 sm:mt-14 sm:gap-4 lg:grid-cols-6">
                {{-- Built for Bangladesh --}}
                <div class="relative col-span-2 overflow-hidden rounded-card bg-gradient-to-br from-brand-50 via-white to-brand-100 p-6 ring-1 ring-brand-100 sm:p-8 lg:col-span-4 lg:row-span-2 lg:p-10" data-reveal>
                    <div class="pointer-events-none absolute -right-24 -bottom-24 hidden size-[26rem] sm:block" aria-hidden="true">
                        <span class="absolute inset-0 rounded-full border border-brand-200"></span>
                        <span class="absolute inset-12 rounded-full border border-brand-200"></span>
                        <span class="absolute inset-24 rounded-full border border-brand-200"></span>
                        <span class="absolute inset-0 animate-spin-slow rounded-full bg-[conic-gradient(from_0deg,transparent_0_300deg,rgb(255_95_15/0.25)_360deg)]"></span>
                        <span class="absolute inset-[7.5rem] rounded-full bg-brand-600 shadow-glow"></span>
                    </div>
                    <div class="relative max-w-md">
                        <span class="inline-flex size-11 items-center justify-center rounded-full bg-white text-brand-600 shadow-sm sm:size-12"><x-ui.icon name="map-pin" class="size-5 sm:size-6" /></span>
                        <h3 class="mt-4 text-2xl sm:mt-6 sm:text-4xl">{{ $text('why.big_title') }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-muted sm:mt-4 sm:text-lg">{{ $text('why.big_text') }}</p>
                        <ul class="mt-5 flex flex-wrap gap-1.5 sm:mt-8 sm:gap-2">
                            @foreach (HomeText::list('why.big_chips') as $chip)
                                <li class="rounded-full bg-white px-3 py-1 text-xs font-medium text-navy-900 shadow-sm ring-1 ring-brand-100 sm:px-3.5 sm:py-1.5 sm:text-sm">{{ $chip }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                @foreach ([
                    ['icon' => 'tag', 'title' => $text('why.card1_title'), 'text' => $text('why.card1_text'), 'span' => 'lg:col-span-2'],
                    ['icon' => 'file', 'title' => $text('why.card2_title'), 'text' => $text('why.card2_text'), 'span' => 'lg:col-span-2'],
                    ['icon' => 'eye', 'title' => $text('why.card3_title'), 'text' => $text('why.card3_text'), 'span' => 'lg:col-span-2'],
                    ['icon' => 'sliders', 'title' => $text('why.card4_title'), 'text' => $text('why.card4_text'), 'span' => 'lg:col-span-2'],
                    ['icon' => 'headset', 'title' => $text('why.card5_title'), 'text' => $text('why.card5_text'), 'span' => 'lg:col-span-2'],
                ] as $i => $item)
                    <div @class(['card card-hover group rounded-2xl p-4 sm:rounded-card sm:p-7', $item['span'], 'col-span-2 sm:col-span-1' => $loop->last]) data-reveal data-reveal-delay="{{ ($i % 2) * 90 }}">
                        <span class="icon-tile size-10 transition-colors duration-300 group-hover:bg-brand-600 group-hover:text-white sm:size-12"><x-ui.icon :name="$item['icon']" class="size-5 sm:size-6" /></span>
                        <h3 class="mt-3 text-sm font-semibold sm:mt-5 sm:text-lg">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-muted sm:mt-2 sm:text-[0.9375rem]">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Pricing preview --}}
    @if (count($packages))
        <section class="section pt-0">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center" data-reveal>
                    <p class="eyebrow">{{ $text('pricing.eyebrow') }}</p>
                    <h2 class="display-lg mt-5">{{ $rich('pricing.title') }}</h2>
                    <p class="mx-auto mt-5 max-w-xl text-lg text-muted">{{ $text('pricing.text') }}</p>
                </div>
                <div class="mt-8 sm:mt-14">
                    <x-site.packages-showcase :packages="$packages" :compact="true" />
                </div>
                <div class="mt-12 text-center" data-reveal>
                    <x-ui.button :href="lroute('pricing')" variant="navy" icon="arrow-right">{{ __('View All Pricing') }}</x-ui.button>
                </div>
            </div>
        </section>
    @endif

    {{-- 9. Free website campaign --}}
    <section class="section pt-0">
        <div class="container-site">
            <div class="relative overflow-hidden rounded-[2rem] bg-brand-50 p-8 ring-1 ring-brand-100 sm:p-12 lg:p-16" data-reveal="zoom">
                <div class="pointer-events-none absolute -top-24 -right-24 size-96 rounded-full border-[3rem] border-brand-100" aria-hidden="true"></div>
                <div class="glow-orange pointer-events-none absolute -bottom-40 left-1/3 size-96 opacity-20" aria-hidden="true"></div>
                <div class="relative grid gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                    <div>
                        <p class="inline-flex items-center gap-2 rounded-full bg-brand-600 px-3.5 py-1.5 text-[0.8125rem] font-medium tracking-wide text-white uppercase"><x-ui.icon name="gift" class="size-4" /> {{ __('Free Website Campaign') }}</p>
                        <h2 class="mt-5 text-[2rem] leading-tight sm:text-5xl">{{ __('Apply for a free business website') }}</h2>
                        <p class="mt-5 max-w-xl text-lg leading-relaxed text-muted">
                            {{ __('We are building a limited number of websites for selected small businesses at no development cost. Applications are reviewed, and selected businesses are contacted directly.') }}
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <x-ui.button :href="lroute('campaign')" size="lg" icon="arrow-right">{{ __('Apply Now') }}</x-ui.button>
                            <x-ui.button :href="lroute('campaign')" variant="secondary" size="lg">{{ __('See eligibility') }}</x-ui.button>
                        </div>
                    </div>
                    <ol class="space-y-3">
                        @foreach ([
                            ['title' => __('Submit the application'), 'text' => __('Tell us about your business and the website you need.')],
                            ['title' => __('We review it'), 'text' => __('Each application is reviewed against the eligibility criteria.')],
                            ['title' => __('Selected businesses are contacted'), 'text' => __('If selected, we confirm the scope with you before starting.')],
                        ] as $i => $step)
                            <li class="flex gap-4 rounded-[1.25rem] bg-white p-5 shadow-card">
                                <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ $i + 1 }}</span>
                                <div>
                                    <p class="font-semibold text-navy-900">{{ $step['title'] }}</p>
                                    <p class="mt-1 text-[0.9375rem] leading-relaxed text-muted">{{ $step['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. FAQ --}}
    @if (count($faqs))
        <section class="section pt-0">
            <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
                    <p class="eyebrow">{{ $text('faq.eyebrow') }}</p>
                    <h2 class="display-lg mt-5">{{ $rich('faq.title') }}</h2>
                    <p class="mt-5 text-lg text-muted">{{ $text('faq.text') }}</p>
                    <x-ui.button :href="lroute('faq')" variant="secondary" icon="arrow-right" class="mt-8">{{ __('All questions') }}</x-ui.button>
                </div>
                <div data-reveal data-reveal-delay="120"><x-site.faq-list :faqs="$faqs" /></div>
            </div>
        </section>
    @endif
</x-layouts.site>
