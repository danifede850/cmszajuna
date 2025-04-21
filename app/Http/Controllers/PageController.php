<?php

namespace App\Http\Controllers;

use App\Models\Page; // Importar el modelo Page
use Illuminate\Http\Request;
use Illuminate\View\View; // Importar la clase View

class PageController extends Controller
{
    /**
     * Muestra la página basada en su nombre (o slug).
     *
     * @param string $pageName
     * @return \Illuminate\View\View
     */
    public function show(string $pageName): View
    {
        // Convertir el nombre de la página de la URL a minúsculas.
        $searchName = strtolower($pageName);

        // Buscar la página comparando el nombre en la BD (convertido a minúsculas) 
        // con el nombre de la URL (también en minúsculas).
        // Esto asegura una búsqueda insensible a mayúsculas/minúsculas.
        $page = Page::whereRaw('LOWER(name) = ?', [$searchName])->firstOrFail();

        // Pasar los datos de la columna 'view' (que es un array) a la vista 'pagerender'.
        return view('pagerender', ['pageData' => $page->view]);
    }
}
