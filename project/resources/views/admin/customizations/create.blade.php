<x-layouts.admin title="New Custom Request">
    <div class="mx-auto max-w-2xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.customizations.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to customizations</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">New Custom Request</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.customizations.store') }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf

            <div class="space-y-5">
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-navy-900">Customer *</label>
                    <select id="customer_id" name="customer_id" required class="form-input mt-1.5 w-full">
                        <option value="">Select Customer</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }} ({{ $c->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="order_id" class="block text-sm font-medium text-navy-900">Associated Order (Optional)</label>
                    <select id="order_id" name="order_id" class="form-input mt-1.5 w-full">
                        <option value="">None</option>
                        @foreach ($orders as $o)
                            <option value="{{ $o->id }}" @selected(old('order_id') == $o->id)>{{ $o->order_number }} · {{ $o->customer?->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-navy-900">Request Title *</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Integrate Custom Courier API" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="requirements" class="block text-sm font-medium text-navy-900">Requirements Details *</label>
                    <textarea id="requirements" name="requirements" rows="5" required placeholder="Describe what the client requested..." class="form-input mt-1.5 w-full">{{ old('requirements') }}</textarea>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="quoted_amount" class="block text-sm font-medium text-navy-900">Quoted Amount (BDT)</label>
                        <input id="quoted_amount" type="number" name="quoted_amount" value="{{ old('quoted_amount') }}" min="0" placeholder="e.g. 5000" class="form-input mt-1.5 w-full">
                    </div>
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-navy-900">Target Delivery Date</label>
                        <input id="due_date" type="date" name="due_date" value="{{ old('due_date') }}" class="form-input mt-1.5 w-full">
                    </div>
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-navy-900">Assign To</label>
                    <select id="assigned_to" name="assigned_to" class="form-input mt-1.5 w-full">
                        <option value="">Unassigned</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}" @selected(old('assigned_to') == $admin->id)>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.customizations.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Create Request</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
