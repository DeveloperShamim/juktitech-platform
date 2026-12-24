<?php

namespace Tests\Feature\Site;

use App\Enums\MessageStatus;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_renders_with_site_settings(): void
    {
        Setting::updateOrCreate(
            ['key' => 'contact.phone'],
            ['group' => 'contact', 'value' => '+880 1888-000111']
        );

        $response = $this->get('/contact');
        $response->assertOk()
            ->assertSee('যোগাযোগ')
            ->assertSee('+880 1888-000111')
            ->assertSee('name="company_url"', false);

        $enResponse = $this->get('/en/contact');
        $enResponse->assertOk()
            ->assertSee('Contact')
            ->assertSee('+880 1888-000111');
    }

    public function test_valid_contact_form_submission_stores_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Fahim Shahriar',
            'email' => 'fahim@example.com',
            'phone' => '01712345678',
            'subject' => 'Need POS integration',
            'message' => 'We are running a retail pharmacy and need an ERP with POS integration.',
        ]);

        $response->assertRedirect('/contact#contact-form');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Fahim Shahriar',
            'email' => 'fahim@example.com',
            'phone' => '01712345678',
            'subject' => 'Need POS integration',
            'locale' => 'bn',
            'status' => MessageStatus::New->value,
        ]);
    }

    public function test_english_contact_submission_preserves_english_locale(): void
    {
        $response = $this->post('/en/contact', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+8801712345678',
            'subject' => 'Custom software consultation',
            'message' => 'Looking for software architecture design and consultation services.',
        ]);

        $response->assertRedirect('/en/contact#contact-form');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'john@example.com',
            'locale' => 'en',
        ]);
    }

    public function test_honeypot_traps_bots_without_saving_to_database(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@spammer.com',
            'message' => 'Buy cheap links now at our website.',
            'company_url' => 'http://spam-link.com', // Honeypot
        ]);

        $response->assertRedirect('/contact#contact-form');
        $this->assertDatabaseMissing('contact_messages', [
            'email' => 'bot@spammer.com',
        ]);
    }

    public function test_contact_form_requires_mandatory_fields(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
