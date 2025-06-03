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
            // Verificar si es una vista previa del editor
            if (request('preview') === 'editor' && session()->has('editor_preview_data')) {
                return $this->showEditorPreview();
            }

            // Usar cache para la página principal
            $homepage = Cache::remember('homepage', self::CACHE_TTL, function () {
                return Page::where('is_homepage', true)
                    ->select(['id', 'title', 'slug', 'view', 'is_homepage'])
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
                'pageTitle' => $homepage->title ?? config('app.name', 'CMS Zajuna'),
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
            // Verificar si es una vista previa del editor
            if (request('preview') === 'editor' && session()->has('editor_preview_data')) {
                return $this->showEditorPreview($pageSlug);
            }

            // Usar cache por slug
            $page = Cache::remember("page.{$pageSlug}", self::CACHE_TTL, function () use ($pageSlug) {
                return Page::where('slug', $pageSlug)
                    ->select(['id', 'title', 'slug', 'view'])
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
                'pageTitle' => $page->title,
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
        if (!is_array($viewData)) {
            return [];
        }

        // Validación básica de estructura
        return array_filter($viewData, function ($item) {
            return is_array($item) && isset($item['type']);
        });
    }

    /**
     * Muestra la vista previa temporal del editor
     *
     * @param string|null $expectedSlug
     * @return \Illuminate\View\View
     */
    private function showEditorPreview(string $expectedSlug = null): View
    {
        try {
            // Obtener datos temporales del editor desde la sesión
            $previewData = session('editor_preview_data', []);
            $pageId = session('editor_preview_page_id');
            
            // Obtener información de la página si se especificó
            $pageTitle = config('app.name', 'CMS Zajuna');
            $pageSlug = '';
            
            if ($pageId) {
                try {
                    $page = Page::find($pageId);
                    if ($page) {
                        $pageTitle = $page->title . ' (Vista previa)';
                        $pageSlug = $page->slug;
                        
                        // Verificar que estamos viendo la página correcta si se especificó un slug
                        if ($expectedSlug && $page->slug !== $expectedSlug) {
                            // Si no coincide el slug, redirigir a la página correcta con preview
                            return redirect("/{$page->slug}?preview=editor");
                        }
                    }
                } catch (\Exception $e) {
                    Log::warning('Error al obtener página para vista previa: ' . $e->getMessage());
                    // Continuar sin información de página
                }
            } else {
                $pageTitle .= ' (Vista previa)';
            }
            
            // Sanitizar los datos de vista previa
            $viewData = $this->sanitizeViewData($previewData);
            
            Log::info('Showing editor preview', [
                'page_id' => $pageId,
                'expected_slug' => $expectedSlug,
                'actual_slug' => $pageSlug,
                'has_preview_data' => !empty($previewData)
            ]);
            
            return view('pagerender', [
                'pageData' => $viewData,
                'pageTitle' => $pageTitle,
                'pageSlug' => $pageSlug,
                'isPreview' => true
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error al mostrar vista previa del editor: ' . $e->getMessage(), [
                'expected_slug' => $expectedSlug,
                'trace' => $e->getTraceAsString()
            ]);
            
            // En lugar de mostrar error, redirigir al editor
            if (auth()->check()) {
                return redirect()->route('dashboard.editor')
                    ->with('error', 'Error en la vista previa. Por favor, intenta nuevamente.');
            }
            
            return view('pagerender', [
                'pageData' => [],
                'pageTitle' => 'Error en vista previa',
                'isPreview' => true
            ]);
        }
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
