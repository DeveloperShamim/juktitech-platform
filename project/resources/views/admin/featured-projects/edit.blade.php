<x-layouts.admin title="Edit Featured Project">
    <div class="mx-auto max-w-3xl">
        <div>
            <a href="{{ route('admin.featured-projects.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to featured projects</a>
            <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit Featured Project</h1>
        </div>

        <form method="POST" action="{{ route('admin.featured-projects.update', $project) }}" enctype="multipart/form-data" class="card mt-6 space-y-6 p-6">
            @csrf
            @method('PUT')
            @include('admin.featured-projects._form')

            <div class="flex items-center justify-end gap-3 border-t border-line pt-4">
                <a href="{{ route('admin.featured-projects.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Changes</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
