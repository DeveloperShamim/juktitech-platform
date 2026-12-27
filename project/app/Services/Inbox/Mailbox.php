<?php

namespace App\Services\Inbox;

use Carbon\CarbonInterface;
use Illuminate\Http\UploadedFile;

/**
 * The mailbox behind Admin > Inbox: reads mail over IMAP and sends over SMTP.
 * Every method throws MailboxException with a message that can be shown to the admin.
 */
interface Mailbox
{
    public const FOLDERS = [
        'inbox' => 'Inbox',
        'sent' => 'Sent',
        'junk' => 'Spam',
        'trash' => 'Trash',
    ];

    /** @return array<string, int> folder key => unread count */
    public function unreadCounts(): array;

    /**
     * @return array{total: int, items: list<array{uid: int, subject: string, from_name: string, from_email: string, to: string, date: ?CarbonInterface, seen: bool, answered: bool}>}
     */
    public function list(string $folder, int $page = 1, int $perPage = 25, ?string $search = null): array;

    /**
     * Fetch one message and mark it read.
     *
     * @return array{uid: int, subject: string, from_name: string, from_email: string, reply_to: string, to: list<string>, cc: list<string>, date: ?CarbonInterface, message_id: string, references: string, html: ?string, text: ?string, attachments: list<array{index: int, name: string, mime: string, size: int}>}|null
     */
    public function message(string $folder, int $uid): ?array;

    /** @return array{name: string, mime: string, content: string}|null */
    public function attachment(string $folder, int $uid, int $index): ?array;

    /**
     * Send a message from the mailbox and keep a copy in its Sent folder.
     *
     * @param  array{to: list<string>, cc?: list<string>, subject: string, text: string, html?: ?string, in_reply_to?: ?string, references?: ?string, files?: list<UploadedFile>, forwarded?: list<array{name: string, mime: string, content: string}>}  $mail
     */
    public function send(array $mail): void;

    public function markUnread(string $folder, int $uid): void;

    public function markAnswered(string $folder, int $uid): void;

    /** Move a message to Trash, or delete it for good when it is already there. */
    public function trash(string $folder, int $uid): void;

    /**
     * Try to sign in to both servers.
     *
     * @return array{imap: ?string, smtp: ?string} null means it worked, otherwise the error
     */
    public function check(): array;
}
