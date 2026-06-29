<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 👑 Ensure Admin Role exists
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // 🔐 Create Admin User (or get existing)
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('12345678'),
            ]
        );

            $admin->assignRole($adminRole);

        $admin->syncPermissions(Permission::all());
    }
}
