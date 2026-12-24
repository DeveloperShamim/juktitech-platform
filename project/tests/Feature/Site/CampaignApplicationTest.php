<?php

namespace Tests\Feature\Site;

use App\Models\CampaignApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function valid(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Rahim Uddin',
            'business_name' => 'Rahim Store',
            'phone' => '01700 000000',
            'email' => 'rahim@example.com',
            'business_type' => 'retail',
            'requirements' => 'A five page website for my grocery shop with a contact page.',
            'message' => '',
            'terms' => '1',
        ];
    }

    public function test_campaign_page_shows_scope_eligibility_and_form(): void
    {
        $this->get('/en/free-website')->assertOk()
            ->assertSee('Included at no cost')->assertSee('Not included')
            ->assertSee('Who can apply')->assertSee('Submit application')
            ->assertSee('action="'.url('/en/free-website').'"', false);

        $this->get('/free-website')->assertOk()->assertSee('আবেদন জমা দিন');
    }

    public function test_valid_application_is_saved_and_confirmed(): void
    {
        $response = $this->post('/en/free-website', $this->valid());
        $response->assertRedirect(url('/en/free-website').'#apply')->assertSessionHas('application_reference');

        $saved = CampaignApplication::sole();
        $this->assertSame('Rahim Store', $saved->business_name);
        $this->assertSame('new', $saved->review_status->value);
        $this->assertSame('pending', $saved->selection_status->value);
        $this->assertSame('en', $saved->locale);
        $this->assertSame('127.0.0.1', $saved->ip_address);
        $this->assertSame(session('application_reference'), $saved->reference);

        $this->get('/en/free-website')->assertSee('Application received')->assertSee($saved->reference);
    }

    public function test_bangla_application_returns_to_the_bangla_page(): void
    {
        $this->post('/free-website', $this->valid(['email' => '']))->assertRedirect(url('/free-website').'#apply');
        $this->get('/free-website')->assertSee('আবেদন গ্রহণ করা হয়েছে');
    }

    public function test_invalid_application_is_rejected_with_messages(): void
    {
        $this->from('/en/free-website')->post('/en/free-website', [
            'name' => '', 'phone' => 'abc', 'email' => 'not-an-email', 'business_type' => 'hacker', 'requirements' => 'short',
        ])->assertSessionHasErrors(['name', 'business_name', 'phone', 'email', 'business_type', 'requirements', 'terms']);

        $this->assertSame(0, CampaignApplication::count());
    }

    public function test_validation_messages_are_in_bangla_on_the_bangla_site(): void
    {
        $this->from('/free-website')->post('/free-website', [])
            ->assertSessionHasErrors(['name' => 'এই ঘরটি পূরণ করা আবশ্যক।']);
    }

    public function test_spam_bots_filling_the_hidden_field_are_not_saved(): void
    {
        $this->post('/en/free-website', $this->valid(['website' => 'http://spam.example']))->assertRedirect();
        $this->assertSame(0, CampaignApplication::count());
    }

    public function test_application_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/en/free-website', $this->valid())->assertRedirect();
        }
        $this->post('/en/free-website', $this->valid())->assertStatus(429);
    }
}
