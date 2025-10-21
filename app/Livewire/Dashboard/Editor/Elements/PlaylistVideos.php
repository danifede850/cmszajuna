<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\Attributes\On;

class PlaylistVideos extends Component
{
    public $content;
    public $parentId;
    public $pageId;
    public $colspan;
    public $autoplay; // Propiedad para reproducción automática
    public $hasChanges = false;
    
    // Propiedades para gestión de videos
    public $title = '';
    public $url = '';
    public $description = '';
    public $altText = ''; // Texto alternativo para accesibilidad
    public $userType = '';
    public $editingIndex = null;
    
    // Propiedades del componente
    public $componentTitle = '';
    public $defaultUserType = '';
    
    // Propiedades para opciones de tipo de usuario
    public $availableUserTypes = [];
    public $currentActiveTab = null;
    
    // Propiedades para gestión independiente de categorías
    public $editingCategoryIndex = null;
    public $editingCategoryName = '';
    public $showCategoryManager = false;
    public $originalCategoryOrder = []; // Para restaurar el orden original
    
    // Propiedades para filtrado de videos
    public $selectedCategoryFilter = 'all';
    public $filteredVideosForEditing = [];
    
    // Modo de sincronización (true = automático, false = manual)
    public $syncModeAuto = false;

    public function mount()
    {
        // Inicializar contenido por defecto
        if (!isset($this->content['videos']) || !is_array($this->content['videos'])) {
            $this->content['videos'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->autoplay = $this->content['autoplay'] ?? false;
        $this->componentTitle = $this->content['title'] ?? 'Lista de Reproducción';
        $this->defaultUserType = $this->content['userType'] ?? '';
        
        // Inicializar tipos de usuario disponibles desde el contenido si existen
        $this->availableUserTypes = $this->content['availableUserTypes'] ?? [];
        
        // Modo de sincronización (desactivado por defecto)
        $this->syncModeAuto = $this->content['syncModeAuto'] ?? false;
        
        // El componente funciona sin categorías por defecto
        // Solo crear categorías si no existen Y si hay videos que las necesiten
        
        // Establecer el primer tipo como predeterminado si hay tipos disponibles
        if (empty($this->userType) && !empty($this->availableUserTypes)) {
            $this->userType = $this->availableUserTypes[0]['value'];
        }
        
        // Las categorías son opcionales - videos pueden no tener categoría
        if (empty($this->availableUserTypes)) {
            $this->userType = ''; // Sin categoría por defecto
        }
        
        // Asegurar que no esté en modo edición al inicializar
        $this->editingIndex = null;
        $this->reset(['title', 'url', 'description']);
        
        // Solicitar las pestañas del manual si hay uno en la página
        if ($this->syncModeAuto) {
            $this->dispatch('request-manual-tabs');
        }
        
        // Inicializar filtrado de videos
        $this->filterVideosForEditing();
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
     * Actualizar modo de sincronización
     */
    public function updateSyncMode()
    {
        $this->content['syncModeAuto'] = (bool) $this->syncModeAuto;
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => $this->syncModeAuto ? 'Sincronización automática activada' : 'Sincronización manual activada',
            'variant' => $this->syncModeAuto ? 'success' : 'info',
            'duration' => 2500,
        ]);
    }
    
    /**
     * Recibir datos de la página desde JavaScript y sincronizar
     */
    public function receivePageData($pageData)
    {
        try {
            $foundManual = false;
            if (!$this->syncModeAuto) {
                return;
            }
            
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
                                        // Verificar si realmente hay cambios antes de establecer hasChanges
                                        $previousTypes = $this->availableUserTypes ?? [];
                                        $previousDefaultType = $this->defaultUserType ?? '';
                                        $previousUserType = $this->userType ?? '';
                                        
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
                                        
                                        // Solo establecer hasChanges si realmente hay cambios
                                        $hasRealChanges = false;
                                        
                                        // Verificar si las categorías cambiaron
                                        if (json_encode($previousTypes) !== json_encode($this->availableUserTypes)) {
                                            $hasRealChanges = true;
                                        }
                                        
                                        // Verificar si el tipo por defecto cambió
                                        if ($previousDefaultType !== $this->defaultUserType) {
                                            $hasRealChanges = true;
                                        }
                                        
                                        // Verificar si el tipo de usuario cambió
                                        if ($previousUserType !== $this->userType) {
                                            $hasRealChanges = true;
                                        }
                                        
                                        if ($hasRealChanges) {
                                            $this->hasChanges = true;
                                        }
                                        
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
        if (!$this->syncModeAuto) {
            return;
        }
        // Actualizar las pestañas disponibles dinámicamente
        if (is_array($availableTabs) && !empty($availableTabs)) {
            // Verificar si realmente hay cambios antes de establecer hasChanges
            $previousTypes = $this->availableUserTypes ?? [];
            $previousDefaultType = $this->defaultUserType ?? '';
            $previousUserType = $this->userType ?? '';
            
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
            
            // Solo establecer hasChanges si realmente hay cambios
            $hasRealChanges = false;
            
            // Verificar si las categorías cambiaron
            if (json_encode($previousTypes) !== json_encode($this->availableUserTypes)) {
                $hasRealChanges = true;
            }
            
            // Verificar si el tipo por defecto cambió
            if ($previousDefaultType !== $this->defaultUserType) {
                $hasRealChanges = true;
            }
            
            // Verificar si el tipo de usuario cambió
            if ($previousUserType !== $this->userType) {
                $hasRealChanges = true;
            }
            
            if ($hasRealChanges) {
                $this->hasChanges = true;
            }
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
        if (!$this->syncModeAuto) {
            return;
        }
        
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
            'userType' => 'nullable|string'
        ], [
            'title.required' => 'El título es obligatorio',
            'title.max' => 'El título no puede tener más de 255 caracteres',
            'url.required' => 'La URL es obligatoria',
            'url.url' => 'La URL debe ser válida',
            'description.max' => 'La descripción no puede tener más de 500 caracteres'
        ]);
        
        $this->content['videos'][] = [
            'id' => uniqid('video_'),
            'title' => $this->title,
            'url' => $this->url,
            'description' => $this->description,
            'altText' => $this->altText ?? '',
            'userType' => $this->userType ?? '', // Permite categoría vacía
            'created_at' => now()->toISOString()
        ];
        
        // Ordenar videos por categoría después de agregar uno nuevo
        $this->sortVideosByCategory();
        
        $this->reset(['title', 'url', 'description']);
        // Mantener el tipo seleccionado para facilitar la adición de más videos del mismo tipo
        // No resetear userType para mantener la selección, incluso si está vacío
        $this->hasChanges = true;
        
        // Actualizar filtrado después de agregar video
        $this->filterVideosForEditing();
    }
    
    public function editVideo($index)
    {
        $this->editingIndex = $index;
        $video = $this->content['videos'][$index];
        
        $this->title = $video['title'] ?? '';
        $this->url = $video['url'] ?? '';
        $this->description = $video['description'] ?? '';
        $this->altText = $video['altText'] ?? '';
        // Mantener la categoría actual del video, o vacío si no tiene o no hay categorías disponibles
        $this->userType = $video['userType'] ?? '';
    }
    
    public function updateVideo()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'description' => 'nullable|string|max:500',
            'userType' => 'nullable|string'
        ], [
            'title.required' => 'El título es obligatorio',
            'title.max' => 'El título no puede tener más de 255 caracteres',
            'url.required' => 'La URL es obligatoria',
            'url.url' => 'La URL debe ser válida',
            'description.max' => 'La descripción no puede tener más de 500 caracteres'
        ]);
        
        $video = &$this->content['videos'][$this->editingIndex];
        $video['title'] = $this->title;
        $video['url'] = $this->url;
        $video['description'] = $this->description;
        $video['altText'] = $this->altText ?? '';
        $video['userType'] = $this->userType ?? ''; // Permite categoría vacía
        $video['updated_at'] = now()->toISOString();
        
        // Ordenar videos por categoría después de actualizar
        $this->sortVideosByCategory();
        
        $this->cancelEdit();
        $this->hasChanges = true;
        
        // Actualizar filtrado después de actualizar video
        $this->filterVideosForEditing();
    }
    
    public function removeVideo($index)
    {
        if (isset($this->content['videos'][$index])) {
            array_splice($this->content['videos'], $index, 1);
            $this->hasChanges = true;
            
            // Actualizar filtrado después de eliminar video
            $this->filterVideosForEditing();
        }
    }
    
    public function moveVideoUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['videos'][$index];
        $this->content['videos'][$index] = $this->content['videos'][$index - 1];
        $this->content['videos'][$index - 1] = $temp;
        
        $this->hasChanges = true;
        
        // Actualizar filtrado después de mover video
        $this->filterVideosForEditing();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Video movido hacia arriba',
            'variant' => 'success',
            'duration' => 2000,
        ]);
    }
    
    public function moveVideoDown($index)
    {
        if ($index >= count($this->content['videos']) - 1) return;
        
        $temp = $this->content['videos'][$index];
        $this->content['videos'][$index] = $this->content['videos'][$index + 1];
        $this->content['videos'][$index + 1] = $temp;
        
        $this->hasChanges = true;
        
        // Actualizar filtrado después de mover video
        $this->filterVideosForEditing();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Video movido hacia abajo',
            'variant' => 'success',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Mover video al inicio de la lista
     */
    public function moveVideoToTop($index)
    {
        if ($index <= 0) return;
        
        $video = $this->content['videos'][$index];
        array_splice($this->content['videos'], $index, 1);
        array_unshift($this->content['videos'], $video);
        
        $this->hasChanges = true;
        
        // Actualizar filtrado después de mover video
        $this->filterVideosForEditing();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Video movido al inicio',
            'variant' => 'success',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Mover video al final de la lista
     */
    public function moveVideoToBottom($index)
    {
        if ($index >= count($this->content['videos']) - 1) return;
        
        $video = $this->content['videos'][$index];
        array_splice($this->content['videos'], $index, 1);
        $this->content['videos'][] = $video;
        
        $this->hasChanges = true;
        
        // Actualizar filtrado después de mover video
        $this->filterVideosForEditing();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Video movido al final',
            'variant' => 'success',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Validar categorías de videos
     */
    public function validateVideoCategories()
    {
        $invalidVideos = [];
        $validCategories = collect($this->availableUserTypes)->pluck('value')->toArray();
        
        foreach ($this->content['videos'] as $index => $video) {
            $userType = $video['userType'] ?? '';
            if (!empty($userType) && !in_array($userType, $validCategories)) {
                $invalidVideos[] = [
                    'index' => $index,
                    'title' => $video['title'] ?? 'Sin título',
                    'category' => $userType
                ];
            }
        }
        
        return $invalidVideos;
    }
    
    /**
     * Obtener estadísticas de categorías
     */
    public function getCategoryStats()
    {
        $stats = [];
        $validCategories = collect($this->availableUserTypes)->pluck('value')->toArray();
        
        foreach ($validCategories as $category) {
            $count = collect($this->content['videos'])->where('userType', $category)->count();
            if ($count > 0) {
                $stats[$category] = $count;
            }
        }
        
        // Contar videos sin categoría
        $uncategorized = collect($this->content['videos'])->where('userType', '')->count();
        if ($uncategorized > 0) {
            $stats['Sin categoría'] = $uncategorized;
        }
        
        // Contar videos con categorías inválidas
        $invalidCategories = collect($this->content['videos'])->filter(function($video) use ($validCategories) {
            $userType = $video['userType'] ?? '';
            return !empty($userType) && !in_array($userType, $validCategories);
        })->count();
        
        if ($invalidCategories > 0) {
            $stats['Categorías inválidas'] = $invalidCategories;
        }
        
        return $stats;
    }
    
    /**
     * Corregir categorías inválidas
     */
    public function fixInvalidCategories()
    {
        $validCategories = collect($this->availableUserTypes)->pluck('value')->toArray();
        $fixedCount = 0;
        
        foreach ($this->content['videos'] as &$video) {
            $userType = $video['userType'] ?? '';
            if (!empty($userType) && !in_array($userType, $validCategories)) {
                // Intentar encontrar una categoría similar
                $similarCategory = $this->findSimilarCategory($userType, $validCategories);
                if ($similarCategory) {
                    $video['userType'] = $similarCategory;
                    $fixedCount++;
                } else {
                    // Si no hay categoría similar, dejar vacío
                    $video['userType'] = '';
                    $fixedCount++;
                }
            }
        }
        
        if ($fixedCount > 0) {
            $this->hasChanges = true;
            $this->dispatch('showToastMessage', [
                'text' => "Se corrigieron {$fixedCount} categoría(s) inválida(s)",
                'variant' => 'success'
            ]);
        }
        
        return $fixedCount;
    }
    
    /**
     * Encontrar categoría similar
     */
    private function findSimilarCategory($invalidCategory, $validCategories)
    {
        $invalidLower = strtolower($invalidCategory);
        
        foreach ($validCategories as $validCategory) {
            $validLower = strtolower($validCategory);
            
            // Verificar si hay similitud
            if (strpos($invalidLower, $validLower) !== false || 
                strpos($validLower, $invalidLower) !== false ||
                similar_text($invalidLower, $validLower) > strlen($invalidLower) * 0.7) {
                return $validCategory;
            }
        }
        
        return null;
    }
    
    /**
     * Ordenar videos por categoría
     */
    public function sortVideosByCategory()
    {
        if (empty($this->content['videos'])) {
            return;
        }
        
        // Obtener el orden de las categorías desde availableUserTypes
        $categoryOrder = [];
        foreach ($this->availableUserTypes as $index => $category) {
            $categoryOrder[$category['value']] = $index;
        }
        
        // Ordenar videos por categoría
        usort($this->content['videos'], function($a, $b) use ($categoryOrder) {
            $categoryA = $a['userType'] ?? '';
            $categoryB = $b['userType'] ?? '';
            
            // Si ambas categorías están en el orden definido
            if (isset($categoryOrder[$categoryA]) && isset($categoryOrder[$categoryB])) {
                return $categoryOrder[$categoryA] - $categoryOrder[$categoryB];
            }
            
            // Si solo una está en el orden definido, la que está definida va primero
            if (isset($categoryOrder[$categoryA])) {
                return -1;
            }
            if (isset($categoryOrder[$categoryB])) {
                return 1;
            }
            
            // Si ninguna está definida, ordenar alfabéticamente
            return strcmp($categoryA, $categoryB);
        });
        
        $this->hasChanges = true;
        
        // Emitir evento para mostrar notificación
        $this->dispatch('showToastMessage', [
            'text' => 'Videos ordenados por categoría correctamente',
            'variant' => 'success'
        ]);
    }
    
    public function cancelEdit()
    {
        $this->editingIndex = null;
        $this->reset(['title', 'url', 'description', 'altText']);
        // Mantener el tipo seleccionado
    }
    
    public function resetModalState()
    {
        // Método para limpiar el estado cuando se abre el modal
        $this->editingIndex = null;
        $this->reset(['title', 'url', 'description', 'altText']);
    }
    
        public function updateColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > $maxColspan) {
            $this->colspan = $maxColspan;
            session()->flash('colspan-warning', "El ancho se ha limitado a {$maxColspan} columnas para evitar desbordamiento en la sección.");
        }
        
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
        $this->validate([
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'videos' => $this->content['videos'],
            'title' => $this->componentTitle,
            'userType' => $this->defaultUserType,
            'availableUserTypes' => $this->availableUserTypes,
            'colspan' => $this->colspan,
            'autoplay' => $this->autoplay,
            'syncModeAuto' => (bool) $this->syncModeAuto
        ]);
        
        // Registrar actividad granular
        $this->logComponentActivity();
        
        $this->hasChanges = false;
    }
    
    /**
     * Registra la actividad del componente en el historial
     */
    private function logComponentActivity()
    {
        try {
            $pageId = $this->pageId ?? null;
            
            if (!$pageId) {
                $this->js("
                    const savedPageId = localStorage.getItem('editor-selected-page-id');
                    if (savedPageId) {
                        \$wire.set('pageId', savedPageId);
                        \$wire.logComponentActivityWithPageId(savedPageId);
                    }
                ");
                return;
            }
            
            $this->logComponentActivityWithPageId($pageId);
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad del componente: ' . $e->getMessage());
        }
    }
    
    /**
     * Registra la actividad con el pageId específico
     */
    public function logComponentActivityWithPageId($pageId)
    {
        try {
            $page = \App\Models\Page::find($pageId);
            if (!$page) return;
            
            // Generar descripción del componente
            $details = '';
            if (!empty($this->componentTitle)) {
                $details = ': "' . $this->componentTitle . '"';
            } elseif (!empty($this->content['videos'])) {
                $videosCount = count($this->content['videos']);
                $details = ' (' . $videosCount . ' video' . ($videosCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Playlist de Videos{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Playlist de Videos'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Playlist de Videos',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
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
            if (!$this->syncModeAuto) {
                return;
            }
            if (is_array($tabs) && !empty($tabs)) {
                // Verificar si realmente hay cambios antes de establecer hasChanges
                $previousTypes = $this->availableUserTypes ?? [];
                $previousDefaultType = $this->defaultUserType ?? '';
                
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
                
                // Solo establecer hasChanges si realmente hay cambios
                $hasRealChanges = false;
                
                // Verificar si las categorías cambiaron
                if (json_encode($previousTypes) !== json_encode($this->availableUserTypes)) {
                    $hasRealChanges = true;
                }
                
                // Verificar si el tipo por defecto cambió
                if ($previousDefaultType !== $this->defaultUserType) {
                    $hasRealChanges = true;
                }
                
                if ($hasRealChanges) {
                    $this->hasChanges = true;
                }
                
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
    
    
    public function editCategory($index)
    {
        $this->editingCategoryIndex = $index;
        $this->editingCategoryName = $this->availableUserTypes[$index]['label'];
    }
    
    public function updateCategory()
    {
        if ($this->editingCategoryIndex === null) return;
        
        $this->validate([
            'editingCategoryName' => 'required|string|max:50'
        ], [
            'editingCategoryName.required' => 'El nombre de la categoría es obligatorio',
            'editingCategoryName.max' => 'El nombre no puede tener más de 50 caracteres'
        ]);
        
        $oldLabel = $this->availableUserTypes[$this->editingCategoryIndex]['label'];
        $oldValue = $this->availableUserTypes[$this->editingCategoryIndex]['value'];
        $newValue = strtolower(str_replace(' ', '_', $this->editingCategoryName));
        
        $this->availableUserTypes[$this->editingCategoryIndex]['label'] = $this->editingCategoryName;
        $this->availableUserTypes[$this->editingCategoryIndex]['value'] = $newValue;
        
        // Actualizar todos los videos que tengan la categoría antigua
        foreach ($this->content['videos'] as &$video) {
            if (($video['userType'] ?? '') === $oldValue) {
                $video['userType'] = $newValue;
            }
        }
        
        $this->content['availableUserTypes'] = $this->availableUserTypes;
        $this->editingCategoryIndex = null;
        $this->editingCategoryName = '';
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => 'Categoría actualizada de "' . $oldLabel . '" a "' . $this->editingCategoryName . '"',
            'heading' => 'Categoría actualizada',
            'variant' => 'success',
            'position' => 'top-right',
            'duration' => 3000,
        ]);
    }
    
    public function deleteCategory($index)
    {
        
        $categoryToDelete = $this->availableUserTypes[$index];
        $deletedValue = $categoryToDelete['value'];
        
        // Mover videos de la categoría eliminada a "sin categoría"
        foreach ($this->content['videos'] as &$video) {
            if (($video['userType'] ?? '') === $deletedValue) {
                $video['userType'] = '';
            }
        }
        
        // Eliminar la categoría
        array_splice($this->availableUserTypes, $index, 1);
        
        // Reindexar
        foreach ($this->availableUserTypes as $i => &$category) {
            $category['index'] = $i;
        }
        
        $this->content['availableUserTypes'] = $this->availableUserTypes;
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => 'Categoría "' . $categoryToDelete['label'] . '" eliminada. Videos movidos a "sin categoría".',
            'heading' => 'Categoría eliminada',
            'variant' => 'info',
            'position' => 'top-right',
            'duration' => 4000,
        ]);
    }
    
    public function cancelEditCategory()
    {
        $this->editingCategoryIndex = null;
        $this->editingCategoryName = '';
    }
    
    /**
     * Toggle del desplegable de gestión de categorías
     */
    public function toggleCategoryManager()
    {
        $this->showCategoryManager = !$this->showCategoryManager;
        
        // Guardar el orden original cuando se abre por primera vez
        if ($this->showCategoryManager && empty($this->originalCategoryOrder)) {
            $this->originalCategoryOrder = $this->availableUserTypes;
        }
    }
    
    /**
     * Mover categoría hacia arriba
     */
    public function moveCategoryUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->availableUserTypes[$index];
        $this->availableUserTypes[$index] = $this->availableUserTypes[$index - 1];
        $this->availableUserTypes[$index - 1] = $temp;
        
        // Reindexar
        foreach ($this->availableUserTypes as $i => &$category) {
            $category['index'] = $i;
        }
        
        $this->content['availableUserTypes'] = $this->availableUserTypes;
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => 'Categoría movida hacia arriba',
            'variant' => 'success',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Mover categoría hacia abajo
     */
    public function moveCategoryDown($index)
    {
        if ($index >= count($this->availableUserTypes) - 1) return;
        
        $temp = $this->availableUserTypes[$index];
        $this->availableUserTypes[$index] = $this->availableUserTypes[$index + 1];
        $this->availableUserTypes[$index + 1] = $temp;
        
        // Reindexar
        foreach ($this->availableUserTypes as $i => &$category) {
            $category['index'] = $i;
        }
        
        $this->content['availableUserTypes'] = $this->availableUserTypes;
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => 'Categoría movida hacia abajo',
            'variant' => 'success',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Ordenar categorías alfabéticamente
     */
    public function sortCategoriesAlphabetically()
    {
        usort($this->availableUserTypes, function($a, $b) {
            return strcmp($a['label'], $b['label']);
        });
        
        // Reindexar
        foreach ($this->availableUserTypes as $i => &$category) {
            $category['index'] = $i;
        }
        
        $this->content['availableUserTypes'] = $this->availableUserTypes;
        $this->hasChanges = true;
        
        $this->dispatch('showToastMessage', [
            'text' => 'Categorías ordenadas alfabéticamente',
            'variant' => 'success',
            'duration' => 3000,
        ]);
    }
    
    /**
     * Restaurar el orden original de las categorías
     */
    public function resetCategoryOrder()
    {
        if (!empty($this->originalCategoryOrder)) {
            $this->availableUserTypes = $this->originalCategoryOrder;
            $this->content['availableUserTypes'] = $this->availableUserTypes;
            $this->hasChanges = true;
            
            $this->dispatch('showToastMessage', [
                'text' => 'Orden de categorías restaurado',
                'variant' => 'info',
                'duration' => 3000,
            ]);
        }
    }
    
    /**
     * Filtrar videos por categoría
     */
    public function filterVideosByCategory($categoryValue)
    {
        $this->selectedCategoryFilter = $categoryValue;
        $this->filterVideosForEditing();
        
        $categoryName = $categoryValue === 'all' ? 'todas las categorías' : 
                       ($categoryValue === 'uncategorized' ? 'sin categoría' : $categoryValue);
        
        $this->dispatch('showToastMessage', [
            'text' => "Mostrando videos de: {$categoryName}",
            'variant' => 'info',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Limpiar filtro de categoría
     */
    public function clearCategoryFilter()
    {
        $this->selectedCategoryFilter = 'all';
        $this->filterVideosForEditing();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Filtro de categoría limpiado',
            'variant' => 'info',
            'duration' => 2000,
        ]);
    }
    
    /**
     * Filtrar videos para edición basado en la categoría seleccionada
     */
    public function filterVideosForEditing()
    {
        $videos = $this->content['videos'] ?? [];
        $this->filteredVideosForEditing = [];
        
        foreach ($videos as $index => $video) {
            $videoCategory = $video['userType'] ?? '';
            
            $shouldInclude = false;
            
            switch ($this->selectedCategoryFilter) {
                case 'all':
                    $shouldInclude = true;
                    break;
                case 'uncategorized':
                    $shouldInclude = empty($videoCategory);
                    break;
                default:
                    $shouldInclude = $videoCategory === $this->selectedCategoryFilter;
                    break;
            }
            
            if ($shouldInclude) {
                $this->filteredVideosForEditing[] = [
                    'originalIndex' => $index,
                    'video' => $video
                ];
            }
        }
    }
    
    /**
     * Actualizar filtrado cuando se modifican videos
     */
    public function updatedContent()
    {
        $this->filterVideosForEditing();
    }

    
    public function getMaxColspanFromParent()
    {
        // Retornar 12 como máximo
        // La validación real se hace en el frontend con Alpine.js
        // que lee las columnas reales del padre desde localStorage
        return 12;
    }
    
    public function getValidColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        return min($this->content['colspan'] ?? 1, $maxColspan);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.playlist-videos');
    }
} 