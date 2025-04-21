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
        // Solo ejecutar si no hay páginas existentes
        if (Page::count() > 0) {
            // Si ya existen páginas, solo actualizamos el orden si no está establecido
            $pages = Page::whereNull('order')->orWhere('order', 0)->get();
            foreach ($pages as $index => $page) {
                $page->update(['order' => $index + 1]);
            }
            return;
        }

        $pages = [
            'Inicio',
            'Bilingüismo',
            'Titulada',
            'Comunidad Aprendices',
            'Comunidad Campesena',
            'Soporte',
        ];

        foreach ($pages as $index => $pageName) {
            Page::create([
                'name' => $pageName,
                'is_homepage' => ($pageName === 'Inicio'),
                'order' => $index + 1,
            ]);
        }
    }
}
