<x-layouts.admin title="Inbox">
    <div class="mx-auto max-w-[84rem]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy-900">Inbox</h1>
                <p class="mt-1 text-[0.9375rem] text-muted">Read and answer email sent to {{ $address }}.</p>
            </div>
            @can('settings.manage')
                <x-ui.button :href="route('admin.inbox.settings')" variant="secondary" size="sm" icon-left="settings">Mailbox settings</x-ui.button>
            @endcan
        </div>

        @if (! $configured)
            <div class="card mt-6 p-8 text-center">
                <x-ui.icon name="mail" class="mx-auto size-10 text-brand-600" />
                <h2 class="mt-3 text-lg font-bold text-navy-900">Connect the mailbox</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-muted">Type the password of {{ $address }} once in Mailbox settings, and its mail shows up here.</p>
                @can('settings.manage')
                    <div class="mt-5">
                        <x-ui.button :href="route('admin.inbox.settings')">Open Mailbox settings</x-ui.button>
                    </div>
                @else
                    <p class="mt-4 text-sm text-muted">Ask a Super Admin to add it.</p>
                @endcan
            </div>
        @else
            <div class="mt-6 grid gap-6 lg:grid-cols-[13rem_1fr]">
                @include('admin.inbox._folders')

                <div class="min-w-0">
                    <form method="GET" action="{{ route('admin.inbox.index') }}" class="card flex gap-2 p-3">
                        @if ($folder !== 'inbox')
                            <input type="hidden" name="folder" value="{{ $folder }}">
                        @endif
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search {{ strtolower(\App\Services\Inbox\Mailbox::FOLDERS[$folder]) }}..." class="form-input w-full" aria-label="Search mail">
                        <x-ui.button type="submit" variant="secondary" size="sm">Search</x-ui.button>
                        @if ($search !== '')
                            <a href="{{ route('admin.inbox.index', $folder === 'inbox' ? [] : ['folder' => $folder]) }}" class="self-center px-2 text-sm text-slate-500 hover:text-navy-900">Clear</a>
                        @endif
                    </form>

                    @if ($error)
                        <div class="mt-4 rounded-xl bg-danger-50 p-4 text-sm font-medium text-danger-600 ring-1 ring-red-200" role="alert">
                            {{ $error }}
                            @can('settings.manage')
                                <a href="{{ route('admin.inbox.settings') }}" class="ml-1 underline">Check Mailbox settings</a>
                            @endcan
                        </div>
                    @elseif ($messages)
                        <div class="card mt-4 overflow-hidden">
                            <ul class="divide-y divide-line">
                                @forelse ($messages as $mail)
                                    @php $who = $folder === 'sent' ? 'To: '.($mail['to'] ?: '—') : ($mail['from_name'] ?: $mail['from_email']); @endphp
                                    <li>
                                        <a href="{{ route('admin.inbox.show', [$folder, $mail['uid']]) }}"
                                           @class(['flex items-start gap-4 px-5 py-3.5 hover:bg-surface/60', 'bg-brand-50/40' => ! $mail['seen']])>
                                            <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-brand-600' => ! $mail['seen'], 'bg-transparent' => $mail['seen']])>
                                                <span class="sr-only">{{ $mail['seen'] ? '' : 'Unread' }}</span>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="flex items-baseline justify-between gap-3">
                                                    <span @class(['truncate text-sm text-navy-900', 'font-semibold' => ! $mail['seen']])>{{ $who }}</span>
                                                    <span class="shrink-0 text-xs text-muted" title="{{ $mail['date']?->format('M d, Y · h:i A') }}">
                                                        {{ $mail['date'] ? ($mail['date']->isToday() ? $mail['date']->format('h:i A') : $mail['date']->format('M d')) : '' }}
                                                    </span>
                                                </span>
                                                <span @class(['mt-0.5 block truncate text-sm', 'font-semibold text-navy-900' => ! $mail['seen'], 'text-slate-600' => $mail['seen']])>
                                                    @if ($mail['answered'])
                                                        <span class="text-xs font-normal text-success-700">Replied ·</span>
                                                    @endif
                                                    {{ $mail['subject'] ?: '(no subject)' }}
                                                </span>
                                            </span>
                                        </a>
                                    </li>
                                @empty
                                    <li class="px-6 py-12 text-center text-sm text-muted">
                                        {{ $search !== '' ? 'No messages match your search.' : 'No messages in this folder.' }}
                                    </li>
                                @endforelse
                            </ul>
                            @if ($messages->hasPages())
                                <div class="border-t border-line px-5 py-3">
                                    {{ $messages->links() }}
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</x-layouts.admin>
