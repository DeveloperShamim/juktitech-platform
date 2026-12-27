<x-layouts.admin title="Add Employee">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.employees.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to employees</a>
        <h1 class="mt-1 text-2xl font-bold text-navy-900">Add Employee</h1>

        <form method="POST" action="{{ route('admin.employees.store') }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf

            @include('admin.employees._form', ['employee' => null, 'roles' => $roles])

            <div class="border-t border-line pt-6">
                <h2 class="font-semibold text-navy-900">Password</h2>
                <p class="mt-1 text-sm text-muted">At least 10 characters. They can change it later from My account.</p>
                <div class="mt-4 grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-medium text-navy-900">Password *</label>
                        <input id="password" type="password" name="password" required minlength="10" autocomplete="new-password" class="form-input mt-1.5 w-full">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-navy-900">Type it again *</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="10" autocomplete="new-password" class="form-input mt-1.5 w-full">
                    </div>
                </div>
                <label class="mt-4 inline-flex items-center gap-2 text-sm text-navy-900">
                    <input type="checkbox" name="send_login_email" value="1" @checked(old('send_login_email')) class="rounded border-slate-300 text-brand-600">
                    Email the login link, email and password to this person
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.employees.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Add Employee</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
