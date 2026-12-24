@php($reference = session('application_reference'))
<x-layouts.site :title="__('Free Website Campaign')" :description="__('Apply for a free business website. See who can apply, what is included, what is not, and how selection works.')">
    <x-site.page-hero :eyebrow="__('Free Website Campaign')" :title="__('Apply for a free business website')" :text="__('We are building a limited number of websites for selected small businesses at no development cost. Applications are reviewed, and selected businesses are contacted directly.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Free Website Campaign') }}</li>
        </x-slot:breadcrumb>
        <div class="mt-7 flex flex-wrap items-center gap-4">
            <x-ui.button href="#apply" size="lg" icon="arrow-right">{{ __('Apply Now') }}</x-ui.button>
            <a href="#eligibility" class="text-[0.9375rem] font-semibold text-navy-900 hover:text-brand-600">{{ __('See eligibility') }}</a>
        </div>
        <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted">
            @foreach ($campaign['notes'] as $note)
                <li class="flex items-center gap-2"><x-ui.icon name="check" class="size-4 text-brand-600" /> {{ $note }}</li>
            @endforeach
        </ul>
    </x-site.page-hero>

    {{-- Included / not included --}}
    <section class="section">
        <div class="container-site">
            <div class="flex flex-wrap items-center gap-3">
                <x-site.section-heading align="left" :eyebrow="__('Campaign scope')" :title="__('What is included and what is not')" :text="__('Please read both lists carefully before you apply.')" />
            </div>
            <div class="mt-10 grid gap-5 lg:grid-cols-2">
                <div class="card p-7 ring-2 ring-brand-600/20 sm:p-9">
                    <div class="flex items-center gap-3">
                        <span class="icon-tile !bg-brand-50 !text-brand-600"><x-ui.icon name="gift" /></span>
                        <h3 class="text-xl font-semibold text-navy-900">{{ __('Included at no cost') }}</h3>
                        <x-site.sample-flag />
                    </div>
                    <ul class="mt-6 space-y-3 text-[0.9375rem] text-ink">
                        @foreach ($campaign['included'] as $item)
                            <li class="flex gap-3"><x-ui.icon name="check" class="mt-0.5 size-[1.125rem] shrink-0 text-brand-600" /> {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card p-7 sm:p-9">
                    <div class="flex items-center gap-3">
                        <span class="icon-tile"><x-ui.icon name="tag" /></span>
                        <h3 class="text-xl">{{ __('Not included') }}</h3>
                        <x-site.sample-flag />
                    </div>
                    <ul class="mt-6 space-y-3 text-[0.9375rem] text-muted">
                        @foreach ($campaign['excluded'] as $item)
                            <li class="flex gap-3"><x-ui.icon name="x" class="mt-0.5 size-[1.125rem] shrink-0 text-slate-400" /> {{ $item }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-6 rounded-2xl bg-surface px-4 py-3 text-sm leading-relaxed text-muted">{{ __('Anything not included can be arranged by you or quoted separately as a paid service.') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Eligibility --}}
    <section id="eligibility" class="section scroll-mt-28">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Eligibility')" :title="__('Who can apply')" :text="__('Applications that match these points are considered first.')" />
            <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($campaign['eligibility'] as $item)
                    <li class="card p-6">
                        <span class="icon-tile"><x-ui.icon :name="$item['icon']" /></span>
                        <h3 class="mt-4 text-base">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-muted">{{ $item['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Process --}}
    <section class="section">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('Application process')" :title="__('How the campaign works')" />
            <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($campaign['steps'] as $i => $step)
                    <li class="card p-6">
                        <span class="inline-flex size-10 items-center justify-center rounded-full bg-navy-900 text-sm font-semibold text-white">{{ $i + 1 }}</span>
                        <h3 class="mt-4 text-base">{{ $step['title'] }}</h3>
                        <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-muted">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Application form --}}
    <section id="apply" class="section scroll-mt-28">
        <div class="container-site">
            <div class="grid gap-5 lg:grid-cols-[0.8fr_1.2fr]">
                <div class="relative overflow-hidden rounded-card bg-navy-900 p-7 sm:p-10">
                    <div class="bg-grid absolute inset-0" aria-hidden="true"></div>
                    <div class="relative">
                        <h2 class="text-[1.75rem] leading-tight !text-white sm:text-4xl">{{ __('Apply for the campaign') }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-300">{{ __('It takes about three minutes. The more clearly you describe your business, the easier it is for us to review.') }}</p>
                        <ul class="mt-8 space-y-4 text-[0.9375rem] text-slate-200">
                            <li class="flex gap-3"><x-ui.icon name="clock" class="mt-0.5 size-5 shrink-0 text-white" /> {{ __('Applications are reviewed in the order they arrive.') }}</li>
                            <li class="flex gap-3"><x-ui.icon name="phone" class="mt-0.5 size-5 shrink-0 text-white" /> {{ __('Selected businesses are contacted on the phone number given in the form.') }}</li>
                            <li class="flex gap-3"><x-ui.icon name="shield" class="mt-0.5 size-5 shrink-0 text-white" /> {{ __('Your details are used only to review this application.') }}</li>
                        </ul>
                    </div>
                </div>

                <div class="card p-7 sm:p-10">
                    @if ($reference)
                        <div role="status" class="flex h-full flex-col items-start justify-center">
                            <span class="inline-flex size-14 items-center justify-center rounded-full bg-success-50 text-success-600"><x-ui.icon name="check" class="size-7" /></span>
                            <h3 class="mt-6 text-2xl">{{ __('Application received') }}</h3>
                            <p class="mt-3 max-w-md text-base leading-relaxed text-muted">{{ __('Thank you. We have received your application and will review it. If your business is selected, we will contact you on the phone number you provided.') }}</p>
                            <p class="mt-6 rounded-2xl bg-surface px-5 py-4 text-sm text-muted">
                                {{ __('Your application reference') }}
                                <span class="mt-1 block text-lg font-semibold tracking-wide text-navy-900">{{ $reference }}</span>
                            </p>
                            <div class="mt-8 flex flex-wrap gap-3">
                                <x-ui.button :href="lroute('home')" variant="secondary">{{ __('Back to home') }}</x-ui.button>
                                <x-ui.button :href="lroute('products.index')" variant="ghost">{{ __('Explore Products') }}</x-ui.button>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ lroute('campaign.apply') }}" novalidate x-data="{ sending: false }" @submit="sending = true">
                            @csrf
                            @if ($errors->any())
                                <p role="alert" class="mb-6 rounded-2xl bg-danger-50 px-4 py-3 text-sm font-medium text-danger-600">{{ __('Please check the highlighted fields and try again.') }}</p>
                            @endif

                            {{-- Honeypot: hidden from people, filled in by spam bots. --}}
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                @foreach ([
                                    ['name' => 'name', 'label' => __('Your name'), 'type' => 'text', 'auto' => 'name', 'max' => 100, 'required' => true],
                                    ['name' => 'business_name', 'label' => __('Business name'), 'type' => 'text', 'auto' => 'organization', 'max' => 150, 'required' => true],
                                    ['name' => 'phone', 'label' => __('Phone number'), 'type' => 'tel', 'auto' => 'tel', 'max' => 20, 'required' => true],
                                    ['name' => 'email', 'label' => __('Email (optional)'), 'type' => 'email', 'auto' => 'email', 'max' => 150, 'required' => false],
                                ] as $field)
                                    <div>
                                        <label for="{{ $field['name'] }}" class="form-label">{{ $field['label'] }}</label>
                                        <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" value="{{ old($field['name']) }}"
                                               maxlength="{{ $field['max'] }}" autocomplete="{{ $field['auto'] }}" @if ($field['required']) required @endif
                                               @error($field['name']) aria-invalid="true" aria-describedby="{{ $field['name'] }}-error" @enderror
                                               class="form-input @error($field['name']) !border-danger-600 @enderror">
                                        @error($field['name'])<p id="{{ $field['name'] }}-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                                    </div>
                                @endforeach

                                <div class="sm:col-span-2">
                                    <label for="business_type" class="form-label">{{ __('Business type') }}</label>
                                    <select id="business_type" name="business_type" required
                                            @error('business_type') aria-invalid="true" aria-describedby="business_type-error" @enderror
                                            class="form-input @error('business_type') !border-danger-600 @enderror">
                                        <option value="">{{ __('Select a business type') }}</option>
                                        @foreach ($campaign['business_types'] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('business_type') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('business_type')<p id="business_type-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="requirements" class="form-label">{{ __('What kind of website do you need?') }}</label>
                                    <textarea id="requirements" name="requirements" rows="4" maxlength="2000" required
                                              placeholder="{{ __('For example: the pages you want, what your business sells, and who your customers are.') }}"
                                              @error('requirements') aria-invalid="true" aria-describedby="requirements-error" @enderror
                                              class="form-input !h-auto !rounded-2xl py-3 @error('requirements') !border-danger-600 @enderror">{{ old('requirements') }}</textarea>
                                    @error('requirements')<p id="requirements-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="message" class="form-label">{{ __('Additional message (optional)') }}</label>
                                    <textarea id="message" name="message" rows="3" maxlength="1000"
                                              @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                                              class="form-input !h-auto !rounded-2xl py-3 @error('message') !border-danger-600 @enderror">{{ old('message') }}</textarea>
                                    @error('message')<p id="message-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="flex items-start gap-3 text-[0.9375rem] leading-relaxed text-ink">
                                        <input type="checkbox" name="terms" value="1" @checked(old('terms')) required
                                               @error('terms') aria-invalid="true" aria-describedby="terms-error" @enderror
                                               class="mt-1 size-4.5 shrink-0 rounded border-line text-brand-600 accent-brand-600">
                                        <span>{{ __('I have read what is included and not included, and I understand that applying does not guarantee selection.') }}</span>
                                    </label>
                                    @error('terms')<p id="terms-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="mt-7">
                                <button type="submit" :disabled="sending"
                                        class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-full bg-brand-600 px-7 text-[0.9375rem] font-semibold text-white transition hover:bg-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:opacity-60 sm:w-auto">
                                    <span x-show="!sending">{{ __('Submit application') }}</span>
                                    <span x-show="sending" x-cloak>{{ __('Sending...') }}</span>
                                    <x-ui.icon name="arrow-right" class="size-4" />
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section">
        <div class="container-site">
            <x-site.section-heading :eyebrow="__('FAQ')" :title="__('Questions about the campaign')" />
            <x-site.faq-list :faqs="$campaign['faqs']" class="mx-auto mt-10 max-w-3xl" />
        </div>
    </section>

    <x-site.cta-band :title="__('Need more than a basic website?')" :text="__('See our ready-made software and development services, with clear pricing and scope.')" />
</x-layouts.site>
