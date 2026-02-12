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

        // Create Permissions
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
            'view analytics',
            'access user dashboard',
            'access distributor dashboard',
            'place orders',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'api']);
        }

        // Super Admin
        Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'api'])->givePermissionTo(Permission::all());

        // Admin
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'api'])->givePermissionTo([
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

        // Operator
        Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'api'])->givePermissionTo([
            'manage orders',
            'manage reviews',
            'manage inventory',
        ]);

        // Product Manager
        Role::firstOrCreate(['name' => 'Product Manager', 'guard_name' => 'api'])->givePermissionTo([
            'manage categories',
            'manage products',
            'manage attributes',
        ]);

        // Accountant
        Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'api'])->givePermissionTo([
            'manage payouts',
            'view financial reports',
            'manage wallet',
        ]);

        // Distributor
        Role::firstOrCreate(['name' => 'Distributor', 'guard_name' => 'api'])->givePermissionTo([
            'place orders',
            'manage bank accounts',
            'access distributor dashboard',
            'view final reports', // for their own data
        ]);

        // Customer
        Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'api'])->givePermissionTo([
            'place orders',
            'access user dashboard',
        ]);
    }
}
