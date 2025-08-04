<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class AssignRoleToUsers extends Command
{
    protected $signature = 'users:assign-role {role} {--email=*} {--all}';
    protected $description = 'Asignar rol a usuarios específicos o a todos';

    public function handle()
    {
        $role = $this->argument('role');
        $emails = $this->option('email');
        $all = $this->option('all');

        if ($all) {
            // Asignar rol a todos los usuarios
            $users = User::all();
            foreach ($users as $user) {
                $user->syncRoles([$role]);
                $this->info("Rol '{$role}' asignado a {$user->email}");
            }
        } elseif (!empty($emails)) {
            // Asignar rol a usuarios específicos
            foreach ($emails as $email) {
                $user = User::where('email', $email)->first();
                if ($user) {
                    $user->syncRoles([$role]);
                    $this->info("Rol '{$role}' asignado a {$user->email}");
                } else {
                    $this->error("Usuario con email {$email} no encontrado");
                }
            }
        } else {
            $this->error("Debes especificar --all o --email");
        }
    }
}