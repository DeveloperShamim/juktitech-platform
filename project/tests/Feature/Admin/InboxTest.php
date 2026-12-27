<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\User;
use App\Services\Inbox\Mailbox;
use App\Services\Inbox\MailboxException;
use App\Support\InboxSettings;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/** Admin > Inbox: reading and answering the info@ mailbox. The mail server is replaced by a fake. */
class InboxTest extends TestCase
{
    use RefreshDatabase;

    private FakeMailbox $mailbox;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mailbox = new FakeMailbox;
        $this->app->instance(Mailbox::class, $this->mailbox);
    }

    private function superAdmin(): User
    {
        return User::factory()->create()->assignRole(User::SUPER_ADMIN);
    }

    private function connect(): void
    {
        InboxSettings::save(['address' => 'info@juktitech.com'], 'mailbox-secret');
    }

    public function test_inbox_asks_for_the_password_until_it_is_saved(): void
    {
        $this->actingAs($this->superAdmin())
            ->get(route('admin.inbox.index'))
            ->assertOk()
            ->assertSee('Connect the mailbox')
            ->assertSee(route('admin.inbox.settings'));
    }

    public function test_password_is_stored_encrypted_and_never_shown(): void
    {
        $this->actingAs($this->superAdmin())
            ->put(route('admin.inbox.settings.update'), [
                'address' => 'info@juktitech.com',
                'from_name' => 'Jukti Tech',
                'password' => 'mailbox-secret',
                'imap_host' => 'imap.hostinger.com',
                'imap_port' => 993,
                'smtp_host' => 'smtp.hostinger.com',
                'smtp_port' => 465,
            ])
            ->assertRedirect(route('admin.inbox.index'))
            ->assertSessionHas('success');

        $stored = Setting::query()->where('key', 'inbox.password')->value('value');
        $this->assertIsString($stored);
        $this->assertStringNotContainsString('mailbox-secret', $stored);
        $this->assertSame('mailbox-secret', InboxSettings::password());

        // Saving again with an empty password keeps the saved one, and the page never prints it.
        $this->put(route('admin.inbox.settings.update'), [
            'address' => 'info@juktitech.com', 'password' => '',
            'imap_host' => 'imap.hostinger.com', 'imap_port' => 993, 'smtp_host' => 'smtp.hostinger.com', 'smtp_port' => 465,
        ]);
        $this->assertSame('mailbox-secret', InboxSettings::password());

        $this->get(route('admin.inbox.settings'))->assertOk()->assertDontSee('mailbox-secret')->assertDontSee($stored);
    }

    public function test_failed_connection_test_is_reported_after_saving(): void
    {
        $this->mailbox->checkResult = ['imap' => 'the email address or password is wrong.', 'smtp' => null];

        $this->actingAs($this->superAdmin())
            ->put(route('admin.inbox.settings.update'), [
                'address' => 'info@juktitech.com', 'password' => 'wrong',
                'imap_host' => 'imap.hostinger.com', 'imap_port' => 993, 'smtp_host' => 'smtp.hostinger.com', 'smtp_port' => 465,
            ])
            ->assertRedirect(route('admin.inbox.settings'))
            ->assertSessionHas('error', fn (string $m) => str_contains($m, 'password is wrong'));
    }

    public function test_lists_messages_and_opens_one(): void
    {
        $this->connect();
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get(route('admin.inbox.index'))
            ->assertOk()
            ->assertSee('Rahim Uddin')
            ->assertSee('Need an ecommerce site');

        $this->get(route('admin.inbox.show', ['inbox', 7]))
            ->assertOk()
            ->assertSee('Need an ecommerce site')
            ->assertSee('brochure.pdf')
            ->assertSee('sandbox="allow-popups allow-popups-to-escape-sandbox"', false);
    }

    public function test_mailbox_errors_are_shown_instead_of_crashing(): void
    {
        $this->connect();
        $this->mailbox->failWith = 'Could not sign in to the mailbox: the email address or password is wrong.';

        $this->actingAs($this->superAdmin())->get(route('admin.inbox.index'))
            ->assertOk()
            ->assertSee('the email address or password is wrong.');
    }

    public function test_reply_goes_to_the_sender_in_the_same_thread(): void
    {
        $this->connect();
        $this->actingAs($this->superAdmin());

        $this->get(route('admin.inbox.compose', ['mode' => 'reply', 'folder' => 'inbox', 'uid' => 7]))
            ->assertOk()
            ->assertSee('value="rahim@example.com"', false)
            ->assertSee('Re: Need an ecommerce site');

        $this->post(route('admin.inbox.send'), [
            'mode' => 'reply', 'folder' => 'inbox', 'uid' => 7,
            'to' => 'rahim@example.com', 'subject' => 'Re: Need an ecommerce site',
            'body' => 'Yes, we can build it.', 'include_original' => '1',
            'files' => [UploadedFile::fake()->create('quote.pdf', 20, 'application/pdf')],
        ])->assertRedirect(route('admin.inbox.show', ['inbox', 7]));

        $sent = $this->mailbox->sent[0];
        $this->assertSame(['rahim@example.com'], $sent['to']);
        $this->assertSame('<abc@example.com>', $sent['in_reply_to']);
        $this->assertStringContainsString('<abc@example.com>', $sent['references']);
        $this->assertStringContainsString('Yes, we can build it.', $sent['text']);
        $this->assertStringContainsString('> Hello, I need a store.', $sent['text']);
        $this->assertCount(1, $sent['files']);
        $this->assertSame([7], $this->mailbox->answered);
    }

    public function test_forward_carries_the_attachments(): void
    {
        $this->connect();

        $this->actingAs($this->superAdmin())->post(route('admin.inbox.send'), [
            'mode' => 'forward', 'folder' => 'inbox', 'uid' => 7,
            'to' => 'team@example.com', 'subject' => 'Fwd: Need an ecommerce site', 'body' => 'FYI',
        ])->assertRedirect();

        $sent = $this->mailbox->sent[0];
        $this->assertNull($sent['in_reply_to']);
        $this->assertSame('brochure.pdf', $sent['forwarded'][0]['name']);
        $this->assertStringContainsString('Forwarded message', $sent['text']);
    }

    public function test_bad_addresses_are_rejected(): void
    {
        $this->connect();

        $this->actingAs($this->superAdmin())->post(route('admin.inbox.send'), [
            'mode' => 'new', 'to' => 'not-an-email', 'subject' => 'Hi', 'body' => 'Hello',
        ])->assertSessionHasErrors('to');

        $this->assertSame([], $this->mailbox->sent);
    }

    public function test_attachments_always_download(): void
    {
        $this->connect();

        $this->actingAs($this->superAdmin())->get(route('admin.inbox.attachment', ['inbox', 7, 1]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/octet-stream')
            ->assertHeader('Content-Disposition', 'attachment; filename=brochure.pdf');
    }

    public function test_permissions(): void
    {
        $this->connect();
        $editor = User::factory()->create()->assignRole('Content Editor');
        $sales = User::factory()->create()->assignRole('Sales');

        $this->actingAs($editor)->get(route('admin.inbox.index'))->assertForbidden();

        $this->actingAs($sales)->get(route('admin.inbox.index'))->assertOk();
        $this->actingAs($sales)->get(route('admin.inbox.compose'))->assertOk();
        $this->actingAs($sales)->delete(route('admin.inbox.destroy', ['inbox', 7]))->assertForbidden();
        $this->actingAs($sales)->get(route('admin.inbox.settings'))->assertForbidden();
    }

    public function test_delete_moves_to_trash(): void
    {
        $this->connect();

        $this->actingAs($this->superAdmin())->delete(route('admin.inbox.destroy', ['inbox', 7]))
            ->assertRedirect(route('admin.inbox.index'));

        $this->assertSame([['inbox', 7]], $this->mailbox->trashed);
    }
}

class FakeMailbox implements Mailbox
{
    public ?string $failWith = null;

    /** @var array{imap: ?string, smtp: ?string} */
    public array $checkResult = ['imap' => null, 'smtp' => null];

    public array $sent = [];

    public array $answered = [];

    public array $trashed = [];

    private function guard(): void
    {
        if ($this->failWith) {
            throw new MailboxException($this->failWith);
        }
    }

    public function unreadCounts(): array
    {
        $this->guard();

        return ['inbox' => 1, 'sent' => 0, 'junk' => 0, 'trash' => 0];
    }

    public function list(string $folder, int $page = 1, int $perPage = 25, ?string $search = null): array
    {
        $this->guard();

        return ['total' => 1, 'items' => [[
            'uid' => 7, 'subject' => 'Need an ecommerce site', 'from_name' => 'Rahim Uddin', 'from_email' => 'rahim@example.com',
            'to' => 'info@juktitech.com', 'date' => CarbonImmutable::now(), 'seen' => false, 'answered' => false,
        ]]];
    }

    public function message(string $folder, int $uid): ?array
    {
        $this->guard();

        return $uid !== 7 ? null : [
            'uid' => 7, 'subject' => 'Need an ecommerce site', 'from_name' => 'Rahim Uddin', 'from_email' => 'rahim@example.com',
            'reply_to' => 'rahim@example.com', 'to' => ['info@juktitech.com'], 'cc' => [], 'date' => CarbonImmutable::now(),
            'message_id' => '<abc@example.com>', 'references' => '', 'html' => '<p>Hello, I need a store.</p>',
            'text' => 'Hello, I need a store.',
            'attachments' => [['index' => 1, 'name' => 'brochure.pdf', 'mime' => 'application/pdf', 'size' => 1200]],
        ];
    }

    public function attachment(string $folder, int $uid, int $index): ?array
    {
        $this->guard();

        return $index === 1 ? ['name' => 'brochure.pdf', 'mime' => 'application/pdf', 'content' => '%PDF-1.4'] : null;
    }

    public function send(array $mail): void
    {
        $this->guard();
        $this->sent[] = $mail;
    }

    public function markUnread(string $folder, int $uid): void {}

    public function markAnswered(string $folder, int $uid): void
    {
        $this->answered[] = $uid;
    }

    public function trash(string $folder, int $uid): void
    {
        $this->trashed[] = [$folder, $uid];
    }

    public function check(): array
    {
        return $this->checkResult;
    }
}
