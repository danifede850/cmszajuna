<?php

namespace App\Livewire\Dashboard\Editor;

use Livewire\Component;
use App\Models\Page;
use App\Models\NavbarLink;
use App\Models\PageActivity;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PageController;

class Header extends Component
{   
    public $pageId;
    public $pages;
    public $view = [];

    protected $listeners = ['pages-updated' => 'refreshPagesList'];

    public function mount()
    {
        $this->loadPagesFromNavbar();
    }
    
    public function loadPagesFromNavbar()
    {
        // Cargar solo las páginas que están en el menú de navegación
        $this->pages = NavbarLink::with('page')
            ->orderBy('order')
            ->get()
            ->filter(function($link) {
                return $link->page_id && $link->page; // Solo enlaces que tienen página asociada
            })
            ->map(function($link) {
                return [
                    'id' => $link->page->id,
                    'name' => $link->name, // Usar el nombre del enlace, no de la página
                    'slug' => $link->page->slug,
                    'is_homepage' => $link->page->is_homepage,
                    'url' => $link->url,
                    'active' => $link->active
                ];
            })
            ->toArray();
            
        // Convertir a Collection para mantener compatibilidad
        $this->pages = collect($this->pages);
    }

    public function loadPage($pageId)
    {
        $page = Page::find($pageId);
        if ($page) {
            $this->view = $page->view ?? [];
            
            // Guardar tanto la vista como el ID de la página seleccionada
            $this->js('localStorage.setItem("editor-page", JSON.stringify(' . json_encode($this->view) . '))');
            $this->js('localStorage.setItem("editor-selected-page-id", "' . $pageId . '")');
            
            // Emitir pageId al componente Body para logging granular
            $this->dispatch('pageIdChanged', pageId: $pageId);
            
            // Mostrar mensaje de confirmación con el nombre de la página
            $this->dispatch('showToastMessage', [
                'text' => "Cargando página: {$page->name}...",
                'heading' => 'Cambiando página',
                'variant' => 'info',
                'position' => 'top-right',
                'duration' => 2000,
            ]);
            
            // Realizar reload para cargar el contenido de la nueva página
            // Ahora mantendrá la selección gracias al localStorage
            $this->js('setTimeout(() => { window.location.reload(); }, 500);');
            
        } else {
            // Si no se encuentra la página, mostrar mensaje de error
            $this->dispatch('showToastMessage', [
                'text' => 'No se pudo cargar la página seleccionada',
                'heading' => 'Error',
                'variant' => 'danger',
                'position' => 'top-right',
                'duration' => 3000,
            ]);
        }
    }

    public function savePage()
    {
        $this->validate([
            'pageId' => 'required|exists:pages,id',
        ]);

        try {
            $page = Page::find($this->pageId);
            
            // Guardar el orden actual
            $currentOrder = $page->order;
            
            // Asegurar que $this->view sea un array
            if (empty($this->view) || !is_array($this->view)) {
                $this->view = [];
            }
            
            // Detectar componentes modificados para el historial
            $componentsUsed = [];
            $sectionName = "Principal";
            $componentDetails = [];
            
            // Obtener la vista anterior para comparación
            $previousView = $page->view;
            
            // Inicializar variable para verificar si es la primera vez que se guarda
            $isFirstSave = empty($previousView) || !isset($previousView['sections']);
            
            // Detectar secciones agregadas o eliminadas
            $previousSections = $previousView['sections'] ?? [];
            $currentSections = $this->view['sections'] ?? [];
            
            // Detectar secciones eliminadas
            foreach ($previousSections as $sectionIndex => $section) {
                if (!isset($currentSections[$sectionIndex])) {
                    $componentDetails[] = [
                        'type' => 'Sección',
                        'action' => 'eliminada',
                        'details' => 'Se eliminó la sección "' . ($section['name'] ?? 'Sin nombre') . '"',
                        'position' => $sectionIndex + 1
                    ];
                }
            }
            
            // Detectar secciones agregadas
            foreach ($currentSections as $sectionIndex => $section) {
                if (!isset($previousSections[$sectionIndex])) {
                    $componentDetails[] = [
                        'type' => 'Sección',
                        'action' => 'agregada',
                        'details' => 'Se agregó la sección "' . ($section['name'] ?? 'Sin nombre') . '"',
                        'position' => $sectionIndex + 1
                    ];
                }
            }
            
            // Detectar cambios en componentes dentro de las secciones existentes
            foreach ($currentSections as $sectionIndex => $section) {
                if (isset($previousSections[$sectionIndex])) {
                    $previousComponents = $previousSections[$sectionIndex]['components'] ?? [];
                    $currentComponents = $section['components'] ?? [];
                    
                    // Detectar componentes eliminados
                    foreach ($previousComponents as $componentIndex => $component) {
                        if (!isset($currentComponents[$componentIndex])) {
                            $componentDetails[] = [
                                'type' => $this->mapComponentName($component['type']),
                                'action' => 'eliminado',
                                'details' => 'Se eliminó el componente',
                                'position' => $componentIndex + 1
                            ];
                        }
                    }
                    
                    // Detectar componentes agregados o modificados
                    foreach ($currentComponents as $componentIndex => $component) {
                        $isNewComponent = !isset($previousComponents[$componentIndex]);
                        $isModified = !$isNewComponent && $component != $previousComponents[$componentIndex];
                        
                        if ($isNewComponent || $isModified) {
                            // Obtener detalles significativos según el tipo de componente
                            $details = $this->getComponentDetails($component);
                            
                            $componentDetails[] = [
                                'type' => $this->mapComponentName($component['type']),
                                'action' => $isNewComponent ? 'agregado' : 'modificado',
                                'details' => $details,
                                'position' => $componentIndex + 1
                            ];
                        }
                    }
                }
            }
            
            $page->view = $this->view;
            $page->save();
            
            // Invalidar cache de la página para que se vea inmediatamente en la vista previa
            PageController::invalidatePageCache($page->slug);
            if ($page->is_homepage) {
                PageController::invalidatePageCache(); // También invalidar homepage si es la página principal
            }
            
            // Asegurar que se mantiene el orden
            if ($page->order != $currentOrder) {
                $page->update(['order' => $currentOrder]);
            }
            
            // Registrar actividades granulares para cada elemento modificado
            foreach ($componentDetails as $detail) {
                $actionType = match($detail['action']) {
                    'agregada', 'agregado' => 'element_added',
                    'modificado' => 'element_edited',
                    'eliminada', 'eliminado' => 'element_deleted',
                    default => 'element_edited'
                };
                
                PageActivity::create([
                    'user_id' => Auth::id(),
                    'page_id' => $page->id,
                    'action_type' => $actionType,
                    'section_name' => $sectionName,
                    'components_used' => [$detail['type']],
                    'description' => $this->generateElementDescription($actionType, $detail['type'], $detail, $sectionName),
                    'details' => [
                        'element_type' => $detail['type'],
                        'action' => $detail['action'],
                        'details' => $detail['details'],
                        'position' => $detail['position'] ?? null,
                        'granular' => true
                    ]
                ]);
            }
            
            // Registrar la actividad general solo si hay cambios significativos
            if (!empty($componentDetails) || $isFirstSave) {
                PageActivity::create([
                    'user_id' => Auth::id(),
                    'page_id' => $page->id,
                    'action_type' => 'edited',
                    'section_name' => $sectionName,
                    'components_used' => $componentsUsed,
                    'description' => 'Se editó la página "' . $page->name . '"',
                    'details' => json_encode([
                        'components_details' => $componentDetails,
                        'is_first_save' => $isFirstSave
                    ])
                ]);
            }

            $this->dispatch('showToastMessage', [
                'text' => 'Página guardada correctamente',
                'heading' => 'Página guardada',
                'variant' => 'success',
                'position' => 'top-right',
                'duration' => 5000,
            ]);

            // Actualizar localStorage con la vista guardada
            $this->js('localStorage.setItem("editor-page", JSON.stringify(' . json_encode($this->view) . '))');

            $this->js('$flux.modal("save-page-modal").close()');
        } catch (\Exception $e) {
            Log::error('Error al guardar la página: ' . $e->getMessage());
            
            $this->dispatch('showToastMessage', [
                'text' => 'Error al guardar la página: ' . $e->getMessage(),
                'heading' => 'Error',
                'variant' => 'danger',
                'position' => 'top-right',
                'duration' => 5000,
            ]);
        }
    }

    /**
     * Obtener detalles específicos según el tipo de componente
     */
    protected function getComponentDetails($component)
    {
        $type = $component['type'] ?? '';
        $details = '';
        
        switch ($type) {
            case 'text':
                // Para componentes de texto, extraer título o las primeras palabras
                if (isset($component['content']['title'])) {
                    $details = $component['content']['title'];
                } elseif (isset($component['content']['text'])) {
                    // Extraer primeras palabras limitando a 50 caracteres
                    $text = strip_tags($component['content']['text']);
                    $details = strlen($text) > 50 ? substr($text, 0, 47) . '...' : $text;
                }
                break;
                
                        case 'image':
                // Para imágenes, incluir la URL o descripción
                $details = isset($component['content']['alt']) ? $component['content']['alt'] : 'Imagen sin descripción';
                break;
                
            case 'video':
                // Para videos, incluir el título o URL
                $details = isset($component['content']['title']) ? $component['content']['title'] : 'Video';
                break;
                
            case 'form':
                // Para formularios, incluir el tipo
                $details = 'Formulario';
                if (isset($component['content']['title'])) {
                    $details .= ': ' . $component['content']['title'];
                }
                break;
                
            case 'gallery':
                // Para galerías, incluir cantidad de imágenes
                $imagesCount = isset($component['content']['items']) ? count($component['content']['items']) : 0;
                $details = 'Galería con ' . $imagesCount . ' imagen(es)';
                break;
                
            default:
                $details = 'Componente ' . ucfirst($type);
        }
        
        return $details;
    }

    /**
     * Mapear el tipo de componente a un nombre amigable para el usuario
     */
    protected function mapComponentName($type)
    {
        return match($type) {
            'text' => 'Texto',
            'image' => 'Imagen',
            'video' => 'Video',
            'playlist-videos' => 'Lista de Reproducción',
            'gallery' => 'Galería',
            'form' => 'Formulario',
            'map' => 'Mapa',
            'tabs' => 'Pestañas',
            'html' => 'HTML',
            'cards' => 'Tarjetas',
            'slider' => 'Carrusel',
            'campesena-desplegable' => 'Desplegable Campesena',
            default => ucfirst($type)
        };
    }

    public function refreshPagesList($silent = false)
    {
        $this->loadPagesFromNavbar();
        
        if (!$silent) {
            $this->dispatch('showToastMessage', [
                'text' => 'Lista sincronizada con el gestor de navegación (' . $this->pages->count() . ' elementos disponibles)',
                'heading' => 'Elementos sincronizados',
                'variant' => 'success',
                'position' => 'top-right',
                'duration' => 3000,
            ]);
        }
        
        Log::info('Elementos del menú cargados: ' . $this->pages->count() . ' encontrados');
    }
    
    public function refreshPagesListSilent()
    {
        $this->refreshPagesList(true);
    }

    /**
     * Genera una descripción legible para la actividad de un elemento
     */
    private function generateElementDescription($actionType, $elementType, $detail, $sectionName)
    {
        $actionText = match($actionType) {
            'element_added' => 'agregó',
            'element_edited' => 'modificó',
            'element_deleted' => 'eliminó',
            'element_moved' => 'movió',
            'element_copied' => 'copió',
            default => 'modificó'
        };

        $elementName = $this->getElementDisplayName($elementType);
        $section = $sectionName ? " en la sección \"$sectionName\"" : "";
        
        // Detalles específicos según el tipo de elemento
        $details = $detail['details'] ?? '';
        
        return "{$actionText} {$elementName}{$details}{$section}";
    }

    /**
     * Obtiene el nombre legible del tipo de elemento
     */
    private function getElementDisplayName($elementType)
    {
        return match($elementType) {
            'Imagen' => 'una imagen',
            'Video' => 'un video',
            'Texto' => 'un texto',
            'Tarjeta' => 'una tarjeta',
            'Botón' => 'un botón',
            'Desplegable' => 'un desplegable',
            'Icono con texto' => 'un icono con texto',
            'Slider' => 'un slider',
            'Sección' => 'una sección',
            'Información' => 'un bloque de información',
            'Tarjeta informativa' => 'una tarjeta informativa',
            'Separador' => 'un separador',
            'Menú' => 'un menú',
            'YouTube' => 'un video de YouTube',
            'SENA TV' => 'un programa de SENA TV',
            'Login' => 'un formulario de login',
            'Sección de video' => 'una sección de video',
            'Playlist de videos' => 'una playlist de videos',
            'Manuales de usuario' => 'manuales de usuario',
            'Niveles' => 'niveles',
            'Desplegable campesino' => 'un desplegable campesino',
            default => "un elemento ({$elementType})"
        };
    }

    public function render()
    {
        return view('livewire.dashboard.editor.header');
    }
}
