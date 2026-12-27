<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function admin(string $role = User::SUPER_ADMIN): User
    {
        return User::factory()->create()->assignRole($role);
    }

    /** @return array<string, mixed> */
    private function newEmployee(array $overrides = []): array
    {
        return [
            'name' => 'Rahim Uddin',
            'email' => 'Rahim@Example.com',
            'phone' => '01700000000',
            'designation' => 'Sales Executive',
            'department' => 'Sales',
            'joined_on' => '2026-12-01',
            'role' => 'Sales',
            'is_active' => '1',
            'password' => 'first-pass-123',
            'password_confirmation' => 'first-pass-123',
            ...$overrides,
        ];
    }

    public function test_only_admins_with_users_manage_can_open_employees(): void
    {
        $this->get('/admin/employees')->assertRedirect('/admin/login');
        $this->actingAs($this->admin('Sales'))->get('/admin/employees')->assertForbidden();
        $this->actingAs($this->admin('Manager'))->get('/admin/employees')->assertForbidden();

        $super = $this->admin();
        $this->actingAs($super)->get('/admin')->assertSee(route('admin.employees.index'))->assertSee(route('admin.roles.index'));
        $this->actingAs($super)->get('/admin/employees')->assertOk()->assertSee($super->email);
        $this->actingAs($super)->get('/admin/employees/create')->assertOk()->assertSee('Add Employee');
    }

    public function test_super_admin_adds_an_employee_who_can_then_log_in(): void
    {
        $super = $this->admin();

        $response = $this->actingAs($super)->post('/admin/employees', $this->newEmployee());
        $employee = User::where('email', 'rahim@example.com')->firstOrFail();
        $response->assertRedirect(route('admin.employees.show', $employee))->assertSessionHas('success');

        $this->assertTrue($employee->hasRole('Sales'));
        $this->assertSame('Sales Executive', $employee->designation);
        $this->assertSame('2026-12-01', $employee->joined_on->format('Y-m-d'));
        $this->assertTrue(Hash::check('first-pass-123', $employee->password));

        $this->actingAs($super)->get(route('admin.employees.show', $employee))->assertOk()
            ->assertSee('Rahim Uddin')->assertSee('View orders')->assertDontSee('Edit site settings');

        auth()->logout();
        $this->post('/admin/login', ['email' => 'rahim@example.com', 'password' => 'first-pass-123'])->assertRedirect('/admin');
    }

    public function test_edit_changes_profile_role_and_can_deactivate(): void
    {
        $super = $this->admin();
        $employee = $this->admin('Sales');

        $this->actingAs($super)->put(route('admin.employees.update', $employee), [
            'name' => 'New Name', 'email' => $employee->email, 'role' => 'Content Editor', 'is_active' => '0',
        ])->assertRedirect(route('admin.employees.show', $employee));

        $employee->refresh();
        $this->assertSame('New Name', $employee->name);
        $this->assertTrue($employee->hasRole('Content Editor'));
        $this->assertFalse($employee->hasRole('Sales'));
        $this->assertFalse($employee->is_active);

        $this->actingAs($employee)->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_nobody_can_lock_themselves_out(): void
    {
        $super = $this->admin();

        $this->actingAs($super)->put(route('admin.employees.update', $super), [
            'name' => 'Me', 'email' => $super->email, 'role' => 'Sales', 'is_active' => '0',
        ])->assertRedirect();
        $super->refresh();
        $this->assertTrue($super->is_active);
        $this->assertTrue($super->isSuperAdmin());

        $this->actingAs($super)->delete(route('admin.employees.destroy', $super))->assertSessionHas('error');
        $this->assertNotSoftDeleted($super);
    }

    public function test_non_super_admin_cannot_touch_super_admins_or_grant_that_role(): void
    {
        Role::findByName('Manager')->givePermissionTo('users.manage');
        $manager = $this->admin('Manager');
        $super = $this->admin();

        $this->actingAs($manager)->get(route('admin.employees.edit', $super))->assertForbidden();
        $this->actingAs($manager)->delete(route('admin.employees.destroy', $super))->assertForbidden();
        $this->actingAs($manager)->post('/admin/employees', $this->newEmployee(['role' => User::SUPER_ADMIN]))->assertSessionHasErrors('role');
        $this->actingAs($manager)->get('/admin/roles')->assertForbidden();
    }

    public function test_set_new_password_and_remove_then_restore(): void
    {
        $super = $this->admin();
        $employee = $this->admin('Sales');

        $this->actingAs($super)->put(route('admin.employees.password', $employee), [
            'password' => 'brand-new-pass-1', 'password_confirmation' => 'brand-new-pass-1',
        ])->assertSessionHas('success');
        $this->assertTrue(Hash::check('brand-new-pass-1', $employee->fresh()->password));

        $this->actingAs($super)->put(route('admin.employees.password', $employee), [
            'password' => 'short', 'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password', null, 'password');

        $this->actingAs($super)->delete(route('admin.employees.destroy', $employee))->assertRedirect(route('admin.employees.index'));
        $this->assertSoftDeleted($employee);
        $this->actingAs($super)->get('/admin/employees?status=removed')->assertSee($employee->email)->assertSee('Restore');

        $this->actingAs($super)->post(route('admin.employees.restore', $employee->id))->assertRedirect(route('admin.employees.edit', $employee));
        $this->assertNotSoftDeleted($employee);
        $this->assertFalse($employee->fresh()->is_active);
    }

    public function test_super_admin_creates_and_edits_a_role(): void
    {
        $super = $this->admin();

        $this->actingAs($super)->get('/admin/roles')->assertOk()->assertSee('Content Editor');
        $this->actingAs($super)->get('/admin/roles/create')->assertOk();

        $this->actingAs($super)->post('/admin/roles', [
            'name' => 'Support', 'permissions' => ['messages.view', 'messages.manage'],
        ])->assertRedirect('/admin/roles');

        $role = Role::findByName('Support');
        $this->assertEqualsCanonicalizing(['messages.view', 'messages.manage', 'dashboard.view'], $role->permissions->pluck('name')->all());

        $staff = $this->admin('Support');
        $this->actingAs($staff)->get('/admin/messages')->assertOk();
        $this->actingAs($staff)->get('/admin/orders')->assertForbidden();

        $this->actingAs($super)->get(route('admin.roles.edit', $role))->assertOk();
        $this->actingAs($super)->put(route('admin.roles.update', $role), [
            'name' => 'Support', 'permissions' => ['orders.view'],
        ])->assertRedirect('/admin/roles');
        $this->actingAs($staff->fresh())->get('/admin/orders')->assertOk();

        $this->actingAs($super)->delete(route('admin.roles.destroy', $role))->assertSessionHas('error');
        $this->assertNotNull(Role::findByName('Support'));
    }

    public function test_super_admin_role_cannot_be_changed_or_deleted(): void
    {
        $super = $this->admin();
        $role = Role::findByName(User::SUPER_ADMIN);

        $this->actingAs($super)->get(route('admin.roles.edit', $role))->assertOk()->assertSee('always have full access');
        $this->actingAs($super)->put(route('admin.roles.update', $role), ['name' => 'Boss', 'permissions' => []])->assertSessionHas('error');
        $this->actingAs($super)->delete(route('admin.roles.destroy', $role))->assertSessionHas('error');
        $this->assertNotNull(Role::findByName(User::SUPER_ADMIN));
        $this->actingAs($super)->post('/admin/roles', ['name' => User::SUPER_ADMIN])->assertSessionHasErrors('name');
    }

    public function test_a_removed_employees_email_can_be_used_again(): void
    {
        $super = $this->admin();
        $old = $this->admin('Sales');
        $email = $old->email;

        $this->actingAs($super)->delete(route('admin.employees.destroy', $old));

        $this->actingAs($super)->put('/admin/account/email', [
            'email' => $email, 'email_current_password' => 'password',
        ])->assertSessionHasNoErrors();
        $this->assertSame($email, $super->fresh()->email);

        $this->actingAs($super->fresh())->post(route('admin.employees.restore', $old->id))->assertSessionHas('error');
        $this->assertSoftDeleted($old);

        $other = $this->admin('Sales');
        $otherEmail = $other->email;
        $this->actingAs($super->fresh())->delete(route('admin.employees.destroy', $other));
        $this->actingAs($super->fresh())->post('/admin/employees', $this->newEmployee(['email' => $otherEmail]))->assertSessionHasNoErrors();
        $this->assertSame(2, User::withTrashed()->where('email', 'like', $otherEmail.'%')->count());
    }
}
