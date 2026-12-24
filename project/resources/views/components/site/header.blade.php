@php
    $links = [
        ['label' => __('Home'), 'route' => 'home', 'match' => 'home'],
        ['label' => __('Services'), 'route' => 'services', 'match' => 'services'],
        ['label' => __('Our Work'), 'route' => 'portfolio', 'match' => 'portfolio'],
        ['label' => __('Products'), 'route' => 'products.index', 'match' => 'products.*'],
        ['label' => __('Pricing'), 'route' => 'pricing', 'match' => 'pricing'],
        ['label' => __('Free Website'), 'route' => 'campaign', 'match' => 'campaign'],
        ['label' => __('About'), 'route' => 'about', 'match' => 'about'],
    ];
@endphp
<header
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 8"
    @scroll.window.passive="scrolled = window.scrollY > 8"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-50 pt-3"
>
    <div class="container-site">
        <div class="flex h-[4.25rem] items-center justify-between gap-4 rounded-full bg-white/85 pr-2 pl-5 text-navy-900 ring-1 ring-line/70 backdrop-blur-md transition-shadow duration-300 sm:h-[4.5rem] sm:pl-6"
             :class="scrolled ? 'shadow-[0_16px_40px_-20px_rgb(23_24_26/0.35)] bg-white/95' : ''">
            <a href="{{ lroute('home') }}" aria-label="{{ config('site.name') }}" class="shrink-0 rounded-lg">
                <x-ui.logo class="!h-9 sm:!h-11" />
            </a>

            <nav aria-label="{{ __('Main') }}" class="hidden xl:block">
                <ul class="flex items-center gap-0.5">
                    @foreach ($links as $link)
                        @php $active = lroute_is($link['match']); @endphp
                        <li>
                            <a href="{{ lroute($link['route']) }}"
                               @if ($active) aria-current="page" @endif
                               class="relative rounded-full px-3.5 py-2 text-[0.9375rem] transition-colors {{ $active ? 'bg-surface font-medium text-navy-900' : 'text-navy-900/65 hover:text-navy-900' }}">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-2">
                {{-- Language switcher --}}
                <div class="flex items-center rounded-full bg-surface p-1 text-sm font-medium" role="group" aria-label="{{ __('Language') }}">
                    @foreach (config('site.locales') as $code => $meta)
                        @if (app()->getLocale() === $code)
                            <span aria-current="true" lang="{{ $meta['html'] }}" class="rounded-full bg-white px-2.5 py-1.5 leading-none text-navy-900 shadow-sm">{{ $meta['short'] }}</span>
                        @else
                            <a href="{{ locale_url($code) }}" hreflang="{{ $meta['html'] }}" lang="{{ $meta['html'] }}" title="{{ $meta['name'] }}" class="rounded-full px-2.5 py-1.5 leading-none text-navy-900/50 transition-colors hover:text-navy-900">{{ $meta['short'] }}</a>
                        @endif
                    @endforeach
                </div>
                <a href="{{ lroute('contact') }}" class="group hidden h-12 items-center gap-3 rounded-full bg-brand-600 pr-1.5 pl-5 text-[0.9375rem] font-medium text-white transition hover:bg-brand-700 hover:shadow-glow sm:inline-flex">
                    {{ __('Let\'s Talk') }}
                    <span class="inline-flex size-9 items-center justify-center rounded-full bg-white text-brand-600">
                        <x-ui.icon name="arrow-up-right" class="arrow-nudge size-4" />
                    </span>
                </a>
                <button type="button"
                        class="inline-flex size-11 items-center justify-center rounded-full bg-surface text-navy-900 hover:bg-navy-50 xl:hidden"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-menu"
                        aria-label="{{ __('Toggle menu') }}">
                    <x-ui.icon name="menu" class="size-6" x-show="!open" />
                    <x-ui.icon name="x" class="size-6" x-show="open" x-cloak />
                </button>
            </div>
        </div>

        {{-- Mobile / tablet menu --}}
        <div id="mobile-menu" x-show="open" x-cloak x-collapse class="xl:hidden">
            <nav aria-label="{{ __('Menu') }}" class="mt-2.5 rounded-[1.75rem] bg-white/95 p-4 shadow-lift ring-1 ring-line/80 backdrop-blur-md">
                <ul class="grid grid-cols-2 gap-1.5">
                    @foreach ([...$links, ['label' => __('Contact'), 'route' => 'contact', 'match' => 'contact']] as $link)
                        @php $active = lroute_is($link['match']); @endphp
                        <li>
                            <a href="{{ lroute($link['route']) }}"
                               @if ($active) aria-current="page" @endif
                               class="flex items-center justify-between rounded-2xl px-3.5 py-2.5 text-sm font-medium transition {{ $active ? 'bg-brand-50 text-brand-700 font-semibold ring-1 ring-brand-200' : 'bg-surface/70 text-navy-900 hover:bg-surface' }}">
                                <span class="truncate">{{ $link['label'] }}</span>
                                <x-ui.icon name="chevron-right" class="size-3.5 shrink-0 opacity-50" />
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-3.5 grid grid-cols-1 gap-2 sm:hidden">
                    <x-ui.button :href="lroute('contact')" size="lg" icon="arrow-up-right" class="w-full justify-center">{{ __('Let\'s Talk') }}</x-ui.button>
                </div>
            </nav>
        </div>
    </div>
</header>
