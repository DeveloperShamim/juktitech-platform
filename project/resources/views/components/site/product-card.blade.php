@props(['product'])
<article class="card card-hover group flex h-full flex-col overflow-hidden p-2">
    <a href="{{ lroute('products.show', $product['slug']) }}" class="block overflow-hidden rounded-[1.375rem] bg-surface p-5 pb-0" tabindex="-1" aria-hidden="true">
        @if (! empty($product['image']))
            <x-site.screenshot :src="$product['image_small']" :alt="__(':name screenshot', ['name' => $product['name']])" width="800" height="500" class="rounded-b-none border-b-0 shadow-card transition duration-300 group-hover:-translate-y-1" />
        @else
            <x-site.mock-screen :variant="$product['mock']" class="rounded-b-none border-b-0 shadow-card transition duration-300 group-hover:-translate-y-1" />
        @endif
    </a>
    <div class="flex min-w-0 flex-1 flex-col p-5 pt-6">
        <div class="flex items-center gap-2">
            <x-ui.badge tone="brand">{{ $product['category_name'] }}</x-ui.badge>
            @if ($product['sample'])<x-site.sample-flag />@endif
        </div>
        <h3 class="mt-3 text-xl">
            <a href="{{ lroute('products.show', $product['slug']) }}" class="hover:text-brand-600">{{ $product['name'] }}</a>
        </h3>
        <p class="mt-2 flex-1 text-[0.9375rem] leading-relaxed text-muted">{{ $product['short'] }}</p>

        <div class="mt-5 border-t border-line pt-5">
            @if ($product['starting_price'])
                <p class="flex items-baseline gap-2">
                    <span class="text-sm text-muted">{{ __('Starting from') }}</span>
                    <span class="text-xl font-medium tracking-tight text-navy-900">৳{{ number_format($product['starting_price']) }}</span>
                </p>
            @else
                <p class="flex items-baseline gap-2">
                    <span class="text-sm text-muted">{{ __('Pricing') }}</span>
                    <span class="text-base font-semibold text-navy-900">{{ __('On request') }}</span>
                </p>
            @endif
            <div class="mt-4 flex flex-wrap gap-2.5">
                <x-ui.button :href="lroute('products.show', $product['slug'])" class="min-w-[8rem] flex-1">{{ __('View Details') }}</x-ui.button>
                @if ($product['demo_url'])
                    <x-ui.button :href="$product['demo_url']" variant="secondary" icon="external" class="min-w-[8rem] flex-1" external>{{ __('Live Demo') }}</x-ui.button>
                @endif
            </div>
        </div>
    </div>
</article>
