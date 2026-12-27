@php
    $titles = ['new' => 'Write email', 'reply' => 'Reply', 'reply-all' => 'Reply all', 'forward' => 'Forward'];
    $body = old('body', $signature !== '' ? "\n\n-- \n".$signature : '');
@endphp
<x-layouts.admin :title="$titles[$draft['mode']]">
    <div class="mx-auto max-w-3xl">
        @if ($original)
            <a href="{{ route('admin.inbox.show', [$draft['folder'], $draft['uid']]) }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to the email</a>
        @else
            <a href="{{ route('admin.inbox.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to Inbox</a>
        @endif
        <h1 class="mt-1 text-2xl font-bold text-navy-900">{{ $titles[$draft['mode']] }}</h1>
        <p class="mt-1 text-[0.9375rem] text-muted">Sent from {{ $address }}. A copy is kept in Sent.</p>

        <form method="POST" action="{{ route('admin.inbox.send') }}" enctype="multipart/form-data" class="card mt-6 space-y-5 p-6">
            @csrf
            <input type="hidden" name="mode" value="{{ $draft['mode'] }}">
            @if ($original)
                <input type="hidden" name="folder" value="{{ $draft['folder'] }}">
                <input type="hidden" name="uid" value="{{ $draft['uid'] }}">
            @endif

            <div>
                <label for="to" class="block text-sm font-medium text-navy-900">To</label>
                <input id="to" name="to" type="text" required value="{{ old('to', $draft['to']) }}" placeholder="name@example.com"
                       @error('to') aria-invalid="true" aria-describedby="to-error" @enderror
                       class="form-input mt-1.5 w-full @error('to') !border-danger-600 @enderror">
                @error('to')<p id="to-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="cc" class="block text-sm font-medium text-navy-900">Cc <span class="font-normal text-muted">(optional, separate with commas)</span></label>
                <input id="cc" name="cc" type="text" value="{{ old('cc', $draft['cc']) }}" class="form-input mt-1.5 w-full">
            </div>
            <div>
                <label for="subject" class="block text-sm font-medium text-navy-900">Subject</label>
                <input id="subject" name="subject" type="text" required maxlength="255" value="{{ old('subject', $draft['subject']) }}"
                       class="form-input mt-1.5 w-full @error('subject') !border-danger-600 @enderror">
                @error('subject')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="body" class="block text-sm font-medium text-navy-900">Message</label>
                <textarea id="body" name="body" rows="12" required autofocus class="form-input mt-1.5 w-full @error('body') !border-danger-600 @enderror">{{ $body }}</textarea>
                @error('body')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>

            @if ($quote)
                <div>
                    @if ($draft['mode'] === 'forward')
                        <p class="text-sm font-medium text-navy-900">Forwarded email{{ $original['attachments'] ? ' and its '.count($original['attachments']).' attachment(s)' : '' }}</p>
                    @else
                        <label class="inline-flex items-center gap-2 text-sm text-navy-900">
                            <input type="hidden" name="include_original" value="0">
                            <input type="checkbox" name="include_original" value="1" @checked(old('include_original', '1') === '1') class="rounded border-line text-brand-600">
                            Include the original email below my reply
                        </label>
                    @endif
                    <pre class="mt-2 max-h-56 overflow-auto whitespace-pre-wrap break-words rounded-xl bg-surface p-4 font-sans text-xs text-slate-600">{{ $quote }}</pre>
                </div>
            @endif

            <div>
                <label for="files" class="block text-sm font-medium text-navy-900">Attach files <span class="font-normal text-muted">(optional, up to 10 MB each)</span></label>
                <input id="files" name="files[]" type="file" multiple class="mt-1.5 block w-full text-sm text-slate-600 file:mr-3 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-brand-700">
                @error('files.*')<p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-2 border-t border-line pt-5">
                <x-ui.button type="submit">Send</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
