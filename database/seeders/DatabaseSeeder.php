<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\Pages;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1) Crear roles y permisos base
        $this->call([
            RolesSeeder::class,
        ]);

        // 2) Crear un usuario de prueba y asignarle un rol por defecto
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('12345'),
        ]);

        try {
            $testUser->syncRoles(['editor']);
        } catch (\Throwable $e) {
            \Log::warning('No se pudo asignar rol al usuario de prueba: '.$e->getMessage());
        }

        // 3) Otros seeders de datos de la aplicación
        $this->call([
            NavbarLinks::class,
            Pages::class,
            PageActivitySeeder::class
        ]);
    }
}
