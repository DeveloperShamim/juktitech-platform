<x-layouts.admin title="Mailbox settings">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.inbox.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to Inbox</a>
        <h1 class="mt-1 text-2xl font-bold text-navy-900">Mailbox settings</h1>
        <p class="mt-1 text-[0.9375rem] text-muted">The email account the Inbox reads and sends from. Saving tests the connection.</p>

        <form method="POST" action="{{ route('admin.inbox.settings.update') }}" class="mt-6 space-y-6" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="card space-y-5 p-6">
                <h2 class="text-base font-bold text-navy-900">Account</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="address" class="block text-sm font-medium text-navy-900">Email address</label>
                        <input id="address" name="address" type="email" required value="{{ old('address', $settings['address']) }}" class="form-input mt-1.5 w-full @error('address') !border-danger-600 @enderror">
                        @error('address')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="from_name" class="block text-sm font-medium text-navy-900">Sender name</label>
                        <input id="from_name" name="from_name" type="text" value="{{ old('from_name', $settings['from_name']) }}" class="form-input mt-1.5 w-full">
                    </div>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-navy-900">Mailbox password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password"
                           placeholder="{{ $hasPassword ? 'Saved. Leave empty to keep it.' : 'The password you set for this mailbox' }}"
                           class="form-input mt-1.5 w-full @error('password') !border-danger-600 @enderror">
                    <p class="mt-1.5 text-xs text-muted">Stored encrypted. It is never shown again, not even here.</p>
                    @if ($hasPassword)
                        <label class="mt-2 inline-flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="forget_password" value="1" class="rounded border-line text-brand-600">
                            Remove the saved password (disconnects the Inbox)
                        </label>
                    @endif
                </div>
                <div>
                    <label for="signature" class="block text-sm font-medium text-navy-900">Signature <span class="font-normal text-muted">(added below new emails and replies)</span></label>
                    <textarea id="signature" name="signature" rows="3" class="form-input mt-1.5 w-full" placeholder="Jukti Tech&#10;juktitech.com">{{ old('signature', $settings['signature']) }}</textarea>
                </div>
            </div>

            <div class="card space-y-5 p-6">
                <div>
                    <h2 class="text-base font-bold text-navy-900">Mail servers</h2>
                    <p class="mt-0.5 text-xs text-muted">Already filled in for Hostinger email. Change them only if the mailbox moves to another provider.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-[1fr_8rem]">
                    <div>
                        <label for="imap_host" class="block text-sm font-medium text-navy-900">Incoming (IMAP) server</label>
                        <input id="imap_host" name="imap_host" type="text" required value="{{ old('imap_host', $settings['imap_host']) }}" class="form-input mt-1.5 w-full">
                        @error('imap_host')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="imap_port" class="block text-sm font-medium text-navy-900">Port</label>
                        <input id="imap_port" name="imap_port" type="number" required value="{{ old('imap_port', $settings['imap_port']) }}" class="form-input mt-1.5 w-full">
                    </div>
                    <div>
                        <label for="smtp_host" class="block text-sm font-medium text-navy-900">Outgoing (SMTP) server</label>
                        <input id="smtp_host" name="smtp_host" type="text" required value="{{ old('smtp_host', $settings['smtp_host']) }}" class="form-input mt-1.5 w-full">
                        @error('smtp_host')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="smtp_port" class="block text-sm font-medium text-navy-900">Port</label>
                        <input id="smtp_port" name="smtp_port" type="number" required value="{{ old('smtp_port', $settings['smtp_port']) }}" class="form-input mt-1.5 w-full">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <x-ui.button type="submit">Save and test connection</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
