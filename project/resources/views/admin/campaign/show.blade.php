<x-layouts.admin title="Application Details">
    <div class="mx-auto max-w-3xl">
        <div>
            <a href="{{ route('admin.campaign.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to applications</a>
            <div class="mt-1 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-navy-900">Application: {{ $application->reference }}</h1>
                <span class="text-xs text-muted">Submitted {{ $application->created_at?->format('M d, Y · h:i A') }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Details card --}}
        <div class="card mt-6 p-6 space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 border-b border-line pb-6">
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase">Applicant</span>
                    <p class="mt-0.5 text-base font-semibold text-navy-900">{{ $application->name }}</p>
                    <p class="text-sm text-slate-600">{{ $application->phone }}</p>
                    @if ($application->email)
                        <p class="text-sm text-slate-600">{{ $application->email }}</p>
                    @endif
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase">Business</span>
                    <p class="mt-0.5 text-base font-semibold text-navy-900">{{ $application->business_name }}</p>
                    <p class="text-sm text-slate-600 capitalize">Type: {{ $application->business_type }}</p>
                    <p class="text-xs text-muted">Language: {{ strtoupper($application->locale) }} · IP: {{ $application->ip_address ?: '—' }}</p>
                </div>
            </div>

            <div>
                <span class="text-xs font-medium text-slate-400 uppercase">Website Requirements</span>
                <div class="mt-2 rounded-xl bg-surface p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $application->requirements }}
                </div>
            </div>

            @if ($application->message)
                <div>
                    <span class="text-xs font-medium text-slate-400 uppercase">Additional Message</span>
                    <div class="mt-2 rounded-xl bg-surface p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ $application->message }}
                    </div>
                </div>
            @endif

            {{-- Update status form --}}
            @can('applications.manage')
                <form method="POST" action="{{ route('admin.campaign.update', $application) }}" class="border-t border-line pt-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <h2 class="text-sm font-bold text-navy-900">Update Status & Notes</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="review_status" class="block text-sm font-medium text-navy-900">Review Status</label>
                            <select id="review_status" name="review_status" class="form-input mt-1.5 w-full">
                                @foreach ($reviewStatuses as $val => $lbl)
                                    <option value="{{ $val }}" @selected($application->review_status->value === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="selection_status" class="block text-sm font-medium text-navy-900">Selection Status</label>
                            <select id="selection_status" name="selection_status" class="form-input mt-1.5 w-full">
                                @foreach ($selectionStatuses as $val => $lbl)
                                    <option value="{{ $val }}" @selected($application->selection_status->value === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="admin_notes" class="block text-sm font-medium text-navy-900">Admin Notes</label>
                            <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Internal notes on eligibility, interview, follow-up..." class="form-input mt-1.5 w-full">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <x-ui.button type="submit">Save Update</x-ui.button>
                    </div>
                </form>
            @endcan
        </div>
    </div>
</x-layouts.admin>
