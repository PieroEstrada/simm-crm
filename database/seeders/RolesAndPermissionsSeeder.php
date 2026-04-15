<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Permisos del sistema
        $permissions = [
            // Contactos
            'contacts.view', 'contacts.view-all', 'contacts.create', 'contacts.edit', 'contacts.delete',
            // Productos
            'products.view', 'products.create', 'products.edit', 'products.delete',
            // Protocolos
            'protocols.view', 'protocols.create', 'protocols.edit', 'protocols.delete',
            // Ventas
            'sales.view', 'sales.view-all', 'sales.create', 'sales.edit', 'sales.delete',
            // Promociones
            'promotions.view', 'promotions.create', 'promotions.edit', 'promotions.delete',
            // Multimedia
            'multimedia.view', 'multimedia.create', 'multimedia.edit', 'multimedia.delete',
            // Usuarios
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Reportes
            'reports.view', 'reports.export',
            // Configuración
            'settings.view', 'settings.edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Rol ADMIN - acceso total
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        // Rol CONSULTOR - acceso restringido a sus propios registros
        $consultor = Role::firstOrCreate(['name' => 'consultor']);
        $consultor->givePermissionTo([
            'contacts.view', 'contacts.create', 'contacts.edit',
            'products.view',
            'protocols.view',
            'sales.view', 'sales.create', 'sales.edit',
            'promotions.view',
            'multimedia.view', 'multimedia.create',
            'reports.view',
        ]);
    }
}
