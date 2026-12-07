<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class InventoryPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'laboratories.view', 'laboratories.create', 'laboratories.update', 'laboratories.delete',
            'inventory.view', 'inventory.create', 'inventory.update', 'inventory.delete',
            'inventory.import', 'inventory.export', 'inventory.change_status', 'inventory.view_history',
            'inventory.manage_catalogs', 'inventory.manage_locations',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'Superadministrador' => $permissions,
            'Administrador del sistema' => $permissions,
            'Administrador de campus' => $permissions,
            'Aprobador de reservas' => ['laboratories.view', 'inventory.view', 'inventory.view_history'],
            'Responsable de área' => ['laboratories.view', 'inventory.view', 'inventory.update', 'inventory.change_status', 'inventory.view_history', 'inventory.export'],
            'Usuario solicitante' => ['laboratories.view', 'inventory.view'],
            'Usuario de consulta' => ['laboratories.view', 'inventory.view', 'inventory.view_history'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->givePermissionTo($rolePermissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
