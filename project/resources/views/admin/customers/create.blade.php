<x-layouts.admin title="Add Customer">
    <div class="mx-auto max-w-2xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.customers.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to customers</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">Add Customer</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.customers.store') }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-navy-900">Customer Name *</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="business_name" class="block text-sm font-medium text-navy-900">Business Name</label>
                    <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-navy-900">Phone Number *</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required placeholder="017xxxxxxxx" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-navy-900">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input mt-1.5 w-full">
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="block text-sm font-medium text-navy-900">Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Street address, city" class="form-input mt-1.5 w-full">
                </div>

                <div class="sm:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-navy-900">Internal Notes</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Preferences, previous discussions..." class="form-input mt-1.5 w-full">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.customers.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Customer</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
