<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class Slider extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $pageId;
    public $image;
    public $alt;
    public $redirect;
    public $colspan;
    public $height = 'h-64';
    public $editingIndex = null;
    public $hasChanges = false;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        if (!isset($this->content['slides'])) {
            $this->content['slides'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->height = $this->content['height'] ?? 'h-64';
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
    }
    
    public function addSlide()
    {
        $this->validate([
            'image' => 'required_without:selectedImageFromManager|nullable|image|max:5120',
            'selectedImageFromManager' => 'required_without:image|nullable|string',
            'alt' => 'required|string|min:5|max:500',
            'redirect' => 'nullable|string',
        ], [
            'image.required_without' => 'Debes subir una imagen o seleccionar una del gestor.',
            'selectedImageFromManager.required_without' => 'Debes seleccionar una imagen del gestor o subir una nueva.',
            'alt.required' => 'El texto alternativo es obligatorio para accesibilidad.',
            'alt.min' => 'El texto alternativo debe tener al menos 5 caracteres.',
            'alt.max' => 'El texto alternativo no puede exceder los 500 caracteres.'
        ]);
        
        $imagePath = null;
        
        if ($this->image) {
            $storedPath = FileUpload::storeWithOriginalName($this->image, 'slider', 'public');
            $imagePath = Storage::url($storedPath);
        } elseif ($this->selectedImageFromManager) {
            $imagePath = $this->selectedImageFromManager;
        }
        
        $this->content['slides'][] = [
            'id' => uniqid(),
            'image' => $imagePath,
            'alt' => $this->alt,
            'redirect' => $this->redirect,
        ];
        
        $this->reset(['image', 'alt', 'redirect', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function editSlide($index)
    {
        $this->editingIndex = $index;
        $slide = $this->content['slides'][$index];
        $this->alt = $slide['alt'];
        $this->redirect = $slide['redirect'];
    }
    
    public function updateSlide()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|image|max:5120',
            'alt' => 'required|string|min:5|max:500',
            'redirect' => 'nullable|string',
        ], [
            'alt.required' => 'El texto alternativo es obligatorio para accesibilidad.',
            'alt.min' => 'El texto alternativo debe tener al menos 5 caracteres.',
            'alt.max' => 'El texto alternativo no puede exceder los 500 caracteres.'
        ]);
        
        $slide = &$this->content['slides'][$this->editingIndex];
        
        if ($this->image) {
            $storedPath = FileUpload::storeWithOriginalName($this->image, 'slider', 'public');
            $slide['image'] = Storage::url($storedPath);
        } elseif ($this->selectedImageFromManager) {
            $slide['image'] = $this->selectedImageFromManager;
        }
        
        $slide['alt'] = $this->alt;
        $slide['redirect'] = $this->redirect;
        
        $this->reset(['image', 'alt', 'redirect', 'editingIndex', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function removeSlide($index)
    {
        array_splice($this->content['slides'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveSlideUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['slides'][$index];
        $this->content['slides'][$index] = $this->content['slides'][$index - 1];
        $this->content['slides'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveSlideDown($index)
    {
        if ($index >= count($this->content['slides']) - 1) return;
        
        $temp = $this->content['slides'][$index];
        $this->content['slides'][$index] = $this->content['slides'][$index + 1];
        $this->content['slides'][$index + 1] = $temp;
        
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
        $this->content['height'] = $this->height;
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
        
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'slides' => $this->content['slides'], 
            'colspan' => $this->colspan,
            'height' => $this->height
        ]);
        
        // Registrar actividad granular
        $this->logComponentActivity();
        
        // Reiniciar estado de cambios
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
            if (!empty($this->content['slides'])) {
                $slidesCount = count($this->content['slides']);
                $details = ' (' . $slidesCount . ' slide' . ($slidesCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Slider{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Slider'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Slider',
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
        return view('livewire.dashboard.editor.elements.slider');
    }
}
