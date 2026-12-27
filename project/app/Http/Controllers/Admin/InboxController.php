<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\Inbox\Mailbox;
use App\Services\Inbox\MailboxException;
use App\Support\InboxSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin > Inbox: read and answer the info@ mailbox without opening the mail host's webmail.
 */
class InboxController extends Controller
{
    private const PER_PAGE = 25;

    public function __construct(private Mailbox $mailbox) {}

    public function index(Request $request): View
    {
        $folder = $this->folder($request->query('folder'));
        $search = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));

        $messages = null;
        $counts = [];
        $error = null;

        if (InboxSettings::configured()) {
            try {
                $result = $this->mailbox->list($folder, $page, self::PER_PAGE, $search);
                $counts = $this->mailbox->unreadCounts();
                $messages = new LengthAwarePaginator($result['items'], $result['total'], self::PER_PAGE, $page, [
                    'path' => route('admin.inbox.index'),
                    'query' => array_filter(['folder' => $folder === 'inbox' ? null : $folder, 'q' => $search ?: null]),
                ]);
            } catch (MailboxException $e) {
                $error = $e->getMessage();
            }
        }

        return view('admin.inbox.index', [
            'configured' => InboxSettings::configured(),
            'address' => InboxSettings::get('address'),
            'folder' => $folder,
            'search' => $search,
            'messages' => $messages,
            'counts' => $counts,
            'error' => $error,
        ]);
    }

    public function show(string $folder, int $uid): View|RedirectResponse
    {
        try {
            $message = $this->mailbox->message($folder, $uid);
            $counts = $this->mailbox->unreadCounts();
        } catch (MailboxException $e) {
            return redirect()->route('admin.inbox.index', ['folder' => $folder])->with('error', $e->getMessage());
        }

        if ($message === null) {
            return redirect()->route('admin.inbox.index', ['folder' => $folder])->with('error', 'That message is no longer in this folder.');
        }

        return view('admin.inbox.show', [
            'folder' => $folder,
            'message' => $message,
            'counts' => $counts,
            'address' => InboxSettings::get('address'),
        ]);
    }

    public function attachment(string $folder, int $uid, int $index): Response
    {
        try {
            $file = $this->mailbox->attachment($folder, $uid, $index);
        } catch (MailboxException $e) {
            return redirect()->route('admin.inbox.show', [$folder, $uid])->with('error', $e->getMessage());
        }

        abort_if($file === null, 404);

        // Always download, never render: a file from a stranger must not run as a page on this site.
        return response($file['content'], 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => (new Response)->headers->makeDisposition('attachment', $file['name'], Str::ascii($file['name']) ?: 'attachment'),
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function compose(Request $request): View|RedirectResponse
    {
        $mode = in_array($request->query('mode'), ['reply', 'reply-all', 'forward'], true) ? $request->query('mode') : 'new';
        $draft = ['to' => '', 'cc' => '', 'subject' => '', 'body' => '', 'folder' => null, 'uid' => null, 'mode' => $mode];
        $original = null;

        if ($mode !== 'new') {
            $folder = $this->folder($request->query('folder'));
            $uid = (int) $request->query('uid');

            try {
                $original = $this->mailbox->message($folder, $uid);
            } catch (MailboxException $e) {
                return redirect()->route('admin.inbox.index', ['folder' => $folder])->with('error', $e->getMessage());
            }
            abort_if($original === null, 404);

            $draft['folder'] = $folder;
            $draft['uid'] = $uid;
            $own = strtolower((string) InboxSettings::get('address'));
            $subject = $original['subject'];

            if ($mode === 'forward') {
                $draft['subject'] = preg_match('/^(fwd?|fw):/i', $subject) ? $subject : 'Fwd: '.$subject;
            } else {
                $draft['subject'] = preg_match('/^re:/i', $subject) ? $subject : 'Re: '.$subject;
                // A reply to our own sent mail goes back to its first recipient.
                $draft['to'] = $original['from_email'] === $own && $original['to'] !== []
                    ? $original['to'][0]
                    : $original['reply_to'];

                if ($mode === 'reply-all') {
                    $others = collect([...$original['to'], ...$original['cc']])
                        ->reject(fn (string $a) => str_contains(strtolower($a), $own) || str_contains(strtolower($a), strtolower($draft['to'])))
                        ->unique()->values();
                    $draft['cc'] = $others->implode(', ');
                }
            }
        }

        return view('admin.inbox.compose', [
            'draft' => $draft,
            'original' => $original,
            'quote' => $original ? $this->quote($original, $mode) : null,
            'address' => InboxSettings::get('address'),
            'signature' => (string) InboxSettings::get('signature'),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'to' => ['required', 'string', 'max:2000'],
            'cc' => ['nullable', 'string', 'max:2000'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:50000'],
            'mode' => ['required', 'in:new,reply,reply-all,forward'],
            'folder' => ['nullable', 'in:'.implode(',', array_keys(Mailbox::FOLDERS))],
            'uid' => ['nullable', 'integer', 'min:1'],
            'include_original' => ['nullable', 'boolean'],
            'files' => ['nullable', 'array', 'max:10'],
            'files.*' => ['file', 'max:10240'],
        ]);

        $to = $this->addressList($validated['to']);
        $cc = $this->addressList($validated['cc'] ?? '');
        if ($to === null || $to === [] || $cc === null) {
            return back()->withInput()->withErrors(['to' => 'Check the email addresses: separate them with commas.']);
        }

        $mode = $validated['mode'];
        $original = null;
        $forwarded = [];

        try {
            if ($mode !== 'new' && ! empty($validated['folder']) && ! empty($validated['uid'])) {
                $original = $this->mailbox->message($validated['folder'], (int) $validated['uid']);
                if ($mode === 'forward' && $original !== null) {
                    foreach ($original['attachments'] as $attachment) {
                        $file = $this->mailbox->attachment($validated['folder'], (int) $validated['uid'], $attachment['index']);
                        if ($file !== null) {
                            $forwarded[] = $file;
                        }
                    }
                }
            }

            $text = rtrim($validated['body']);
            $signature = trim((string) InboxSettings::get('signature'));
            if ($signature !== '' && ! str_contains($text, $signature)) {
                $text .= "\n\n-- \n".$signature;
            }
            if ($original !== null && ($mode === 'forward' || $request->boolean('include_original'))) {
                $text .= "\n\n".$this->quote($original, $mode);
            }

            $this->mailbox->send([
                'to' => $to,
                'cc' => $cc,
                'subject' => $validated['subject'],
                'text' => $text,
                'html' => $this->toHtml($text),
                'in_reply_to' => $mode !== 'new' && $mode !== 'forward' ? ($original['message_id'] ?? null) : null,
                'references' => $mode !== 'new' && $mode !== 'forward' && $original
                    ? trim($original['references'].' '.$original['message_id'])
                    : null,
                'files' => $request->file('files', []),
                'forwarded' => $forwarded,
            ]);

            if (in_array($mode, ['reply', 'reply-all'], true) && $original !== null) {
                $this->mailbox->markAnswered($validated['folder'], (int) $validated['uid']);
            }
        } catch (MailboxException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        ActivityLog::record('inbox.send', 'Sent an email to '.implode(', ', $to).': '.Str::limit($validated['subject'], 80));

        return $original !== null
            ? redirect()->route('admin.inbox.show', [$validated['folder'], $validated['uid']])->with('success', 'Email sent to '.implode(', ', $to).'.')
            : redirect()->route('admin.inbox.index')->with('success', 'Email sent to '.implode(', ', $to).'.');
    }

    public function markUnread(string $folder, int $uid): RedirectResponse
    {
        try {
            $this->mailbox->markUnread($folder, $uid);
        } catch (MailboxException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.inbox.index', ['folder' => $folder === 'inbox' ? null : $folder])->with('success', 'Marked as unread.');
    }

    public function destroy(string $folder, int $uid): RedirectResponse
    {
        try {
            $this->mailbox->trash($folder, $uid);
        } catch (MailboxException $e) {
            return back()->with('error', $e->getMessage());
        }

        ActivityLog::record('inbox.delete', $folder === 'trash' ? 'Deleted an email for good' : 'Moved an email to Trash');

        return redirect()->route('admin.inbox.index', ['folder' => $folder === 'inbox' ? null : $folder])
            ->with('success', $folder === 'trash' ? 'Message deleted for good.' : 'Message moved to Trash.');
    }

    public function settings(): View
    {
        return view('admin.inbox.settings', [
            'settings' => InboxSettings::all(),
            'hasPassword' => InboxSettings::hasPassword(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address' => ['required', 'email', 'max:150'],
            'from_name' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'max:255'],
            'forget_password' => ['nullable', 'boolean'],
            'imap_host' => ['required', 'string', 'max:150', 'regex:/^[A-Za-z0-9.-]+$/'],
            'imap_port' => ['required', 'integer', 'between:1,65535'],
            'smtp_host' => ['required', 'string', 'max:150', 'regex:/^[A-Za-z0-9.-]+$/'],
            'smtp_port' => ['required', 'integer', 'between:1,65535'],
            'signature' => ['nullable', 'string', 'max:2000'],
        ]);

        InboxSettings::save(
            collect($validated)->except(['password', 'forget_password'])->all(),
            $validated['password'] ?? null,
            $request->boolean('forget_password'),
        );

        ActivityLog::record('inbox.settings', 'Updated the inbox mailbox settings');

        if (! InboxSettings::configured()) {
            return redirect()->route('admin.inbox.settings')->with('success', 'Saved. Add the mailbox password to start using the inbox.');
        }

        $check = $this->mailbox->check();
        $problems = array_filter([
            $check['imap'] ? 'Reading mail: '.$check['imap'] : null,
            $check['smtp'] ? 'Sending mail: '.$check['smtp'] : null,
        ]);

        return $problems === []
            ? redirect()->route('admin.inbox.index')->with('success', 'Saved. The inbox is connected to '.InboxSettings::get('address').'.')
            : redirect()->route('admin.inbox.settings')->with('error', 'Saved, but the connection test failed. '.implode(' ', $problems));
    }

    private function folder(mixed $folder): string
    {
        return is_string($folder) && array_key_exists($folder, Mailbox::FOLDERS) ? $folder : 'inbox';
    }

    /** @return list<string>|null null when an address is not valid */
    private function addressList(string $value): ?array
    {
        $addresses = [];
        foreach (preg_split('/[,;]+/', $value) as $piece) {
            $piece = trim($piece);
            if ($piece === '') {
                continue;
            }
            $email = preg_match('/<([^>]+)>\s*$/', $piece, $m) ? trim($m[1]) : $piece;
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return null;
            }
            $addresses[] = strtolower($email);
        }

        return array_values(array_unique($addresses));
    }

    /** @param array{from_name: string, from_email: string, date: mixed, subject: string, to: list<string>, text: ?string, html: ?string} $original */
    private function quote(array $original, string $mode): string
    {
        $body = $original['text'] ?? $this->htmlToText((string) $original['html']);
        $from = $original['from_name'] ? $original['from_name'].' <'.$original['from_email'].'>' : $original['from_email'];
        $date = $original['date']?->format('D, j M Y \a\t g:i A') ?? '';

        if ($mode === 'forward') {
            return "---------- Forwarded message ----------\n"
                ."From: {$from}\nDate: {$date}\nSubject: {$original['subject']}\nTo: ".implode(', ', $original['to'])."\n\n"
                .trim($body);
        }

        $quoted = collect(preg_split('/\r?\n/', trim($body)))->map(fn ($line) => '> '.$line)->implode("\n");

        return "On {$date}, {$from} wrote:\n{$quoted}";
    }

    private function htmlToText(string $html): string
    {
        $html = preg_replace('#<(script|style|head)[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<br\s*/?>|</p>|</div>|</tr>|</h[1-6]>|</li>#i', "\n", (string) $html);
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace("/\n{3,}/", "\n\n", preg_replace('/[ \t]+/', ' ', $text)));
    }

    private function toHtml(string $text): string
    {
        $lines = [];
        foreach (preg_split('/\r?\n/', $text) as $line) {
            $escaped = e($line);
            $lines[] = str_starts_with($line, '>')
                ? '<span style="color:#64748b">'.$escaped.'</span>'
                : $escaped;
        }

        return '<div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.5;color:#0f172a">'
            .implode("<br>\n", $lines).'</div>';
    }
}
