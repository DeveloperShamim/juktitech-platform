<x-layouts.admin title="Contact Messages">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Contact Messages</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Inquiries and messages submitted from the public contact page.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-700 ring-1 ring-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="card mt-6 p-4">
            <form method="GET" action="{{ route('admin.messages.index') }}" class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search messages by name, email, text..." class="form-input w-full">
                </div>
                <div>
                    <select name="status" class="form-input w-full">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3 flex justify-end gap-2">
                    <x-ui.button type="submit" variant="secondary" size="sm">Filter</x-ui.button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 self-center hover:text-navy-900">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="card mt-6 overflow-hidden">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[40rem] text-left text-sm">
                    <thead class="text-xs font-medium text-muted bg-surface/40">
                        <tr>
                            <th scope="col" class="px-6 py-3.5">Sender</th>
                            <th scope="col" class="px-6 py-3.5">Subject</th>
                            <th scope="col" class="px-6 py-3.5">Status</th>
                            <th scope="col" class="px-6 py-3.5">Date</th>
                            <th scope="col" class="px-6 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($messages as $msg)
                            <tr class="hover:bg-surface/60 {{ $msg->status->value === 'new' ? 'font-semibold' : '' }}">
                                <td class="px-6 py-4">
                                    <div class="text-navy-900">{{ $msg->name }}</div>
                                    <div class="text-xs text-muted font-normal">{{ $msg->email ?: $msg->phone }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-700 max-w-sm truncate">
                                    {{ $msg->subject ?: 'Inquiry' }}
                                    <span class="text-xs text-muted font-normal block truncate">{{ $msg->message }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <x-ui.badge :tone="$msg->status->tone()">
                                        {{ $msg->status->label() }}
                                    </x-ui.badge>
                                </td>
                                <td class="px-6 py-4 text-xs text-muted">{{ $msg->created_at?->diffForHumans() }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.messages.show', $msg) }}" class="text-slate-400 hover:text-navy-900" title="View">
                                            <x-ui.icon name="eye" class="size-4" />
                                        </a>
                                        @can('messages.delete')
                                            <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Delete this message?')">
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
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-muted">
                                    No contact messages received yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($messages->hasPages())
                <div class="border-t border-line p-4">
                    {{ $messages->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
