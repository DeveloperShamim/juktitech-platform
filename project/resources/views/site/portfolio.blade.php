<x-layouts.site :title="__('Portfolio')" :seo-title="__('Portfolio: Websites and Software We Built')" :description="__('Websites, online stores and business software that JuktiTech has built, with live demos you can try.')">
    <x-site.page-hero :eyebrow="__('Our Work')" :title="__('Portfolio')" :text="__('A look at what we have built.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Portfolio') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    {{-- Featured projects (config/site.php > showcase) --}}
    <section class="pt-12 sm:pt-16">
        <div class="container-site grid gap-6 md:grid-cols-2">
            @foreach (\App\Support\SiteContent::showcase() as $i => $project)
                <article class="group rounded-[2rem] bg-white p-3 sm:p-4" data-reveal data-reveal-delay="{{ ($i % 2) * 100 }}">
                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true" class="block overflow-hidden rounded-[1.5rem] bg-surface p-4 sm:p-6">
                        <x-site.work-visual :project="$project" small class="shadow-lift transition duration-500 group-hover:scale-[1.02]" />
                    </a>
                    <div class="p-4 sm:p-5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span @class(['rounded-full px-3 py-1 text-xs font-semibold text-white', 'bg-brand-600' => $project['type'] === 'product', 'bg-navy-900' => $project['type'] !== 'product'])>{{ __($project['kind']) }}</span>
                            <span class="rounded-full bg-surface px-3 py-1 text-xs font-medium text-navy-800">{{ __($project['sector']) }}</span>
                        </div>
                        <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                            <h2 class="text-2xl">{{ $project['name'] }}</h2>
                            @if ($project['type'] === 'product' && ! empty($project['admin_url']))
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-navy-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-600">
                                        <span>{{ __('Live Demo') }}</span>
                                        <x-ui.icon name="arrow-up-right" class="size-3.5" />
                                    </a>
                                    <a href="{{ $project['admin_url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-3.5 py-2 text-xs font-semibold text-navy-900 transition hover:border-navy-900/30 hover:bg-white">
                                        <span>{{ __('Admin Panel') }}</span>
                                        <x-ui.icon name="arrow-up-right" class="size-3.5 text-brand-600" />
                                    </a>
                                </div>
                            @else
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-navy-900 text-white transition group-hover:bg-brand-600" aria-label="{{ __('Visit live site') }}: {{ $project['name'] }}">
                                    <x-ui.icon name="arrow-up-right" class="arrow-nudge size-5" />
                                </a>
                            @endif
                        </div>
                        <p class="mt-2 text-[0.9375rem] leading-relaxed text-muted">{{ __($project['summary']) }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section" x-data="{ currentCategory: 'all' }">
        <div class="container-site">
            {{-- Category Filter Pills --}}
            @if ($categories->count() > 0)
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="currentCategory = 'all'"
                            :class="currentCategory === 'all' ? 'bg-navy-900 text-white' : 'bg-white text-slate-600 hover:bg-surface hover:text-navy-900'"
                            class="rounded-full px-4 py-2 text-sm font-medium transition-colors ring-1 ring-line/60">
                        {{ __('All') }}
                    </button>
                    @foreach ($categories as $cat)
                        <button type="button" @click="currentCategory = '{{ $cat->name }}'"
                                :class="currentCategory === '{{ $cat->name }}' ? 'bg-navy-900 text-white' : 'bg-white text-slate-600 hover:bg-surface hover:text-navy-900'"
                                class="rounded-full px-4 py-2 text-sm font-medium transition-colors ring-1 ring-line/60">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Projects Grid --}}
            <div class="mt-10 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($portfolio as $project)
                    <article class="group" x-show="currentCategory === 'all' || currentCategory === '{{ $project['category_name'] }}'" x-transition>
                        <div class="rounded-card bg-white p-5 shadow-sm ring-1 ring-line/60">
                            @if (! empty($project['image']))
                                <x-site.screenshot :src="$project['image_small']" :alt="$project['title']" width="800" height="500" class="transition duration-300 group-hover:-translate-y-1" />
                            @else
                                <x-site.mock-screen :variant="$project['mock']" class="shadow-card transition duration-300 group-hover:-translate-y-1" />
                            @endif
                        </div>
                        <div class="mt-4 flex items-center gap-2">
                            <span class="text-sm font-medium text-brand-600">{{ $project['category_name'] }}</span>
                            @if ($project['sample'])<x-site.sample-flag />@endif
                        </div>
                        <h2 class="mt-1 text-lg font-bold text-navy-900">{{ $project['title'] }}</h2>
                        <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-muted">{{ $project['text'] }}</p>
                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            @unless ($project['sample'])
                                @foreach ($project['tech'] as $tech)
                                    <x-ui.badge>{{ $tech }}</x-ui.badge>
                                @endforeach
                            @endunless
                            @if ($project['url'])
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="ml-auto inline-flex items-center gap-1 text-sm font-semibold text-navy-900 hover:text-brand-600">
                                    {{ __('Visit') }} <x-ui.icon name="arrow-up-right" class="size-4" />
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-site.cta-band />
</x-layouts.site>
