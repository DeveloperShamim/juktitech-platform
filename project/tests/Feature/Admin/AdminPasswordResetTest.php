<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_login_page_links_to_forgot_password(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee(route('admin.password.request'));
        $this->get('/admin/forgot-password')->assertOk()->assertSee('Forgot your password?');
    }

    public function test_admin_gets_a_reset_link_and_can_set_a_new_password(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'owner@example.com'])->assignRole(User::SUPER_ADMIN);

        $this->post('/admin/forgot-password', ['email' => 'owner@example.com'])->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token, $user) {
            $token = $notification->token;

            return str_contains($notification->toMail($user)->actionUrl, '/admin/reset-password/');
        });

        $this->get('/admin/reset-password/'.$token.'?email=owner@example.com')->assertOk()->assertSee('Choose a new password');

        $this->post('/admin/reset-password', [
            'token' => $token,
            'email' => 'owner@example.com',
            'password' => 'brand-new-pass-42',
            'password_confirmation' => 'brand-new-pass-42',
        ])->assertRedirect('/admin/login');

        $this->assertTrue(Hash::check('brand-new-pass-42', $user->fresh()->password));
    }

    public function test_unknown_or_inactive_emails_get_the_same_answer_and_no_email(): void
    {
        Notification::fake();
        $inactive = User::factory()->create(['email' => 'old@example.com', 'is_active' => false]);

        $this->post('/admin/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status');
        $this->post('/admin/forgot-password', ['email' => 'old@example.com'])->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_a_wrong_token_does_not_change_the_password(): void
    {
        $user = User::factory()->create(['email' => 'owner@example.com', 'password' => 'secret-pass-123']);

        $this->post('/admin/reset-password', [
            'token' => 'not-a-real-token',
            'email' => 'owner@example.com',
            'password' => 'brand-new-pass-42',
            'password_confirmation' => 'brand-new-pass-42',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('secret-pass-123', $user->fresh()->password));
    }
}
