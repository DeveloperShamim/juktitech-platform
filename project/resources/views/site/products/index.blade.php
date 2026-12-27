<x-layouts.site :title="__('Products')" :seo-title="__('Ready-made E-commerce Website and Software in Bangladesh')" :description="__('Ready-made e-commerce websites and business software with live demos, clear one-time pricing and source code included. Launch your online store in Bangladesh in days.')">
    <x-site.page-hero :eyebrow="__('Products')" :title="__('Ready-made software for your business')" :text="__('Browse our products, try the live demos, and choose the package that fits. Every product can be customized to an agreed scope.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Products') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    <section class="section !pt-8">
        <div class="container-site">
            {{-- Search + category filter (plain GET form, works without JavaScript) --}}
            <form method="GET" action="{{ lroute('products.index') }}" role="search" class="flex flex-col gap-4 rounded-[1.5rem] bg-white p-3.5 shadow-card ring-1 ring-line/70 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <ul class="flex flex-wrap gap-2" aria-label="{{ __('Product categories') }}">
                        <li>
                            <a href="{{ lroute('products.index', array_filter(['q' => $search])) }}"
                               @if (! $activeCategory) aria-current="true" @endif
                               class="inline-flex h-10 items-center rounded-full px-4 text-sm font-medium transition {{ ! $activeCategory ? 'bg-navy-900 text-white' : 'bg-white text-slate-600 hover:text-navy-900' }}">{{ __('All') }}</a>
                        </li>
                        @foreach ($categories as $category)
                            @php $on = $activeCategory === $category['slug']; @endphp
                            <li>
                                <a href="{{ lroute('products.index', array_filter(['category' => $category['slug'], 'q' => $search])) }}"
                                   @if ($on) aria-current="true" @endif
                                   class="inline-flex h-10 items-center rounded-full px-4 text-sm font-medium transition {{ $on ? 'bg-navy-900 text-white' : 'bg-white text-slate-600 hover:text-navy-900' }}">{{ $category['name'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="flex gap-2 lg:w-96">
                    @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
                    <div class="relative flex-1">
                        <label for="product-search" class="sr-only">{{ __('Search products') }}</label>
                        <x-ui.icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-[1.125rem] -translate-y-1/2 text-slate-400" />
                        <input id="product-search" type="search" name="q" value="{{ $search }}" maxlength="80" placeholder="{{ __('Search products') }}" class="form-input h-11 !border-transparent !pl-11">
                    </div>
                    <x-ui.button type="submit" variant="navy">{{ __('Search') }}</x-ui.button>
                </div>
            </form>

            <p class="mt-8 text-sm text-muted" aria-live="polite">
                {{ trans_choice(':count product|:count products', count($products), ['count' => count($products)]) }}
                @if ($search) {{ __('matching ":term"', ['term' => $search]) }} @endif
            </p>

            @if (count($products))
                <div class="mt-5 grid auto-rows-fr gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <x-site.product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="mt-5 rounded-card border border-dashed border-slate-300 px-6 py-16 text-center">
                    <span class="mx-auto inline-flex size-12 items-center justify-center rounded-full bg-white text-slate-400 ring-1 ring-line"><x-ui.icon name="search" /></span>
                    <h2 class="mt-4 text-lg">{{ __('No products found') }}</h2>
                    <p class="mt-1.5 text-muted">{{ __('Try a different search or category.') }}</p>
                    <x-ui.button :href="lroute('products.index')" variant="secondary" class="mt-6">{{ __('Clear filters') }}</x-ui.button>
                </div>
            @endif

            {{-- Custom development prompt --}}
            <div class="mt-14 flex flex-col items-start gap-5 rounded-[1.75rem] bg-gradient-to-br from-brand-600 to-brand-700 p-7 text-white shadow-glow sm:flex-row sm:items-center sm:justify-between sm:p-9">
                <div class="flex gap-4">
                    <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white"><x-ui.icon name="code" /></span>
                    <div>
                        <h2 class="text-lg font-semibold text-white">{{ __('Need something that is not listed?') }}</h2>
                        <p class="mt-1 text-[0.9375rem] text-white/85">{{ __('We also build custom software and websites to your requirements.') }}</p>
                    </div>
                </div>
                <x-ui.button :href="lroute('services')" variant="light" icon="arrow-right" class="shrink-0">{{ __('View services') }}</x-ui.button>
            </div>
        </div>
    </section>

    <x-site.cta-band />
</x-layouts.site>
