<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            'view-dashboard',

            'manage-services', 'view-services', 'create-services', 'edit-services', 'delete-services',
            'manage-providers', 'view-providers', 'create-providers', 'edit-providers', 'delete-providers',
            'manage-clients', 'view-clients', 'create-clients', 'edit-clients', 'delete-clients',
            'manage-accounts', 'view-accounts', 'create-accounts', 'edit-accounts', 'delete-accounts',
            'manage-profiles', 'view-profiles', 'create-profiles', 'edit-profiles', 'delete-profiles',
            'manage-sales', 'view-sales', 'create-sales',
            'manage-renewals', 'view-renewals', 'create-renewals',
            'manage-transactions', 'view-transactions', 'create-transactions', 'edit-transactions', 'delete-transactions',
            'manage-cuts', 'view-cuts', 'perform-cuts',
            'manage-drops', 'view-drops', 'report-drops', 'resolve-drops',

            'manage-team', 'view-users', 'create-users', 'edit-users', 'delete-users',
            'manage-roles', 'view-roles', 'create-roles', 'edit-roles', 'delete-roles',

            'manage-settings', 'view-settings', 'edit-settings',
            'manage-webhooks', 'view-webhooks', 'create-webhooks', 'delete-webhooks'
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::create(['name' => $permission]);
        }

        // Create roles and assign created permissions
        $superadmin = \Spatie\Permission\Models\Role::create(['name' => 'Superadmin']);
        $superadmin->givePermissionTo(\Spatie\Permission\Models\Permission::all());

        $admin = \Spatie\Permission\Models\Role::create(['name' => 'Admin']);
        $admin->givePermissionTo(\Spatie\Permission\Models\Permission::all());


        $vendedor = \Spatie\Permission\Models\Role::create(['name' => 'Vendedor']);
        $vendedor->givePermissionTo([
            'view-dashboard',
            'view-clients', 'create-clients', 'edit-clients',
            'view-accounts',
            'view-profiles',
            'create-sales',
            'create-renewals',
        ]);

        $operador = \Spatie\Permission\Models\Role::create(['name' => 'Operador']);
        $operador->givePermissionTo([
            'view-dashboard',
            'manage-accounts', 'view-accounts', 'create-accounts', 'edit-accounts', 'delete-accounts',
            'manage-profiles', 'view-profiles', 'create-profiles', 'edit-profiles', 'delete-profiles',
            'manage-cuts', 'view-cuts', 'perform-cuts',
            'manage-drops', 'view-drops', 'report-drops', 'resolve-drops',
        ]);

        $contador = \Spatie\Permission\Models\Role::create(['name' => 'Contador']);
        $contador->givePermissionTo([
            'view-dashboard',
            'manage-transactions', 'view-transactions', 'create-transactions', 'edit-transactions', 'delete-transactions',
            'view-sales',
            'view-renewals',
        ]);

        $soporte = \Spatie\Permission\Models\Role::create(['name' => 'Soporte']);
        $soporte->givePermissionTo([
            'view-dashboard',
            'view-clients',
            'view-accounts', 'edit-accounts',
            'view-profiles',
            'manage-drops', 'view-drops', 'report-drops', 'resolve-drops',
        ]);
    }
}
