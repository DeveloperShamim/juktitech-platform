@props(['eyebrow' => null, 'title', 'text' => null])
<section class="-mt-[4.75rem] px-2 sm:px-3">
    <div class="hero-light relative overflow-hidden rounded-b-[2rem] pt-[4.75rem] pb-12 sm:rounded-b-[2.5rem] sm:pb-16">
        <div class="bg-lines-soft absolute inset-0" aria-hidden="true"></div>
        <div class="glow-orange pointer-events-none absolute -top-64 -right-40 size-[40rem] opacity-20" aria-hidden="true"></div>

        <div class="container-site relative pt-10 sm:pt-14">
            <nav aria-label="{{ __('Breadcrumb') }}" class="mb-6 text-sm text-muted" data-reveal>
                <ol class="inline-flex flex-wrap items-center gap-1.5 rounded-full bg-white/85 px-3.5 py-1.5 ring-1 ring-line/80 backdrop-blur">
                    <li><a href="{{ lroute('home') }}" class="hover:text-brand-600">{{ __('Home') }}</a></li>
                    {{ $breadcrumb ?? '' }}
                </ol>
            </nav>

            <div class="max-w-4xl">
                @if ($eyebrow)
                    <p class="eyebrow" data-reveal>{{ $eyebrow }}</p>
                @endif
                <h1 class="display-lg mt-4" data-reveal data-reveal-delay="80">{{ $title }}</h1>
                @if ($text)
                    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-muted sm:text-xl" data-reveal data-reveal-delay="160">{{ $text }}</p>
                @endif
            </div>

            {{ $slot }}
        </div>
    </div>
</section>
