<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure Super Admin role exists
        $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);

        // Create the Super Admin user
        $admin = Admin::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'is_region_admin' => false,
                'manageable_type' => null,
                'manageable_id' => null,
            ]
        );

        // Assign the role if not already assigned
        if (! $admin->hasRole($role->name)) {
            $admin->assignRole($role);
        }
    }
}
