@php $title = __($title); @endphp
<x-layouts.site noindex :title="$title">
    <section class="section">
        <div class="container-site max-w-2xl text-center">
            <p class="eyebrow">{{ $title }}</p>
            <h1 class="mt-3 text-3xl sm:text-4xl">{{ __('This page is being built') }}</h1>
            <p class="mt-4 text-lg text-muted">{{ __('The :page page is part of the next development phase. The homepage, products and pricing pages are ready to review.', ['page' => $title]) }}</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <x-ui.button :href="lroute('home')" icon="arrow-right">{{ __('Back to home') }}</x-ui.button>
                <x-ui.button :href="lroute('products.index')" variant="secondary">{{ __('View products') }}</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.site>
