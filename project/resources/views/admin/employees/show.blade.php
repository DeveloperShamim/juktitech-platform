<x-layouts.admin title="Employee Profile">
    <div class="mx-auto max-w-5xl">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('admin.employees.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to employees</a>
                <h1 class="mt-1 flex flex-wrap items-center gap-3 text-2xl font-bold text-navy-900">
                    {{ $employee->name }}
                    @if ($employee->is_active)
                        <x-ui.badge tone="success">Active</x-ui.badge>
                    @else
                        <x-ui.badge tone="muted">Inactive</x-ui.badge>
                    @endif
                </h1>
                <p class="mt-1 text-[0.9375rem] text-muted">{{ collect([$employee->designation, $employee->department])->filter()->implode(' · ') ?: 'No designation yet' }}</p>
            </div>
            @if ($canChange)
                <div>
                    <x-ui.button :href="route('admin.employees.edit', $employee)" variant="secondary" icon="pencil">Edit Profile</x-ui.button>
                </div>
            @endif
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="font-semibold text-navy-900">Profile</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        <div>
                            <span class="text-xs text-slate-400 block">Login email</span>
                            <a href="mailto:{{ $employee->email }}" class="font-medium text-brand-600">{{ $employee->email }}</a>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Phone</span>
                            @if ($employee->phone)
                                <a href="tel:{{ $employee->phone }}" class="font-medium text-brand-600">{{ $employee->phone }}</a>
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Joined</span>
                            <span class="font-medium text-navy-900">{{ $employee->joined_on?->format('M d, Y') ?? 'Not set' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Address</span>
                            <span class="text-slate-700 leading-relaxed">{{ $employee->address ?: 'None' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Last login</span>
                            <span class="text-slate-700">{{ $employee->last_login_at ? $employee->last_login_at->format('M d, Y g:i A').' ('.$employee->last_login_at->diffForHumans().')' : 'Never' }}</span>
                        </div>
                    </div>
                </div>

                @if ($employee->notes)
                    <div class="card p-6">
                        <h2 class="text-xs font-semibold uppercase text-slate-400">Notes</h2>
                        <p class="mt-2 text-sm text-slate-700 whitespace-pre-line">{{ $employee->notes }}</p>
                    </div>
                @endif

                @if ($canChange && ! $isSelf)
                    <div class="card p-6">
                        <h2 class="font-semibold text-navy-900">Set a new password</h2>
                        <p class="mt-1 text-xs text-muted">Use this if they forgot it. They will be signed out of every browser.</p>
                        <form method="POST" action="{{ route('admin.employees.password', $employee) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PUT')
                            <div>
                                <label for="password" class="block text-sm font-medium text-navy-900">New password</label>
                                <input id="password" type="password" name="password" required minlength="10" autocomplete="new-password" class="form-input mt-1.5 w-full">
                                @error('password', 'password')
                                    <p class="mt-1 text-xs text-danger-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-navy-900">Type it again</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="10" autocomplete="new-password" class="form-input mt-1.5 w-full">
                            </div>
                            <label class="inline-flex items-center gap-2 text-sm text-navy-900">
                                <input type="checkbox" name="send_login_email" value="1" class="rounded border-slate-300 text-brand-600">
                                Email the new password to them
                            </label>
                            <div>
                                <x-ui.button type="submit" variant="secondary" size="sm">Set password</x-ui.button>
                            </div>
                        </form>
                    </div>

                    <div class="card p-6">
                        <h2 class="font-semibold text-navy-900">Remove employee</h2>
                        <p class="mt-1 text-xs text-muted">They can no longer log in. Their past activity stays, and you can restore them from the Removed list.</p>
                        <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" class="mt-4" x-data @submit="if (! window.confirm('Remove {{ e(addslashes($employee->name)) }}? They will not be able to log in.')) $event.preventDefault()">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="danger" size="sm">Remove</x-ui.button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="space-y-6 lg:col-span-2">
                <div class="card p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-semibold text-navy-900">Access</h2>
                        <x-ui.badge :tone="$employee->isSuperAdmin() ? 'navy' : 'neutral'">{{ $employee->getRoleNames()->first() ?? 'No role' }}</x-ui.badge>
                    </div>
                    <p class="mt-1 text-xs text-muted">
                        What this person can do, from their role.
                        @can('roles.manage')
                            <a href="{{ route('admin.roles.index') }}" class="font-medium text-brand-600 hover:text-brand-700">Change what roles can do</a>
                        @endcan
                    </p>
                    @if ($permissions->isEmpty())
                        <p class="mt-4 text-sm text-muted">No access yet. Give them a role so they can use the admin panel.</p>
                    @else
                        <ul class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                            @foreach ($permissions as $permission)
                                <li class="flex items-start gap-2 text-slate-700">
                                    <x-ui.icon name="check" class="mt-0.5 size-4 shrink-0 text-emerald-600" />
                                    {{ $permission }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="card overflow-hidden">
                    <div class="px-6 py-4 border-b border-line bg-surface/50">
                        <span class="font-semibold text-navy-900">Recent activity</span>
                    </div>
                    <div class="divide-y divide-line text-sm">
                        @forelse ($activity as $log)
                            <div class="flex items-start justify-between gap-4 px-6 py-3">
                                <span class="text-slate-700">{{ $log->description }}</span>
                                <span class="shrink-0 text-xs text-muted" title="{{ $log->created_at->format('M d, Y g:i A') }}">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="px-6 py-6 text-center text-muted">No activity yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
