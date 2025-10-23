<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;
use App\Helpers\VideoHelper;

class Video extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $videoFile;
    public $videoUrl;
    public $title;
    public $colspan;
    public $hasChanges = false;
    
    // Propiedades para el gestor de archivos
    public $showFileManager = false;
    public $selectedVideoFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    
    // Propiedades para el tamaño personalizado
    public $width;
    public $widthUnit;
    public $height;
    public $heightUnit;
    public $useCustomSize;
    
    // Propiedades para fondo y título
    public $backgroundColor;
    public $showTitle;
    public $titlePosition;
    
    // Propiedades para autoplay
    public $autoplay;
    
    // Propiedades para texto alternativo/accesibilidad
    public $altText;
    public $ariaLabel;
    
    // Nuevas propiedades para múltiples videos
    public $videos = [];
    public $editingVideoIndex = null;
    public $newVideoTitle = '';
    public $newVideoFile;
    public $newVideoUrl = '';
    public $newVideoAltText = '';
    public $editVideoTitle = '';
    public $editVideoFile;
    public $editVideoUrl = '';
    public $editVideoAltText = '';
    
    public $disk = 'public';
    
    public function mount()
    {
        // Migración automática: convertir formato antiguo a nuevo formato con múltiples videos
        if (!isset($this->content['videos']) || !is_array($this->content['videos'])) {
            // Si existe un video en el formato antiguo, convertirlo al nuevo formato
            if (!empty($this->content['src'])) {
                $this->content['videos'] = [
                    [
                        'id' => uniqid('video_'),
                        'src' => $this->content['src'],
                        'title' => $this->content['title'] ?? '',
                        'altText' => $this->content['altText'] ?? '',
                        'width' => $this->content['width'] ?? '',
                        'widthUnit' => $this->content['widthUnit'] ?? 'px',
                        'height' => $this->content['height'] ?? '',
                        'heightUnit' => $this->content['heightUnit'] ?? 'px',
                        'useCustomSize' => $this->content['useCustomSize'] ?? false,
                        'backgroundColor' => $this->content['backgroundColor'] ?? '#000000',
                        'showTitle' => $this->content['showTitle'] ?? true,
                        'titlePosition' => $this->content['titlePosition'] ?? 'top',
                        'autoplay' => $this->content['autoplay'] ?? false,
                    ]
                ];
            } else {
                $this->content['videos'] = [];
            }
        }

        // Migración: asegurar que todos los videos existentes tengan el campo altText
        if (isset($this->content['videos']) && is_array($this->content['videos'])) {
            foreach ($this->content['videos'] as &$video) {
                if (!isset($video['altText'])) {
                    $video['altText'] = '';
                }
            }
        }

        // Asegurar que content esté inicializado
        $this->content['id'] = $this->content['id'] ?? uniqid('video_');
        
        // Valores por defecto para el componente general
        $this->colspan = $this->content['colspan'] ?? 12;
        
        // Inicializar propiedades de tamaño desde el contenido o valores por defecto
        $this->width = $this->content['width'] ?? '';
        $this->widthUnit = $this->content['widthUnit'] ?? 'px';
        $this->height = $this->content['height'] ?? '';
        $this->heightUnit = $this->content['heightUnit'] ?? 'px';
        $this->useCustomSize = $this->content['useCustomSize'] ?? false;
        
        // Inicializar propiedades de fondo y título desde el contenido o valores por defecto
        $this->backgroundColor = $this->content['backgroundColor'] ?? '#000000';
        $this->showTitle = $this->content['showTitle'] ?? true;
        $this->titlePosition = $this->content['titlePosition'] ?? 'top';
        $this->autoplay = $this->content['autoplay'] ?? false;
        
        // Inicializar propiedades de accesibilidad (valores por defecto para nuevos videos)
        $this->altText = '';
        $this->ariaLabel = '';
        
        $this->refreshFiles();
    }
    
    public function updatedVideoFile()
    {
        if (!$this->videoFile) {
            return;
        }

        try {
            // Validar el archivo
            $this->validate([
                'videoFile' => 'required|file|mimes:mp4,webm,ogg,avi,mov,wmv,flv,m4v|max:102400', // 100MB max
            ], [
                'videoFile.required' => 'Por favor selecciona un video.',
                'videoFile.file' => 'El archivo debe ser un video válido.',
                'videoFile.mimes' => 'Formato no válido. Usa: MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V.',
                'videoFile.max' => 'El video no debe pesar más de 100MB.',
            ]);

            // Validación adicional
            if (!$this->videoFile->isValid()) {
                throw new \Exception('El archivo de video no es válido o está corrupto.');
            }

            // Obtener extensión original
            $extension = $this->videoFile->getClientOriginalExtension();
            
            // Generar nombre único basado en el nombre original
            $originalName = pathinfo($this->videoFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeName = Str::slug($originalName); // Convertir a formato seguro
            $filename = $safeName . '_' . uniqid() . '.' . $extension;
            
            // Guardar el archivo
            $path = $this->videoFile->storeAs('videos', $filename, 'public');
            
            if (!$path) {
                throw new \Exception('No se pudo guardar el video. Intenta de nuevo.');
            }

            // Verificar que el archivo se guardó correctamente
            if (!Storage::disk('public')->exists($path)) {
                throw new \Exception('Error al verificar el archivo guardado.');
            }

            // Actualizar la URL del video
            $this->videoUrl = Storage::disk('public')->url($path);
            $this->content['src'] = $this->videoUrl;
            $this->hasChanges = true;

            // Limpiar el archivo temporal
            $this->videoFile = null;

            session()->flash('video-success', 'Video subido correctamente');

        } catch (\Exception $e) {
            $this->addError('videoFile', $e->getMessage());
            $this->videoFile = null;
        }
    }
    
    public function openFileManager()
    {
        $this->showFileManager = true;
        $this->refreshFiles();
    }
    
    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (sólo videos)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    
                    // Solo procesamos videos
                    $validExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    // Usar VideoHelper para generar URL optimizada
                    $fileUrl = VideoHelper::optimizedUrl($path, $this->disk);
                    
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
    
    public function selectVideoFromManager($url)
    {
        try {
            if (empty($url)) {
                throw new \Exception('No se seleccionó ningún video');
            }

            $this->selectedVideoFromManager = $url;
            $this->newVideoUrl = $url; // También actualizar el campo de URL
            $this->showFileManager = false;

            // NO añadir el video automáticamente, solo prepararlo para ser añadido
            // El video se añadirá cuando el usuario haga clic en "Añadir video"

            session()->flash('video-success', 'Video seleccionado correctamente. Completa el título y haz clic en "Añadir video".');

        } catch (\Exception $e) {
            $this->addError('videoFile', $e->getMessage());
        }
    }

    // MÉTODO COMENTADO: Ya no se usa para evitar duplicación de videos
    // El video se añade ahora solo cuando el usuario hace clic en "Añadir video"
    /*
    public function addVideoFromManager($url)
    {
        try {
            // Obtener el nombre del archivo de la URL
            $filename = basename($url);
            $title = pathinfo($filename, PATHINFO_FILENAME);

            // Agregar el video directamente
            $this->content['videos'][] = [
                'id' => uniqid('video_'),
                'src' => $url,
                'title' => $title,
                'altText' => $title,
                'width' => $this->width,
                'widthUnit' => $this->widthUnit,
                'height' => $this->height,
                'heightUnit' => $this->heightUnit,
                'useCustomSize' => $this->useCustomSize,
                'backgroundColor' => $this->backgroundColor,
                'showTitle' => $this->showTitle,
                'titlePosition' => $this->titlePosition,
                'autoplay' => $this->autoplay,
            ];

            $this->hasChanges = true;
            
            // Forzar el refresco de la vista
            $this->dispatch('$refresh');

        } catch (\Exception $e) {
            $this->addError('selectedVideoFromManager', 'Error al añadir el video: ' . $e->getMessage());
        }
    }
    */

    public function updatedShowFileManager()
    {
        if ($this->showFileManager) {
            $this->refreshFiles();
        }
    }

    public function refreshView()
    {
        // Forzar el refresco de la vista y recargar el contenido
        $this->dispatch('$refresh');
        
        // También refrescar los archivos si el gestor está abierto
        if ($this->showFileManager) {
            $this->refreshFiles();
        }
        
        // Recargar el contenido desde el localStorage si es necesario
        $this->js("
            setTimeout(() => {
                const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
                window.location.reload();
            }, 100);
        ");
        
        session()->flash('video-success', 'Vista actualizada correctamente');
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
    
    public function updateSize()
    {
        $this->hasChanges = true;
    }
    
    public function updateBackground()
    {
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->validate([
            'colspan' => 'required|integer|min:1|max:12',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'colspan' => $this->colspan,
            'videos' => $this->content['videos'],
            // Guardar propiedades de configuración avanzada
            'width' => $this->width,
            'widthUnit' => $this->widthUnit,
            'height' => $this->height,
            'heightUnit' => $this->heightUnit,
            'useCustomSize' => $this->useCustomSize,
            'backgroundColor' => $this->backgroundColor,
            'showTitle' => $this->showTitle,
            'titlePosition' => $this->titlePosition,
            'autoplay' => $this->autoplay,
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
            if (!empty($this->content['videos']) && count($this->content['videos']) > 0) {
                $videosCount = count($this->content['videos']);
                $details = ' (' . $videosCount . ' video' . ($videosCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Video{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Video'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Video',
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
        return view('livewire.dashboard.editor.elements.video');
    }

    // Nuevos métodos para gestionar múltiples videos
    public function addVideo()
    {
        $this->validate([
            'newVideoTitle' => 'required|string|max:255',
            'newVideoAltText' => 'nullable|string|max:500',
            'newVideoFile' => 'nullable|file|mimes:mp4,webm,ogg,avi,mov,wmv,flv,m4v|max:102400',
        ], [
            'newVideoTitle.required' => 'El título del video es requerido.',
            'newVideoAltText.max' => 'El texto alternativo no debe exceder los 500 caracteres.',
            'newVideoFile.mimes' => 'Formato no válido. Usa: MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V.',
            'newVideoFile.max' => 'El video no debe pesar más de 100MB.',
        ]);

        $videoUrl = '';
        
        // Subir archivo si existe
        if ($this->newVideoFile) {
            try {
                $extension = $this->newVideoFile->getClientOriginalExtension();
                $originalName = pathinfo($this->newVideoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeName = Str::slug($originalName);
                $filename = $safeName . '_' . uniqid() . '.' . $extension;
                
                $path = $this->newVideoFile->storeAs('videos', $filename, 'public');
                
                if (!$path || !Storage::disk('public')->exists($path)) {
                    throw new \Exception('No se pudo guardar el video.');
                }
                
                $videoUrl = Storage::disk('public')->url($path);
                
            } catch (\Exception $e) {
                $this->addError('newVideoFile', 'Error al subir el video: ' . $e->getMessage());
                return;
            }
        } elseif ($this->selectedVideoFromManager) {
            $videoUrl = $this->selectedVideoFromManager;
        } elseif (!empty($this->newVideoUrl)) {
            $videoUrl = $this->newVideoUrl;
        } else {
            // Si no hay archivo ni selección del gestor, mostrar error y no agregar
            $this->addError('newVideoFile', 'Debes subir un archivo de video o seleccionar uno del gestor.');
            return;
        }

        // Agregar el nuevo video
        $this->content['videos'][] = [
            'id' => uniqid('video_'),
            'src' => $videoUrl,
            'title' => $this->newVideoTitle,
            'altText' => $this->newVideoAltText ?? '',
            'width' => $this->width,
            'widthUnit' => $this->widthUnit,
            'height' => $this->height,
            'heightUnit' => $this->heightUnit,
            'useCustomSize' => $this->useCustomSize,
            'backgroundColor' => $this->backgroundColor,
            'showTitle' => $this->showTitle,
            'titlePosition' => $this->titlePosition,
            'autoplay' => $this->autoplay,
        ];

        // Limpiar formulario
        $this->reset(['newVideoTitle', 'newVideoAltText', 'newVideoFile', 'newVideoUrl', 'selectedVideoFromManager']);
        $this->hasChanges = true;
        
        // Forzar el refresco de la vista
        $this->dispatch('$refresh');
        
        session()->flash('video-success', 'Video agregado correctamente');
    }

    public function editVideo($index)
    {
        $this->editingVideoIndex = $index;
        $video = $this->content['videos'][$index];
        
        $this->editVideoTitle = $video['title'] ?? '';
        $this->editVideoAltText = $video['altText'] ?? '';
        $this->editVideoUrl = $video['src'] ?? '';
        $this->width = $video['width'] ?? '';
        $this->widthUnit = $video['widthUnit'] ?? 'px';
        $this->height = $video['height'] ?? '';
        $this->heightUnit = $video['heightUnit'] ?? 'px';
        $this->useCustomSize = $video['useCustomSize'] ?? false;
        $this->backgroundColor = $video['backgroundColor'] ?? '#000000';
        $this->showTitle = $video['showTitle'] ?? true;
        $this->titlePosition = $video['titlePosition'] ?? 'top';
        $this->autoplay = $video['autoplay'] ?? false;
    }

    public function updateVideo()
    {
        if ($this->editingVideoIndex === null) return;

        $this->validate([
            'editVideoTitle' => 'required|string|max:255',
            'editVideoAltText' => 'nullable|string|max:500',
            'editVideoFile' => 'nullable|file|mimes:mp4,webm,ogg,avi,mov,wmv,flv,m4v|max:102400',
        ], [
            'editVideoTitle.required' => 'El título del video es requerido.',
            'editVideoAltText.max' => 'El texto alternativo no debe exceder los 500 caracteres.',
            'editVideoFile.mimes' => 'Formato no válido. Usa: MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V.',
            'editVideoFile.max' => 'El video no debe pesar más de 100MB.',
        ]);

        $video = &$this->content['videos'][$this->editingVideoIndex];
        
        // Subir nuevo archivo si existe
        if ($this->editVideoFile) {
            try {
                $extension = $this->editVideoFile->getClientOriginalExtension();
                $originalName = pathinfo($this->editVideoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeName = Str::slug($originalName);
                $filename = $safeName . '_' . uniqid() . '.' . $extension;
                
                $path = $this->editVideoFile->storeAs('videos', $filename, 'public');
                
                if (!$path || !Storage::disk('public')->exists($path)) {
                    throw new \Exception('No se pudo guardar el video.');
                }
                
                $video['src'] = Storage::disk('public')->url($path);
                
            } catch (\Exception $e) {
                $this->addError('editVideoFile', 'Error al subir el video: ' . $e->getMessage());
                return;
            }
        } elseif ($this->selectedVideoFromManager) {
            $video['src'] = $this->selectedVideoFromManager;
        } else if (empty($video['src'])) {
            // Si no hay archivo, ni selección del gestor, ni src previo, mostrar error y no actualizar
            $this->addError('editVideoFile', 'Debes subir un archivo de video o seleccionar uno del gestor.');
            return;
        }

        // Actualizar propiedades del video
        $video['title'] = $this->editVideoTitle;
        $video['altText'] = $this->editVideoAltText ?? '';
        $video['width'] = $this->width;
        $video['widthUnit'] = $this->widthUnit;
        $video['height'] = $this->height;
        $video['heightUnit'] = $this->heightUnit;
        $video['useCustomSize'] = $this->useCustomSize;
        $video['backgroundColor'] = $this->backgroundColor;
        $video['showTitle'] = $this->showTitle;
        $video['titlePosition'] = $this->titlePosition;
        $video['autoplay'] = $this->autoplay;

        $this->cancelEditVideo();
        $this->editVideoFile = null;
        $this->hasChanges = true;
        
        // Forzar el refresco de la vista
        $this->dispatch('$refresh');
        
        session()->flash('video-success', 'Video actualizado correctamente');
    }

    public function cancelEditVideo()
    {
        $this->reset(['editingVideoIndex', 'editVideoTitle', 'editVideoAltText', 'editVideoFile', 'editVideoUrl', 'selectedVideoFromManager']);
    }

    public function removeVideo($index)
    {
        if (isset($this->content['videos'][$index])) {
            array_splice($this->content['videos'], $index, 1);
            $this->hasChanges = true;
            
            // Forzar el refresco de la vista
            $this->dispatch('$refresh');
            
            session()->flash('video-success', 'Video eliminado correctamente');
        }
    }

    public function moveVideoUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['videos'][$index];
        $this->content['videos'][$index] = $this->content['videos'][$index - 1];
        $this->content['videos'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }

    public function moveVideoDown($index)
    {
        if ($index >= count($this->content['videos']) - 1) return;
        
        $temp = $this->content['videos'][$index];
        $this->content['videos'][$index] = $this->content['videos'][$index + 1];
        $this->content['videos'][$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
}