<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DiagnoseUserPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'diagnose:permissions {email? : Email of the user to diagnose}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Diagnose user permissions and roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if ($email) {
            $this->diagnoseSpecificUser($email);
        } else {
            $this->diagnoseAllUsers();
        }
        
        return 0;
    }
    
    private function diagnoseSpecificUser(string $email)
    {
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email '{$email}' not found.");
            return;
        }
        
        $this->info("=== DIAGNOSING USER: {$user->name} ({$user->email}) ===");
        $this->line('');
        
        // Roles
        $roles = $user->roles;
        $this->info('ROLES:');
        if ($roles->count() > 0) {
            foreach ($roles as $role) {
                $this->line("  ✓ {$role->name}");
            }
        } else {
            $this->warn('  ✗ No roles assigned');
        }
        $this->line('');
        
        // Direct permissions
        $directPermissions = $user->permissions;
        $this->info('DIRECT PERMISSIONS:');
        if ($directPermissions->count() > 0) {
            foreach ($directPermissions as $permission) {
                $this->line("  ✓ {$permission->name}");
            }
        } else {
            $this->line('  - No direct permissions');
        }
        $this->line('');
        
        // All permissions (via roles + direct)
        $allPermissions = $user->getAllPermissions();
        $this->info('ALL PERMISSIONS (via roles + direct):');
        if ($allPermissions->count() > 0) {
            foreach ($allPermissions as $permission) {
                $this->line("  ✓ {$permission->name}");
            }
        } else {
            $this->warn('  ✗ No permissions available');
        }
        $this->line('');
        
        // Test specific permissions
        $testPermissions = ['view_dashboard', 'edit_content', 'manage_users', 'manage_pages'];
        $this->info('PERMISSION TESTS:');
        foreach ($testPermissions as $permission) {
            $hasPermission = $user->can($permission);
            $status = $hasPermission ? '✓' : '✗';
            $color = $hasPermission ? 'info' : 'error';
            $this->line("  {$status} {$permission}", null, $color);
        }
        $this->line('');
        
        // Role tests
        $testRoles = ['admin', 'editor', 'user'];
        $this->info('ROLE TESTS:');
        foreach ($testRoles as $role) {
            $hasRole = $user->hasRole($role);
            $status = $hasRole ? '✓' : '✗';
            $color = $hasRole ? 'info' : 'comment';
            $this->line("  {$status} {$role}", null, $color);
        }
    }
    
    private function diagnoseAllUsers()
    {
        $this->info('=== DIAGNOSING ALL USERS ===');
        $this->line('');
        
        $users = User::with('roles', 'permissions')->get();
        
        if ($users->count() === 0) {
            $this->warn('No users found.');
            return;
        }
        
        $this->table(
            ['Name', 'Email', 'Roles', 'Permissions Count', 'Can Edit Content'],
            $users->map(function ($user) {
                return [
                    $user->name,
                    $user->email,
                    $user->roles->pluck('name')->implode(', ') ?: 'None',
                    $user->getAllPermissions()->count(),
                    $user->can('edit_content') ? 'YES' : 'NO'
                ];
            })
        );
        
        $this->line('');
        $this->info('=== SYSTEM OVERVIEW ===');
        
        // Available roles
        $roles = Role::all();
        $this->line("Available roles: {$roles->pluck('name')->implode(', ')}");
        
        // Available permissions
        $permissions = Permission::all();
        $this->line("Available permissions: {$permissions->pluck('name')->implode(', ')}");
        
        // Role-permission assignments
        $this->line('');
        $this->info('ROLE-PERMISSION ASSIGNMENTS:');
        foreach ($roles as $role) {
            $rolePermissions = $role->permissions->pluck('name')->implode(', ');
            $this->line("  {$role->name}: {$rolePermissions}");
        }
    }
}