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
        // Reemplazar guiones por espacios en el nombre de la URL.
        $nameWithSpaces = str_replace('-', ' ', $pageName);

        // Convertir el nombre (ahora con espacios) a minúsculas para la búsqueda.
        $searchName = strtolower($nameWithSpaces);

        // Buscar la página comparando el nombre en la BD (convertido a minúsculas) 
        // con el nombre de la URL (convertido a minúsculas y con espacios).
        $page = Page::whereRaw('LOWER(name) = ?', [$searchName])->firstOrFail();

        // Pasar los datos de la columna 'view' (que es un array) a la vista 'pagerender'.
        return view('pagerender', ['pageData' => $page->view]);
    }
}
