<?php

namespace App\Http\Controllers;

use App\Models\Page; // Importar el modelo Page
// Eliminar Request si ya no se usa
// use Illuminate\Http\Request;
use Illuminate\View\View; // Importar la clase View

class PageController extends Controller
{
    /**
     * Muestra la página basada en su slug.
     *
     * @param string $pageSlug El slug de la página capturado de la URL.
     * @return \Illuminate\View\View
     */
    public function show(string $pageSlug): View
    {
        // Buscar la página directamente por su slug.
        // firstOrFail() lanzará un 404 si no se encuentra el slug.
        $page = Page::where('slug', $pageSlug)->firstOrFail();

        // Pasar los datos de la columna 'view' a la vista 'pagerender'.
        return view('pagerender', ['pageData' => $page->view]);
    }
}
