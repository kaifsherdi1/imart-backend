<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions for both guards
        $permissions = [
            'manage users',
            'manage settings',
            'manage categories',
            'manage products',
            'manage inventory',
            'manage orders',
            'manage reviews',
            'manage coupons',
            'manage attributes',
            'manage locations',
            'manage bank accounts',
            'manage payouts',
            'manage wallet',
            'view financial reports',
            'view final reports',
            'view analytics',
            'access user dashboard',
            'access distributor dashboard',
            'place orders',
        ];

        foreach (['api', 'web'] as $guard) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => $guard]);
            }

            // super admin
            Role::firstOrCreate(['name' => 'super admin', 'guard_name' => $guard])->givePermissionTo(Permission::where('guard_name', $guard)->get());

            // admin
            Role::firstOrCreate(['name' => 'admin', 'guard_name' => $guard])->givePermissionTo([
                'manage categories',
                'manage products',
                'manage inventory',
                'manage orders',
                'manage reviews',
                'manage coupons',
                'manage attributes',
                'manage locations',
                'view analytics',
            ]);

            // operator
            Role::firstOrCreate(['name' => 'operator', 'guard_name' => $guard])->givePermissionTo([
                'manage orders',
                'manage reviews',
                'manage inventory',
            ]);

            // product_manager
            Role::firstOrCreate(['name' => 'product_manager', 'guard_name' => $guard])->givePermissionTo([
                'manage categories',
                'manage products',
                'manage attributes',
            ]);

            // accountant
            Role::firstOrCreate(['name' => 'accountant', 'guard_name' => $guard])->givePermissionTo([
                'manage payouts',
                'view financial reports',
                'manage wallet',
            ]);

            // distributor
            Role::firstOrCreate(['name' => 'distributor', 'guard_name' => $guard])->givePermissionTo([
                'place orders',
                'manage bank accounts',
                'access distributor dashboard',
                'view final reports',
            ]);

            // customer
            Role::firstOrCreate(['name' => 'customer', 'guard_name' => $guard])->givePermissionTo([
                'place orders',
                'access user dashboard',
            ]);
        }
    }
}
