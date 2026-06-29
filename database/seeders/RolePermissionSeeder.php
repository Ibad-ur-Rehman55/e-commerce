<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache (important)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------
        | Permissions
        |--------------------------------
        */

        $permissions = [
            'view dashboard',

            'view category',
            'create category',
            'edit category',
            'delete category',

            'view product',
            'create product',
            'edit product',
            'delete product',

            'view orders',
            'update order',

            'view customers',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        /*
        |--------------------------------
        | Roles
        |--------------------------------
        */

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $customer = Role::firstOrCreate(['name' => 'customer']);

        /*
        |--------------------------------
        | Assign Permissions to Roles
        |--------------------------------
        */

        // Admin = all permissions
        $admin->syncPermissions(Permission::all());

        // Customer = limited permissions
        $customer->syncPermissions([
            'view dashboard',
        ]);
    }
}
