<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRoleName = config('mary.roles.admin', 'admin');
        $userRoleName = config('mary.roles.user', 'user');

        // Create permissions
        $permissions = [
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Role permissions
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',

            // Permission permissions
            'view permissions',
            'create permissions',
            'edit permissions',
            'delete permissions',

            // Dashboard permission
            'access dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create user role and assign permissions
        $userRole = Role::firstOrCreate(['name' => $userRoleName]);
        $userRole->givePermissionTo([
            'access dashboard',
        ]);

        // Create admin role and assign permissions
        $adminRole = Role::firstOrCreate(['name' => $adminRoleName]);
        $adminRole->givePermissionTo(Permission::all());
    }
}
