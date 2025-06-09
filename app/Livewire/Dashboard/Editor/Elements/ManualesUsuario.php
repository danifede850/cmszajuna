<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;

class ManualesUsuario extends Component
{
    use WithFileUploads;
    
    public $content;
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
        // Inicializar propiedades por defecto si no existen
        if (!isset($this->content['tabs']) || !is_array($this->content['tabs'])) {
            $this->content['tabs'] = [];
        }
        $this->colspan = $this->content['colspan'] ?? 1;
        
        // Asegurar que activeTab esté dentro del rango válido
        if (count($this->content['tabs']) === 0) {
            $this->activeTab = 0;
        } elseif ($this->activeTab >= count($this->content['tabs'])) {
            $this->activeTab = 0;
        }
        
        $this->refreshFiles();
    }

    public function refreshFiles()
    {
        try {
            $this->files = collect(\Storage::disk($this->disk)->files($this->currentPath))
                ->map(function ($file) {
                    // Generar URL dinámica que funciona en cualquier servidor
                    $url = request()->getSchemeAndHttpHost() . '/storage/' . $file;
                    return [
                        'name' => basename($file),
                        'path' => $file,
                        'url' => $url,
                        'type' => pathinfo($file, PATHINFO_EXTENSION),
                        'size' => \Storage::disk($this->disk)->size($file),
                    ];
                })->toArray();

            $this->directories = collect(\Storage::disk($this->disk)->directories($this->currentPath))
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
            $imagePath = $this->image->store('manuales/images', 'public');
            $imageUrl = request()->getSchemeAndHttpHost() . '/storage/' . $imagePath;
        } elseif ($this->selectedImageFromManager) {
            $imageUrl = $this->selectedImageFromManager;
        }

        if ($this->pdfFile) {
            $pdfPath = $this->pdfFile->store('manuales/pdfs', 'public');
            $pdfUrl = request()->getSchemeAndHttpHost() . '/storage/' . $pdfPath;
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
            $imagePath = $this->image->store('manuales/images', 'public');
            $tab['img'] = request()->getSchemeAndHttpHost() . '/storage/' . $imagePath;
        } elseif ($this->selectedImageFromManager) {
            $tab['img'] = $this->selectedImageFromManager;
        }

        if ($this->pdfFile) {
            $pdfPath = $this->pdfFile->store('manuales/pdfs', 'public');
            $tab['pdf'] = request()->getSchemeAndHttpHost() . '/storage/' . $pdfPath;
        } elseif ($this->selectedPdfFromManager) {
            $tab['pdf'] = $this->selectedPdfFromManager;
        }

        $tab['label'] = $this->label;

        $this->editingIndex = null;
        $this->reset(['label', 'image', 'pdfFile', 'selectedImageFromManager', 'selectedPdfFromManager']);
        $this->hasChanges = true;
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
        }
    }

    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }

    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'tabs' => $this->content['tabs'], 
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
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

    public function render()
    {
        return view('livewire.dashboard.editor.elements.manuales-usuario');
    }
} 