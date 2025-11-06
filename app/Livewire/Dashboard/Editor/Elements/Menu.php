<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Page;
use App\Models\NavbarLink;
use App\Helpers\FileUpload;
use App\Traits\LogsPageActivity;

class Menu extends Component
{
    use WithFileUploads, LogsPageActivity;
    
    public $content;
    public $parentId;
    public $pageId;
    public $icon;
    public $title;
    public $redirect;
    public $colspan;
    public $hoverColor;
    public $barColor;
    public $circleColor;
    public $editingIndex = null;
    public $hasChanges = false;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    // Propiedades para iconos Zajuna
    public $selectedZajunaIcon = null;
    public $showZajunaIcons = false;
    public $availableZajunaIcons = [];
    
    // Propiedades para páginas del sistema
    public $availablePages = [];
    public $selectedPageId = null;
    public $redirectType = 'url'; // 'url' o 'page'
    
    protected $listeners = ['pages-updated' => 'refreshPages'];
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            $this->content['items'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->hoverColor = $this->content['hoverColor'] ?? '#39a900';
        $this->barColor = $this->content['barColor'] ?? '#04324d';
        $this->circleColor = $this->content['circleColor'] ?? '#34a900';
        
        // Cargar páginas disponibles del sistema
        $this->loadAvailablePages();
        
        // Lista de iconos Zajuna disponibles
        $this->availableZajunaIcons = [
            'zicon-247', 'zicon-a', 'zicon-a-', 'zicon-add', 'zicon-administration-server',
            'zicon-alert', 'zicon-api', 'zicon-assitent', 'zicon-calendar-check', 'zicon-calendar',
            'zicon-campesena', 'zicon-camp', 'zicon-cancel', 'zicon-certificated', 'zicon-change-image',
            'zicon-change', 'zicon-clock', 'zicon-closed-eyes', 'zicon-color', 'zicon-computer',
            'zicon-conference', 'zicon-contrast', 'zicon-conversation-1', 'zicon-conversation', 'zicon-cv',
            'zicon-dashboard', 'zicon-data-analyze', 'zicon-dislexia', 'zicon-document', 'zicon-down',
            'zicon-download-1', 'zicon-download', 'zicon-edit-text', 'zicon-edit', 'zicon-educate',
            'zicon-email', 'zicon-employment-sector', 'zicon-evidence-a', 'zicon-evidence', 'zicon-excelent',
            'zicon-facebook', 'zicon-facetime', 'zicon-farmer', 'zicon-feedback', 'zicon-feel',
            'zicon-feel1', 'zicon-field', 'zicon-folder', 'zicon-graduate', 'zicon-hans',
            'zicon-help-world', 'zicon-help', 'zicon-home', 'zicon-id', 'zicon-instagram',
            'zicon-instruction', 'zicon-instructors', 'zicon-integration', 'zicon-investigation-1', 'zicon-investigation',
            'zicon-key', 'zicon-lawer', 'zicon-left', 'zicon-level', 'zicon-library',
            'zicon-listen', 'zicon-loading', 'zicon-location', 'zicon-locker', 'zicon-logo-zajuna',
            'zicon-logout-a', 'zicon-logout', 'zicon-math', 'zicon-meet', 'zicon-menu',
            'zicon-message', 'zicon-metadata', 'zicon-name', 'zicon-navegation', 'zicon-notebook',
            'zicon-notification-c', 'zicon-notification', 'zicon-numbers', 'zicon-open-eye-2', 'zicon-open-eye',
            'zicon-paper', 'zicon-pdf-download', 'zicon-person', 'zicon-point-refer', 'zicon-pqr',
            'zicon-preview-picture', 'zicon-process', 'zicon-profile', 'zicon-prosecution', 'zicon-red',
            'zicon-relation-1', 'zicon-relation-2', 'zicon-relation', 'zicon-resotore', 'zicon-review-time',
            'zicon-review', 'zicon-right', 'zicon-search', 'zicon-security', 'zicon-seeds',
            'zicon-send-mensagge', 'zicon-server-1', 'zicon-server', 'zicon-settings-1', 'zicon-settings-2',
            'zicon-settings-doc', 'zicon-settings-folder', 'zicon-settings-red', 'zicon-settings-world', 'zicon-settings',
            'zicon-social-media', 'zicon-sofia-plus', 'zicon-star', 'zicon-support-1', 'zicon-support',
            'zicon-team', 'zicon-teamwork', 'zicon-test', 'zicon-time-line', 'zicon-time',
            'zicon-touch', 'zicon-training', 'zicon-up', 'zicon-upgrade', 'zicon-upload',
            'zicon-user-review', 'zicon-user-sena', 'zicon-verficated', 'zicon-verificate', 'zicon-verified',
            'zicon-video', 'zicon-voice', 'zicon-voice-assistant', 'zicon-win', 'zicon-x', 'zicon-youtube'
        ];
        
        $this->refreshFiles();
    }
    
    public function loadAvailablePages()
    {
        // Cargar solo las páginas que están en el menú de navegación
        $this->availablePages = NavbarLink::with('page')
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
                    'url' => $link->page->is_homepage ? '/' : '/' . $link->page->slug,
                ];
            })
            ->toArray();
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
    }
    
    public function selectZajunaIcon($iconClass)
    {
        $this->selectedZajunaIcon = $iconClass;
        $this->showZajunaIcons = false;
        
        // Limpiar imagen seleccionada cuando se elige icono Zajuna
        $this->selectedImageFromManager = null;
        $this->icon = null;
    }
    
    public function clearZajunaIcon()
    {
        $this->selectedZajunaIcon = null;
    }
    
    public function clearAllIcons()
    {
        $this->selectedZajunaIcon = '';
        $this->selectedImageFromManager = '';
        $this->icon = null;
    }
    
    public function updateRedirectType()
    {
        // Limpiar campos cuando se cambia el tipo
        if ($this->redirectType === 'page') {
            $this->redirect = '';
        } else {
            $this->selectedPageId = null;
        }
    }
    
    public function refreshPages($silent = false)
    {
        $this->loadAvailablePages();
        // No mostrar mensaje cuando se actualiza automáticamente por evento
    }
    
    public function refreshPagesManual()
    {
        $this->loadAvailablePages();
        session()->flash('message', 'Lista sincronizada con el gestor de navegación (' . count($this->availablePages) . ' elementos disponibles)');
    }
    
    public function addItem()
    {
        $this->validate([
            'icon' => 'nullable|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
            'title' => 'required|string|max:255',
            'redirect' => 'nullable|string',
        ], [
            'title.required' => 'El título del elemento es obligatorio.',
            'title.max' => 'El título no puede exceder los 255 caracteres.',
            'icon.mimes' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, SVG, WebP).',
            'icon.max' => 'La imagen no debe pesar más de 2MB.',
        ]);
        
        $iconPath = null;
        $zajunaIcon = null;
        
        // Prioridad: Zajuna > Archivo subido > Gestor
        if ($this->selectedZajunaIcon) {
            $zajunaIcon = $this->selectedZajunaIcon;
        } elseif ($this->icon) {
            $storedPath = FileUpload::storeWithOriginalName($this->icon, 'menu', 'public');
            $iconPath = Storage::url($storedPath);
        } elseif ($this->selectedImageFromManager) {
            $iconPath = $this->selectedImageFromManager;
        }
        
        // El icono es opcional, no es necesario validar que exista
        
        // Determinar la URL de redirección
        $finalRedirect = '';
        if ($this->redirectType === 'page' && $this->selectedPageId) {
            $selectedPage = collect($this->availablePages)->firstWhere('id', $this->selectedPageId);
            if ($selectedPage) {
                $finalRedirect = $selectedPage['url'];
            }
        } elseif ($this->redirectType === 'url' && $this->redirect) {
            $finalRedirect = $this->redirect;
        }
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'icon' => $iconPath,
            'zajunaIcon' => $zajunaIcon,
            'title' => $this->title,
            'redirect' => $finalRedirect,
            'redirectType' => $this->redirectType,
            'selectedPageId' => $this->selectedPageId,
        ];
        
        // Registrar actividad granular
        if ($this->pageId) {
            $this->logElementActivity(
                $this->pageId,
                'element_added',
                'menu',
                [
                    'title' => $this->title,
                    'redirect' => $finalRedirect,
                    'redirectType' => $this->redirectType,
                    'has_icon' => !empty($iconPath) || !empty($zajunaIcon)
                ],
                'Menú'
            );
        }
        
        $this->reset(['icon', 'title', 'redirect', 'selectedImageFromManager', 'selectedZajunaIcon', 'selectedPageId', 'redirectType']);
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->title = $item['title'];
        $this->redirect = $item['redirect'] ?? '';
        $this->redirectType = $item['redirectType'] ?? 'url';
        $this->selectedPageId = $item['selectedPageId'] ?? null;
        
        // Cargar iconos existentes para la edición
        $this->selectedZajunaIcon = $item['zajunaIcon'] ?? null;
        $this->selectedImageFromManager = $item['icon'] ?? null;
        $this->icon = null; // Resetear archivo subido
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'icon' => 'nullable|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
            'title' => 'required|string|max:255',
            'redirect' => 'nullable|string',
        ], [
            'title.required' => 'El título del elemento es obligatorio.',
            'title.max' => 'El título no puede exceder los 255 caracteres.',
            'icon.mimes' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, SVG, WebP).',
            'icon.max' => 'La imagen no debe pesar más de 2MB.',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        // Prioridad: Zajuna > Archivo subido > Gestor > Mantener actual > Sin icono
        if ($this->selectedZajunaIcon) {
            $item['zajunaIcon'] = $this->selectedZajunaIcon;
            $item['icon'] = null; // Limpiar imagen cuando se usa Zajuna
        } elseif ($this->icon) {
            $storedPath = FileUpload::storeWithOriginalName($this->icon, 'menu', 'public');
            $item['icon'] = Storage::url($storedPath);
            $item['zajunaIcon'] = null; // Limpiar icono Zajuna cuando se usa imagen
        } elseif ($this->selectedImageFromManager) {
            $item['icon'] = $this->selectedImageFromManager;
            $item['zajunaIcon'] = null; // Limpiar icono Zajuna cuando se usa imagen
        } elseif ($this->selectedImageFromManager === '' && $this->selectedZajunaIcon === '') {
            // Si se hizo clic en "Quitar icono", limpiar todos los iconos
            $item['zajunaIcon'] = null;
            $item['icon'] = null;
        }
        // Si no se seleccionó nada nuevo, mantener los iconos actuales
        
        // Determinar la URL de redirección para la edición
        $finalRedirect = '';
        if ($this->redirectType === 'page' && $this->selectedPageId) {
            $selectedPage = collect($this->availablePages)->firstWhere('id', $this->selectedPageId);
            if ($selectedPage) {
                $finalRedirect = $selectedPage['url'];
            }
        } elseif ($this->redirectType === 'url' && $this->redirect) {
            $finalRedirect = $this->redirect;
        }
        
        $item['title'] = $this->title;
        $item['redirect'] = $finalRedirect;
        $item['redirectType'] = $this->redirectType;
        $item['selectedPageId'] = $this->selectedPageId;
        
        $this->reset(['icon', 'title', 'redirect', 'editingIndex', 'selectedImageFromManager', 'selectedZajunaIcon', 'selectedPageId', 'redirectType']);
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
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
    
    public function updateHoverColor()
    {
        $this->content['hoverColor'] = $this->hoverColor;
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
    }
    
    public function updateBarColor()
    {
        $this->content['barColor'] = $this->barColor;
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
    }
    
    public function updateCircleColor()
    {
        $this->content['circleColor'] = $this->circleColor;
        $this->hasChanges = true;
        
        // Solo marcar cambios, no enviar automáticamente
        // Los cambios se guardarán cuando el usuario presione "Guardar cambios"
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
        
        // Enviar todos los cambios de este elemento al editor contenedor para persistencia
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'] ?? [],
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor,
            'colspan' => $this->colspan,
        ]);

        // Registrar actividad granular
        $this->logComponentActivity();
        
        // Reiniciar estado de cambios local
        $this->hasChanges = false;
        
        // Cerrar el modal automáticamente después de guardar
        $this->dispatch('close-modal', name: 'edit-element-' . $this->content['id']);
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
            
            $description = "modificó el componente Menú{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Menú'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Menú',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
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
        return view('livewire.dashboard.editor.elements.menu');
    }
}
