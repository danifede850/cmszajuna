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
    
    public $disk = 'public';
    
    public function mount()
    {
        // Asegurar que content['src'] esté inicializado
        $this->content['src'] = $this->content['src'] ?? '';
        $this->content['id'] = $this->content['id'] ?? uniqid('video_');
        
        // Valores por defecto
        $this->videoUrl = $this->content['src'];
        $this->title = $this->content['title'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
        
        // Inicializar propiedades de tamaño
        $this->width = $this->content['width'] ?? '';
        $this->widthUnit = $this->content['widthUnit'] ?? 'px';
        $this->height = $this->content['height'] ?? '';
        $this->heightUnit = $this->content['heightUnit'] ?? 'px';
        $this->useCustomSize = $this->content['useCustomSize'] ?? false;
        
        // Inicializar propiedades de fondo y título
        $this->backgroundColor = $this->content['backgroundColor'] ?? '#000000';
        $this->showTitle = $this->content['showTitle'] ?? true;
        $this->titlePosition = $this->content['titlePosition'] ?? 'top';
        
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

            $this->videoUrl = $url;
            $this->content['src'] = $url;
            $this->showFileManager = false;
            $this->hasChanges = true;

            session()->flash('video-success', 'Video seleccionado correctamente');

        } catch (\Exception $e) {
            $this->addError('videoFile', $e->getMessage());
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
    
    public function updateBackground()
    {
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->validate([
            'title' => 'nullable|string',
            'colspan' => 'required|integer|min:1|max:12',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'widthUnit' => 'nullable|string|in:px,%,rem,em,vw,vh',
            'heightUnit' => 'nullable|string|in:px,%,rem,em,vw,vh',
            'backgroundColor' => 'nullable|string',
            'titlePosition' => 'nullable|string|in:top,bottom',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'src' => $this->videoUrl,
            'title' => $this->title,
            'colspan' => $this->colspan,
            'width' => $this->width,
            'widthUnit' => $this->widthUnit,
            'height' => $this->height,
            'heightUnit' => $this->heightUnit,
            'useCustomSize' => $this->useCustomSize,
            'backgroundColor' => $this->backgroundColor,
            'showTitle' => $this->showTitle,
            'titlePosition' => $this->titlePosition,
        ]);
        
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.video');
    }
}