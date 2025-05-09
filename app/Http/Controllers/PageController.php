<?php

namespace App\Http\Controllers;

use App\Models\Page; // Importar el modelo Page
// Eliminar Request si ya no se usa
// use Illuminate\Http\Request;
use Illuminate\View\View; // Importar la clase View
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    /**
     * Muestra la página designada como principal.
     *
     * @return \Illuminate\View\View
     */
    public function showHomepage(): View
    {
        try {
            // Buscar la primera página marcada como principal.
            $homepage = Page::where('is_homepage', true)->first();

            // Si no se encuentra una página principal, mostrar una vista por defecto
            if (!$homepage) {
                Log::warning('No hay página principal definida');
                return view('pagerender', ['pageData' => []]);
            }

            // Asegurar que view es un array
            $viewData = $homepage->view ?? [];
            if (!is_array($viewData)) {
                $viewData = [];
            }

            // Pasar los datos de la vista de la página principal a la vista 'pagerender'.
            return view('pagerender', ['pageData' => $viewData]);
        } catch (\Exception $e) {
            Log::error('Error al mostrar la página principal: ' . $e->getMessage());
            return view('pagerender', ['pageData' => []]);
        }
    }

    /**
     * Muestra la página basada en su slug.
     *
     * @param string $pageSlug El slug de la página capturado de la URL.
     * @return \Illuminate\View\View
     */
    public function show(string $pageSlug): View
    {
        try {
            // Buscar la página directamente por su slug.
            $page = Page::where('slug', $pageSlug)->first();

            // Si no se encuentra la página, mostrar un 404
            if (!$page) {
                Log::warning("Página no encontrada: {$pageSlug}");
                abort(404, "La página '{$pageSlug}' no existe.");
            }

            // Asegurar que view es un array
            $viewData = $page->view ?? [];
            if (!is_array($viewData)) {
                $viewData = [];
            }

            // Pasar los datos de la columna 'view' a la vista 'pagerender'.
            return view('pagerender', ['pageData' => $viewData]);
        } catch (\Exception $e) {
            Log::error("Error al mostrar la página {$pageSlug}: " . $e->getMessage());
            abort(500, "Error al cargar la página '{$pageSlug}'.");
        }
    }
}
