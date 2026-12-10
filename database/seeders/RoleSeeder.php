<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage-users',
            'view-reports',
            'create-sale',
            'view-own-sales',
            'manage-products',
            'manage-stock',
            'manage-suppliers',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $admin = Role::findOrCreate('admin', 'web');
        $vendedor = Role::findOrCreate('vendedor', 'web');
        $almacenista = Role::findOrCreate('almacenista', 'web');

        $admin->syncPermissions($permissions);

        $vendedor->syncPermissions([
            'create-sale',
            'view-own-sales',
        ]);

        $almacenista->syncPermissions([
            'manage-products',
            'manage-stock',
            'manage-suppliers',
            'view-own-sales',
        ]);
    }
}
