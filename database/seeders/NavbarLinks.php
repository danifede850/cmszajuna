<?php

namespace Database\Seeders;

use App\Models\NavbarLink;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NavbarLinks extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Solo ejecutar el seeder si no hay enlaces existentes
        if (NavbarLink::count() > 0) {
            return;
        }

        $links = [
            [
                'name' => 'Inicio',
                'url' => '/inicio', 
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 1
            ],
            [
                'name' => 'Cursos Cortos',
                'url' => '/cursos-cortos',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 2
            ],
            [
                'name' => 'Bilinguismo', 
                'url' => '/bilinguismo',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 3
            ],
            [
                'name' => 'Titulada',
                'url' => '/titulada',
                'notification' => true,
                'target' => '_self',
                'active' => true,
                'order' => 4
            ],
            [
                'name' => 'Comunidad Aprendices',
                'url' => '/comunidad-aprendices',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 5
            ],
            [
                'name' => 'Comunidad Campesena',
                'url' => '/comunidad-campesena',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 6
            ]
        ];

        foreach($links as $link) {
            NavbarLink::create($link);
        }
    }
}
