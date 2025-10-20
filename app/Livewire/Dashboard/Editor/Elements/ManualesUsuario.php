<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Helpers\FileUpload;
use Illuminate\Support\Facades\Storage;

class ManualesUsuario extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $pageId;
    public $colspan;
    public $hasChanges = false;
    public $activeTab = 0;
    
    // Variables para el formulario de edición
    public $editingIndex = null;
    public $label = '';
    public $image;
    public $pdfFile;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $selectedPdfFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';

    public function mount()
    {
        if (!isset($this->content['tabs']) || !is_array($this->content['tabs'])) {
            $this->content['tabs'] = [];
        }
        
        // No agregar pestañas por defecto: iniciar limpio
        
        $this->colspan = $this->content['colspan'] ?? 1;
        
        // Asegurar que activeTab esté dentro del rango válido
        if (count($this->content['tabs']) === 0) {
            $this->activeTab = 0;
        } elseif ($this->activeTab >= count($this->content['tabs'])) {
            $this->activeTab = 0;
        }
        
        $this->refreshFiles();
        
        // Agregar listener para solicitudes de pestañas (solo una vez)
        $this->js('
            if (!window.manualTabsListenerAdded) {
                window.addEventListener("request-manual-tabs", function(event) {
                    console.log("📨 Manual recibió solicitud de pestañas:", event.detail);
                    $wire.call("triggerTabsSync");
                });
                window.manualTabsListenerAdded = true;
                console.log("👂 Manual escuchando eventos request-manual-tabs");
            }
        ');
    }

    public function hydrate()
    {
        // Emitir eventos después de la hidratación también
        $this->emitTabsChanged();
    }

    public function refreshFiles()
    {
        try {
            $this->files = collect(Storage::disk($this->disk)->files($this->currentPath))
                ->map(function ($file) {
                    // Generar URL dinámica que funciona en cualquier servidor
                    $url = Storage::url($file);
                    return [
                        'name' => basename($file),
                        'path' => $file,
                        'url' => $url,
                        'type' => pathinfo($file, PATHINFO_EXTENSION),
                        'size' => Storage::disk($this->disk)->size($file),
                    ];
                })->toArray();

            $this->directories = collect(Storage::disk($this->disk)->directories($this->currentPath))
                ->map(function ($dir) {
                    return [
                        'name' => basename($dir),
                        'path' => $dir,
                    ];
                })->toArray();
        } catch (\Exception $e) {
            $this->files = [];
            $this->directories = [];
        }
    }

    public function setActiveTab($index)
    {
        // Validar que el índice esté dentro del rango válido
        if (isset($this->content['tabs']) && $index >= 0 && $index < count($this->content['tabs'])) {
            $this->activeTab = $index;
        }
    }

    public function addTab()
    {
        $this->validate([
            'label' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'pdfFile' => 'nullable|mimes:pdf|max:10240',
        ]);

        $imageUrl = '';
        $pdfUrl = '';

        if ($this->image) {
            $imagePath = FileUpload::storeWithOriginalName($this->image, 'manuales/images', 'public');
            $imageUrl = Storage::url($imagePath);
        } elseif ($this->selectedImageFromManager) {
            $imageUrl = $this->selectedImageFromManager;
        }

        if ($this->pdfFile) {
            $pdfPath = FileUpload::storeWithOriginalName($this->pdfFile, 'manuales/pdfs', 'public');
            $pdfUrl = Storage::url($pdfPath);
        } elseif ($this->selectedPdfFromManager) {
            $pdfUrl = $this->selectedPdfFromManager;
        }

        $this->content['tabs'][] = [
            'id' => uniqid(),
            'label' => $this->label,
            'img' => $imageUrl,
            'pdf' => $pdfUrl,
        ];

        $this->reset(['label', 'image', 'pdfFile', 'selectedImageFromManager', 'selectedPdfFromManager']);
        $this->hasChanges = true;
        
        // Emitir evento para sincronizar con PlaylistVideos
        $this->emitTabsChanged();
    }

    public function editTab($index)
    {
        $this->editingIndex = $index;
        $tab = $this->content['tabs'][$index];
        $this->label = $tab['label'];
        $this->selectedImageFromManager = $tab['img'] ?? '';
        $this->selectedPdfFromManager = $tab['pdf'] ?? '';
    }

    public function updateTab()
    {
        if ($this->editingIndex === null) return;

        $this->validate([
            'label' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'pdfFile' => 'nullable|mimes:pdf|max:10240',
        ]);

        $tab = &$this->content['tabs'][$this->editingIndex];

        if ($this->image) {
            $imagePath = FileUpload::storeWithOriginalName($this->image, 'manuales/images', 'public');
            $tab['img'] = Storage::url($imagePath);
        } elseif ($this->selectedImageFromManager) {
            $tab['img'] = $this->selectedImageFromManager;
        }

        if ($this->pdfFile) {
            $pdfPath = FileUpload::storeWithOriginalName($this->pdfFile, 'manuales/pdfs', 'public');
            $tab['pdf'] = Storage::url($pdfPath);
        } elseif ($this->selectedPdfFromManager) {
            $tab['pdf'] = $this->selectedPdfFromManager;
        }

        $tab['label'] = $this->label;

        $this->editingIndex = null;
        $this->reset(['label', 'image', 'pdfFile', 'selectedImageFromManager', 'selectedPdfFromManager']);
        $this->hasChanges = true;
        
        // Emitir evento para sincronizar con PlaylistVideos
        $this->emitTabsChanged();
    }

    public function removeTab($index)
    {
        if (isset($this->content['tabs'][$index])) {
            array_splice($this->content['tabs'], $index, 1);
            
            // Ajustar activeTab después de eliminar
            if (count($this->content['tabs']) === 0) {
                $this->activeTab = 0;
            } elseif ($this->activeTab >= count($this->content['tabs'])) {
                $this->activeTab = count($this->content['tabs']) - 1;
            } elseif ($this->activeTab > $index) {
                $this->activeTab = $this->activeTab - 1;
            }
            
            $this->hasChanges = true;
            
            // Emitir evento para sincronizar con PlaylistVideos
            $this->emitTabsChanged();
        }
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

    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'tabs' => $this->content['tabs'], 
            'colspan' => $this->colspan
        ]);
        // Registrar actividad granular
        $this->logComponentActivity();
        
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
            if (!empty($this->content['tabs'])) {
                $tabsCount = count($this->content['tabs']);
                $details = ' (' . $tabsCount . ' pestaña' . ($tabsCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Manuales de Usuario{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Manuales de Usuario'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Manuales de Usuario',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }

    public function selectImageFromManager($url)
    {
        $this->selectedImageFromManager = $url;
        $this->showFileManager = false;
        $this->hasChanges = true;
    }

    public function selectPdfFromManager($url)
    {
        $this->selectedPdfFromManager = $url;
        $this->showFileManager = false;
        $this->hasChanges = true;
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

        $parentPath = \Illuminate\Support\Str::beforeLast($this->currentPath, '/');
        $this->navigateTo($parentPath);
    }

    public function cancelEdit()
    {
        $this->editingIndex = null;
        $this->reset(['label', 'image', 'pdfFile', 'selectedImageFromManager', 'selectedPdfFromManager']);
    }

    /**
     * Método público para emitir eventos de pestañas (puede ser llamado desde JavaScript)
     */
    public function triggerTabsSync()
    {
        $this->emitTabsChanged();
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
        return view('livewire.dashboard.editor.elements.manuales-usuario');
    }

    /**
     * Emitir evento cuando cambien las pestañas para que PlaylistVideos se sincronice
     */
    private function emitTabsChanged()
    {
        if (!isset($this->content['tabs']) || !is_array($this->content['tabs'])) {
            $this->dispatch('manual-tabs-updated', availableTabs: []);
            return;
        }
        
        // Obtener todas las pestañas disponibles
        $availableTabs = [];
        foreach ($this->content['tabs'] as $index => $tab) {
            $availableTabs[] = [
                'index' => $index,
                'label' => $tab['label'] ?? "Pestaña " . ($index + 1),
                'value' => $tab['label'] ?? "pestana_" . ($index + 1)
            ];
        }
        
        // Solo enviar evento Livewire, sin JavaScript para evitar loops
        $this->dispatch('manual-tabs-updated', availableTabs: $availableTabs);
    }
} 