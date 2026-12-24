@props(['product'])
{{-- A ready-made store on the homepage: screenshot, what it is, price, Buy now and the live demo. --}}
<article class="group flex h-full flex-col overflow-hidden rounded-card bg-white p-2.5 ring-1 ring-line/70 transition duration-300 hover:-translate-y-1 hover:shadow-lift">
    <a href="{{ lroute('products.show', $product['slug']) }}" class="block overflow-hidden rounded-[1.375rem] bg-brand-50 p-4 pb-0 sm:p-5 sm:pb-0" tabindex="-1" aria-hidden="true">
        @if (! empty($product['image']))
            <img src="{{ asset($product['image_small']) }}" alt="" width="800" height="500" loading="lazy" decoding="async"
                 class="block h-auto w-full rounded-t-xl shadow-card transition duration-500 group-hover:scale-[1.02]">
        @else
            <x-site.mock-screen :variant="$product['mock']" class="rounded-b-none border-b-0 shadow-card" />
        @endif
    </a>
    <div class="flex min-w-0 flex-1 flex-col p-4 pt-5 sm:p-5">
        @if (! empty($product['category_name']))
            <p class="text-sm font-semibold text-brand-600">{{ $product['category_name'] }}</p>
        @endif
        <h3 class="mt-1.5 text-2xl tracking-tight">
            <a href="{{ lroute('products.show', $product['slug']) }}" class="hover:text-brand-600">{{ $product['name'] }}</a>
        </h3>
        <p class="mt-2 flex-1 text-[0.9375rem] leading-relaxed text-muted">{{ $product['short'] }}</p>

        <p class="mt-5 flex items-baseline gap-2 text-sm text-muted">
            @if ($product['starting_price'])
                {{ __('Starting from') }} <span class="text-2xl font-semibold tracking-tight text-navy-900">৳{{ number_format($product['starting_price']) }}</span>
            @else
                {{ __('Pricing') }} <span class="text-base font-semibold text-navy-900">{{ __('On request') }}</span>
            @endif
        </p>
        <div class="mt-4 grid grid-cols-2 gap-2.5">
            <x-ui.button :href="lroute('products.show', $product['slug']).($product['starting_price'] ? '#buy' : '')" class="w-full">
                {{ $product['starting_price'] ? (app()->getLocale() === 'bn' ? 'এখনই অর্ডার করুন' : __('Buy Now')) : __('View Details') }}
            </x-ui.button>
            @if ($product['demo_url'])
                <x-ui.button :href="$product['demo_url']" variant="secondary" class="w-full" external>{{ __('Try the demo') }}</x-ui.button>
            @else
                <x-ui.button :href="lroute('products.show', $product['slug'])" variant="secondary" class="w-full">{{ __('View Details') }}</x-ui.button>
            @endif
        </div>
    </div>
</article>
