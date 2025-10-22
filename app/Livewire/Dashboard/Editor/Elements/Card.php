<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class Card extends Component
{
    use WithFileUploads;

    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $description;
    public $image;
    public $alt; // Texto alternativo para accesibilidad
    public $imageUrl; // URL de redirección al hacer clic en la imagen
    public $colspan;
    public $imageHeight = 'auto'; // auto, small, medium, large, full
    public $imageObjectFit = 'contain'; // contain, cover, fill
    
    // Propiedades de formato de texto
    public $textSize = 'base'; // xs, sm, base, lg, xl, 2xl, 3xl
    public $textAlign = 'center'; // left, center, right, justify
    public $textWeight = 'normal'; // normal, medium, semibold, bold
    public $textStyle = 'normal'; // normal, italic
    public $textColor = '#374151'; // Color por defecto (gray-700)
    
    // Propiedades de diseño
    public $backgroundColor = '#ffffff'; // Color de fondo del card
    public $padding = 'medium'; // small, medium, large, custom
    public $customPadding = '16px'; // Padding personalizado cuando se selecciona 'custom'
    public $textBackgroundColor = '#ffffff'; // Color de fondo del área de descripción
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $hasChanges = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        // Asegurar que $content es un array
        if (!is_array($this->content)) {
            $this->content = [];
        }
        
        // Asegurar que tiene un ID único
        if (!isset($this->content['id'])) {
            $this->content['id'] = random_int(10000000, 99999999);
        }
        
        // Asegurar que tiene un tipo
        if (!isset($this->content['type'])) {
            $this->content['type'] = 'card';
        }
        
        // Inicializar valores por defecto si no existen
        $this->content['description'] = $this->content['description'] ?? '';
        $this->content['image'] = $this->content['image'] ?? '';
        $this->content['alt'] = $this->content['alt'] ?? '';
        $this->content['imageUrl'] = $this->content['imageUrl'] ?? '';
        $this->content['icon'] = $this->content['icon'] ?? 'identification';
        $this->content['imageHeight'] = $this->content['imageHeight'] ?? 'auto';
        $this->content['imageObjectFit'] = $this->content['imageObjectFit'] ?? 'contain';
        $this->content['textSize'] = $this->content['textSize'] ?? 'base';
        $this->content['textAlign'] = $this->content['textAlign'] ?? 'center';
        $this->content['textWeight'] = $this->content['textWeight'] ?? 'normal';
        $this->content['textStyle'] = $this->content['textStyle'] ?? 'normal';
        $this->content['textColor'] = $this->content['textColor'] ?? '#374151';
        $this->content['backgroundColor'] = $this->content['backgroundColor'] ?? '#ffffff';
        $this->content['padding'] = $this->content['padding'] ?? 'medium';
        $this->content['customPadding'] = $this->content['customPadding'] ?? '16px';
        $this->content['textBackgroundColor'] = $this->content['textBackgroundColor'] ?? '#ffffff';
        $this->colspan = $this->content['colspan'] ?? 1;
        
        // Cargar valores en las propiedades de edición
        $this->description = $this->content['description'];
        $this->image = $this->content['image'];
        $this->alt = $this->content['alt'];
        $this->imageUrl = $this->content['imageUrl'];
        $this->imageHeight = $this->content['imageHeight'];
        $this->imageObjectFit = $this->content['imageObjectFit'];
        $this->textSize = $this->content['textSize'];
        $this->textAlign = $this->content['textAlign'];
        $this->textWeight = $this->content['textWeight'];
        $this->textStyle = $this->content['textStyle'];
        $this->textColor = $this->content['textColor'];
        $this->backgroundColor = $this->content['backgroundColor'];
        $this->padding = $this->content['padding'];
        $this->customPadding = $this->content['customPadding'];
        $this->textBackgroundColor = $this->content['textBackgroundColor'];
        
        // Inicializar arrays
        $this->files = [];
        $this->directories = [];
        
        // Inicializar gestor de archivos
        try {
            $this->refreshFiles();
        } catch (\Exception $e) {
            // Si hay error, mantener arrays vacíos
            $this->files = [];
            $this->directories = [];
        }
    }

    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath ?: '');
            $directories = Storage::disk($this->disk)->directories($this->currentPath ?: '');
            
            // Procesar archivos (sólo imágenes)
            if (is_array($contents)) {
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
                            'name' => basename($path) ?: 'Sin nombre',
                            'path' => $path,
                            'url' => $fileUrl,
                        ];
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
            
            // Procesar directorios
            if (is_array($directories)) {
                foreach ($directories as $path) {
                    if (!Storage::disk($this->disk)->exists($path)) {
                        continue;
                    }
                    
                    $this->directories[] = [
                        'name' => basename($path) ?: 'Sin nombre',
                        'path' => $path,
                    ];
                }
            }
        } catch (\Exception $e) {
            // Si hay error, simplemente mantener arrays vacíos
            $this->files = [];
            $this->directories = [];
            
            // Resetear path si está causando problemas
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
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
        if (empty($this->currentPath) || trim($this->currentPath) === '') {
            return;
        }
        
        $pathParts = array_filter(explode('/', $this->currentPath), function($part) {
            return trim($part) !== '';
        });
        
        if (count($pathParts) <= 1) {
            $this->navigateTo('');
            return;
        }
        
        array_pop($pathParts); // Remover la última parte
        $parentPath = implode('/', $pathParts);
        $this->navigateTo($parentPath);
    }
    
    public function selectImageFromManager($url = null)
    {
        if (empty($url)) {
            return;
        }
        
        $this->selectedImageFromManager = $url;
        $this->showFileManager = false;
        $this->content['image'] = $url;
        $this->image = $url;
        $this->hasChanges = true;
    }
    
    public function updatedDescription()
    {
        $this->content['description'] = $this->description;
        $this->hasChanges = true;
    }
    
    public function updatedImage()
    {
        if ($this->image && is_object($this->image)) {
            // Es un archivo subido
            $this->validate([
                'image' => 'required|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            ]);

            $imagePath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            $this->content['image'] = Storage::url($imagePath);
            $this->hasChanges = true;
        } elseif (is_string($this->image)) {
            // Es una URL o string
            $this->content['image'] = $this->image;
            $this->hasChanges = true;
        }
    }
    
    public function updatedImageHeight()
    {
        $this->content['imageHeight'] = $this->imageHeight;
        $this->hasChanges = true;
    }
    
    public function updatedImageObjectFit()
    {
        $this->content['imageObjectFit'] = $this->imageObjectFit;
        $this->hasChanges = true;
    }
    
    public function updatedImageUrl()
    {
        $this->content['imageUrl'] = $this->imageUrl;
        $this->hasChanges = true;
    }
    
    public function updatedAlt()
    {
        $this->content['alt'] = $this->alt;
        $this->hasChanges = true;
    }
    
    public function updatedTextSize()
    {
        $this->content['textSize'] = $this->textSize;
        $this->hasChanges = true;
    }
    
    public function updatedTextAlign()
    {
        $this->content['textAlign'] = $this->textAlign;
        $this->hasChanges = true;
    }
    
    public function updatedTextWeight()
    {
        $this->content['textWeight'] = $this->textWeight;
        $this->hasChanges = true;
    }
    
    public function updatedTextStyle()
    {
        $this->content['textStyle'] = $this->textStyle;
        $this->hasChanges = true;
    }
    
    public function updatedTextColor()
    {
        $this->content['textColor'] = $this->textColor;
        $this->hasChanges = true;
    }
    
    public function updatedBackgroundColor()
    {
        $this->content['backgroundColor'] = $this->backgroundColor;
        $this->hasChanges = true;
    }
    
    public function updatedPadding()
    {
        $this->content['padding'] = $this->padding;
        $this->hasChanges = true;
    }
    
    public function updatedCustomPadding()
    {
        $this->content['customPadding'] = $this->customPadding;
        $this->hasChanges = true;
    }
    
    public function updatedTextBackgroundColor()
    {
        $this->content['textBackgroundColor'] = $this->textBackgroundColor;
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
            'description' => 'required|string|max:1000',
            'image' => 'required|string',
            'alt' => 'required|string|max:500',
            'imageUrl' => 'nullable|url',
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'description.required' => 'La descripción es obligatoria.',
            'description.max' => 'La descripción no puede exceder los 1000 caracteres.',
            'image.required' => 'La imagen es obligatoria.',
            'alt.required' => 'El texto alternativo es obligatorio.',
            'alt.max' => 'El texto alternativo no puede exceder los 500 caracteres.',
            'imageUrl.url' => 'La URL de enlace debe ser una URL válida.',
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);
        
        // Actualizar el contenido local también
        $this->content['description'] = $this->description ?? '';
        $this->content['image'] = $this->image ?? '';
        $this->content['alt'] = $this->alt ?? '';
        $this->content['imageUrl'] = $this->imageUrl ?? '';
        $this->content['imageHeight'] = $this->imageHeight;
        $this->content['imageObjectFit'] = $this->imageObjectFit;
        $this->content['textSize'] = $this->textSize;
        $this->content['textAlign'] = $this->textAlign;
        $this->content['textWeight'] = $this->textWeight;
        $this->content['textStyle'] = $this->textStyle;
        $this->content['textColor'] = $this->textColor;
        $this->content['backgroundColor'] = $this->backgroundColor;
        $this->content['padding'] = $this->padding;
        $this->content['customPadding'] = $this->customPadding;
        $this->content['textBackgroundColor'] = $this->textBackgroundColor;
        $this->content['colspan'] = $this->colspan;
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'description' => $this->description ?? '',
            'image' => $this->image ?? '',
            'alt' => $this->alt ?? '',
            'imageUrl' => $this->imageUrl ?? '',
            'imageHeight' => $this->imageHeight,
            'imageObjectFit' => $this->imageObjectFit,
            'textSize' => $this->textSize,
            'textAlign' => $this->textAlign,
            'textWeight' => $this->textWeight,
            'textStyle' => $this->textStyle,
            'textColor' => $this->textColor,
            'backgroundColor' => $this->backgroundColor,
            'padding' => $this->padding,
            'customPadding' => $this->customPadding,
            'textBackgroundColor' => $this->textBackgroundColor,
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
            if (!empty($this->description)) {
                $text = strip_tags($this->description);
                $details = ': "' . (strlen($text) > 40 ? substr($text, 0, 37) . '...' : $text) . '"';
            }
            
            $description = "modificó el componente Tarjeta{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Tarjeta'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Tarjeta',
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
        return view('livewire.dashboard.editor.elements.card');
    }
} 