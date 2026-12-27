<?php

namespace App\Services\Inbox;

use App\Support\InboxSettings;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use IMAP\Connection;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Throwable;

/**
 * Mailbox over PHP's imap extension (reading) and Symfony's SMTP transport (sending).
 * Connection details come from Admin > Inbox > Mailbox settings.
 */
class ImapMailbox implements Mailbox
{
    /** Folder names servers commonly use, matched against the last part of each folder's name. */
    private const FOLDER_NAMES = [
        'sent' => ['sent', 'sent items', 'sent messages', 'sent mail'],
        'junk' => ['junk', 'spam', 'junk e-mail', 'junk email', 'bulk mail'],
        'trash' => ['trash', 'deleted items', 'deleted messages', 'bin'],
    ];

    private ?Connection $connection = null;

    /** @var array<string, string>|null folder key => full mailbox name on the server */
    private ?array $folderPaths = null;

    private ?string $openFolder = null;

    public function unreadCounts(): array
    {
        $counts = [];
        foreach (array_keys(self::FOLDERS) as $key) {
            $path = $this->folderPath($key, false);
            if ($path === null) {
                continue;
            }
            $status = @imap_status($this->connect(), $this->server().$path, SA_UNSEEN);
            $counts[$key] = $status ? (int) $status->unseen : 0;
        }
        $this->clearImapErrors();

        return $counts;
    }

    public function list(string $folder, int $page = 1, int $perPage = 25, ?string $search = null): array
    {
        $imap = $this->open($folder);

        $criteria = 'ALL';
        $search = trim((string) $search);
        if ($search !== '') {
            $criteria = 'TEXT "'.addcslashes($search, '"\\').'"';
        }

        $uids = @imap_search($imap, $criteria, SE_UID, 'UTF-8') ?: [];
        $this->clearImapErrors();
        rsort($uids);

        $pageUids = array_slice($uids, max(0, ($page - 1) * $perPage), $perPage);
        $items = [];

        if ($pageUids !== []) {
            $overview = @imap_fetch_overview($imap, implode(',', $pageUids), FT_UID) ?: [];
            $byUid = [];
            foreach ($overview as $row) {
                $from = $this->parseAddressList($row->from ?? '');
                $to = $this->parseAddressList($row->to ?? '');
                $byUid[(int) $row->uid] = [
                    'uid' => (int) $row->uid,
                    'subject' => $this->decodeHeader($row->subject ?? ''),
                    'from_name' => $from[0]['name'] ?? '',
                    'from_email' => $from[0]['email'] ?? '',
                    'to' => implode(', ', array_map(fn ($a) => $a['name'] ?: $a['email'], $to)),
                    'date' => $this->parseDate($row->date ?? null),
                    'seen' => (bool) ($row->seen ?? false),
                    'answered' => (bool) ($row->answered ?? false),
                ];
            }
            foreach ($pageUids as $uid) {
                if (isset($byUid[$uid])) {
                    $items[] = $byUid[$uid];
                }
            }
        }

        return ['total' => count($uids), 'items' => $items];
    }

    public function message(string $folder, int $uid): ?array
    {
        $imap = $this->open($folder);

        $structure = @imap_fetchstructure($imap, $uid, FT_UID);
        if (! $structure) {
            $this->clearImapErrors();

            return null;
        }

        $headers = imap_rfc822_parse_headers((string) imap_fetchheader($imap, $uid, FT_UID));
        $parts = $this->collectParts($structure);

        $html = null;
        $text = null;
        $inline = [];
        $attachments = [];

        foreach ($parts as $index => $part) {
            if ($part['is_attachment']) {
                if ($part['content_id'] !== null && $part['type'] === TYPEIMAGE) {
                    $inline[$part['content_id']] = $part;
                }
                if ($part['disposition'] !== 'inline' || $part['content_id'] === null) {
                    $attachments[] = ['index' => $index, 'name' => $part['name'], 'mime' => $part['mime'], 'size' => $part['size']];
                }

                continue;
            }

            $body = $this->fetchPart($imap, $uid, $part);
            if ($part['subtype'] === 'HTML') {
                $html = ($html ?? '').$body;
            } else {
                $text = ($text === null) ? $body : $text."\n\n".$body;
            }
        }

        // Show pictures embedded in the mail (src="cid:...") inside the HTML.
        if ($html !== null && $inline !== []) {
            $html = preg_replace_callback('/cid:([^"\'\s>]+)/i', function (array $m) use ($imap, $uid, $inline) {
                $part = $inline[trim($m[1], '<>')] ?? null;

                return $part
                    ? 'data:'.$part['mime'].';base64,'.base64_encode($this->fetchPart($imap, $uid, $part, false))
                    : $m[0];
            }, $html);
        }

        @imap_setflag_full($imap, (string) $uid, '\\Seen', ST_UID);
        $this->clearImapErrors();

        $from = $this->addresses($headers->from ?? []);
        $replyTo = $this->addresses($headers->reply_to ?? []);

        return [
            'uid' => $uid,
            'subject' => $this->decodeHeader($headers->subject ?? ''),
            'from_name' => $from[0]['name'] ?? '',
            'from_email' => $from[0]['email'] ?? '',
            'reply_to' => $replyTo[0]['email'] ?? ($from[0]['email'] ?? ''),
            'to' => array_map(fn ($a) => $this->formatAddress($a), $this->addresses($headers->to ?? [])),
            'cc' => array_map(fn ($a) => $this->formatAddress($a), $this->addresses($headers->cc ?? [])),
            'date' => $this->parseDate($headers->date ?? null),
            'message_id' => trim((string) ($headers->message_id ?? '')),
            'references' => trim((string) ($headers->references ?? '')),
            'html' => $html,
            'text' => $text,
            'attachments' => $attachments,
        ];
    }

    public function attachment(string $folder, int $uid, int $index): ?array
    {
        $imap = $this->open($folder);
        $structure = @imap_fetchstructure($imap, $uid, FT_UID);
        $this->clearImapErrors();
        if (! $structure) {
            return null;
        }

        $part = $this->collectParts($structure)[$index] ?? null;
        if ($part === null || ! $part['is_attachment']) {
            return null;
        }

        return [
            'name' => $part['name'],
            'mime' => $part['mime'],
            'content' => $this->fetchPart($imap, $uid, $part, false),
        ];
    }

    public function send(array $mail): void
    {
        $settings = InboxSettings::all();

        $email = (new Email)
            ->from(new Address($settings['address'], (string) $settings['from_name']))
            ->to(...$mail['to'])
            ->subject($mail['subject'])
            ->text($mail['text']);

        if (! empty($mail['cc'])) {
            $email->cc(...$mail['cc']);
        }
        if (! empty($mail['html'])) {
            $email->html($mail['html']);
        }
        if (! empty($mail['in_reply_to'])) {
            $email->getHeaders()->addIdHeader('In-Reply-To', trim($mail['in_reply_to'], '<> '));
        }
        if (! empty($mail['references'])) {
            $ids = array_values(array_filter(array_map(fn ($id) => trim($id, '<> '), preg_split('/\s+/', $mail['references']))));
            if ($ids !== []) {
                $email->getHeaders()->addIdHeader('References', $ids);
            }
        }
        foreach ($mail['files'] ?? [] as $file) {
            $email->attachFromPath($file->getRealPath(), $file->getClientOriginalName(), $file->getClientMimeType());
        }
        foreach ($mail['forwarded'] ?? [] as $file) {
            $email->attach($file['content'], $file['name'], $file['mime']);
        }

        try {
            $sent = $this->smtp()->send($email);
        } catch (Throwable $e) {
            throw new MailboxException('The email could not be sent: '.$this->smtpError($e));
        }

        // Keep a copy in the Sent folder, as a mail app would. Sending already worked, so a failure here is not fatal.
        $sentPath = $this->folderPath('sent', false);
        if ($sent !== null && $sentPath !== null) {
            @imap_append($this->connect(), $this->server().$sentPath, str_replace("\n", "\r\n", str_replace("\r\n", "\n", $sent->toString())), '\\Seen');
            $this->clearImapErrors();
        }
    }

    public function markUnread(string $folder, int $uid): void
    {
        @imap_clearflag_full($this->open($folder), (string) $uid, '\\Seen', ST_UID);
        $this->clearImapErrors();
    }

    public function markAnswered(string $folder, int $uid): void
    {
        @imap_setflag_full($this->open($folder), (string) $uid, '\\Answered', ST_UID);
        $this->clearImapErrors();
    }

    public function trash(string $folder, int $uid): void
    {
        $imap = $this->open($folder);
        $trashPath = $this->folderPath('trash', false);

        if ($folder === 'trash' || $trashPath === null) {
            $ok = @imap_delete($imap, (string) $uid, FT_UID);
        } else {
            $ok = @imap_mail_move($imap, (string) $uid, $trashPath, CP_UID);
        }
        @imap_expunge($imap);
        $error = imap_last_error();
        $this->clearImapErrors();

        if (! $ok) {
            throw new MailboxException('The message could not be deleted: '.($error ?: 'unknown error'));
        }
    }

    public function check(): array
    {
        $result = ['imap' => null, 'smtp' => null];

        try {
            $this->connect();
            $this->folderPath('inbox');
        } catch (MailboxException $e) {
            $result['imap'] = $e->getMessage();
        }

        try {
            $transport = $this->smtp();
            $transport->start();
            $transport->stop();
        } catch (Throwable $e) {
            $result['smtp'] = $this->smtpError($e);
        }

        return $result;
    }

    public function __destruct()
    {
        if ($this->connection !== null) {
            @imap_close($this->connection);
            $this->clearImapErrors();
        }
    }

    private function connect(): Connection
    {
        if ($this->connection !== null) {
            return $this->connection;
        }

        if (! function_exists('imap_open')) {
            throw new MailboxException('This server\'s PHP has no IMAP extension, so the inbox cannot read mail. Turn on the "imap" PHP extension in the hosting panel.');
        }

        $password = InboxSettings::password();
        if ($password === null) {
            throw new MailboxException('The mailbox password is not set. Add it in Inbox > Mailbox settings.');
        }

        imap_timeout(IMAP_OPENTIMEOUT, 15);
        imap_timeout(IMAP_READTIMEOUT, 30);

        $connection = @imap_open($this->server(), (string) InboxSettings::get('address'), $password, OP_HALFOPEN, 1, ['DISABLE_AUTHENTICATOR' => 'GSSAPI']);
        $error = imap_last_error();
        $this->clearImapErrors();

        if ($connection === false) {
            throw new MailboxException('Could not sign in to the mailbox: '.$this->friendlyImapError($error));
        }

        return $this->connection = $connection;
    }

    /** Select a folder and return the connection. */
    private function open(string $folder): Connection
    {
        $imap = $this->connect();
        $path = $this->folderPath($folder);

        if ($this->openFolder !== $path) {
            if (! @imap_reopen($imap, $this->server().$path)) {
                $error = imap_last_error();
                $this->clearImapErrors();
                throw new MailboxException('Could not open the '.(self::FOLDERS[$folder] ?? $folder).' folder: '.($error ?: 'unknown error'));
            }
            $this->openFolder = $path;
        }

        return $imap;
    }

    private function folderPath(string $folder, bool $required = true): ?string
    {
        if ($this->folderPaths === null) {
            $this->folderPaths = ['inbox' => 'INBOX'];
            $boxes = @imap_getmailboxes($this->connect(), $this->server(), '*') ?: [];
            $this->clearImapErrors();

            foreach ($boxes as $box) {
                $path = substr($box->name, strlen($this->server()));
                $simple = strtolower(mb_convert_encoding($path, 'UTF-8', 'UTF7-IMAP'));
                if ($box->delimiter) {
                    $simple = (string) last(explode(strtolower($box->delimiter), $simple));
                }
                foreach (self::FOLDER_NAMES as $key => $names) {
                    if (! isset($this->folderPaths[$key]) && in_array($simple, $names, true)) {
                        $this->folderPaths[$key] = $path;
                    }
                }
            }
        }

        $path = $this->folderPaths[$folder] ?? null;
        if ($path === null && $required) {
            throw new MailboxException('This mailbox has no '.(self::FOLDERS[$folder] ?? $folder).' folder.');
        }

        return $path;
    }

    private function server(): string
    {
        $port = (int) InboxSettings::get('imap_port');
        $flags = match ($port) {
            993 => '/imap/ssl',
            143 => '/imap/tls',
            default => '/imap/notls',
        };

        return '{'.InboxSettings::get('imap_host').':'.$port.$flags.'}';
    }

    private function smtp(): EsmtpTransport
    {
        $port = (int) InboxSettings::get('smtp_port');
        // 465 uses TLS from the start; other ports switch to TLS when the server offers it.
        $transport = new EsmtpTransport((string) InboxSettings::get('smtp_host'), $port, $port === 465 ? true : null);
        $transport->setUsername((string) InboxSettings::get('address'));
        $transport->setPassword((string) InboxSettings::password());

        return $transport;
    }

    /**
     * Flatten a message's MIME structure into its leaf parts, keyed by position.
     *
     * @return list<array{section: string, type: int, subtype: string, mime: string, encoding: int, charset: ?string, name: string, size: int, disposition: ?string, content_id: ?string, is_attachment: bool}>
     */
    private function collectParts(object $structure, string $prefix = ''): array
    {
        $parts = [];

        if (! empty($structure->parts) && $structure->type === TYPEMULTIPART) {
            foreach ($structure->parts as $i => $child) {
                $section = $prefix === '' ? (string) ($i + 1) : $prefix.'.'.($i + 1);
                array_push($parts, ...$this->collectParts($child, $section));
            }

            return $parts;
        }

        $params = $this->partParams($structure);
        $subtype = strtoupper((string) ($structure->subtype ?? ''));
        $disposition = ! empty($structure->ifdisposition) ? strtolower($structure->disposition) : null;
        $name = $this->decodeHeader((string) ($params['filename'] ?? $params['name'] ?? ''));
        $contentId = ! empty($structure->ifid) ? trim($structure->id, '<>') : null;
        $isText = $structure->type === TYPETEXT && in_array($subtype, ['PLAIN', 'HTML'], true);
        $isAttachment = ! $isText || $disposition === 'attachment' || ($name !== '' && $disposition !== 'inline');

        if ($structure->type === TYPEMESSAGE && $name === '') {
            $name = 'attached-message.eml';
        }

        $types = ['text', 'multipart', 'message', 'application', 'audio', 'image', 'video', 'model', 'application'];

        return [[
            'section' => $prefix === '' ? '1' : $prefix,
            'type' => (int) $structure->type,
            'subtype' => $subtype,
            'mime' => ($types[$structure->type] ?? 'application').'/'.strtolower($subtype ?: 'octet-stream'),
            'encoding' => (int) ($structure->encoding ?? 0),
            'charset' => isset($params['charset']) ? (string) $params['charset'] : null,
            'name' => $name !== '' ? $name : 'attachment-'.($prefix ?: '1'),
            'size' => (int) round(($structure->bytes ?? 0) * (($structure->encoding ?? 0) === ENCBASE64 ? 0.74 : 1)),
            'disposition' => $disposition,
            'content_id' => $contentId,
            'is_attachment' => $isAttachment,
        ]];
    }

    /** @return array<string, string> */
    private function partParams(object $structure): array
    {
        $params = [];
        foreach (['parameters' => 'ifparameters', 'dparameters' => 'ifdparameters'] as $field => $flag) {
            if (! empty($structure->{$flag})) {
                foreach ($structure->{$field} as $param) {
                    $params[strtolower($param->attribute)] = $param->value;
                }
            }
        }

        // RFC 2231 names split into filename*0*, filename*1*... or encoded as filename*=utf-8''...
        foreach (['filename', 'name'] as $key) {
            if (! isset($params[$key])) {
                $pieces = [];
                foreach ($params as $attr => $value) {
                    if (preg_match('/^'.$key.'\*(\d*)\*?$/', $attr, $m)) {
                        $pieces[(int) $m[1]] = $value;
                    }
                }
                if ($pieces !== []) {
                    ksort($pieces);
                    $joined = implode('', $pieces);
                    if (preg_match("/^([\w-]+)'[^']*'(.*)$/", $joined, $m)) {
                        $joined = mb_convert_encoding(rawurldecode($m[2]), 'UTF-8', $m[1]);
                    }
                    $params[$key] = $joined;
                }
            }
        }

        return $params;
    }

    /** @param array{section: string, encoding: int, charset: ?string} $part */
    private function fetchPart(Connection $imap, int $uid, array $part, bool $asText = true): string
    {
        $raw = (string) @imap_fetchbody($imap, $uid, $part['section'], FT_UID | FT_PEEK);
        $this->clearImapErrors();

        $data = match ($part['encoding']) {
            ENCBASE64 => (string) base64_decode($raw),
            ENCQUOTEDPRINTABLE => quoted_printable_decode($raw),
            default => $raw,
        };

        if (! $asText) {
            return $data;
        }

        return $this->toUtf8($data, $part['charset']);
    }

    private function toUtf8(string $text, ?string $charset): string
    {
        $charset = strtoupper(trim((string) $charset));
        if ($charset === '' || $charset === 'UTF-8' || $charset === 'US-ASCII' || $charset === 'DEFAULT') {
            return mb_check_encoding($text, 'UTF-8') ? $text : mb_convert_encoding($text, 'UTF-8', 'ISO-8859-1');
        }

        try {
            return mb_convert_encoding($text, 'UTF-8', $charset);
        } catch (Throwable) {
            $converted = @iconv($charset, 'UTF-8//IGNORE', $text);

            return $converted !== false ? $converted : $text;
        }
    }

    private function decodeHeader(string $value): string
    {
        if ($value === '') {
            return '';
        }

        $out = '';
        foreach (imap_mime_header_decode($value) ?: [] as $piece) {
            $out .= $this->toUtf8($piece->text, $piece->charset === 'default' ? null : $piece->charset);
        }

        return trim($out);
    }

    /** @return list<array{name: string, email: string}> */
    private function addresses(array $list): array
    {
        $out = [];
        foreach ($list as $address) {
            if (empty($address->mailbox) || empty($address->host) || $address->host === '.SYNTAX-ERROR.') {
                continue;
            }
            $out[] = [
                'name' => $this->decodeHeader((string) ($address->personal ?? '')),
                'email' => strtolower($address->mailbox.'@'.$address->host),
            ];
        }

        return $out;
    }

    /** @return list<array{name: string, email: string}> */
    private function parseAddressList(string $value): array
    {
        return $value === '' ? [] : $this->addresses(imap_rfc822_parse_adrlist($value, 'localhost') ?: []);
    }

    /** @param array{name: string, email: string} $address */
    private function formatAddress(array $address): string
    {
        return $address['name'] !== '' ? $address['name'].' <'.$address['email'].'>' : $address['email'];
    }

    private function parseDate(?string $date): ?CarbonInterface
    {
        if (! $date) {
            return null;
        }

        try {
            // Drop trailing comments such as "(UTC)" that some servers add.
            return CarbonImmutable::parse(preg_replace('/\s*\(.*\)\s*$/', '', $date))->setTimezone(config('app.timezone'));
        } catch (Throwable) {
            return null;
        }
    }

    private function friendlyImapError(string|false $error): string
    {
        $error = (string) $error;
        if (stripos($error, 'AUTHENTICATIONFAILED') !== false || stripos($error, 'authentication failed') !== false || stripos($error, 'Too many login failures') !== false) {
            return 'the email address or password is wrong.';
        }
        if (stripos($error, 'connect') !== false || stripos($error, 'timed out') !== false || stripos($error, 'host') !== false) {
            return 'the mail server could not be reached ('.$error.').';
        }

        return $error !== '' ? $error : 'unknown error';
    }

    private function smtpError(Throwable $e): string
    {
        $message = $e->getMessage();
        if (str_contains($message, '535') || stripos($message, 'authentication') !== false) {
            return 'the email address or password is wrong.';
        }

        return $message;
    }

    /** The imap extension prints queued errors at the end of the request unless they are read. */
    private function clearImapErrors(): void
    {
        imap_errors();
        imap_alerts();
    }
}
