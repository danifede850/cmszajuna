<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class Pages extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $pages = [
            'Inicio',
            'Bilingüismo',
            'Titulada',
            'Comunidad Aprendices',
            'Comunidad Campesena',
            'Soporte',
        ];

        foreach ($pages as $page) {
            Page::create([
                'name' => $page,
            ]);
        }
    }
}
