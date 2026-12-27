{{-- Folder list beside the inbox: $folder is the open one, $counts holds unread counts. --}}
<nav class="card p-2 lg:sticky lg:top-6" aria-label="Mail folders">
    @can('messages.manage')
        <a href="{{ route('admin.inbox.compose') }}" class="mb-2 flex h-10 items-center justify-center gap-2 rounded-xl bg-brand-600 text-sm font-medium text-white hover:bg-brand-700">
            <x-ui.icon name="pencil" class="size-4" /> Write email
        </a>
    @endcan
    <ul class="flex gap-1 overflow-x-auto lg:flex-col">
        @foreach (\App\Services\Inbox\Mailbox::FOLDERS as $key => $label)
            @php $active = ($folder ?? 'inbox') === $key; @endphp
            <li class="shrink-0">
                <a href="{{ route('admin.inbox.index', $key === 'inbox' ? [] : ['folder' => $key]) }}"
                   @class(['flex items-center justify-between gap-3 rounded-xl px-3 py-2 text-sm', 'bg-brand-50 font-semibold text-brand-700' => $active, 'text-slate-600 hover:bg-surface hover:text-navy-900' => ! $active])
                   @if ($active) aria-current="page" @endif>
                    <span>{{ $label }}</span>
                    @if (($counts[$key] ?? 0) > 0 && $key !== 'sent' && $key !== 'trash')
                        <span class="rounded-full bg-brand-600 px-2 py-0.5 text-xs font-semibold text-white">{{ $counts[$key] }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
    @can('settings.manage')
        <a href="{{ route('admin.inbox.settings') }}" class="mt-2 hidden items-center gap-2 rounded-xl px-3 py-2 text-xs text-muted hover:bg-surface hover:text-navy-900 lg:flex">
            <x-ui.icon name="settings" class="size-4" /> Mailbox settings
        </a>
    @endcan
</nav>
