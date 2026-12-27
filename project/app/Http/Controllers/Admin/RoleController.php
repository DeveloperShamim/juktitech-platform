<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Roles decide what an employee can open in the admin panel. Only Super Admins manage them.
 * The Super Admin role always has everything and cannot be changed or deleted.
 */
class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', [
            'roles' => Role::query()->withCount(['users', 'permissions'])->orderBy('name')->get(),
            'totalPermissions' => count(AdminPermissions::all()),
        ]);
    }

    public function create(): View
    {
        return view('admin.roles.create', [
            'groups' => AdminPermissions::grouped(),
            'selected' => ['dashboard.view'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);
        $role->syncPermissions($this->withRequired($validated['permissions'] ?? []));
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        ActivityLog::record('role.create', "Created role {$role->name}", $role);

        return redirect()->route('admin.roles.index')->with('success', "Role {$role->name} was created.");
    }

    public function edit(Role $role): View
    {
        $locked = $role->name === User::SUPER_ADMIN;

        return view('admin.roles.edit', [
            'role' => $role->loadCount('users'),
            'groups' => AdminPermissions::grouped(),
            'selected' => $locked ? array_keys(AdminPermissions::all()) : $role->permissions->pluck('name')->all(),
            'locked' => $locked,
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        if ($role->name === User::SUPER_ADMIN) {
            return back()->with('error', 'The Super Admin role always has full access and cannot be changed.');
        }

        $validated = $this->validated($request, $role);
        $oldName = $role->name;

        $role->update(['name' => $validated['name']]);
        $role->syncPermissions($this->withRequired($validated['permissions'] ?? []));
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        ActivityLog::record('role.update', $oldName === $role->name ? "Updated role {$role->name}" : "Updated role {$oldName} (now {$role->name})", $role);

        return redirect()->route('admin.roles.index')->with('success', "Role {$role->name} was saved. It applies to its employees right away.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === User::SUPER_ADMIN) {
            return back()->with('error', 'The Super Admin role cannot be deleted.');
        }

        if ($role->users()->exists()) {
            return back()->with('error', "Move the employees with the {$role->name} role to another role first.");
        }

        $name = $role->name;
        $role->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        ActivityLog::record('role.delete', "Deleted role {$name}");

        return redirect()->route('admin.roles.index')->with('success', "Role {$name} was deleted.");
    }

    /** @return array{name: string, permissions?: list<string>} */
    private function validated(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::notIn([User::SUPER_ADMIN]),
                Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role?->id),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::in(array_keys(AdminPermissions::all()))],
        ], [
            'name.unique' => 'A role with this name already exists.',
            'name.not_in' => 'This name is reserved.',
        ]);
    }

    /**
     * Every role can open the dashboard, which is where everyone lands after logging in.
     *
     * @param  list<string>  $permissions
     * @return list<string>
     */
    private function withRequired(array $permissions): array
    {
        return array_values(array_unique([...$permissions, 'dashboard.view']));
    }
}
