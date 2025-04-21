<?php

namespace App\Http\Controllers;

use App\Models\Page; // Importar el modelo Page
// Eliminar Request si ya no se usa
// use Illuminate\Http\Request;
use Illuminate\View\View; // Importar la clase View

class PageController extends Controller
{
    /**
     * Muestra la página designada como principal.
     *
     * @return \Illuminate\View\View
     */
    public function showHomepage(): View
    {
        // Buscar la primera página marcada como principal.
        // Usamos first() en lugar de firstOrFail() para poder manejar el caso donde ninguna está marcada.
        $homepage = Page::where('is_homepage', true)->first();

        // Si no se encuentra una página principal, mostrar una vista por defecto o un error.
        if (!$homepage) {
            // Opción 1: Mostrar una vista simple indicando que no hay homepage
            // return view('no-homepage-defined'); 
            // Opción 2: Abortar con un 404 (o 500 si se considera error de configuración)
            abort(404, 'No se ha definido una página principal.');
            // Opción 3: Redirigir a una ruta de configuración (si aplica)
            // return redirect()->route('some.setup.route');
        }

        // Pasar los datos de la vista de la página principal a la vista 'pagerender'.
        return view('pagerender', ['pageData' => $homepage->view]);
    }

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
