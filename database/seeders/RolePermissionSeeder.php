<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'api']
        );

        $userRole = Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => 'api']
        );

        $manageProducts = Permission::firstOrCreate([
            'name' => 'manage products',
            'guard_name' => 'api',
        ]);

        $manageCategories = Permission::firstOrCreate([
            'name' => 'manage categories',
            'guard_name' => 'api',
        ]);

        $adminRole->givePermissionTo([$manageProducts, $manageCategories]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

        $admin->assignRole($adminRole);
    }
}
