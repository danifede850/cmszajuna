<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class ImageSelector extends Component
{
    use WithFileUploads;
    
    public $content;
    public $image;
    public $imageAlt;
    public $imageLink;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $editingIndex = null;
    public $hasChanges = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        if (!isset($this->content['images']) || !is_array($this->content['images'])) {
            $this->content['images'] = [];
        }
        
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
                    $mimeType = mime_content_type(Storage::disk($this->disk)->path($path));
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
    
    public function addImage()
    {
        if ($this->image) {
            $this->validate([
                'image' => 'required|mimes:jpg,jpeg,png,gif,webp,svg|max:2048',
                'imageAlt' => 'nullable|string|max:500',
                'imageLink' => 'nullable|string|url',
            ], [
                'image.required' => 'Debes seleccionar una imagen.',
                'image.mimes' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, WebP, SVG).',
                'image.max' => 'La imagen no debe pesar más de 2MB.',
                'imageAlt.max' => 'El texto alternativo no puede exceder los 500 caracteres.',
                'imageLink.url' => 'La URL de enlace debe ser una URL válida.',
            ]);
            
            $storedPath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            
            $this->content['images'][] = [
                'id' => uniqid(),
                'src' => Storage::disk('public')->url($storedPath),
                'alt' => $this->imageAlt ?? '',
                'link' => $this->imageLink ?? '',
            ];
        } elseif ($this->selectedImageFromManager) {
            $this->validate([
                'imageAlt' => 'nullable|string|max:500',
                'imageLink' => 'nullable|string|url',
            ], [
                'imageAlt.max' => 'El texto alternativo no puede exceder los 500 caracteres.',
                'imageLink.url' => 'La URL de enlace debe ser una URL válida.',
            ]);
            
            $this->content['images'][] = [
                'id' => uniqid(),
                'src' => $this->selectedImageFromManager,
                'alt' => $this->imageAlt ?? '',
                'link' => $this->imageLink ?? '',
            ];
        } else {
            $this->addError('image', 'Debes seleccionar una imagen o subir un archivo.');
            return;
        }
        
        $this->reset(['image', 'imageAlt', 'imageLink', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function editImage($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['images'][$index];
        $this->imageAlt = $item['alt'] ?? '';
        $this->imageLink = $item['link'] ?? '';
    }
    
    public function updateImage()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|mimes:jpg,jpeg,png,gif,webp,svg|max:2048',
            'imageAlt' => 'nullable|string|max:500',
            'imageLink' => 'nullable|string|url',
        ], [
            'image.mimes' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, WebP, SVG).',
            'image.max' => 'La imagen no debe pesar más de 2MB.',
            'imageAlt.max' => 'El texto alternativo no puede exceder los 500 caracteres.',
            'imageLink.url' => 'La URL de enlace debe ser una URL válida.',
        ]);
        
        $item = &$this->content['images'][$this->editingIndex];
        
        if ($this->image) {
            $storedPath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            $item['src'] = Storage::disk('public')->url($storedPath);
        } elseif ($this->selectedImageFromManager) {
            $item['src'] = $this->selectedImageFromManager;
        }
        
        $item['alt'] = $this->imageAlt ?? '';
        $item['link'] = $this->imageLink ?? '';
        
        $this->reset(['image', 'imageAlt', 'imageLink', 'editingIndex', 'selectedImageFromManager']);
        $this->hasChanges = true;
    }
    
    public function removeImage($index)
    {
        array_splice($this->content['images'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveImageUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['images'][$index];
        $this->content['images'][$index] = $this->content['images'][$index - 1];
        $this->content['images'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveImageDown($index)
    {
        if ($index >= count($this->content['images']) - 1) return;
        
        $temp = $this->content['images'][$index];
        $this->content['images'][$index] = $this->content['images'][$index + 1];
        $this->content['images'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'images' => $this->content['images'],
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
                $details = ' (' . $itemsCount . ' imagen' . ($itemsCount != 1 ? 'es' : '') . ')';
            }
            
            $description = "modificó el componente Selector de Imágenes{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Selector de Imágenes'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Selector de Imágenes',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.image-selector');
    }
} 