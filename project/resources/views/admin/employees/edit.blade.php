<x-layouts.admin title="Edit Employee">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.employees.show', $employee) }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to profile</a>
        <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit Employee: {{ $employee->name }}</h1>

        <form method="POST" action="{{ route('admin.employees.update', $employee) }}" class="card mt-6 p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            @include('admin.employees._form', ['employee' => $employee, 'roles' => $roles, 'isSelf' => $isSelf])

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.employees.show', $employee) }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Changes</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
