<?php

namespace Database\Seeders;

use App\Support\AdminPermissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/** Creates the admin permissions and the four starting roles. Safe to run again. */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (array_keys(AdminPermissions::all()) as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (AdminPermissions::roles() as $role => $permissions) {
            $model = Role::findOrCreate($role, 'web');

            // Only fill a role on first creation, so changes made later in the admin panel are kept.
            if ($model->wasRecentlyCreated) {
                $model->syncPermissions($permissions);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
