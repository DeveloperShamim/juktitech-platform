{{-- Shared by create and edit. Expects $employee (or null), $roles and optional $isSelf. --}}
@php($isSelf = $isSelf ?? false)
<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-navy-900">Full name *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $employee?->name) }}" required maxlength="100" class="form-input mt-1.5 w-full">
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-navy-900">Login email *</label>
        <input id="email" type="email" name="email" value="{{ old('email', $employee?->email) }}" required maxlength="150" class="form-input mt-1.5 w-full">
    </div>

    <div>
        <label for="phone" class="block text-sm font-medium text-navy-900">Phone</label>
        <input id="phone" type="tel" name="phone" value="{{ old('phone', $employee?->phone) }}" maxlength="20" class="form-input mt-1.5 w-full">
    </div>

    <div>
        <label for="joined_on" class="block text-sm font-medium text-navy-900">Joining date</label>
        <input id="joined_on" type="date" name="joined_on" value="{{ old('joined_on', $employee?->joined_on?->format('Y-m-d')) }}" class="form-input mt-1.5 w-full">
    </div>

    <div>
        <label for="designation" class="block text-sm font-medium text-navy-900">Designation</label>
        <input id="designation" type="text" name="designation" value="{{ old('designation', $employee?->designation) }}" maxlength="100" placeholder="e.g. Sales Executive" class="form-input mt-1.5 w-full">
    </div>

    <div>
        <label for="department" class="block text-sm font-medium text-navy-900">Department</label>
        <input id="department" type="text" name="department" value="{{ old('department', $employee?->department) }}" maxlength="100" placeholder="e.g. Sales" class="form-input mt-1.5 w-full">
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="block text-sm font-medium text-navy-900">Address</label>
        <input id="address" type="text" name="address" value="{{ old('address', $employee?->address) }}" maxlength="255" class="form-input mt-1.5 w-full">
    </div>

    <div class="sm:col-span-2">
        <label for="notes" class="block text-sm font-medium text-navy-900">Internal notes</label>
        <textarea id="notes" name="notes" rows="3" maxlength="2000" class="form-input mt-1.5 w-full">{{ old('notes', $employee?->notes) }}</textarea>
    </div>
</div>

<div class="border-t border-line pt-6">
    <h2 class="font-semibold text-navy-900">Admin access</h2>
    @if ($isSelf)
        <p class="mt-1 text-sm text-muted">This is your own account, so you can't change your own role or turn off your own access. Ask another Super Admin if that needs to change.</p>
        <p class="mt-3 text-sm"><span class="text-slate-400">Role:</span> <span class="font-medium text-navy-900">{{ $employee->getRoleNames()->first() ?? 'No role' }}</span></p>
    @else
        <div class="mt-4 grid gap-6 sm:grid-cols-2 sm:items-end">
            <div>
                <label for="role" class="block text-sm font-medium text-navy-900">Role *</label>
                <select id="role" name="role" required class="form-input mt-1.5 w-full">
                    <option value="">Choose a role</option>
                    @foreach ($roles as $roleName)
                        <option value="{{ $roleName }}" @selected(old('role', $employee?->getRoleNames()->first()) === $roleName)>{{ $roleName }}</option>
                    @endforeach
                </select>
                @can('roles.manage')
                    <p class="mt-1.5 text-xs text-muted">The role decides which pages they can open. <a href="{{ route('admin.roles.index') }}" class="font-medium text-brand-600 hover:text-brand-700">See what each role can do</a>.</p>
                @endcan
            </div>
            <div class="pb-3">
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-navy-900">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee?->is_active ?? true)) class="rounded border-slate-300 text-brand-600">
                    Active: this person can log in
                </label>
            </div>
        </div>
    @endif
</div>
