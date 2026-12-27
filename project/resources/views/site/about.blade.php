<x-layouts.site :title="__('About')" :seo-title="__('About JuktiTech (Jukti Tech)')" :description="__('JuktiTech (Jukti Tech) is a software company in Dhaka, Bangladesh. We focus on software that solves real business problems, with pricing and scope you can understand before you commit.')">
    <x-site.page-hero :eyebrow="__('About us')" :title="__('About')" :text="__('Practical technology, honestly priced')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('About') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    {{-- Mission & Core Story --}}
    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-2 lg:items-center">
            <div>
                <x-site.section-heading align="left" :eyebrow="__('Why :name', ['name' => config('site.name')])" :title="__('Practical technology, honestly priced')" :text="__('We focus on software that solves real business problems, with pricing and scope you can understand before you commit.')" />
                <div class="mt-6 space-y-4 text-[0.9375rem] leading-relaxed text-muted">
                    <p>{{ __('Ready-made products you can launch quickly, with source code you own.') }}</p>
                    <p>{{ __('Custom software and websites built to a scope we agree on together.') }}</p>
                    <p>{{ __('Clear handover and technical support terms defined in every package.') }}</p>
                </div>
                <div class="mt-8 flex flex-wrap gap-4">
                    <x-ui.button :href="lroute('products.index')" icon="arrow-right">{{ __('Explore Products') }}</x-ui.button>
                    <x-ui.button :href="lroute('contact')" variant="secondary">{{ __('Contact Us') }}</x-ui.button>
                </div>
            </div>
            <div class="rounded-[2.5rem] bg-navy-900 p-8 text-white sm:p-12 relative overflow-hidden">
                <div class="bg-grid absolute inset-0 opacity-15" aria-hidden="true"></div>
                <div class="relative z-10">
                    <span class="inline-flex size-12 items-center justify-center rounded-2xl bg-brand-500 text-white">
                        <x-ui.icon name="shield" class="size-6" />
                    </span>
                    <h2 class="mt-6 text-2xl font-bold tracking-tight text-white">{{ __('Source code included') }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        {{ __('Proven products you can install on your own hosting and customize as your business grows.') }}
                    </p>
                    <ul class="mt-6 space-y-3 text-sm text-slate-200">
                        <li class="flex items-center gap-2.5">
                            <x-ui.icon name="check" class="size-4 text-brand-400" /> {{ __('Scope confirmed before work starts') }}
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-ui.icon name="check" class="size-4 text-brand-400" /> {{ __('Transparent, one-time pricing') }}
                        </li>
                        <li class="flex items-center gap-2.5">
                            <x-ui.icon name="check" class="size-4 text-brand-400" /> {{ __('Dedicated technical support') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Value Pillars --}}
    <section class="section bg-white/50">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Why :name', ['name' => config('site.name')])" :title="__('Practical solutions')" />
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['icon' => 'target', 'title' => __('Practical solutions'), 'text' => __('We recommend what fits your business today, not the most complicated option.')],
                    ['icon' => 'tag', 'title' => __('Transparent pricing'), 'text' => __('Fixed package prices, with what is included and excluded written out clearly.')],
                    ['icon' => 'sliders', 'title' => __('Customizable software'), 'text' => __('Start with a ready-made product and extend it with agreed custom features.')],
                    ['icon' => 'headset', 'title' => __('Dedicated technical support'), 'text' => __('Support terms are defined per package, so you know exactly what to expect.')],
                    ['icon' => 'briefcase', 'title' => __('Business-focused development'), 'text' => __('Every feature is planned around your workflow, your customers and your growth.')],
                    ['icon' => 'package', 'title' => __('Software solutions'), 'text' => __('Ready-made products you can launch quickly, with source code you own.')],
                ] as $item)
                    <div class="card group p-6 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                        <span class="icon-tile transition group-hover:bg-brand-600 group-hover:text-white"><x-ui.icon :name="$item['icon']" /></span>
                        <h3 class="mt-4 text-base font-semibold text-navy-900">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-muted">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Technology Stack --}}
    <section class="section">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Technology Stack')" :title="__('Built on modern, proven technology')" :text="__('We use battle-tested, high-performance tools that give your business speed, security, and long-term independence.')" />
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card p-6">
                    <span class="icon-tile bg-red-50 text-red-600"><x-ui.icon name="code" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">Laravel (PHP)</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('Enterprise-grade backend framework with clean architecture, robust security, and high performance.') }}
                    </p>
                </div>
                <div class="card p-6">
                    <span class="icon-tile bg-blue-50 text-blue-600"><x-ui.icon name="server" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">MySQL</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('High-reliability relational data storage with optimized indexing for fast queries and transaction integrity.') }}
                    </p>
                </div>
                <div class="card p-6">
                    <span class="icon-tile bg-cyan-50 text-cyan-600"><x-ui.icon name="layout" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">Tailwind CSS & Alpine</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('Lightweight, modern front-end foundation ensuring blazing-fast page loads on desktop and mobile.') }}
                    </p>
                </div>
                <div class="card p-6">
                    <span class="icon-tile bg-emerald-50 text-emerald-600"><x-ui.icon name="plug" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">REST APIs</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('Standardized API architecture designed for clean integrations with couriers, payment gateways, and third-party tools.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Delivery Process --}}
    <section class="section bg-white/50">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('How we work')" :title="__('A transparent process from start to finish')" />
            <ol class="relative mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['num' => '01', 'title' => __('Discovery & Scope Confirmation'), 'text' => __('We clarify your requirements and confirm a detailed written scope before work begins.')],
                    ['num' => '02', 'title' => __('Clean Development & Configuration'), 'text' => __('We develop and configure your software using clean coding standards.')],
                    ['num' => '03', 'title' => __('Rigorous Quality Testing'), 'text' => __('Every feature, checkout flow, and integration is thoroughly tested.')],
                    ['num' => '04', 'title' => __('Deployment & Handover'), 'text' => __('We deploy to your hosting, hand over the source code, and provide documentation.')],
                ] as $step)
                    <li class="card p-6 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-600">{{ $step['num'] }}</span>
                            <h3 class="mt-3 text-base font-semibold text-navy-900">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Guarantees --}}
    <section class="section">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Our Guarantees')" :title="__('What you can always count on')" />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="card p-6">
                    <span class="icon-tile"><x-ui.icon name="shield" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">{{ __('Full Source Code Ownership') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('You receive the complete source code and retain full freedom to host and scale it.') }}
                    </p>
                </div>
                <div class="card p-6">
                    <span class="icon-tile"><x-ui.icon name="unlock" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">{{ __('No Vendor Lock-in') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('Built with standard Laravel and MySQL, allowing any skilled developer to maintain it.') }}
                    </p>
                </div>
                <div class="card p-6">
                    <span class="icon-tile"><x-ui.icon name="message-circle" class="size-6" /></span>
                    <h3 class="mt-4 text-base font-semibold text-navy-900">{{ __('Clear Communication') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        {{ __('Every milestone, cost, and delivery date is clearly communicated in advance.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <x-site.cta-band />
</x-layouts.site>
