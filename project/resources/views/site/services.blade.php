<x-layouts.site :title="__('Services')" :seo-title="__('Custom Software and Website Development in Bangladesh')" :description="__('Custom software, websites and e-commerce systems for businesses in Bangladesh. From a single integration to a complete custom system, with a clear price and written scope first.')">
    <x-site.page-hero :eyebrow="__('Development & Solutions')" :title="__('Services')" :text="__('From a single integration to a complete custom system, we build what your business needs.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Services') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    {{-- Services List --}}
    <section class="section">
        <div class="container-site">
            <div class="grid auto-rows-fr gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <article id="{{ $service->slug }}" class="card group flex h-full flex-col justify-between p-8 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                        <div>
                            <span class="icon-tile transition group-hover:bg-brand-600 group-hover:text-white"><x-ui.icon :name="$service->icon ?: 'layers'" class="size-6" /></span>
                            <h2 class="mt-6 text-xl font-bold text-navy-900">{{ $service->title }}</h2>
                            <p class="mt-3 text-[0.9375rem] leading-relaxed text-muted">{{ $service->summary }}</p>
                            @if ($service->description)
                                <div class="mt-4 border-t border-line pt-4 text-sm leading-relaxed text-slate-600">
                                    {{ $service->description }}
                                </div>
                            @endif
                        </div>
                        <div class="mt-8 border-t border-line pt-6">
                            <x-ui.button :href="lroute('contact')" variant="secondary" size="sm" icon="arrow-right">
                                {{ __('Contact Us') }}
                            </x-ui.button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process Section --}}
    <section class="px-2 sm:px-3">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-600 to-brand-700 py-16 text-white shadow-glow sm:rounded-[2.5rem] sm:py-24">
            <div class="bg-grid absolute inset-0 opacity-20" aria-hidden="true"></div>
            <div class="container-site relative">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="eyebrow !text-brand-200">{{ __('How it works') }}</p>
                    <h2 class="display-lg mt-4 !text-white">{{ __('A clear process from first message to handover') }}</h2>
                </div>
                <ol class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['title' => __('Discuss requirements'), 'text' => __('We learn about your business and what you want to achieve.')],
                        ['title' => __('Confirm pricing and scope'), 'text' => __('You receive a clear price and a written scope before anything starts.')],
                        ['title' => __('Development or installation'), 'text' => __('We install, configure or build according to the agreed scope.')],
                        ['title' => __('Testing and handover'), 'text' => __('Everything is tested, then handed over to you.')],
                    ] as $i => $step)
                        <li class="flex flex-col rounded-[1.5rem] bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur">
                            <span class="inline-flex size-10 items-center justify-center rounded-full bg-white text-sm font-bold text-brand-700">{{ sprintf('%02d', $i + 1) }}</span>
                            <h3 class="mt-5 text-base font-semibold text-white">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-white/85">{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- FAQs --}}
    @if (! empty($faqs))
        <section class="section">
            <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                <div>
                    <x-site.section-heading align="left" :eyebrow="__('FAQ')" :title="__('Questions, answered')" :text="__('The details customers ask about most before getting started.')" />
                </div>
                <x-site.faq-list :faqs="$faqs" />
            </div>
        </section>
    @endif

    <x-site.cta-band />
</x-layouts.site>
