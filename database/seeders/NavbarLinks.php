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
        //
        $links = [
            [
                'name' => 'Inicio',
                'url' => '/inicio', 
                'notification' => false
            ],
            [
                'name' => 'Cursos Cortos',
                'url' => '/cursos-cortos',
                'notification' => false
            ],
            [
                'name' => 'Bilinguismo', 
                'url' => '/bilinguismo',
                'notification' => false
            ],
            [
                'name' => 'Titulada',
                'url' => '/titulada',
                'notification' => true
            ],
            [
                'name' => 'Comunidad Aprendices',
                'url' => '/comunidad-aprendices',
                'notification' => false
            ],
            [
                'name' => 'Comunidad Campesena',
                'url' => '/comunidad-campesena',
                'notification' => false
            ]
        ];

        foreach($links as $link) {
            NavbarLink::create($link);
        }
    }
}
