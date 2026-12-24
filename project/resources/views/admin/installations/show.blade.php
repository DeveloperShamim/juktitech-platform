<x-layouts.admin title="Manage Installation">
    <div class="mx-auto max-w-4xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.installations.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to installations</a>
                <div class="mt-1 flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-navy-900">Installation for Order #{{ $installation->order?->order_number }}</h1>
                    <x-ui.badge :tone="$installation->status->tone()">{{ $installation->status->label() }}</x-ui.badge>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            {{-- Form Column --}}
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('admin.installations.update', $installation) }}" class="card p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="status" class="block text-sm font-medium text-navy-900">Installation Status *</label>
                            <select id="status" name="status" class="form-input mt-1.5 w-full">
                                @foreach ($statuses as $val => $lbl)
                                    <option value="{{ $val }}" @selected($installation->status->value === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-navy-900">Assigned Engineer</label>
                            <select id="assigned_to" name="assigned_to" class="form-input mt-1.5 w-full">
                                <option value="">Unassigned</option>
                                @foreach ($admins as $admin)
                                    <option value="{{ $admin->id }}" @selected($installation->assigned_to == $admin->id)>{{ $admin->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="domain" class="block text-sm font-medium text-navy-900">Live Domain URL</label>
                            <input id="domain" type="text" name="domain" value="{{ old('domain', $installation->domain) }}" placeholder="e.g. clientstore.com" class="form-input mt-1.5 w-full">
                        </div>

                        <div>
                            <label for="hosting_provider" class="block text-sm font-medium text-navy-900">Hosting Provider</label>
                            <input id="hosting_provider" type="text" name="hosting_provider" value="{{ old('hosting_provider', $installation->hosting_provider) }}" placeholder="e.g. DigitalOcean, cPanel" class="form-input mt-1.5 w-full">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="access_notes" class="block text-sm font-medium text-navy-900">
                                Server Access Notes (Encrypted in Database)
                            </label>
                            <textarea id="access_notes" name="access_notes" rows="4" placeholder="SSH / cPanel / FTP credentials and port numbers..." class="form-input mt-1.5 w-full font-mono text-xs">{{ old('access_notes', $installation->access_notes) }}</textarea>
                            <p class="mt-1 text-xs text-muted">Stored securely with AES-256 encryption. Only authorized admins can view this.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="delivery_notes" class="block text-sm font-medium text-navy-900">Delivery Notes</label>
                            <textarea id="delivery_notes" name="delivery_notes" rows="3" placeholder="Handover details, admin credentials sent to customer..." class="form-input mt-1.5 w-full">{{ old('delivery_notes', $installation->delivery_notes) }}</textarea>
                        </div>
                    </div>

                    @can('delivery.manage')
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                            <x-ui.button type="submit">Save Installation Details</x-ui.button>
                        </div>
                    @endcan
                </form>
            </div>

            {{-- Info Sidebar --}}
            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="font-semibold text-navy-900">Order & Customer</h2>
                    <div class="mt-4 text-sm space-y-3">
                        <div>
                            <span class="text-xs text-slate-400 block">Order</span>
                            <a href="{{ route('admin.orders.show', $installation->order) }}" class="font-bold text-brand-600 hover:underline">
                                {{ $installation->order?->order_number }}
                            </a>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Customer</span>
                            <span class="font-medium text-navy-900">{{ $installation->order?->customer?->name }}</span>
                            <div class="text-xs text-muted">{{ $installation->order?->customer?->phone }}</div>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Product</span>
                            <span class="text-navy-900">{{ $installation->product?->name ?? $installation->order?->items->first()?->description }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Created</span>
                            <span class="text-slate-600">{{ $installation->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        @if ($installation->completed_at)
                            <div>
                                <span class="text-xs text-slate-400 block">Completed On</span>
                                <span class="font-semibold text-success-700">{{ $installation->completed_at->format('M d, Y h:i A') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
