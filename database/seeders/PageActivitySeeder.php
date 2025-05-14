<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PageActivity;
use App\Models\User;
use App\Models\Page;
use Carbon\Carbon;

class PageActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $pages = Page::all();
        
        if ($users->isEmpty() || $pages->isEmpty()) {
            $this->command->info('No hay usuarios o páginas disponibles para crear actividades.');
            return;
        }
        
        $sectionNames = ['Hero', 'Características', 'Servicios', 'Testimonios', 'Contacto', 'Galería', 'Formulario', 'Mapa', 'Equipo', 'FAQ'];
        $componentTypes = ['Texto', 'Imagen', 'Formulario', 'Mapa', 'Galería', 'Grid', 'Carrusel', 'Video', 'Botón', 'Tarjeta'];
        $actionTypes = ['created', 'edited', 'deleted'];
        
        // Crear 20 registros de actividad de ejemplo
        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $page = $pages->random();
            $sectionName = $sectionNames[array_rand($sectionNames)];
            
            // Generar entre 1 y 3 componentes aleatorios
            $numComponents = rand(1, 3);
            $components = [];
            for ($j = 0; $j < $numComponents; $j++) {
                $components[] = $componentTypes[array_rand($componentTypes)];
            }
            
            // Crear fecha aleatoria en los últimos 7 días
            $randomDate = Carbon::now()->subDays(rand(0, 7))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            
            PageActivity::create([
                'user_id' => $user->id,
                'page_id' => $page->id,
                'action_type' => $actionTypes[array_rand($actionTypes)],
                'section_name' => $sectionName,
                'components_used' => $components,
                'description' => "Cambios realizados en la sección {$sectionName} de la página {$page->name}",
                'created_at' => $randomDate,
                'updated_at' => $randomDate
            ]);
        }
        
        $this->command->info('Se han creado 20 registros de actividad de ejemplo.');
    }
}
