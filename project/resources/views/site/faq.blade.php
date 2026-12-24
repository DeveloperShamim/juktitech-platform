<x-layouts.site :title="__('FAQ')" :description="__('Find answers to common questions about our products, pricing, custom development, and support.')">
    <x-site.page-hero :eyebrow="__('Questions, answered')" :title="__('FAQ')" :text="__('Find answers to common questions about our products, pricing, custom development, and support.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('FAQ') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    <section class="section">
        <div class="container-site max-w-4xl space-y-12">
            @if ($groupedFaqs->count() > 1)
                <nav aria-label="{{ __('FAQ categories') }}" class="flex flex-wrap gap-2">
                    @foreach ($groupedFaqs as $group => $faqs)
                        <a href="#faq-{{ \Illuminate\Support\Str::slug($group) }}"
                           class="rounded-full bg-white px-4 py-2 text-sm font-medium text-navy-900 shadow-sm ring-1 ring-line/70 transition hover:bg-navy-900 hover:text-white">
                            {{ __(ucfirst($group)) }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @foreach ($groupedFaqs as $group => $faqs)
                <div id="faq-{{ \Illuminate\Support\Str::slug($group) }}" class="scroll-mt-28">
                    <h2 class="border-b border-line pb-3 text-lg font-bold tracking-wider text-navy-900 uppercase">
                        {{ __(ucfirst($group)) }}
                    </h2>
                    <div class="mt-6 space-y-4">
                        @foreach ($faqs as $faq)
                            <div class="card p-6 transition hover:shadow-card" x-data="{ open: false }">
                                <button type="button" @click="open = !open" class="flex w-full items-center justify-between text-left text-base font-semibold text-navy-900">
                                    <span>{{ $faq->question }}</span>
                                    <x-ui.icon name="chevron-down" class="size-5 shrink-0 text-slate-400 transition-transform duration-200" ::class="open && 'rotate-180'" />
                                </button>
                                <div x-show="open" x-cloak x-collapse class="mt-3 border-t border-line/60 pt-3 text-[0.9375rem] leading-relaxed text-muted">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="card p-8 text-center bg-white/70">
                <h3 class="text-lg font-bold text-navy-900">{{ __('Have a question or looking to build software? Reach out to our team.') }}</h3>
                <div class="mt-4">
                    <x-ui.button :href="lroute('contact')" icon="arrow-right">{{ __('Contact Us') }}</x-ui.button>
                </div>
            </div>
        </div>
    </section>

    <x-site.cta-band />
</x-layouts.site>
