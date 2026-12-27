<x-layouts.site :title="__('Pricing')" :seo-title="__('E-commerce Website Price in Bangladesh')" :description="__('Clear one-time pricing for the e-commerce software: Starter, Business and Premium packages with what is included and excluded.')">
    <x-site.page-hero :eyebrow="__('Pricing')" :title="__('Clear pricing, clearly defined scope')" :text="__('Three packages for the e-commerce software. Each one lists exactly what is included and what is not, so there are no surprises.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Pricing') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    {{-- Packages --}}
    <section class="section">
        <div class="container-site">
            <x-site.packages-showcase :packages="$packages" />
        </div>
    </section>

    {{-- Important pricing rules --}}
    <section class="section">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Good to know')" :title="__('What every package assumes')" :text="__('Please read these before choosing a package.')" />
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($rules as $rule)
                    <li class="card group p-6 transition duration-300 hover:-translate-y-0.5 hover:shadow-lift">
                        <span class="icon-tile transition group-hover:bg-brand-600 group-hover:text-white"><x-ui.icon :name="$rule['icon']" /></span>
                        <h3 class="mt-4 text-base font-semibold text-navy-900">{{ $rule['title'] }}</h3>
                        <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-muted">{{ $rule['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Comparison table --}}
    <section class="section">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Compare')" :title="__('Package comparison')" />
            <p class="mt-6 text-center text-xs font-medium text-muted sm:hidden">{{ __('Swipe the table sideways to compare all packages.') }} →</p>
            <div class="card relative mt-4 overflow-x-auto sm:mt-10">
                <table class="w-full min-w-[42rem] border-collapse text-left text-[0.9375rem]">
                    <caption class="sr-only">{{ __('Comparison of Starter, Business and Premium packages') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col" class="sticky left-0 z-10 w-[40%] bg-white px-5 py-5 font-medium text-navy-900 sm:px-6">{{ __('Feature') }}</th>
                            @foreach ($packages as $package)
                                <th scope="col" class="px-5 py-4 text-center {{ $package['highlighted'] ? 'bg-surface/70' : '' }}">
                                    <span class="block font-medium text-navy-900">{{ __($package['name']) }}</span>
                                    <span class="block text-sm font-medium text-muted">৳{{ number_format($package['price']) }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    @foreach ($comparison as $group => $rows)
                        <tbody>
                            <tr class="border-t border-line">
                                <th scope="colgroup" colspan="4" class="bg-white px-5 pt-6 pb-2 text-sm font-medium text-muted">{{ $group }}</th>
                            </tr>
                            @foreach ($rows as $label => $values)
                                <tr class="border-t border-line">
                                    <th scope="row" class="sticky left-0 z-10 bg-white px-5 py-3.5 font-normal text-ink">{{ $label }}</th>
                                    @foreach ($values as $i => $value)
                                        <td class="px-5 py-3.5 text-center {{ $packages[$i]['highlighted'] ? 'bg-surface/70' : '' }}">
                                            @if ($value === true)
                                                <x-ui.icon name="check" class="mx-auto size-5 text-brand-600" /><span class="sr-only">{{ __('Included') }}</span>
                                            @elseif ($value === false)
                                                <x-ui.icon name="minus" class="mx-auto size-5 text-slate-300" /><span class="sr-only">{{ __('Not included') }}</span>
                                            @else
                                                <span class="text-sm font-medium text-navy-900">{{ $value }}</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    @endforeach
                    <tfoot>
                        <tr class="border-t border-line">
                            <td class="sticky left-0 z-10 bg-white px-5 py-4"></td>
                            @foreach ($packages as $package)
                                <td class="px-5 py-4 text-center {{ $package['highlighted'] ? 'bg-surface/70' : '' }}">
                                    <x-ui.button :href="lroute('contact', ['package' => $package['slug']])" :variant="$package['highlighted'] ? 'primary' : 'secondary'" size="sm">{{ __('Choose :name', ['name' => __($package['name'])]) }}</x-ui.button>
                                </td>
                            @endforeach
                        </tr>
                    </tfoot>
                </table>
            </div>
            <p class="mt-4 text-sm text-muted sm:hidden">{{ __('Swipe the table sideways to compare all packages.') }}</p>
        </div>
    </section>

    {{-- Custom quote --}}
    <section class="pb-4">
        <div class="container-site">
            <div class="flex flex-col items-start gap-5 rounded-[1.75rem] bg-gradient-to-br from-brand-600 to-brand-700 p-7 text-white shadow-glow sm:flex-row sm:items-center sm:justify-between sm:p-9">
                <div class="flex gap-4">
                    <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white"><x-ui.icon name="wrench" /></span>
                    <div>
                        <h2 class="text-lg font-semibold text-white">{{ __('Need more than a package covers?') }}</h2>
                        <p class="mt-1 max-w-xl text-[0.9375rem] text-white/85">{{ __('Complex integrations and additional features are quoted separately once we understand your requirements.') }}</p>
                    </div>
                </div>
                <x-ui.button :href="lroute('contact')" variant="light" icon="arrow-right" class="shrink-0">{{ __('Request a quotation') }}</x-ui.button>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section">
        <div class="container-site max-w-3xl">
            <x-site.section-heading :eyebrow="__('FAQ')" :title="__('Pricing questions')" />
            <x-site.faq-list :faqs="$faqs" class="mt-10" />
        </div>
    </section>

    <x-site.cta-band class="pt-16 sm:pt-20 lg:pt-24" :title="__('Not sure which package fits?')" :text="__('Tell us about your business and we will recommend the right package and confirm the scope with you.')" />
</x-layouts.site>
