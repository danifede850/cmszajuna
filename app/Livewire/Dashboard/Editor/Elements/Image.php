<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class Image extends Component
{
    use WithFileUploads;

    public $content;
    public $pageId;
    public $src;
    public $alt;
    public $redirect;
    public $colspan;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $hasChanges = false;
    
    // Propiedades para el tamaño personalizado
    public $width;
    public $widthUnit;
    public $height;
    public $heightUnit;
    public $useCustomSize;
    
    // Propiedades para animación
    public $hasAnimation;
    public $animationType;
    public $animationDuration;
    
    // Propiedades para título de imagen
    public $showTitle;
    public $imageTitle;
    
    // Propiedades para estilos de texto del título
    public $titleFontSize;
    public $titleFontWeight;
    public $titleTextAlign;
    public $titleColor;
    public $titleBackgroundColor;
    public $titlePadding;
    public $titleBorderRadius;
    public $titleShadow;
    
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';

    public function mount()
    {
        $this->alt = $this->content['alt'] ?? '';
        $this->redirect = $this->content['redirect'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
        
        // Inicializar propiedades de tamaño
        $this->width = $this->content['width'] ?? '';
        $this->widthUnit = $this->content['widthUnit'] ?? 'px';
        $this->height = $this->content['height'] ?? '';
        $this->heightUnit = $this->content['heightUnit'] ?? 'px';
        $this->useCustomSize = $this->content['useCustomSize'] ?? false;
        
        // Inicializar propiedades de animación
        $this->hasAnimation = $this->content['hasAnimation'] ?? false;
        $this->animationType = $this->content['animationType'] ?? 'margin';
        $this->animationDuration = $this->content['animationDuration'] ?? '1000ms';
        
        // Inicializar propiedades de título
        $this->showTitle = $this->content['showTitle'] ?? false;
        $this->imageTitle = $this->content['imageTitle'] ?? '';
        
        // Inicializar propiedades de estilos de texto del título
        $this->titleFontSize = $this->content['titleFontSize'] ?? 'text-sm';
        $this->titleFontWeight = $this->content['titleFontWeight'] ?? 'font-medium';
        $this->titleTextAlign = $this->content['titleTextAlign'] ?? 'text-center';
        $this->titleColor = $this->content['titleColor'] ?? '#374151';
        $this->titleBackgroundColor = $this->content['titleBackgroundColor'] ?? 'transparent';
        $this->titlePadding = $this->content['titlePadding'] ?? 'p-2';
        $this->titleBorderRadius = $this->content['titleBorderRadius'] ?? 'rounded';
        $this->titleShadow = $this->content['titleShadow'] ?? false;
        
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
                    
                    // Usar Storage::url() para generar la URL correcta
                    $fileUrl = Storage::disk($this->disk)->url($path);
                    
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
        $this->content['src'] = $url;
        $this->hasChanges = true;
    }

    public function updatedSrc()
    {
        if (!$this->src) {
            return;
        }

        $this->validate([
            'src' => 'required|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
        ]);

        try {
            $imagePath = FileUpload::storeWithOriginalName($this->src, 'images', 'public');
            
            if ($imagePath) {
                $this->content['src'] = Storage::disk('public')->url($imagePath);
                $this->hasChanges = true;
                
                // Limpiar el input después de subir
                $this->src = null;
            } else {
                $this->addError('src', 'Error al subir la imagen. Por favor, inténtalo de nuevo.');
            }
        } catch (\Exception $e) {
            $this->addError('src', 'Error al procesar la imagen: ' . $e->getMessage());
        }
    }

    public function updateColspan()
    {
        $this->validate([
            'colspan' => 'required|integer|min:1|max:12',
        ]);
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function updateSize()
    {
        $this->hasChanges = true;
    }
    
    public function updateAnimation()
    {
        $this->hasChanges = true;
    }
    
    public function updateTitle()
    {
        $this->hasChanges = true;
    }
    
    public function updateTitleStyles()
    {
        $this->hasChanges = true;
    }

    public function saveChanges()
    {
        $this->validate([
            'alt' => 'nullable|string',
            'redirect' => 'nullable|string',
            'colspan' => 'required|integer|min:1|max:12',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'widthUnit' => 'nullable|string|in:px,%,rem,em,vw,vh',
            'heightUnit' => 'nullable|string|in:px,%,rem,em,vw,vh',
            'hasAnimation' => 'boolean',
            'animationType' => 'nullable|string|in:margin,transform,opacity,scale',
            'animationDuration' => 'nullable|string',
            'showTitle' => 'boolean',
            'imageTitle' => 'nullable|string',
            'titleFontSize' => 'nullable|string',
            'titleFontWeight' => 'nullable|string',
            'titleTextAlign' => 'nullable|string',
            'titleColor' => 'nullable|string',
            'titleBackgroundColor' => 'nullable|string',
            'titlePadding' => 'nullable|string',
            'titleBorderRadius' => 'nullable|string',
            'titleShadow' => 'boolean',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'src' => $this->content['src'],
            'alt' => $this->alt,
            'redirect' => $this->redirect,
            'colspan' => $this->colspan,
            'width' => $this->width,
            'widthUnit' => $this->widthUnit,
            'height' => $this->height,
            'heightUnit' => $this->heightUnit,
            'useCustomSize' => $this->useCustomSize,
            'hasAnimation' => $this->hasAnimation,
            'animationType' => $this->animationType,
            'animationDuration' => $this->animationDuration,
            'showTitle' => $this->showTitle,
            'imageTitle' => $this->imageTitle,
            'titleFontSize' => $this->titleFontSize,
            'titleFontWeight' => $this->titleFontWeight,
            'titleTextAlign' => $this->titleTextAlign,
            'titleColor' => $this->titleColor,
            'titleBackgroundColor' => $this->titleBackgroundColor,
            'titlePadding' => $this->titlePadding,
            'titleBorderRadius' => $this->titleBorderRadius,
            'titleShadow' => $this->titleShadow,
        ]);
        
        $this->hasChanges = false;
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.image');
    }
}
