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
    public $parentId;
    public $pageId;
    public $src;
    public $alt;
    public $redirect;
    public $colspan;
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $hasChanges = false;
    
    // Programación de visibilidad
    public $scheduleEnabled;
    public $startAt; // string fecha-hora
    public $endAt;   // string fecha-hora
    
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
    
    // Propiedades para mostrar texto alternativo
    public $showAltText;
    
    // Propiedades para descripción de imagen
    public $imageDescription;
    public $showDescription;
    
    // Propiedades para estilos de texto del título
    public $titleFontSize;
    public $titleFontWeight;
    public $titleTextAlign;
    public $titleColor;
    public $titleBackgroundColor;
    public $titlePadding;
    public $titleBorderRadius;
    public $titleShadow;
    
    // Propiedades para estilos de texto de la descripción
    public $descriptionFontSize;
    public $descriptionFontWeight;
    public $descriptionTextAlign;
    public $descriptionColor;
    public $descriptionBackgroundColor;
    public $descriptionPadding;
    public $descriptionBorderRadius;
    public $descriptionShadow;
    
    // Propiedades para fondo y posición del título
    public $backgroundColor;
    public $titlePosition;
    
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';

    public function mount()
    {
        $this->alt = $this->content['alt'] ?? '';
        $this->redirect = $this->content['redirect'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
        
        // Inicializar programación de visibilidad
        $this->scheduleEnabled = $this->content['scheduleEnabled'] ?? false;
        $this->startAt = $this->content['startAt'] ?? null;
        $this->endAt = $this->content['endAt'] ?? null;
        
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
        
        // Inicializar propiedades de fondo y posición
        $this->backgroundColor = $this->content['backgroundColor'] ?? '#000000';
        $this->titlePosition = $this->content['titlePosition'] ?? 'top';
        
        // Asegurar que las nuevas propiedades existan en el contenido
        if (!isset($this->content['backgroundColor'])) {
            $this->content['backgroundColor'] = '#000000';
        }
        if (!isset($this->content['titlePosition'])) {
            $this->content['titlePosition'] = 'top';
        }
        
        // Inicializar propiedades de texto alternativo visible
        $this->showAltText = $this->content['showAltText'] ?? true;
        
        // Inicializar propiedades de descripción de imagen
        $this->imageDescription = $this->content['imageDescription'] ?? '';
        $this->showDescription = $this->content['showDescription'] ?? true;
        
        // Asegurar que la imagen tenga la nueva propiedad showAltText en el contenido
        if (!isset($this->content['showAltText'])) {
            $this->content['showAltText'] = true;
        }
        
        // Asegurar que la imagen tenga las propiedades de estilo de descripción
        $descriptionDefaults = [
            'descriptionFontSize' => 'text-xs',
            'descriptionFontWeight' => 'font-normal',
            'descriptionTextAlign' => 'text-left',
            'descriptionColor' => '#6b7280',
            'descriptionBackgroundColor' => '#f9fafb',
            'descriptionPadding' => 'p-2',
            'descriptionBorderRadius' => 'rounded',
            'descriptionShadow' => false,
        ];
        
        foreach ($descriptionDefaults as $key => $defaultValue) {
            if (!isset($this->content[$key])) {
                $this->content[$key] = $defaultValue;
            }
        }
        
        // Asegurar que las nuevas propiedades de descripción existan
        if (!isset($this->content['imageDescription'])) {
            $this->content['imageDescription'] = '';
        }
        if (!isset($this->content['showDescription'])) {
            $this->content['showDescription'] = true;
        }
        
        // Inicializar propiedades de estilos de texto del título
        $this->titleFontSize = $this->content['titleFontSize'] ?? 'text-sm';
        $this->titleFontWeight = $this->content['titleFontWeight'] ?? 'font-medium';
        $this->titleTextAlign = $this->content['titleTextAlign'] ?? 'text-center';
        $this->titleColor = $this->content['titleColor'] ?? '#374151';
        $this->titleBackgroundColor = $this->content['titleBackgroundColor'] ?? 'transparent';
        $this->titlePadding = $this->content['titlePadding'] ?? 'p-2';
        $this->titleBorderRadius = $this->content['titleBorderRadius'] ?? 'rounded';
        $this->titleShadow = $this->content['titleShadow'] ?? false;
        
        // Inicializar propiedades de estilos de texto de la descripción
        $this->descriptionFontSize = $this->content['descriptionFontSize'] ?? 'text-xs';
        $this->descriptionFontWeight = $this->content['descriptionFontWeight'] ?? 'font-normal';
        $this->descriptionTextAlign = $this->content['descriptionTextAlign'] ?? 'text-left';
        $this->descriptionColor = $this->content['descriptionColor'] ?? '#6b7280';
        $this->descriptionBackgroundColor = $this->content['descriptionBackgroundColor'] ?? '#f9fafb';
        $this->descriptionPadding = $this->content['descriptionPadding'] ?? 'p-2';
        $this->descriptionBorderRadius = $this->content['descriptionBorderRadius'] ?? 'rounded';
        $this->descriptionShadow = $this->content['descriptionShadow'] ?? false;
        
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
                
                // Mostrar mensaje de éxito
                session()->flash('message', 'Imagen subida correctamente.');
            } else {
                $this->addError('src', 'Error al subir la imagen. Por favor, inténtalo de nuevo.');
            }
        } catch (\Exception $e) {
            $this->addError('src', 'Error al procesar la imagen: ' . $e->getMessage());
        }
    }

    public function updateColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        
        $this->validate([
            'colspan' => "required|integer|min:1|max:{$maxColspan}",
        ]);
        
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
    
    public function updateAltTextVisibility()
    {
        $this->hasChanges = true;
    }
    
    public function updateDescriptionStyles()
    {
        $this->hasChanges = true;
    }
    
    public function updateBackground()
    {
        $this->hasChanges = true;
    }
    
    public function updateDescription()
    {
        $this->hasChanges = true;
    }
    
    public function updateSchedule()
    {
        $this->hasChanges = true;
    }

    public function saveChanges()
    {
        // Validar que haya una imagen seleccionada
        if (empty($this->content['src'])) {
            $this->addError('src', 'Debe seleccionar una imagen antes de guardar.');
            return;
        }

        $this->validate([
            'alt' => 'required|string|min:5|max:500',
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
            'showAltText' => 'boolean',
            'imageDescription' => 'nullable|string|max:1000',
            'showDescription' => 'boolean',
            'scheduleEnabled' => 'boolean',
            'startAt' => 'nullable|date',
            'endAt' => 'nullable|date|after_or_equal:startAt',
            'titleFontSize' => 'nullable|string',
            'titleFontWeight' => 'nullable|string',
            'titleTextAlign' => 'nullable|string',
            'titleColor' => 'nullable|string',
            'titleBackgroundColor' => 'nullable|string',
            'titlePadding' => 'nullable|string',
            'titleBorderRadius' => 'nullable|string',
            'titleShadow' => 'boolean',
            'descriptionFontSize' => 'nullable|string',
            'descriptionFontWeight' => 'nullable|string',
            'descriptionTextAlign' => 'nullable|string',
            'descriptionColor' => 'nullable|string',
            'descriptionBackgroundColor' => 'nullable|string',
            'descriptionPadding' => 'nullable|string',
            'descriptionBorderRadius' => 'nullable|string',
            'descriptionShadow' => 'boolean',
            'backgroundColor' => 'nullable|string',
            'titlePosition' => 'nullable|string|in:top,bottom',
        ], [
            'alt.required' => 'El texto alternativo es obligatorio para la accesibilidad.',
            'alt.min' => 'El texto alternativo debe tener al menos 5 caracteres.',
            'alt.max' => 'El texto alternativo no puede exceder los 500 caracteres.',
            'endAt.after_or_equal' => 'La fecha/hora de fin debe ser posterior o igual al inicio.',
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
            'showAltText' => $this->showAltText,
            'imageDescription' => $this->imageDescription,
            'showDescription' => $this->showDescription,
            'scheduleEnabled' => $this->scheduleEnabled,
            'startAt' => $this->startAt,
            'endAt' => $this->endAt,
            'titleFontSize' => $this->titleFontSize,
            'titleFontWeight' => $this->titleFontWeight,
            'titleTextAlign' => $this->titleTextAlign,
            'titleColor' => $this->titleColor,
            'titleBackgroundColor' => $this->titleBackgroundColor,
            'titlePadding' => $this->titlePadding,
            'titleBorderRadius' => $this->titleBorderRadius,
            'titleShadow' => $this->titleShadow,
            'descriptionFontSize' => $this->descriptionFontSize,
            'descriptionFontWeight' => $this->descriptionFontWeight,
            'descriptionTextAlign' => $this->descriptionTextAlign,
            'descriptionColor' => $this->descriptionColor,
            'descriptionBackgroundColor' => $this->descriptionBackgroundColor,
            'descriptionPadding' => $this->descriptionPadding,
            'descriptionBorderRadius' => $this->descriptionBorderRadius,
            'descriptionShadow' => $this->descriptionShadow,
            'backgroundColor' => $this->backgroundColor,
            'titlePosition' => $this->titlePosition,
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
            // Obtener el pageId del localStorage o del componente padre
            $pageId = $this->pageId ?? null;
            
            if (!$pageId) {
                // Intentar obtener del localStorage vía JavaScript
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
            if (!empty($this->alt)) {
                $details = ': "' . $this->alt . '"';
            } elseif (!empty($this->content['src'])) {
                $details = ': "' . basename($this->content['src']) . '"';
            } else {
                $details = ' (sin descripción)';
            }
            
            $description = "modificó el componente Imagen{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Imagen'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Imagen',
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
        return view('livewire.dashboard.editor.elements.image');
    }
}
