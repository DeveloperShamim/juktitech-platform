<x-layouts.admin title="Edit Tool">
    <div class="mx-auto max-w-3xl">
        <div>
            <a href="{{ route('admin.tech-stack.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to tools strip</a>
            <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit Tool</h1>
        </div>

        <form method="POST" action="{{ route('admin.tech-stack.update', $item) }}" enctype="multipart/form-data" class="card mt-6 space-y-6 p-6">
            @csrf
            @method('PUT')
            @include('admin.tech-stack._form')

            <div class="flex items-center justify-end gap-3 border-t border-line pt-4">
                <a href="{{ route('admin.tech-stack.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Changes</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
