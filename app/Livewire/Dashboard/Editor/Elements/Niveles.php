<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;
use App\Traits\LogsPageActivity;

class Niveles extends Component
{
    use WithFileUploads, LogsPageActivity;
    
    public $content;
    public $parentId;
    public $pageId;
    public $image;
    public $alt; // Texto alternativo para accesibilidad
    public $name;
    public $description;
    public $colspan;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $editingIndex = null;
    public $hasChanges = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    public $pdf_url;
    public $inscripcion_url;
    public $pdf_button_color;
    public $pdf_text_color;
    public $inscripcion_button_color;
    public $inscripcion_text_color;
    public $nombre_background_color;
    public $nombre_text_color;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            $this->content['items'] = [];
        }
        
        $this->colspan = $this->content['colspan'] ?? 12;
        
        // Valores por defecto para los colores de botones
        $this->pdf_button_color = $this->content['pdf_button_color'] ?? '#04324d';
        $this->pdf_text_color = $this->content['pdf_text_color'] ?? '#ffffff';
        $this->inscripcion_button_color = $this->content['inscripcion_button_color'] ?? '#FFA900';
        $this->inscripcion_text_color = $this->content['inscripcion_text_color'] ?? '#222222';
        
        // Valores por defecto para los colores del nombre del nivel sin imagen
        $this->nombre_background_color = $this->content['nombre_background_color'] ?? '#15803d';
        $this->nombre_text_color = $this->content['nombre_text_color'] ?? '#ffffff';
        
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
    
    public function addItem()
    {
        $this->validate([
            'image' => 'nullable|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ], [
            'name.required' => 'El nombre del nivel es obligatorio.',
            'name.max' => 'El nombre del nivel no puede exceder los 255 caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.max' => 'La descripción no puede exceder los 1000 caracteres.',
            'image.mimes' => 'El archivo debe ser una imagen válida (JPG, JPEG, PNG, GIF, WebP, SVG).',
            'image.max' => 'La imagen no debe pesar más de 5MB.',
        ]);
        
        $imagePath = null;
        
        if ($this->image) {
            $imagePath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            $imagePath = Storage::url($imagePath);
        } elseif ($this->selectedImageFromManager) {
            $imagePath = $this->selectedImageFromManager;
        }
        
        $this->content['items'][] = [
            'image' => $imagePath,
            'alt' => $this->alt ?? '',
            'name' => $this->name,
            'description' => $this->description,
            'pdf_url' => $this->pdf_url ?? null,
            'inscripcion_url' => $this->inscripcion_url ?? null,
        ];
        
        // Registrar actividad granular
        if ($this->pageId) {
            $this->logElementActivity(
                $this->pageId,
                'element_added',
                'niveles',
                [
                    'name' => $this->name,
                    'description' => $this->description,
                    'has_image' => !empty($imagePath)
                ],
                'Niveles'
            );
        }
        
        $this->reset(['image', 'name', 'alt', 'description', 'selectedImageFromManager', 'pdf_url', 'inscripcion_url']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->name = $item['name'] ?? '';
        $this->alt = $item['alt'] ?? '';
        $this->description = $item['description'] ?? '';
        $this->pdf_url = $item['pdf_url'] ?? '';
        $this->inscripcion_url = $item['inscripcion_url'] ?? '';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ], [
            'name.required' => 'El nombre del nivel es obligatorio.',
            'name.max' => 'El nombre del nivel no puede exceder los 255 caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.max' => 'La descripción no puede exceder los 1000 caracteres.',
            'image.mimes' => 'El archivo debe ser una imagen válida (JPG, JPEG, PNG, GIF, WebP, SVG).',
            'image.max' => 'La imagen no debe pesar más de 5MB.',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        if ($this->image) {
            $imagePath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            $item['image'] = Storage::url($imagePath);
        } elseif ($this->selectedImageFromManager) {
            $item['image'] = $this->selectedImageFromManager;
        }
        
        $item['name'] = $this->name;
        $item['alt'] = $this->alt ?? '';
        $item['description'] = $this->description;
        $item['pdf_url'] = $this->pdf_url ?? null;
        $item['inscripcion_url'] = $this->inscripcion_url ?? null;
        
        $this->reset(['image', 'name', 'alt', 'description', 'editingIndex', 'selectedImageFromManager', 'pdf_url', 'inscripcion_url']);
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
    
    public function updateButtonColors()
    {
        $this->validate([
            'pdf_button_color' => 'required|string',
            'pdf_text_color' => 'required|string',
            'inscripcion_button_color' => 'required|string',
            'inscripcion_text_color' => 'required|string',
        ]);
        
        $this->content['pdf_button_color'] = $this->pdf_button_color;
        $this->content['pdf_text_color'] = $this->pdf_text_color;
        $this->content['inscripcion_button_color'] = $this->inscripcion_button_color;
        $this->content['inscripcion_text_color'] = $this->inscripcion_text_color;
        $this->hasChanges = true;
    }
    
    public function updateNombreColors()
    {
        $this->validate([
            'nombre_background_color' => 'required|string',
            'nombre_text_color' => 'required|string',
        ]);
        
        $this->content['nombre_background_color'] = $this->nombre_background_color;
        $this->content['nombre_text_color'] = $this->nombre_text_color;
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
            'items' => $this->content['items'],
            'colspan' => $this->content['colspan'],
            'pdf_button_color' => $this->content['pdf_button_color'] ?? '#04324d',
            'pdf_text_color' => $this->content['pdf_text_color'] ?? '#ffffff',
            'inscripcion_button_color' => $this->content['inscripcion_button_color'] ?? '#FFA900',
            'inscripcion_text_color' => $this->content['inscripcion_text_color'] ?? '#222222',
            'nombre_background_color' => $this->content['nombre_background_color'] ?? '#15803d',
            'nombre_text_color' => $this->content['nombre_text_color'] ?? '#ffffff',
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
                $details = ' (' . $itemsCount . ' nivel' . ($itemsCount != 1 ? 'es' : '') . ')';
            }
            
            $description = "modificó el componente Niveles{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Niveles'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Niveles',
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
        return view('livewire.dashboard.editor.elements.niveles');
    }
}