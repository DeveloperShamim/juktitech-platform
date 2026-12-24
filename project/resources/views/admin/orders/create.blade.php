<x-layouts.admin title="Create Order">
    <div class="mx-auto max-w-3xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to orders</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">Create Order</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.orders.store') }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="customer_id" class="block text-sm font-medium text-navy-900">Customer *</label>
                    <select id="customer_id" name="customer_id" required class="form-input mt-1.5 w-full">
                        <option value="">Select Customer</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>
                                {{ $c->name }} ({{ $c->phone }}) {{ $c->business_name ? "· {$c->business_name}" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="source" class="block text-sm font-medium text-navy-900">Order Source *</label>
                    <select id="source" name="source" required class="form-input mt-1.5 w-full">
                        @foreach ($sources as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('source') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="package_id" class="block text-sm font-medium text-navy-900">Pricing Package (Optional)</label>
                    <select id="package_id" name="package_id" class="form-input mt-1.5 w-full">
                        <option value="">None / Custom</option>
                        @foreach ($packages as $pkg)
                            <option value="{{ $pkg->id }}" @selected(old('package_id') == $pkg->id)>{{ $pkg->name }} (৳{{ number_format($pkg->price) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-navy-900">Item Description *</label>
                    <input id="description" type="text" name="description" value="{{ old('description') }}" required placeholder="e.g. E-commerce Software · Business Package" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="unit_price" class="block text-sm font-medium text-navy-900">Unit Price (BDT) *</label>
                    <input id="unit_price" type="number" name="unit_price" value="{{ old('unit_price') }}" min="0" required class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-navy-900">Quantity *</label>
                    <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="discount" class="block text-sm font-medium text-navy-900">Discount (BDT)</label>
                    <input id="discount" type="number" name="discount" value="{{ old('discount', 0) }}" min="0" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="product_id" class="block text-sm font-medium text-navy-900">Product Link (Optional)</label>
                    <select id="product_id" name="product_id" class="form-input mt-1.5 w-full">
                        <option value="">Select Product</option>
                        @foreach ($products as $prod)
                            <option value="{{ $prod->id }}" @selected(old('product_id') == $prod->id)>{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="scope_notes" class="block text-sm font-medium text-navy-900">Scope Notes</label>
                    <textarea id="scope_notes" name="scope_notes" rows="3" placeholder="Agreed scope, features, delivery commitments..." class="form-input mt-1.5 w-full">{{ old('scope_notes') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="admin_notes" class="block text-sm font-medium text-navy-900">Internal Admin Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="2" placeholder="Private internal notes..." class="form-input mt-1.5 w-full">{{ old('admin_notes') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.orders.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Create Order</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
