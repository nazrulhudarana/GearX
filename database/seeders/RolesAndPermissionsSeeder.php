<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'manage website settings',
            'manage orders',
            'use smart order parser',
            'manage abandoned checkouts',
            'manage return requests',
            'manage products',
            'manage categories',
            'manage customers',
            'use fraud checker',
            'manage reviews',
            'manage inventory',
            'manage courier api',
            'manage landing pages',
            'manage coupons',
            'manage pixels',
            'manage finance',
            'manage pos',
            'manage roles',
            'manage users',
            'manage payment gateways'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdminRole->syncPermissions(Permission::all());

        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $managerRole->syncPermissions([
            'view dashboard',
            'manage products',
            'manage orders',
            'manage customers',
            'manage pos'
        ]);

        $adminIdentifier = '01641434000';

        $admin = User::where('phone', $adminIdentifier)
                     ->orWhere('email', $adminIdentifier)
                     ->first();

        if ($admin) {
            $admin->assignRole('Super Admin');
            $this->command->info('Super Admin role and all permissions assigned successfully!');
        } else {
            $this->command->warn('Admin user not found! Please check the email or phone number.');
        }
    }
}