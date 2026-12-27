<x-layouts.admin title="{{ $locked ? 'Super Admin Role' : 'Edit Role' }}">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('admin.roles.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to roles</a>
        <h1 class="mt-1 text-2xl font-bold text-navy-900">{{ $locked ? $role->name : 'Edit Role: '.$role->name }}</h1>
        <p class="mt-1 text-[0.9375rem] text-muted">{{ $role->users_count }} {{ \Illuminate\Support\Str::plural('employee', $role->users_count) }} with this role. Changes apply to them right away.</p>

        <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')
            @include('admin.roles._form', ['role' => $role])

            @unless ($locked)
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                    <a href="{{ route('admin.roles.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                    <x-ui.button type="submit">Save Role</x-ui.button>
                </div>
            @endunless
        </form>
    </div>
</x-layouts.admin>
