<?php

namespace App\Http\Controllers;

use App\Models\Page; // Importar el modelo Page
// Eliminar Request si ya no se usa
// use Illuminate\Http\Request;
use Illuminate\View\View; // Importar la clase View
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    /**
     * Tiempo de cache en minutos
     */
    private const CACHE_TTL = 60;

    /**
     * Muestra la página designada como principal.
     *
     * @return \Illuminate\View\View
     */
    public function showHomepage(): View
    {
        try {
            // Usar cache para la página principal
            $homepage = Cache::remember('homepage', self::CACHE_TTL, function () {
                return Page::where('is_homepage', true)
                    ->select(['id', 'name', 'slug', 'view', 'is_homepage'])
                    ->first();
            });

            // Si no se encuentra una página principal, mostrar una vista por defecto
            if (!$homepage) {
                Log::warning('No hay página principal definida');
                return view('pagerender', [
                    'pageData' => [],
                    'pageTitle' => config('app.name', 'CMS Zajuna')
                ]);
            }

            // Asegurar que view es un array
            $viewData = $this->sanitizeViewData($homepage->view);

            // Pasar los datos de la vista de la página principal a la vista 'pagerender'.
            return view('pagerender', [
                'pageData' => $viewData,
                'pageTitle' => $homepage->name ?? config('app.name', 'CMS Zajuna'),
                'pageSlug' => $homepage->slug
            ]);
        } catch (\Exception $e) {
            Log::error('Error al mostrar la página principal: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return view('pagerender', [
                'pageData' => [],
                'pageTitle' => config('app.name', 'CMS Zajuna')
            ]);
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
            // Usar cache por slug
            $page = Cache::remember("page.{$pageSlug}", self::CACHE_TTL, function () use ($pageSlug) {
                return Page::where('slug', $pageSlug)
                    ->select(['id', 'name', 'slug', 'view'])
                    ->first();
            });

            // Si no se encuentra la página, mostrar un 404
            if (!$page) {
                Log::warning("Página no encontrada: {$pageSlug}");
                abort(404, "La página '{$pageSlug}' no existe.");
            }

            // Asegurar que view es un array
            $viewData = $this->sanitizeViewData($page->view);

            // Pasar los datos de la columna 'view' a la vista 'pagerender'.
            return view('pagerender', [
                'pageData' => $viewData,
                'pageTitle' => $page->name,
                'pageSlug' => $page->slug
            ]);
        } catch (\Exception $e) {
            Log::error("Error al mostrar la página {$pageSlug}: " . $e->getMessage(), [
                'slug' => $pageSlug,
                'trace' => $e->getTraceAsString()
            ]);
            abort(500, "Error al cargar la página '{$pageSlug}'.");
        }
    }

    /**
     * Sanitiza y valida los datos de la vista
     *
     * @param mixed $viewData
     * @return array
     */
    private function sanitizeViewData($viewData): array
    {
        // Log para debug
        Log::info('sanitizeViewData input:', ['data' => $viewData, 'type' => gettype($viewData)]);
        
        if (!is_array($viewData)) {
            Log::info('ViewData no es array, retornando array vacío');
            return [];
        }

        // Si está vacío, retornar array vacío
        if (empty($viewData)) {
            Log::info('ViewData está vacío');
            return [];
        }

        // Validar y limpiar cada elemento
        $sanitizedData = [];
        foreach ($viewData as $index => $content) {
            if (!is_array($content)) {
                Log::warning("Elemento en índice {$index} no es un array:", ['content' => $content]);
                continue;
            }
            
            if (!isset($content['type'])) {
                Log::warning("Elemento en índice {$index} no tiene tipo:", ['content' => $content]);
                continue;
            }
            
            if (!isset($content['id'])) {
                $content['id'] = 'element-' . $index;
                Log::info("Agregando ID faltante para elemento {$index}");
            }
            
            $sanitizedData[] = $content;
        }

        Log::info('ViewData sanitizado:', ['count' => count($sanitizedData)]);
        return $sanitizedData;
    }

    /**
     * Invalida el cache de una página específica
     *
     * @param string $slug
     * @return void
     */
    public static function invalidatePageCache(string $slug = null): void
    {
        if ($slug) {
            Cache::forget("page.{$slug}");
            Log::info("Cache invalidated for page: {$slug}");
        } else {
            Cache::forget('homepage');
            Log::info("Homepage cache invalidated");
        }
        
        // También limpiar cache de vistas compiladas relacionadas con páginas
        try {
            \Artisan::call('view:clear');
        } catch (\Exception $e) {
            Log::warning('Could not clear view cache: ' . $e->getMessage());
        }
    }
}
