<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Page;
use App\Models\NavbarLink;
use App\Helpers\FileUpload;

class Menu extends Component
{
    use WithFileUploads;
    
    public $content;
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
            'title' => 'required|string',
            'redirect' => 'nullable|string',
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
        
        $this->reset(['icon', 'title', 'redirect', 'selectedImageFromManager', 'selectedZajunaIcon', 'selectedPageId', 'redirectType']);
        $this->hasChanges = true;
        
        // Actualizar vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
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
            'title' => 'required|string',
            'redirect' => 'nullable|string',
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
        
        // Actualizar vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
        
        // Actualizar vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
        
        // Actualizar vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
        $this->hasChanges = true;
        
        // Actualizar vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function updateColspan()
    {
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
        
        // Actualizar vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function updateHoverColor()
    {
        $this->content['hoverColor'] = $this->hoverColor;
        $this->hasChanges = true;
        
        // Emitir evento para actualizar la vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function updateBarColor()
    {
        $this->content['barColor'] = $this->barColor;
        $this->hasChanges = true;
        
        // Emitir evento para actualizar la vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function updateCircleColor()
    {
        $this->content['circleColor'] = $this->circleColor;
        $this->hasChanges = true;
        
        // Emitir evento para actualizar la vista previa inmediatamente
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
    }
    
    public function saveChanges()
    {
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan,
            'hoverColor' => $this->hoverColor,
            'barColor' => $this->barColor,
            'circleColor' => $this->circleColor
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.menu');
    }
}
