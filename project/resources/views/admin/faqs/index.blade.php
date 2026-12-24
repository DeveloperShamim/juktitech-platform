<x-layouts.admin title="FAQs">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Frequently Asked Questions</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Manage question and answer items for the website.</p>
            </div>
            @can('content.manage')
                <div>
                    <x-ui.button :href="route('admin.faqs.create')">Add FAQ</x-ui.button>
                </div>
            @endcan
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mt-6 overflow-hidden">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-sm">
                    <thead class="text-xs font-medium text-muted bg-surface/40">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Question</th>
                            <th scope="col" class="px-6 py-3.5">Group</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($faqs as $faq)
                            <tr class="hover:bg-surface/60">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-navy-900">{{ $faq->question }}</div>
                                    <div class="text-xs text-muted truncate max-w-lg mt-0.5">{{ $faq->answer }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 capitalize">{{ $faq->group }}</td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$faq->is_active ? 'success' : 'neutral'">
                                        {{ $faq->is_active ? 'Active' : 'Inactive' }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @can('content.manage')
                                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-slate-400 hover:text-navy-900" title="Edit">
                                                <x-ui.icon name="pencil" class="size-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Delete this FAQ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-danger-600" title="Delete">
                                                    <x-ui.icon name="trash" class="size-4" />
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-muted">
                                    No FAQs added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
