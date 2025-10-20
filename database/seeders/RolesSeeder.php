<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles básicos
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        
        // Crear permisos básicos
        $permissions = [
            'manage_users',
            'manage_pages', 
            'edit_content',
            'view_dashboard',
            'manage_files',
            'edit_profile', // Nuevo permiso para editar perfil propio
            'change_password', // Nuevo permiso para cambiar contraseña propia
            'delete_own_account' // Nuevo permiso para eliminar cuenta propia
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
        
        // Asignar permisos a roles
        $adminRole->givePermissionTo($permissions);
        $editorRole->givePermissionTo(['manage_pages', 'edit_content', 'view_dashboard', 'manage_files', 'edit_profile', 'change_password', 'delete_own_account']);
        // Usuario normal SIN permisos - solo puede autenticarse
        // $userRole->givePermissionTo([]);
    }
}