<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;
use App\Traits\LogsPageActivity;

class Info extends Component
{
    use WithFileUploads, LogsPageActivity;
    
    public $content;
    public $parentId;
    public $pageId; // Para logging granular
    public $image;
    public $title;
    public $description;
    public $additionalText;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    // Nuevas propiedades para múltiples imágenes
    public $selectedImages = [];
    public $additionalImages = [];
    
    // Nuevas propiedades para elementos imagen-texto individuales
    public $newElementText = '';
    public $newElementImage;
    public $newElementAlt = ''; // Texto alternativo para nuevo elemento
    public $editingElementIndex = null;
    public $editElementText = '';
    public $editElementImage;
    public $editElementAlt = ''; // Texto alternativo para elemento en edición
    
    // Propiedades para iconos Zajuna
    public $selectedZajunaIcon = '';
    public $showZajunaIcons = false;
    public $editingSelectedZajunaIcon = '';
    
    // Lista completa de iconos disponibles en la fuente zajuna
    public $availableZajunaIcons = [
        'zicon-247', 'zicon-a', 'zicon-a-', 'zicon-add', 'zicon-administration-server',
        'zicon-alert', 'zicon-api', 'zicon-assitent', 'zicon-calendar', 'zicon-calendar-check',
        'zicon-camp', 'zicon-campesena', 'zicon-cancel', 'zicon-certificated', 'zicon-change',
        'zicon-change-image', 'zicon-clock', 'zicon-closed-eyes', 'zicon-color', 'zicon-computer',
        'zicon-conference', 'zicon-contrast', 'zicon-conversation', 'zicon-conversation-1', 'zicon-cv',
        'zicon-dashboard', 'zicon-data-analyze', 'zicon-dislexia', 'zicon-document', 'zicon-down',
        'zicon-download', 'zicon-download-1', 'zicon-edit', 'zicon-edit-text', 'zicon-educate',
        'zicon-email', 'zicon-employment-sector', 'zicon-evidence', 'zicon-evidence-a', 'zicon-excelent',
        'zicon-facebook', 'zicon-facetime', 'zicon-farmer', 'zicon-feedback', 'zicon-feel',
        'zicon-feel1', 'zicon-field', 'zicon-folder', 'zicon-graduate', 'zicon-hans',
        'zicon-help', 'zicon-help-world', 'zicon-home', 'zicon-id', 'zicon-instagram',
        'zicon-instruction', 'zicon-instructors', 'zicon-integration', 'zicon-investigation', 'zicon-investigation-1',
        'zicon-key', 'zicon-lawer', 'zicon-left', 'zicon-level', 'zicon-library',
        'zicon-listen', 'zicon-loading', 'zicon-location', 'zicon-locker', 'zicon-logout',
        'zicon-logout-a', 'zicon-logo-zajuna', 'zicon-math', 'zicon-meet', 'zicon-menu',
        'zicon-message', 'zicon-metadata', 'zicon-name', 'zicon-navegation', 'zicon-notebook',
        'zicon-notification', 'zicon-notification-c', 'zicon-numbers', 'zicon-open-eye', 'zicon-open-eye-2',
        'zicon-paper', 'zicon-pdf-download', 'zicon-person', 'zicon-point-refer', 'zicon-pqr',
        'zicon-preview-picture', 'zicon-process', 'zicon-profile', 'zicon-prosecution', 'zicon-red',
        'zicon-relation', 'zicon-relation-1', 'zicon-relation-2', 'zicon-resotore', 'zicon-review',
        'zicon-review-time', 'zicon-right', 'zicon-search', 'zicon-security', 'zicon-seeds',
        'zicon-send-mensagge', 'zicon-server', 'zicon-server-1', 'zicon-settings', 'zicon-settings-1',
        'zicon-settings-2', 'zicon-settings-doc', 'zicon-settings-folder', 'zicon-settings-red', 'zicon-settings-world',
        'zicon-social-media', 'zicon-sofia-plus', 'zicon-star', 'zicon-support', 'zicon-support-1',
        'zicon-team', 'zicon-teamwork', 'zicon-test', 'zicon-time', 'zicon-time-line',
        'zicon-touch', 'zicon-training', 'zicon-up', 'zicon-upgrade', 'zicon-upload',
        'zicon-user-review', 'zicon-user-sena', 'zicon-verficated', 'zicon-verificate', 'zicon-verified',
        'zicon-video', 'zicon-voice', 'zicon-voice-assistant', 'zicon-win', 'zicon-x', 'zicon-youtube'
    ];
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // If no items exist, convert current content to first item
            if (isset($this->content['title']) || isset($this->content['description']) || isset($this->content['imageUrl'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'title' => $this->content['title'] ?? '¿Qué es English Does Work?',
                        'elements' => [
                            [
                                'id' => uniqid(),
                                'text' => $this->content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.',
                        'imageUrl' => $this->content['imageUrl'] ?? '',
                                'alt' => $this->content['alt'] ?? '',
                                'zajunaIcon' => $this->content['zajunaIcon'] ?? '',
                            ]
                        ]
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        // Migrar elementos existentes al nuevo formato
        if (isset($this->content['items'])) {
            foreach ($this->content['items'] as $index => $item) {
                if (!isset($item['elements'])) {
                    // Convertir formato antiguo al nuevo
                    $elements = [];
                    
                    // Elemento principal
                    if (isset($item['description'])) {
                        $elements[] =                             [
                                'id' => uniqid(),
                                'text' => $item['description'],
                                'imageUrl' => $item['imageUrl'] ?? '',
                                'alt' => $item['alt'] ?? '',
                                'zajunaIcon' => $item['zajunaIcon'] ?? '',
                            ];
                    }
                    
                    // Elementos adicionales
                    if (isset($item['additionalImages']) && is_array($item['additionalImages'])) {
                        foreach ($item['additionalImages'] as $imgIndex => $additionalImage) {
                            $elements[] = [
                                'id' => uniqid(),
                                'text' => ($imgIndex === 0 && !empty($item['additionalText'])) ? $item['additionalText'] : 'Información adicional.',
                                'imageUrl' => $additionalImage,
                                'alt' => '',
                                'zajunaIcon' => '',
                            ];
                        }
                    } elseif (!empty($item['additionalText'])) {
                        $elements[] = [
                            'id' => uniqid(),
                            'text' => $item['additionalText'],
                            'imageUrl' => '',
                            'alt' => '',
                            'zajunaIcon' => '',
                        ];
                    }
                    
                    $this->content['items'][$index]['elements'] = $elements;
                    
                    // Limpiar campos antiguos
                    unset($this->content['items'][$index]['description']);
                    unset($this->content['items'][$index]['additionalText']);
                    unset($this->content['items'][$index]['imageUrl']);
                    unset($this->content['items'][$index]['additionalImages']);
                }
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'info';
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->refreshFiles();
    }
    
    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (sólo imágenes)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    
                    // Solo procesamos imágenes
                    $validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = Storage::disk($this->disk)->url($path);
                    }
                    
                    $this->files[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'url' => $fileUrl,
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // Procesar directorios
            foreach ($directories as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                $this->directories[] = [
                    'name' => basename($path),
                    'path' => $path,
                ];
            }
        } catch (\Exception $e) {
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
                $this->refreshFiles();
            }
        }
    }
    
    public function navigateTo($path)
    {
        $this->currentPath = $path;
        $this->refreshFiles();
    }
    
    public function goToParentDirectory()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parentPath = Str::beforeLast($this->currentPath, '/');
        $this->navigateTo($parentPath);
    }
    
    public function selectImageFromManager($url)
    {
        $this->selectedImageFromManager = $url;
        $this->showFileManager = false;
        $this->hasChanges = true;
    }
    
    public function addElement($itemIndex = null)
    {
        $this->validate([
            'newElementText' => 'required|string|max:1000',
            'newElementImage' => 'nullable|image|max:2048',
        ], [
            'newElementText.required' => 'El texto del elemento es obligatorio.',
            'newElementText.max' => 'El texto del elemento no puede exceder los 1000 caracteres.',
            'newElementImage.image' => 'El archivo debe ser una imagen válida.',
            'newElementImage.max' => 'La imagen no debe pesar más de 2MB.',
        ]);
        
        $imageUrl = '';
        $zajunaIcon = '';
        
        if ($this->newElementImage) {
            $imagePath = FileUpload::storeWithOriginalName($this->newElementImage, 'images', 'public');
            $imageUrl = Storage::url($imagePath);
        } elseif ($this->selectedImageFromManager) {
            $imageUrl = $this->selectedImageFromManager;
        } elseif ($this->selectedZajunaIcon) {
            $zajunaIcon = $this->selectedZajunaIcon;
        }
        
        // Si no se proporciona itemIndex, usar el que está siendo editado actualmente
        $targetIndex = $itemIndex ?? $this->editingIndex;
        
        if ($targetIndex !== null && isset($this->content['items'][$targetIndex])) {
            $newElement = [
                'id' => uniqid(),
                'text' => $this->newElementText,
                'imageUrl' => $imageUrl,
                'alt' => $this->newElementAlt ?? '', // Texto alternativo para accesibilidad
                'zajunaIcon' => $zajunaIcon,
            ];
            
            $this->content['items'][$targetIndex]['elements'][] = $newElement;
            
            // Registrar actividad granular
            if ($this->pageId) {
                $sectionName = $this->content['items'][$targetIndex]['title'] ?? 'Info';
                $elementType = $imageUrl ? 'imagen con texto' : ($zajunaIcon ? 'icono con texto' : 'elemento de texto');
                
                $this->logElementActivity(
                    $this->pageId,
                    'element_added',
                    $elementType,
                    [
                        'text' => $this->newElementText,
                        'imageUrl' => $imageUrl,
                        'zajunaIcon' => $zajunaIcon
                    ],
                    $sectionName
                );
            }
        }
        
        $this->reset(['newElementText', 'newElementImage', 'newElementAlt', 'selectedImageFromManager', 'selectedZajunaIcon']);
        $this->hasChanges = true;
    }
    
    public function editElement($itemIndex, $elementIndex)
    {
        // Limpiar primero para evitar conflictos
        $this->resetElementForm();
        
        $this->editingIndex = $itemIndex;
        $this->editingElementIndex = $elementIndex;
        $element = $this->content['items'][$itemIndex]['elements'][$elementIndex];
        $this->editElementText = $element['text'];
        $this->selectedImageFromManager = $element['imageUrl'] ?? '';
        $this->editElementAlt = $element['alt'] ?? '';
        $this->editingSelectedZajunaIcon = $element['zajunaIcon'] ?? '';
    }
    
    public function updateElement()
    {
        if ($this->editingIndex === null || $this->editingElementIndex === null) return;
        
        $this->validate([
            'editElementText' => 'required|string|max:1000',
            'editElementImage' => 'nullable|image|max:2048',
        ], [
            'editElementText.required' => 'El texto del elemento es obligatorio.',
            'editElementText.max' => 'El texto del elemento no puede exceder los 1000 caracteres.',
            'editElementImage.image' => 'El archivo debe ser una imagen válida.',
            'editElementImage.max' => 'La imagen no debe pesar más de 2MB.',
        ]);
        
        // Obtener valores originales para logging
        $originalElement = $this->content['items'][$this->editingIndex]['elements'][$this->editingElementIndex];
        $sectionName = $this->content['items'][$this->editingIndex]['title'] ?? 'Info';
        
        $element = &$this->content['items'][$this->editingIndex]['elements'][$this->editingElementIndex];
        
        if ($this->editElementImage) {
            $imagePath = FileUpload::storeWithOriginalName($this->editElementImage, 'images', 'public');
            $element['imageUrl'] = Storage::url($imagePath);
            $element['zajunaIcon'] = ''; // Limpiar icono si se subió imagen
        } elseif ($this->selectedImageFromManager) {
            $element['imageUrl'] = $this->selectedImageFromManager;
            $element['zajunaIcon'] = ''; // Limpiar icono si se seleccionó imagen
        } elseif ($this->editingSelectedZajunaIcon) {
            $element['zajunaIcon'] = $this->editingSelectedZajunaIcon;
            $element['imageUrl'] = ''; // Limpiar imagen si se seleccionó icono
        }
        
        $element['text'] = $this->editElementText;
        $element['alt'] = $this->editElementAlt ?? '';
        
        // Registrar actividad granular
        if ($this->pageId) {
            $elementType = !empty($element['imageUrl']) ? 'imagen con texto' : 
                         (!empty($element['zajunaIcon']) ? 'icono con texto' : 'elemento de texto');
            
            $this->logElementActivity(
                $this->pageId,
                'element_edited',
                $elementType,
                [
                    'text_old' => $originalElement['text'] ?? '',
                    'text_new' => $this->editElementText,
                    'imageUrl_old' => $originalElement['imageUrl'] ?? '',
                    'imageUrl_new' => $element['imageUrl'] ?? '',
                    'zajunaIcon_old' => $originalElement['zajunaIcon'] ?? '',
                    'zajunaIcon_new' => $element['zajunaIcon'] ?? ''
                ],
                $sectionName
            );
        }
        
        $this->resetElementForm();
        $this->editingIndex = null;
        $this->hasChanges = true;
    }
    
    public function removeElement($itemIndex, $elementIndex)
    {
        // Obtener información del elemento antes de eliminarlo para logging
        $elementToRemove = $this->content['items'][$itemIndex]['elements'][$elementIndex] ?? null;
        $sectionName = $this->content['items'][$itemIndex]['title'] ?? 'Info';
        
        // Eliminar el elemento
        array_splice($this->content['items'][$itemIndex]['elements'], $elementIndex, 1);
        
        // Registrar actividad granular
        if ($this->pageId && $elementToRemove) {
            $elementType = !empty($elementToRemove['imageUrl']) ? 'imagen con texto' : 
                         (!empty($elementToRemove['zajunaIcon']) ? 'icono con texto' : 'elemento de texto');
            
            $this->logElementActivity(
                $this->pageId,
                'element_deleted',
                $elementType,
                [
                    'text' => $elementToRemove['text'] ?? '',
                    'imageUrl' => $elementToRemove['imageUrl'] ?? '',
                    'zajunaIcon' => $elementToRemove['zajunaIcon'] ?? ''
                ],
                $sectionName
            );
        }
        
        $this->hasChanges = true;
    }
    
    public function moveElementUp($itemIndex, $elementIndex)
    {
        if ($elementIndex <= 0) return;
        
        $temp = $this->content['items'][$itemIndex]['elements'][$elementIndex];
        $this->content['items'][$itemIndex]['elements'][$elementIndex] = $this->content['items'][$itemIndex]['elements'][$elementIndex - 1];
        $this->content['items'][$itemIndex]['elements'][$elementIndex - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveElementDown($itemIndex, $elementIndex)
    {
        $elements = $this->content['items'][$itemIndex]['elements'];
        if ($elementIndex >= count($elements) - 1) return;
        
        $temp = $elements[$elementIndex];
        $this->content['items'][$itemIndex]['elements'][$elementIndex] = $elements[$elementIndex + 1];
        $this->content['items'][$itemIndex]['elements'][$elementIndex + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function addItem()
    {
        $this->validate([
            'title' => 'required|string|max:255',
        ], [
            'title.required' => 'El título del bloque es obligatorio.',
            'title.max' => 'El título no puede exceder los 255 caracteres.',
        ]);
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'title' => $this->title,
            'elements' => []
        ];
        
        $this->reset(['title']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        // Limpiar formularios de elementos para evitar conflictos
        $this->resetElementForm();
        
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'title' => 'required|string|max:255',
        ], [
            'title.required' => 'El título del bloque es obligatorio.',
            'title.max' => 'El título no puede exceder los 255 caracteres.',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        $item['title'] = $this->title;
        
        $this->reset(['title', 'editingIndex']);
        $this->hasChanges = true;
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
        $this->hasChanges = true;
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
            'items' => $this->content['items'], 
            'colspan' => $this->colspan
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
            if (!empty($this->content['items'])) {
                $itemsCount = count($this->content['items']);
                $details = ' (' . $itemsCount . ' elemento' . ($itemsCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Información{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Información'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Información',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }
    
    public function selectZajunaIcon($iconName)
    {
        if ($this->editingElementIndex !== null) {
            // Estamos editando un elemento existente
            $this->editingSelectedZajunaIcon = $iconName;
        } else {
            // Estamos agregando un nuevo elemento
            $this->selectedZajunaIcon = $iconName;
        }
        $this->showZajunaIcons = false;
        $this->hasChanges = true;
    }
    
    public function clearZajunaIcon()
    {
        if ($this->editingElementIndex !== null) {
            $this->editingSelectedZajunaIcon = '';
        } else {
            $this->selectedZajunaIcon = '';
        }
        $this->hasChanges = true;
    }
    
    public function resetElementForm()
    {
        $this->reset(['newElementText', 'newElementImage', 'newElementAlt', 'selectedImageFromManager', 'editElementText', 'editElementImage', 'editElementAlt', 'editingElementIndex', 'selectedZajunaIcon', 'editingSelectedZajunaIcon']);
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.info');
    }
} 