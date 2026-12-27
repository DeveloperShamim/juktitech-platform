<x-layouts.site :title="__('Contact')" :seo-title="__('Contact JuktiTech')" :description="__('Have a question or looking to build software? Reach out to our team.')">
    <x-site.page-hero :eyebrow="__('Contact Us')" :title="__('Contact')" :text="__('Have a question or looking to build software? Reach out to our team.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Contact') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    <section class="section">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            {{-- Contact Information --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="relative overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-brand-600 to-brand-700 p-8 text-white shadow-glow sm:p-9">
                    <div class="bg-grid absolute inset-0 opacity-20" aria-hidden="true"></div>
                    <div class="relative">
                        <h2 class="text-xl font-bold text-white">{{ __('Contact Us') }}</h2>
                        <p class="mt-2 text-sm text-white/85">{{ __('We are here to help your business with the right technology.') }}</p>

                        <div class="mt-8 space-y-6 text-sm">
                            @if ($phone)
                                <div class="flex items-start gap-4">
                                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white"><x-ui.icon name="phone" class="size-5" /></span>
                                    <div>
                                        <p class="font-semibold text-white">{{ __('Phone number') }}</p>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="mt-0.5 block text-white/90 hover:text-white">{{ $phone }}</a>
                                    </div>
                                </div>
                            @endif

                            @if ($whatsapp)
                                <div class="flex items-start gap-4">
                                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white"><x-ui.icon name="message" class="size-5" /></span>
                                    <div>
                                        <p class="font-semibold text-white">WhatsApp</p>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" rel="noopener" class="mt-0.5 block text-white/90 hover:text-white">{{ $whatsapp }}</a>
                                    </div>
                                </div>
                            @endif

                            @if ($email)
                                <div class="flex items-start gap-4">
                                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white"><x-ui.icon name="mail" class="size-5" /></span>
                                    <div>
                                        <p class="font-semibold text-white">{{ __('Email') }}</p>
                                        <a href="mailto:{{ $email }}" class="mt-0.5 block text-white/90 hover:text-white">{{ $email }}</a>
                                    </div>
                                </div>
                            @endif

                            @if ($address)
                                <div class="flex items-start gap-4">
                                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white"><x-ui.icon name="map-pin" class="size-5" /></span>
                                    <div>
                                        <p class="font-semibold text-white">{{ __('Address') }}</p>
                                        <p class="mt-0.5 leading-relaxed text-white/90">{{ $address }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Social links --}}
                        @if (! empty($social['facebook']) || ! empty($social['linkedin']) || ! empty($social['youtube']))
                            <div class="mt-8 border-t border-white/15 pt-6">
                                <p class="text-xs font-semibold tracking-wider text-white/70 uppercase">{{ __('Follow us') }}</p>
                                <div class="mt-3 flex items-center gap-3 text-white">
                                    @if (! empty($social['facebook']))
                                        <a href="{{ $social['facebook'] }}" target="_blank" rel="noopener" class="rounded-full bg-white/15 p-2.5 transition hover:bg-white hover:text-brand-700" aria-label="Facebook">
                                            <x-ui.icon name="facebook" class="size-5" />
                                        </a>
                                    @endif
                                    @if (! empty($social['linkedin']))
                                        <a href="{{ $social['linkedin'] }}" target="_blank" rel="noopener" class="rounded-full bg-white/15 p-2.5 transition hover:bg-white hover:text-brand-700" aria-label="LinkedIn">
                                            <x-ui.icon name="linkedin" class="size-5" />
                                        </a>
                                    @endif
                                    @if (! empty($social['youtube']))
                                        <a href="{{ $social['youtube'] }}" target="_blank" rel="noopener" class="rounded-full bg-white/15 p-2.5 transition hover:bg-white hover:text-brand-700" aria-label="YouTube">
                                            <x-ui.icon name="youtube" class="size-5" />
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-7">
                <div id="contact-form" class="card p-8">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Send us a message') }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ __('Fill in the form and we will get back to you shortly.') }}</p>

                    @if (session('success'))
                        <div class="mt-6 flex items-center gap-3 rounded-2xl bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                            <x-ui.icon name="check" class="size-5 shrink-0 text-emerald-600" />
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ lroute('contact.send') }}" class="mt-6 space-y-5">
                        @csrf
                        {{-- Honeypot field --}}
                        <input type="text" name="company_url" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <div>
                            <label for="name" class="block text-sm font-medium text-navy-900">{{ __('Your name') }} *</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                   class="form-input mt-1.5 w-full @error('name') !border-danger-500 @enderror"
                                   placeholder="{{ __('Your name') }}">
                            @error('name') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="email" class="block text-sm font-medium text-navy-900">{{ __('Email') }} *</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                       class="form-input mt-1.5 w-full @error('email') !border-danger-500 @enderror"
                                       placeholder="you@example.com">
                                @error('email') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-navy-900">{{ __('Phone number') }}</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                       class="form-input mt-1.5 w-full @error('phone') !border-danger-500 @enderror"
                                       placeholder="017xxxxxxxx">
                                @error('phone') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-navy-900">{{ __('Subject') }}</label>
                            <input id="subject" type="text" name="subject" value="{{ old('subject') }}"
                                   class="form-input mt-1.5 w-full @error('subject') !border-danger-500 @enderror"
                                   placeholder="{{ __('What would you like to discuss?') }}">
                            @error('subject') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-navy-900">{{ __('Message') }} *</label>
                            <textarea id="message" name="message" rows="5" required
                                      class="form-input mt-1.5 w-full @error('message') !border-danger-500 @enderror"
                                      placeholder="{{ __('Tell us about your project or question...') }}">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-2">
                            <x-ui.button type="submit" size="lg" icon="arrow-right">
                                {{ __('Send Message') }}
                            </x-ui.button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <x-site.cta-band />
</x-layouts.site>
