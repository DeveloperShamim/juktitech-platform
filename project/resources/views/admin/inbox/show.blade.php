<x-layouts.admin :title="$message['subject'] ?: 'Email'">
    <div class="mx-auto max-w-[84rem]">
        <a href="{{ route('admin.inbox.index', $folder === 'inbox' ? [] : ['folder' => $folder]) }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to {{ \App\Services\Inbox\Mailbox::FOLDERS[$folder] }}</a>

        <div class="mt-4 grid gap-6 lg:grid-cols-[13rem_1fr]">
            @include('admin.inbox._folders')

            <article class="card min-w-0 overflow-hidden">
                <header class="border-b border-line p-6">
                    <h1 class="text-xl font-bold text-navy-900 break-words">{{ $message['subject'] ?: '(no subject)' }}</h1>
                    <div class="mt-3 flex flex-col gap-1 text-sm sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 text-slate-600">
                            <p><span class="font-semibold text-navy-900">{{ $message['from_name'] ?: $message['from_email'] }}</span>
                                @if ($message['from_name'])<span class="text-muted">&lt;{{ $message['from_email'] }}&gt;</span>@endif
                            </p>
                            <p class="break-words text-xs text-muted">To: {{ implode(', ', $message['to']) ?: '—' }}</p>
                            @if ($message['cc'])
                                <p class="break-words text-xs text-muted">Cc: {{ implode(', ', $message['cc']) }}</p>
                            @endif
                            @if ($message['reply_to'] && $message['reply_to'] !== $message['from_email'])
                                <p class="text-xs text-muted">Reply to: {{ $message['reply_to'] }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 text-xs text-muted">{{ $message['date']?->format('M d, Y · h:i A') }}</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        @can('messages.manage')
                            <x-ui.button :href="route('admin.inbox.compose', ['mode' => 'reply', 'folder' => $folder, 'uid' => $message['uid']])" size="sm">Reply</x-ui.button>
                            @if (count($message['to']) + count($message['cc']) > 1)
                                <x-ui.button :href="route('admin.inbox.compose', ['mode' => 'reply-all', 'folder' => $folder, 'uid' => $message['uid']])" variant="secondary" size="sm">Reply all</x-ui.button>
                            @endif
                            <x-ui.button :href="route('admin.inbox.compose', ['mode' => 'forward', 'folder' => $folder, 'uid' => $message['uid']])" variant="secondary" size="sm">Forward</x-ui.button>
                            <form method="POST" action="{{ route('admin.inbox.unread', [$folder, $message['uid']]) }}">
                                @csrf
                                <x-ui.button type="submit" variant="ghost" size="sm">Mark unread</x-ui.button>
                            </form>
                        @endcan
                        @can('messages.delete')
                            <form method="POST" action="{{ route('admin.inbox.destroy', [$folder, $message['uid']]) }}"
                                  onsubmit="return confirm('{{ $folder === 'trash' ? 'Delete this email for good?' : 'Move this email to Trash?' }}')">
                                @csrf
                                @method('DELETE')
                                <x-ui.button type="submit" variant="ghost" size="sm" icon-left="trash">{{ $folder === 'trash' ? 'Delete for good' : 'Delete' }}</x-ui.button>
                            </form>
                        @endcan
                    </div>
                </header>

                <div class="p-6">
                    @if ($message['html'])
                        {{-- The email's own HTML runs in a locked-down frame: no scripts, no access to the admin page. --}}
                        <iframe title="Email content" class="h-[70vh] w-full rounded-xl bg-white ring-1 ring-line"
                                sandbox="allow-popups allow-popups-to-escape-sandbox"
                                referrerpolicy="no-referrer"
                                srcdoc="{{ '<!DOCTYPE html><html><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="script-src \'none\'; object-src \'none\'; form-action \'none\'"><base target="_blank"><style>body{font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;color:#0f172a;margin:12px;word-wrap:break-word}img{max-width:100%;height:auto}</style></head><body>'.$message['html'].'</body></html>' }}"></iframe>
                    @else
                        <div class="whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-700">{{ $message['text'] ?: '(This email has no text.)' }}</div>
                    @endif

                    @if ($message['attachments'])
                        <div class="mt-6 border-t border-line pt-4">
                            <h2 class="text-xs font-medium uppercase text-slate-400">Attachments ({{ count($message['attachments']) }})</h2>
                            <ul class="mt-2 flex flex-wrap gap-2">
                                @foreach ($message['attachments'] as $file)
                                    <li>
                                        <a href="{{ route('admin.inbox.attachment', [$folder, $message['uid'], $file['index']]) }}"
                                           class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-navy-900 ring-1 ring-line hover:bg-surface">
                                            <x-ui.icon name="file" class="size-4 text-slate-400" />
                                            <span class="max-w-[16rem] truncate">{{ $file['name'] }}</span>
                                            @if ($file['size'])
                                                <span class="text-xs text-muted">{{ \Illuminate\Support\Number::fileSize($file['size']) }}</span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </article>
        </div>
    </div>
</x-layouts.admin>
