<x-layouts.admin title="Roles & Access">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('admin.employees.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to employees</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">Roles &amp; Access</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Each employee has one role. A role decides which admin pages they can open and what they can change.</p>
            </div>
            <div>
                <x-ui.button :href="route('admin.roles.create')" icon="plus">New Role</x-ui.button>
            </div>
        </div>

        <div class="card mt-6 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface border-b border-line text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Role</th>
                            <th class="px-6 py-3.5">Access</th>
                            <th class="px-6 py-3.5 text-center">Employees</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($roles as $role)
                            @php($isSuper = $role->name === \App\Models\User::SUPER_ADMIN)
                            <tr class="hover:bg-surface/50">
                                <td class="px-6 py-4 font-semibold text-navy-900 whitespace-nowrap">{{ $role->name }}</td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $isSuper ? 'Everything, always' : $role->permissions_count.' of '.$totalPermissions.' permissions' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.employees.index', ['role' => $role->name]) }}" class="font-semibold text-navy-900 hover:text-brand-600">{{ $role->users_count }}</a>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="text-sm font-medium text-brand-600 hover:text-brand-800">{{ $isSuper ? 'View' : 'Edit' }}</a>
                                        @if (! $isSuper && $role->users_count === 0)
                                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="inline" x-data @submit="if (! window.confirm('Delete this role?')) $event.preventDefault()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm font-medium text-danger-600 hover:text-red-700">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
