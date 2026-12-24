<x-layouts.admin title="Customization Details">
    <div class="mx-auto max-w-4xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.customizations.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to customizations</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">{{ $customRequest->title }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <x-ui.badge :tone="$customRequest->approval_status->tone()">{{ $customRequest->approval_status->label() }}</x-ui.badge>
                <x-ui.badge :tone="$customRequest->dev_status->tone()">{{ $customRequest->dev_status->label() }}</x-ui.badge>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Edit Form --}}
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('admin.customizations.update', $customRequest) }}" class="card p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">
                        <div>
                            <label for="title" class="block text-sm font-medium text-navy-900">Title *</label>
                            <input id="title" type="text" name="title" value="{{ old('title', $customRequest->title) }}" required class="form-input mt-1.5 w-full">
                        </div>

                        <div>
                            <label for="requirements" class="block text-sm font-medium text-navy-900">Requirements *</label>
                            <textarea id="requirements" name="requirements" rows="6" required class="form-input mt-1.5 w-full">{{ old('requirements', $customRequest->requirements) }}</textarea>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="approval_status" class="block text-sm font-medium text-navy-900">Approval Status</label>
                                <select id="approval_status" name="approval_status" class="form-input mt-1.5 w-full">
                                    @foreach ($approvalStatuses as $val => $lbl)
                                        <option value="{{ $val }}" @selected($customRequest->approval_status->value === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="dev_status" class="block text-sm font-medium text-navy-900">Development Status</label>
                                <select id="dev_status" name="dev_status" class="form-input mt-1.5 w-full">
                                    @foreach ($devStatuses as $val => $lbl)
                                        <option value="{{ $val }}" @selected($customRequest->dev_status->value === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="quoted_amount" class="block text-sm font-medium text-navy-900">Quote Amount (BDT)</label>
                                <input id="quoted_amount" type="number" name="quoted_amount" value="{{ old('quoted_amount', $customRequest->quoted_amount) }}" min="0" class="form-input mt-1.5 w-full">
                            </div>
                            <div>
                                <label for="due_date" class="block text-sm font-medium text-navy-900">Target Due Date</label>
                                <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $customRequest->due_date?->format('Y-m-d')) }}" class="form-input mt-1.5 w-full">
                            </div>
                        </div>

                        <div>
                            <label for="quote_notes" class="block text-sm font-medium text-navy-900">Quote Notes</label>
                            <textarea id="quote_notes" name="quote_notes" rows="2" placeholder="Terms, milestone breakdowns..." class="form-input mt-1.5 w-full">{{ old('quote_notes', $customRequest->quote_notes) }}</textarea>
                        </div>

                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-navy-900">Assign To</label>
                            <select id="assigned_to" name="assigned_to" class="form-input mt-1.5 w-full">
                                <option value="">Unassigned</option>
                                @foreach ($admins as $admin)
                                    <option value="{{ $admin->id }}" @selected($customRequest->assigned_to == $admin->id)>{{ $admin->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @can('delivery.manage')
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                            <x-ui.button type="submit">Update Request</x-ui.button>
                        </div>
                    @endcan
                </form>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="font-semibold text-navy-900">Customer & Context</h2>
                    <div class="mt-4 text-sm space-y-3">
                        <div>
                            <span class="text-xs text-slate-400 block">Customer</span>
                            <a href="{{ route('admin.customers.show', $customRequest->customer) }}" class="font-bold text-brand-600 hover:underline">
                                {{ $customRequest->customer?->name }}
                            </a>
                            <div class="text-xs text-muted">{{ $customRequest->customer?->phone }}</div>
                        </div>
                        @if ($customRequest->order)
                            <div>
                                <span class="text-xs text-slate-400 block">Related Order</span>
                                <a href="{{ route('admin.orders.show', $customRequest->order) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $customRequest->order->order_number }}
                                </a>
                            </div>
                        @endif
                        <div>
                            <span class="text-xs text-slate-400 block">Created On</span>
                            <span class="text-slate-600">{{ $customRequest->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
