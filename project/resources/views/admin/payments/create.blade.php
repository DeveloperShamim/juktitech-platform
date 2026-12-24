<x-layouts.admin title="Record Payment">
    <div class="mx-auto max-w-2xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.payments.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to payments</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">Record Payment</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.payments.store') }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf

            <div class="space-y-5">
                <div>
                    <label for="order_id" class="block text-sm font-medium text-navy-900">Select Order *</label>
                    <select id="order_id" name="order_id" required class="form-input mt-1.5 w-full">
                        <option value="">Select Order</option>
                        @foreach ($orders as $o)
                            <option value="{{ $o->id }}" @selected(old('order_id', $selectedOrderId) == $o->id)>
                                {{ $o->order_number }} · {{ $o->customer?->name }} (Total: ৳{{ number_format($o->total) }} · {{ $o->payment_status->label() }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="amount" class="block text-sm font-medium text-navy-900">Amount (BDT) *</label>
                        <input id="amount" type="number" name="amount" value="{{ old('amount') }}" min="1" required class="form-input mt-1.5 w-full">
                    </div>
                    <div>
                        <label for="method" class="block text-sm font-medium text-navy-900">Payment Method *</label>
                        <select id="method" name="method" required class="form-input mt-1.5 w-full">
                            @foreach ($methods as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('method') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="transaction_ref" class="block text-sm font-medium text-navy-900">Transaction ID / TrxID (Optional)</label>
                    <input id="transaction_ref" type="text" name="transaction_ref" value="{{ old('transaction_ref') }}" placeholder="e.g. 9J4K2L8Z" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="paid_at" class="block text-sm font-medium text-navy-900">Payment Date & Time</label>
                    <input id="paid_at" type="datetime-local" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="note" class="block text-sm font-medium text-navy-900">Note</label>
                    <textarea id="note" name="note" rows="2" placeholder="Sender mobile number or notes..." class="form-input mt-1.5 w-full">{{ old('note') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.payments.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Record Payment</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
