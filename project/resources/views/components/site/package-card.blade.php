@props(['package', 'compact' => false, 'product' => null])
@php
    $hot = $package['highlighted'];
    $hasMore = $compact && count($package['included']) > 5;
@endphp
<article
    x-data="{ expanded: false }"
    @class([
        'relative flex h-full min-w-0 flex-col overflow-hidden rounded-[1.5rem] p-5 transition duration-300 sm:rounded-[1.75rem] sm:p-6 lg:p-8',
        'bg-gradient-to-br from-brand-600 to-brand-700 text-white shadow-glow ring-1 ring-brand-500/40' => $hot,
        'bg-white text-ink shadow-card ring-1 ring-line/80 hover:-translate-y-1 hover:shadow-lift' => ! $hot,
    ])
>
    @if ($hot)
        <div class="bg-grid pointer-events-none absolute inset-0 opacity-20" aria-hidden="true"></div>
    @endif

    <div class="relative flex flex-1 flex-col">
        {{-- Header: Tier name + Most popular pill --}}
        <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3">
            <h3 @class(['text-lg font-semibold tracking-tight sm:text-xl', '!text-white' => $hot, 'text-navy-900' => ! $hot])>
                {{ __($package['name']) }}
            </h3>
            @if ($hot)
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-semibold text-brand-600 shadow-sm">
                    <span class="size-1.5 rounded-full bg-brand-600"></span>
                    {{ __('Most popular') }}
                </span>
            @endif
        </div>

        <p @class(['mt-2 text-sm leading-relaxed md:min-h-[4rem]', 'text-white/85' => $hot, 'text-muted' => ! $hot])>
            {{ $package['summary'] }}
        </p>

        {{-- Price Box --}}
        <div @class([
            'mt-4 rounded-2xl px-4 py-3.5 sm:mt-5',
            'bg-white/15 ring-1 ring-white/25' => $hot,
            'bg-brand-50 ring-1 ring-brand-200/70' => ! $hot,
        ])>
            <div class="flex items-baseline gap-2">
                <span @class(['text-3xl leading-none font-semibold tracking-tight lg:text-[2.35rem]', 'text-white' => $hot, 'text-navy-900' => ! $hot])>
                    ৳{{ number_format($package['price']) }}
                </span>
                <span @class(['text-xs font-medium sm:text-sm', 'text-white/80' => $hot, 'text-muted' => ! $hot])>
                    {{ __('one-time') }}
                </span>
            </div>
        </div>

        <a href="{{ lroute('checkout', array_filter(['slug' => $package['slug'], 'product' => $product])) }}"
           @class([
               'mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full px-4 py-3 text-sm font-semibold transition sm:mt-5',
               'bg-white text-brand-700 hover:bg-brand-50 shadow-sm' => $hot,
               'bg-brand-100 text-brand-700 hover:bg-brand-600 hover:text-white' => ! $hot,
           ])>
            <span>{{ app()->getLocale() === 'bn' ? 'এখনই অর্ডার করুন' : __('Buy Now — :name', ['name' => __($package['name'])]) }}</span>
            <x-ui.icon name="arrow-up-right" class="size-4" />
        </a>

        {{-- Included Features --}}
        <div @class(['mt-5 flex-1 border-t pt-4 sm:mt-6 sm:pt-5', 'border-white/20' => $hot, 'border-line' => ! $hot])>
            @isset($package['inherits'])
                <p @class(['mb-3 text-xs font-semibold tracking-wide uppercase', 'text-white/90' => $hot, 'text-brand-600' => ! $hot])>
                    {{ __(':package, plus:', ['package' => __($package['inherits'])]) }}
                </p>
            @else
                <p @class(['mb-3 text-xs font-semibold tracking-wide uppercase', 'text-white/80' => $hot, 'text-muted' => ! $hot])>
                    {{ __('What\'s included:') }}
                </p>
            @endisset

            <ul class="space-y-2.5 text-sm sm:text-[0.9375rem]">
                @foreach ($package['included'] as $i => $item)
                    @if (! $hasMore || $i < 5)
                        <li class="flex items-start gap-2.5">
                            <span @class([
                                'mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full',
                                'bg-white/20 text-white' => $hot,
                                'bg-brand-50 text-brand-600 ring-1 ring-brand-200/70' => ! $hot,
                            ])>
                                <x-ui.icon name="check" class="size-3" />
                            </span>
                            <span @class(['min-w-0 break-words leading-snug', 'text-white/95' => $hot, 'text-ink' => ! $hot])>{{ $item }}</span>
                        </li>
                    @else
                        <li x-show="expanded" x-cloak x-collapse class="flex items-start gap-2.5">
                            <span @class([
                                'mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full',
                                'bg-white/20 text-white' => $hot,
                                'bg-brand-50 text-brand-600 ring-1 ring-brand-200/70' => ! $hot,
                            ])>
                                <x-ui.icon name="check" class="size-3" />
                            </span>
                            <span @class(['min-w-0 break-words leading-snug', 'text-white/95' => $hot, 'text-ink' => ! $hot])>{{ $item }}</span>
                        </li>
                    @endif
                @endforeach
            </ul>

            @if ($hasMore)
                <button type="button" @click="expanded = !expanded"
                        @class(['mt-3.5 inline-flex items-center gap-1.5 text-xs font-semibold transition', 'text-white hover:text-brand-100' => $hot, 'text-brand-600 hover:text-brand-700' => ! $hot])>
                    <span x-show="!expanded">{{ __('+ :count more', ['count' => count($package['included']) - 5]) }}</span>
                    <span x-show="expanded" x-cloak>{{ __('Show less') }}</span>
                    <x-ui.icon name="chevron-down" class="size-3.5 transition-transform" ::class="expanded && 'rotate-180'" />
                </button>
            @endif

            @unless ($compact)
                <p @class(['mt-6 mb-3 text-xs font-semibold tracking-wide uppercase', 'text-white/50' => $hot, 'text-muted' => ! $hot])>
                    {{ __('Not included:') }}
                </p>
                <ul class="space-y-2 text-sm sm:text-[0.9375rem]">
                    @foreach ($package['excluded'] as $item)
                        <li class="flex items-start gap-2.5">
                            <span @class([
                                'mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full',
                                'bg-white/10 text-white/40' => $hot,
                                'bg-surface text-slate-400' => ! $hot,
                            ])>
                                <x-ui.icon name="x" class="size-3" />
                            </span>
                            <span @class(['min-w-0 break-words leading-snug', 'text-white/55' => $hot, 'text-muted' => ! $hot])>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @endunless
        </div>
    </div>
</article>
