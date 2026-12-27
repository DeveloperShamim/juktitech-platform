<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function admin(string $role = User::SUPER_ADMIN): User
    {
        return User::factory()->create(['password' => 'old-pass-12345'])->assignRole($role);
    }

    public function test_guests_cannot_open_the_page(): void
    {
        $this->get('/admin/account/password')->assertRedirect('/admin/login');
    }

    public function test_any_admin_can_change_their_password(): void
    {
        $admin = $this->admin(User::SUPER_ADMIN);
        $this->actingAs($admin)->get('/admin')->assertSee(route('admin.password.edit'));
        $this->actingAs($admin)->get('/admin/account/password')->assertOk()->assertSee('Change password');

        $this->actingAs($admin)->put('/admin/account/password', [
            'current_password' => 'old-pass-12345',
            'password' => 'new-pass-67890',
            'password_confirmation' => 'new-pass-67890',
        ])->assertRedirect('/admin/account/password')->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-pass-67890', $admin->fresh()->password));
    }

    public function test_wrong_current_password_or_mismatch_is_refused(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put('/admin/account/password', [
            'current_password' => 'not-my-password',
            'password' => 'new-pass-67890',
            'password_confirmation' => 'new-pass-67890',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($admin)->put('/admin/account/password', [
            'current_password' => 'old-pass-12345',
            'password' => 'new-pass-67890',
            'password_confirmation' => 'something-else-1',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('old-pass-12345', $admin->fresh()->password));
    }
}
