<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function admin(string $role = User::SUPER_ADMIN, array $attributes = []): User
    {
        return User::factory()->create($attributes + ['email' => 'owner@example.com', 'password' => 'secret-pass-123'])->assignRole($role);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Admin login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_there_is_no_public_registration(): void
    {
        $this->get('/admin/register')->assertNotFound();
        $this->get('/register')->assertNotFound();
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $user = $this->admin();

        $this->post('/admin/login', ['email' => 'owner@example.com', 'password' => 'secret-pass-123'])
            ->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->assertDatabaseHas('activity_logs', ['action' => 'login', 'user_id' => $user->id]);

        $this->get('/admin')->assertOk()->assertSee($user->name);

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected_with_a_generic_message(): void
    {
        $this->admin();

        $this->from('/admin/login')->post('/admin/login', ['email' => 'owner@example.com', 'password' => 'wrong'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email' => 'These login details are not correct.']);
        $this->assertGuest();
    }

    public function test_deactivated_admin_cannot_log_in(): void
    {
        $this->admin(attributes: ['is_active' => false]);

        $this->post('/admin/login', ['email' => 'owner@example.com', 'password' => 'secret-pass-123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_deactivated_while_signed_in_is_logged_out(): void
    {
        $user = $this->admin();
        $this->actingAs($user);
        $user->update(['is_active' => false]);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_login_locks_after_five_failed_attempts(): void
    {
        RateLimiter::clear('owner@example.com|127.0.0.1');
        $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'owner@example.com', 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => 'owner@example.com', 'password' => 'secret-pass-123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertTrue(ActivityLog::where('action', 'login.locked')->exists());
    }

    public function test_user_without_dashboard_permission_gets_403(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_every_role_can_open_the_dashboard(): void
    {
        foreach (['Manager', 'Sales', 'Content Editor'] as $i => $role) {
            $user = User::factory()->create()->assignRole($role);
            $this->actingAs($user)->get('/admin')->assertOk();
        }
    }

    public function test_roles_get_the_planned_permissions(): void
    {
        $sales = User::factory()->create()->assignRole('Sales');
        $editor = User::factory()->create()->assignRole('Content Editor');
        $manager = User::factory()->create()->assignRole('Manager');
        $owner = $this->admin();

        $this->assertTrue($sales->can('payments.record'));
        $this->assertFalse($sales->can('payments.verify'));
        $this->assertFalse($sales->can('settings.view'));
        $this->assertTrue($editor->can('content.manage'));
        $this->assertFalse($editor->can('orders.view'));
        $this->assertFalse($editor->can('pricing.manage'));
        $this->assertTrue($manager->can('payments.verify'));
        $this->assertFalse($manager->can('users.manage'));
        $this->assertTrue($owner->can('users.manage'));
        $this->assertTrue($owner->can('anything.not.defined'));
    }

    public function test_seeder_can_run_twice_without_resetting_role_changes(): void
    {
        Role::findByName('Sales')->givePermissionTo('settings.view');

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->assertTrue(Role::findByName('Sales')->hasPermissionTo('settings.view'));
    }
}
