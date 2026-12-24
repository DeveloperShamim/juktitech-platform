<x-layouts.admin title="Message Details">
    <div class="mx-auto max-w-3xl">
        <div>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to messages</a>
            <div class="mt-1 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-navy-900">Message from {{ $contactMessage->name }}</h1>
                <span class="text-xs text-muted">{{ $contactMessage->created_at?->format('M d, Y · h:i A') }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mt-6 p-6 space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 border-b border-line pb-6">
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase">Sender Contact</span>
                    <p class="mt-0.5 text-base font-semibold text-navy-900">{{ $contactMessage->name }}</p>
                    @if ($contactMessage->email)
                        <p class="text-sm text-slate-600">Email: <a href="mailto:{{ $contactMessage->email }}" class="text-brand-600 hover:underline">{{ $contactMessage->email }}</a></p>
                    @endif
                    @if ($contactMessage->phone)
                        <p class="text-sm text-slate-600">Phone: <a href="tel:{{ $contactMessage->phone }}" class="text-brand-600 hover:underline">{{ $contactMessage->phone }}</a></p>
                    @endif
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase">Subject & Metadata</span>
                    <p class="mt-0.5 text-base font-semibold text-navy-900">{{ $contactMessage->subject ?: 'General Inquiry' }}</p>
                    <p class="text-xs text-muted">Language: {{ strtoupper($contactMessage->locale) }} · IP: {{ $contactMessage->ip_address ?: '—' }}</p>
                </div>
            </div>

            <div>
                <span class="text-xs font-medium text-slate-400 uppercase">Message Body</span>
                <div class="mt-2 rounded-xl bg-surface p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $contactMessage->message }}
                </div>
            </div>

            @can('messages.manage')
                <form method="POST" action="{{ route('admin.messages.update', $contactMessage) }}" class="border-t border-line pt-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <h2 class="text-sm font-bold text-navy-900">Update Message Status</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="status" class="block text-sm font-medium text-navy-900">Status</label>
                            <select id="status" name="status" class="form-input mt-1.5 w-full">
                                @foreach ($statuses as $val => $lbl)
                                    <option value="{{ $val }}" @selected($contactMessage->status->value === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="admin_notes" class="block text-sm font-medium text-navy-900">Admin Notes</label>
                            <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Notes on follow-up, reply sent..." class="form-input mt-1.5 w-full">{{ old('admin_notes', $contactMessage->admin_notes) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <x-ui.button type="submit">Update Message</x-ui.button>
                    </div>
                </form>
            @endcan
        </div>
    </div>
</x-layouts.admin>
