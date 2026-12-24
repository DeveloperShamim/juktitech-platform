@props([
    'title' => null,
    'text' => null,
])
<section {{ $attributes->merge(['class' => 'pb-16 sm:pb-20 lg:pb-24']) }}>
    <div class="container-site">
        <div class="relative overflow-hidden rounded-[2rem] bg-brand-50 px-6 py-12 ring-1 ring-brand-100 sm:px-12 sm:py-16" data-reveal="zoom">
            <div class="pointer-events-none absolute -top-24 -right-24 size-96 rounded-full border-[3rem] border-brand-100" aria-hidden="true"></div>
            <div class="relative flex flex-col items-start gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl">
                    <h2 class="text-[1.75rem] leading-tight sm:text-4xl">{{ $title ?? __('Ready to build something for your business?') }}</h2>
                    <p class="mt-3 text-base text-muted sm:text-lg">{{ $text ?? __('Tell us what you need. We will confirm the scope and price before any work begins.') }}</p>
                </div>
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                    <x-ui.button :href="lroute('contact')" size="lg" icon="arrow-up-right">{{ __('Let\'s Talk') }}</x-ui.button>
                    <x-ui.button :href="lroute('products.index')" variant="secondary" size="lg">{{ __('Explore Products') }}</x-ui.button>
                </div>
            </div>
        </div>
    </div>
</section>
