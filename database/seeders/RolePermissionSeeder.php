<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Products & Catalog
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'categories.manage', 'option-groups.manage', 'option-values.manage',
            'variants.manage', 'media.manage',

            // Inventory
            'inventory.view', 'inventory.adjust', 'inventory.history.view',

            // Orders
            'orders.view', 'orders.process', 'orders.cancel', 'orders.refund',
            'quotes.view', 'quotes.respond',

            // Customers
            'customers.view', 'customers.manage',

            // Marketing
            'coupons.manage', 'taxes.manage', 'shipping.manage',

            // Reports & Finance
            'reports.view', 'payments.view',

            // System (Admin does NOT get these by default)
            'settings.manage', 'roles.manage', 'staff.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        // Super Admin bypasses via Gate::before — no permissions need to be explicitly synced

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(array_diff($permissions, [
            'settings.manage', 'roles.manage', 'staff.manage',
        ]));

        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions([
            'products.view',
            'inventory.view', 'inventory.adjust', 'inventory.history.view',
            'orders.view', 'orders.process',
            'quotes.view',
            'customers.view',
        ]);
    }
}