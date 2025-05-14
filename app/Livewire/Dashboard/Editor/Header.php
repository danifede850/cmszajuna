<?php

namespace App\Livewire\Dashboard\Editor;

use Livewire\Component;
use App\Models\Page;
use App\Models\PageActivity;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Header extends Component
{   
    public $pageId;
    public $pages;
    public $view = [];

    public function mount()
    {
        $this->pages = Page::orderBy('order')->get();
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
            
            if (isset($this->view['sections']) && is_array($this->view['sections'])) {
                foreach ($this->view['sections'] as $sectionIndex => $section) {
                    if (isset($section['name'])) {
                        $sectionName = $section['name'];
                    }
                    
                    // Identificar componentes utilizados y registrar detalles
                    if (isset($section['components']) && is_array($section['components'])) {
                        foreach ($section['components'] as $componentIndex => $component) {
                            // Registrar tipo de componente para estadísticas generales
                            if (isset($component['type']) && !in_array($component['type'], $componentsUsed)) {
                                $componentsUsed[] = $this->mapComponentName($component['type']);
                            }
                            
                            // Determinar si es un componente nuevo o modificado
                            $isNewComponent = true;
                            $isModified = false;
                            
                            if (!$isFirstSave && 
                                isset($previousView['sections'][$sectionIndex]['components'][$componentIndex])) {
                                $prevComponent = $previousView['sections'][$sectionIndex]['components'][$componentIndex];
                                $isNewComponent = false;
                                
                                // Verificar si el componente ha sido modificado
                                if (json_encode($component) !== json_encode($prevComponent)) {
                                    $isModified = true;
                                }
                            }
                            
                            // Solo registrar componentes nuevos o modificados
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
            }
            
            $page->view = $this->view;
            $page->save();
            
            // Asegurar que se mantiene el orden
            if ($page->order != $currentOrder) {
                $page->update(['order' => $currentOrder]);
            }
            
            // Registrar la actividad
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

            $this->dispatch('showToastMessage', [
                'text' => 'Página guardada correctamente',
                'heading' => 'Página guardada',
                'variant' => 'success',
                'position' => 'top-right',
                'duration' => 5000,
            ]);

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
            'gallery' => 'Galería',
            'form' => 'Formulario',
            'map' => 'Mapa',
            'tabs' => 'Pestañas',
            'html' => 'HTML',
            'cards' => 'Tarjetas',
            'slider' => 'Carrusel',
            default => ucfirst($type)
        };
    }

    public function refreshPagesList()
    {
        $this->pages = Page::orderBy('order')->get();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Lista de páginas actualizada (' . $this->pages->count() . ' páginas)',
            'heading' => 'Actualizado',
            'variant' => 'info',
            'position' => 'top-right',
            'duration' => 3000,
        ]);
        
        Log::info('Páginas actualizadas: ' . $this->pages->count() . ' encontradas');
    }

    public function render()
    {
        return view('livewire.dashboard.editor.header');
    }
}
