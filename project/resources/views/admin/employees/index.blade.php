<x-layouts.admin title="Employees">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Employees</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Your team's profiles, admin logins and what each person can access.</p>
            </div>
            <div class="flex items-center gap-3">
                @can('roles.manage')
                    <x-ui.button :href="route('admin.roles.index')" variant="secondary">Roles &amp; Access</x-ui.button>
                @endcan
                <x-ui.button :href="route('admin.employees.create')" icon="plus">Add Employee</x-ui.button>
            </div>
        </div>

        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.employees.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone, designation..." class="form-input flex-1">
                <select name="role" class="form-input sm:w-auto" aria-label="Role">
                    <option value="">All roles</option>
                    @foreach ($roles as $roleName)
                        <option value="{{ $roleName }}" @selected(request('role') === $roleName)>{{ $roleName }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-input sm:w-auto" aria-label="Status">
                    <option value="current" @selected($status === 'current')>Active and inactive</option>
                    <option value="active" @selected($status === 'active')>Active ({{ $counts['active'] }})</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive ({{ $counts['inactive'] }})</option>
                    <option value="removed" @selected($status === 'removed')>Removed</option>
                </select>
                <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
                @if (request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.employees.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                @endif
            </form>
        </div>

        <div class="card mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface border-b border-line text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Employee</th>
                            <th class="px-6 py-3.5">Designation</th>
                            <th class="px-6 py-3.5">Role</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Last login</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($employees as $employee)
                            @php($canChange = ! $employee->isSuperAdmin() || auth()->user()->isSuperAdmin())
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex size-8 items-center justify-center rounded-full bg-navy-900 text-xs font-semibold text-white">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($employee->name, 0, 1)) }}</span>
                                        <div>
                                            @if ($employee->trashed())
                                                <span class="font-semibold text-navy-900">{{ $employee->name }}</span>
                                            @else
                                                <a href="{{ route('admin.employees.show', $employee) }}" class="font-semibold text-navy-900 hover:text-brand-600">{{ $employee->name }}</a>
                                            @endif
                                            <div class="text-xs text-muted">{{ $employee->originalEmail() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $employee->designation ?: '—' }}
                                    @if ($employee->department)
                                        <div class="text-xs text-muted">{{ $employee->department }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$employee->isSuperAdmin() ? 'navy' : 'neutral'">{{ $employee->getRoleNames()->first() ?? 'No role' }}</x-ui.badge>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($employee->trashed())
                                        <x-ui.badge tone="danger">Removed</x-ui.badge>
                                    @elseif ($employee->is_active)
                                        <x-ui.badge tone="success">Active</x-ui.badge>
                                    @else
                                        <x-ui.badge tone="muted">Inactive</x-ui.badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-muted whitespace-nowrap">
                                    {{ $employee->last_login_at ? $employee->last_login_at->diffForHumans() : 'Never' }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if ($employee->trashed())
                                        @if ($canChange)
                                            <form method="POST" action="{{ route('admin.employees.restore', $employee->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="text-sm font-medium text-brand-600 hover:text-brand-700">Restore</button>
                                            </form>
                                        @endif
                                    @else
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('admin.employees.show', $employee) }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">View</a>
                                            @if ($canChange)
                                                <a href="{{ route('admin.employees.edit', $employee) }}" class="text-sm font-medium text-slate-600 hover:text-navy-900">Edit</a>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-muted">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="border-t border-line p-4">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
