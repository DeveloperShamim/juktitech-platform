<x-layouts.admin title="Settings">
    <div class="mx-auto max-w-4xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Site Settings</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage contact information, social links, and public demo URL.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Brand: logo and favicon --}}
            <div class="card p-6">
                <h2 class="text-base font-bold text-navy-900">Logo and Favicon</h2>
                <p class="mt-0.5 text-xs text-muted">Leave empty to use the built-in Jukti Tech logo. SVG, PNG or WebP with a transparent background, up to 1 MB.</p>

                <div class="mt-4 grid gap-6">
                    <x-admin.image-field name="logo_dark" label="Logo for light backgrounds (header, footer, admin)" :current="$settings->get('brand.logo_dark')?->value" accept="image/svg+xml,image/png,image/webp,image/jpeg" />
                    <x-admin.image-field name="logo_light" label="Logo for dark backgrounds (white version)" :current="$settings->get('brand.logo_light')?->value" accept="image/svg+xml,image/png,image/webp,image/jpeg" />
                    <x-admin.image-field name="favicon" label="Favicon (browser tab icon, square)" :current="$settings->get('brand.favicon')?->value" accept="image/png,image/svg+xml,image/x-icon,image/vnd.microsoft.icon" />
                </div>
            </div>

            {{-- General / Identity --}}
            <div class="card p-6">
                <h2 class="text-base font-bold text-navy-900">General Identity</h2>
                <p class="mt-0.5 text-xs text-muted">Demo showcase link used across the website.</p>

                <div class="mt-4">
                    <label for="general_demo_url" class="block text-sm font-medium text-navy-900">Live Demo URL</label>
                    <input id="general_demo_url" type="url" name="general_demo_url"
                           value="{{ old('general_demo_url', $settings->get('general.demo_url')?->value) }}"
                           placeholder="https://vantor.juktitech.com"
                           class="form-input mt-1.5 w-full">
                    @error('general_demo_url') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Contact Information --}}
            <div class="card p-6">
                <h2 class="text-base font-bold text-navy-900">Contact Information</h2>
                <p class="mt-0.5 text-xs text-muted">Displayed in the header, footer, and contact section. Empty fields are hidden.</p>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-navy-900">Phone Number</label>
                        <input id="contact_phone" type="text" name="contact_phone"
                               value="{{ old('contact_phone', $settings->get('contact.phone')?->value) }}"
                               placeholder="+880 1700 000000"
                               class="form-input mt-1.5 w-full">
                        @error('contact_phone') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-navy-900">Contact Email</label>
                        <input id="contact_email" type="email" name="contact_email"
                               value="{{ old('contact_email', $settings->get('contact.email')?->value) }}"
                               placeholder="hello@juktitech.com"
                               class="form-input mt-1.5 w-full">
                        @error('contact_email') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="contact_whatsapp" class="block text-sm font-medium text-navy-900">WhatsApp Number</label>
                        <input id="contact_whatsapp" type="text" name="contact_whatsapp"
                               value="{{ old('contact_whatsapp', $settings->get('contact.whatsapp')?->value) }}"
                               placeholder="+880 1700 000000"
                               class="form-input mt-1.5 w-full">
                        @error('contact_whatsapp') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="contact_address" class="block text-sm font-medium text-navy-900">Business Address</label>
                        <input id="contact_address" type="text" name="contact_address"
                               value="{{ old('contact_address', $settings->get('contact.address')?->value) }}"
                               placeholder="Dhaka, Bangladesh"
                               class="form-input mt-1.5 w-full">
                        @error('contact_address') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Social Media Links --}}
            <div class="card p-6">
                <h2 class="text-base font-bold text-navy-900">Social Media Profiles</h2>
                <p class="mt-0.5 text-xs text-muted">Links shown in the footer and contact area.</p>

                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="social_facebook" class="block text-sm font-medium text-navy-900">Facebook URL</label>
                        <input id="social_facebook" type="url" name="social_facebook"
                               value="{{ old('social_facebook', $settings->get('social.facebook')?->value) }}"
                               placeholder="https://facebook.com/juktitech"
                               class="form-input mt-1.5 w-full">
                    </div>
                    <div>
                        <label for="social_linkedin" class="block text-sm font-medium text-navy-900">LinkedIn URL</label>
                        <input id="social_linkedin" type="url" name="social_linkedin"
                               value="{{ old('social_linkedin', $settings->get('social.linkedin')?->value) }}"
                               placeholder="https://linkedin.com/company/juktitech"
                               class="form-input mt-1.5 w-full">
                    </div>
                    <div>
                        <label for="social_youtube" class="block text-sm font-medium text-navy-900">YouTube URL</label>
                        <input id="social_youtube" type="url" name="social_youtube"
                               value="{{ old('social_youtube', $settings->get('social.youtube')?->value) }}"
                               placeholder="https://youtube.com/@juktitech"
                               class="form-input mt-1.5 w-full">
                    </div>
                </div>
            </div>

            @can('settings.manage')
                <div class="flex justify-end pt-2">
                    <x-ui.button type="submit">Save Settings</x-ui.button>
                </div>
            @endcan
        </form>
    </div>
</x-layouts.admin>
