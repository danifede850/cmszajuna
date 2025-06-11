<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\Attributes\On;

class PlaylistVideos extends Component
{
    public $content;
    public $colspan;
    public $hasChanges = false;
    
    // Propiedades para gestión de videos
    public $title = '';
    public $url = '';
    public $description = '';
    public $userType = '';
    public $editingIndex = null;
    
    // Propiedades del componente
    public $componentTitle = '';
    public $defaultUserType = '';
    
    // Propiedades para opciones de tipo de usuario
    public $availableUserTypes = [];
    public $currentActiveTab = null;

    public function mount()
    {
        // Inicializar contenido por defecto
        if (!isset($this->content['videos']) || !is_array($this->content['videos'])) {
            $this->content['videos'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->componentTitle = $this->content['title'] ?? 'Lista de Reproducción';
        $this->defaultUserType = $this->content['userType'] ?? '';
        
        // Inicializar tipos de usuario disponibles desde el contenido si existen
        $this->availableUserTypes = $this->content['availableUserTypes'] ?? [];
        
        // NO usar valores por defecto - el componente debe estar vacío hasta sincronizar
        // Solo usar si ya estaban guardados en el contenido
        
        // Establecer el primer tipo como predeterminado si hay tipos disponibles
        if (empty($this->userType) && !empty($this->availableUserTypes)) {
            $this->userType = $this->availableUserTypes[0]['value'];
        }
        
        // Solicitar las pestañas del manual si hay uno en la página
        $this->dispatch('request-manual-tabs');
    }
    
    /**
     * Método directo para obtener las pestañas del Manual de Usuario en la misma página
     */
    public function getManualTabsFromSamePage()
    {
        // Usar eventos Livewire para comunicarse con el Manual de Usuario
        $this->js('
            console.log("🔄 Solicitando pestañas del Manual de Usuario...");
            
            // Primero escuchar eventos de manual-tabs-updated
            window.addEventListener("manual-tabs-updated", function(event) {
                console.log("📩 PlaylistVideos recibió evento manual-tabs-updated:", event.detail);
                if (event.detail && event.detail.availableTabs) {
                    $wire.call("receiveManualTabs", event.detail.availableTabs);
                }
            });
            
            console.log("👂 Listener agregado para manual-tabs-updated");
            
            // Emitir evento global para solicitar pestañas
            window.dispatchEvent(new CustomEvent("request-manual-tabs", {
                detail: {
                    requesterId: "playlist-videos",
                    timestamp: Date.now()
                }
            }));
            
            console.log("📤 Evento request-manual-tabs enviado");
            
            // Timeout para mostrar mensaje si no hay respuesta
            setTimeout(function() {
                console.log("⏰ Timeout - verificando si se recibieron pestañas");
                $wire.call("showSyncSuccess", "Solicitud enviada. Si no hay respuesta, no hay Manual de Usuario en esta página.");
            }, 2000);
        ');
    }

    /**
     * Método mejorado de sincronización que busca el Manual real
     */
    public function syncWithManual()
    {
        $this->getManualTabsFromSamePage();
    }
    
    /**
     * Método específico para mostrar error cuando no hay manual en el editor
     */
    public function showManualNotFoundInEditor()
    {
        $this->dispatch('showToastMessage', [
            'text' => 'Para sincronizar, primero agrega un componente "Manual de Usuario" a esta página y crea algunas pestañas.',
            'heading' => 'Manual de Usuario requerido',
            'variant' => 'warning',
            'position' => 'top-right',
            'duration' => 6000,
        ]);
    }
    
    /**
     * Mostrar error de sincronización
     */
    public function showSyncError($message)
    {
        $this->dispatch('showToastMessage', [
            'text' => $message,
            'heading' => 'Error de Sincronización',
            'variant' => 'danger',
            'position' => 'top-right',
            'duration' => 4000,
        ]);
    }
    
    /**
     * Recibir datos de la página desde JavaScript y sincronizar
     */
    public function receivePageData($pageData)
    {
        try {
            $foundManual = false;
            
            if (isset($pageData['sections'])) {
                foreach ($pageData['sections'] as $section) {
                    if (isset($section['components'])) {
                        foreach ($section['components'] as $component) {
                            // Buscar elementos de tipo ManualesUsuario
                            if (isset($component['type']) && $component['type'] === 'manuales-usuario') {
                                if (isset($component['content']['tabs']) && is_array($component['content']['tabs'])) {
                                    $availableTabs = [];
                                    foreach ($component['content']['tabs'] as $index => $tab) {
                                        $availableTabs[] = [
                                            'index' => $index,
                                            'label' => $tab['label'] ?? "Pestaña " . ($index + 1),
                                            'value' => $tab['label'] ?? "pestana_" . ($index + 1)
                                        ];
                                    }
                                    
                                    if (!empty($availableTabs)) {
                                        $this->availableUserTypes = $availableTabs;
                                        $this->content['availableUserTypes'] = $this->availableUserTypes;
                                        
                                        // Establecer la primera pestaña como activa si no hay una definida
                                        if (empty($this->defaultUserType)) {
                                            $this->defaultUserType = $availableTabs[0]['value'];
                                            $this->content['userType'] = $this->defaultUserType;
                                        }
                                        
                                        // Actualizar el tipo seleccionado si ya no existe
                                        $currentValues = array_column($this->availableUserTypes, 'value');
                                        if (!empty($this->userType) && !in_array($this->userType, $currentValues)) {
                                            $this->userType = $this->availableUserTypes[0]['value'];
                                        }
                                        
                                        $foundManual = true;
                                        $this->hasChanges = true;
                                        
                                        \Log::info('PlaylistVideos Editor: Sincronizado con Manual de Usuario', [
                                            'availableUserTypes' => $this->availableUserTypes
                                        ]);
                                        
                                        break 2; // Salir de ambos loops
                                    }
                                }
                            }
                        }
                    }
                }
            }
            
            if ($foundManual) {
                $tabNames = array_column($this->availableUserTypes, 'label');
                $this->dispatch('showToastMessage', [
                    'text' => 'Sincronizado con ' . count($tabNames) . ' pestañas: ' . implode(', ', $tabNames),
                    'heading' => 'Sincronización Exitosa',
                    'variant' => 'success',
                    'position' => 'top-right',
                    'duration' => 5000,
                ]);
            } else {
                $this->dispatch('showToastMessage', [
                    'text' => 'No se encontró ningún Manual de Usuario en esta página',
                    'heading' => 'Sin Manual Encontrado',
                    'variant' => 'warning',
                    'position' => 'top-right',
                    'duration' => 4000,
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::warning('PlaylistVideos Editor: Error al procesar datos de página', [
                'error' => $e->getMessage()
            ]);
            
            $this->dispatch('showToastMessage', [
                'text' => 'Error al procesar datos: ' . $e->getMessage(),
                'heading' => 'Error de Sincronización',
                'variant' => 'danger',
                'position' => 'top-right',
                'duration' => 5000,
            ]);
        }
    }
    
    #[On('manual-tab-changed')]
    public function handleManualTabChange($activeTabIndex = null, $activeTabLabel = null, $activeTabValue = null, $availableTabs = [])
    {
        // Actualizar las pestañas disponibles dinámicamente
        if (is_array($availableTabs) && !empty($availableTabs)) {
            $this->availableUserTypes = $availableTabs;
            
            // Actualizar el contenido para que se guarde
            $this->content['availableUserTypes'] = $this->availableUserTypes;
            
            // Si no hay tipo seleccionado o el seleccionado ya no existe, usar el primero disponible
            $currentValues = array_column($this->availableUserTypes, 'value');
            if (empty($this->userType) || !in_array($this->userType, $currentValues)) {
                if (!empty($this->availableUserTypes)) {
                    $this->userType = $this->availableUserTypes[0]['value'];
                }
            }
            
            // Actualizar el tipo por defecto si coincide con la pestaña activa
            if (!empty($activeTabValue)) {
                $this->currentActiveTab = $activeTabValue;
                
                // Si el tipo por defecto está vacío, usar la pestaña activa
                if (empty($this->defaultUserType)) {
                    $this->defaultUserType = $activeTabValue;
                    $this->content['userType'] = $this->defaultUserType;
                }
            }
            
            $this->hasChanges = true;
        }
    }
    
    /**
     * Escuchar cuando las pestañas del Manual de Usuario se actualicen automáticamente
     */
    #[On('manual-tabs-updated')]
    public function handleManualTabsUpdate($availableTabs)
    {
        // Agregar debugging
        error_log("PlaylistVideos recibió manual-tabs-updated: " . json_encode($availableTabs));
        
        $this->receiveManualTabs($availableTabs);
    }
    
    // Escuchar cuando otros componentes soliciten las pestañas
    #[On('request-manual-tabs')]
    public function handleTabsRequest()
    {
        // No necesitamos hacer nada aquí, solo el Manual de Usuario responde
    }
    
    public function addVideo()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'description' => 'nullable|string|max:500',
            'userType' => 'required|string'
        ]);
        
        $this->content['videos'][] = [
            'id' => uniqid('video_'),
            'title' => $this->title,
            'url' => $this->url,
            'description' => $this->description,
            'userType' => $this->userType,
            'created_at' => now()->toISOString()
        ];
        
        $this->reset(['title', 'url', 'description']);
        // Mantener el tipo seleccionado para facilitar la adición de más videos del mismo tipo
        $this->hasChanges = true;
    }
    
    public function editVideo($index)
    {
        $this->editingIndex = $index;
        $video = $this->content['videos'][$index];
        
        $this->title = $video['title'] ?? '';
        $this->url = $video['url'] ?? '';
        $this->description = $video['description'] ?? '';
        $this->userType = $video['userType'] ?? ($this->availableUserTypes[0]['value'] ?? '');
    }
    
    public function updateVideo()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'description' => 'nullable|string|max:500',
            'userType' => 'required|string'
        ]);
        
        $video = &$this->content['videos'][$this->editingIndex];
        $video['title'] = $this->title;
        $video['url'] = $this->url;
        $video['description'] = $this->description;
        $video['userType'] = $this->userType;
        $video['updated_at'] = now()->toISOString();
        
        $this->cancelEdit();
        $this->hasChanges = true;
    }
    
    public function removeVideo($index)
    {
        if (isset($this->content['videos'][$index])) {
            array_splice($this->content['videos'], $index, 1);
            $this->hasChanges = true;
        }
    }
    
    public function moveVideoUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['videos'][$index];
        $this->content['videos'][$index] = $this->content['videos'][$index - 1];
        $this->content['videos'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveVideoDown($index)
    {
        if ($index >= count($this->content['videos']) - 1) return;
        
        $temp = $this->content['videos'][$index];
        $this->content['videos'][$index] = $this->content['videos'][$index + 1];
        $this->content['videos'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function cancelEdit()
    {
        $this->editingIndex = null;
        $this->reset(['title', 'url', 'description']);
        // Mantener el tipo seleccionado
    }
    
    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function updateComponentTitle()
    {
        $this->content['title'] = $this->componentTitle;
        $this->hasChanges = true;
    }
    
    public function updateDefaultUserType()
    {
        $this->content['userType'] = $this->defaultUserType;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'videos' => $this->content['videos'],
            'title' => $this->componentTitle,
            'userType' => $this->defaultUserType,
            'availableUserTypes' => $this->availableUserTypes,
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    public function getYoutubeId($url)
    {
        if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $url, $matches)) {
            return $matches[1];
        }
        if (preg_match('/youtu\.be\/([^?]+)/', $url, $matches)) {
            return $matches[1];
        }
        if (preg_match('/youtube\.com\/embed\/([^?]+)/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
    
    public function getThumbnail($url)
    {
        $youtubeId = $this->getYoutubeId($url);
        if ($youtubeId) {
            return "https://img.youtube.com/vi/{$youtubeId}/maxresdefault.jpg";
        }
        return null;
    }

    /**
     * Método alternativo para sincronizar usando el DOM del editor
     */
    public function syncFromEditor()
    {
        $this->js('
            console.log("=== SYNC FROM EDITOR DOM ===");
            
            // Buscar todos los componentes manuales-usuario en el DOM
            const manualComponents = document.querySelectorAll("[data-component-type=\"manuales-usuario\"]");
            console.log("Found manual components in DOM:", manualComponents.length);
            
            if (manualComponents.length > 0) {
                const firstManual = manualComponents[0];
                const componentId = firstManual.getAttribute("data-component-id");
                console.log("Manual component ID:", componentId);
                
                // Intentar obtener los datos del componente
                if (window.editorComponents && window.editorComponents[componentId]) {
                    const componentData = window.editorComponents[componentId];
                    console.log("Component data from window:", componentData);
                    
                    if (componentData.content && componentData.content.tabs) {
                        console.log("Found tabs:", componentData.content.tabs);
                        $wire.call("receiveManualTabs", componentData.content.tabs);
                        return;
                    }
                }
                
                $wire.call("showSyncError", "No se pudieron obtener las pestañas del manual");
            } else {
                $wire.call("showSyncError", "No se encontró ningún Manual de Usuario en esta página");
            }
        ');
    }
    
    /**
     * Recibir pestañas del manual y procesarlas
     */
    public function receiveManualTabs($tabs)
    {
        try {
            if (is_array($tabs) && !empty($tabs)) {
                $this->availableUserTypes = $tabs;
                $this->content['availableUserTypes'] = $this->availableUserTypes;
                
                // Establecer la primera pestaña como activa si no hay una definida
                if (empty($this->defaultUserType) && !empty($tabs)) {
                    $this->defaultUserType = $tabs[0]['value'];
                    $this->content['userType'] = $this->defaultUserType;
                }
                
                // Actualizar el tipo seleccionado si ya no existe
                $currentValues = array_column($this->availableUserTypes, 'value');
                if (!empty($this->userType) && !in_array($this->userType, $currentValues)) {
                    $this->userType = $this->availableUserTypes[0]['value'];
                }
                
                $this->hasChanges = true;
                
                $tabNames = array_column($this->availableUserTypes, 'label');
                $this->dispatch('showToastMessage', [
                    'text' => 'Sincronizado con ' . count($tabNames) . ' pestañas: ' . implode(', ', $tabNames),
                    'heading' => 'Sincronización Exitosa',
                    'variant' => 'success',
                    'position' => 'top-right',
                    'duration' => 5000,
                ]);
                
            } else {
                $this->showManualNotFoundInEditor();
            }
            
        } catch (\Exception $e) {
            $this->dispatch('showToastMessage', [
                'text' => 'Error al procesar pestañas: ' . $e->getMessage(),
                'heading' => 'Error de Sincronización',
                'variant' => 'danger',
                'position' => 'top-right',
                'duration' => 5000,
            ]);
        }
    }

    /**
     * Método directo para agregar las pestañas que están visibles en el manual
     */
    public function addVisibleTabs()
    {
        // Agregar directamente las pestañas que veo en la imagen
        $visibleTabs = [
            [
                'index' => 0,
                'label' => 'instructor',
                'value' => 'instructor'
            ]
        ];
        
        $this->availableUserTypes = $visibleTabs;
        $this->content['availableUserTypes'] = $this->availableUserTypes;
        
        // Establecer como tipo por defecto
        if (empty($this->defaultUserType)) {
            $this->defaultUserType = 'instructor';
            $this->content['userType'] = $this->defaultUserType;
        }
        
        // Establecer como tipo actual si está vacío
        if (empty($this->userType)) {
            $this->userType = 'instructor';
        }
        
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => 'Agregada pestaña: instructor',
            'heading' => 'Pestañas agregadas manualmente',
            'variant' => 'success',
            'position' => 'top-right',
            'duration' => 4000,
        ]);
    }

    /**
     * Mostrar mensaje de éxito temporal
     */
    public function showSyncSuccess($message)
    {
        $this->dispatch('showToastMessage', [
            'text' => $message,
            'heading' => 'Procesando...',
            'variant' => 'info',
            'position' => 'top-right',
            'duration' => 3000,
        ]);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.playlist-videos');
    }
} 