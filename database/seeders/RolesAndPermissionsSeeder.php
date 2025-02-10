<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        Permission::create(['name' => 'manage_users']);
        Permission::create(['name' => 'manage_groups']);
        Permission::create(['name' => 'manage_desa_trainers']);
        Permission::create(['name' => 'manage_scenarios']);
        Permission::create(['name' => 'manage_instructions']);
        Permission::create(['name' => 'assign_group_admins']);
        Permission::create(['name' => 'manage_group_scenarios']);
        Permission::create(['name' => 'view_all_scenarios']);
        Permission::create(['name' => 'play_scenarios']);

        // Crear rol Administrador
        $admin = Role::create(['name' => 'Administrador']);
        $admin->givePermissionTo([
            'manage_users',
            'manage_groups',
            'manage_desa_trainers',
            'manage_scenarios',
            'manage_instructions',
            'assign_group_admins',
            'manage_group_scenarios',
            'view_all_scenarios',
            'play_scenarios'
        ]);

        // Crear rol Profesor
        $profesor = Role::create(['name' => 'Profesor']);
        $profesor->givePermissionTo([
            'manage_group_scenarios',
            'view_all_scenarios',
            'play_scenarios',
            'manage_groups'
        ]);

        // Crear rol Alumno
        $alumno = Role::create(['name' => 'Alumno']);
        $alumno->givePermissionTo([
            'play_scenarios'
        ]);
    }
}