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
            'manage_files'
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
        
        // Asignar permisos a roles
        $adminRole->givePermissionTo($permissions);
        $editorRole->givePermissionTo(['manage_pages', 'edit_content', 'view_dashboard', 'manage_files']);
        $userRole->givePermissionTo(['view_dashboard']);
    }
}