<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.delete',
            'roles.manage', 'settings.manage', 'modules.manage',
            'users.manage_directory', 'users.manage_academic_coordination',
            'reservations.view', 'reservations.create', 'reservations.update',
            'reservations.delete', 'reservations.approve', 'reservations.reject',
            'reservations.cancel', 'reservations.view_all', 'reservations.view_own',
            'spaces.manage', 'resources.manage', 'reports.view', 'reports.export',
            'audit.view',
            'laboratories.view', 'laboratories.create', 'laboratories.update', 'laboratories.delete',
            'inventory.view', 'inventory.create', 'inventory.update', 'inventory.delete',
            'inventory.import', 'inventory.export', 'inventory.change_status', 'inventory.view_history',
            'inventory.manage_catalogs', 'inventory.manage_locations',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'Superadministrador',
            'Administrador del sistema',
            'Administrador de campus',
            'Aprobador de reservas',
            'Responsable de área',
            'Usuario solicitante',
            'Usuario de consulta',
            'Administrador de laboratorios',
            'Técnico',
        ];

        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }

        Role::findByName('Superadministrador', 'web')->syncPermissions($permissions);
        Role::findByName('Administrador del sistema', 'web')->syncPermissions($permissions);
        Role::findByName('Administrador de campus', 'web')->syncPermissions([
            'users.view', 'users.create', 'users.update', 'roles.manage',
            'users.manage_directory', 'users.manage_academic_coordination',
            'reservations.view', 'reservations.create', 'reservations.update',
            'reservations.delete', 'reservations.approve', 'reservations.reject',
            'reservations.cancel', 'reservations.view_all', 'spaces.manage',
            'resources.manage', 'reports.view', 'reports.export', 'audit.view',
        ]);
        Role::findByName('Aprobador de reservas', 'web')->syncPermissions([
            'reservations.view', 'reservations.approve', 'reservations.reject',
            'reservations.cancel', 'reservations.view_all', 'reports.view',
        ]);
        Role::findByName('Responsable de área', 'web')->syncPermissions([
            'reservations.view', 'reservations.create', 'reservations.update',
            'reservations.cancel', 'reservations.view_own', 'reports.view',
        ]);
        Role::findByName('Usuario solicitante', 'web')->syncPermissions([
            'reservations.view', 'reservations.create', 'reservations.update',
            'reservations.cancel', 'reservations.view_own',
        ]);
        Role::findByName('Usuario de consulta', 'web')->syncPermissions([
            'reservations.view', 'reservations.view_own', 'reports.view',
        ]);

        Role::findByName('Administrador de laboratorios', 'web')->syncPermissions([
            'laboratories.view', 'laboratories.create', 'laboratories.update', 'laboratories.delete',
            'inventory.view', 'inventory.create', 'inventory.update', 'inventory.delete',
            'inventory.import', 'inventory.export', 'inventory.change_status', 'inventory.view_history',
            'inventory.manage_catalogs', 'inventory.manage_locations',
        ]);

        Role::findByName('Técnico', 'web')->syncPermissions([
            'laboratories.view', 'inventory.view', 'inventory.update', 'inventory.change_status',
            'inventory.view_history', 'inventory.export',
        ]);

        $administratorEmail = env('SAP_ADMIN_EMAIL');
        $administratorPassword = env('SAP_ADMIN_PASSWORD');

        if ($administratorEmail && $administratorPassword) {
            $administrator = User::updateOrCreate(
                ['email' => mb_strtolower(trim($administratorEmail))],
                [
                    'name' => env('SAP_ADMIN_NAME', 'Superadministrador'),
                    'password' => $administratorPassword,
                    'email_verified_at' => now(),
                ],
            );

            $administrator->syncRoles(['Superadministrador']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
