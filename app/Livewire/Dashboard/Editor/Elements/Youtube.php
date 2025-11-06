<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;
use App\Helpers\VideoHelper;

class Youtube extends Component
{
    use WithFileUploads;
    
    public $content;
    
    // Propiedades para edición
    public $src;
    public $videoType = 'youtube'; // 'youtube' o 'local'
    public $localVideoFile;
    public $title;
    public $altText; // Texto alternativo para accesibilidad
    public $colspan;
    public $autoplay; // Propiedad para reproducción automática
    public $hasChanges = false;
    
    // Propiedades para el gestor de archivos
    public $showFileManager = false;
    public $fileManagerType = 'video'; // solo 'video'
    public $selectedVideoFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        // Valores por defecto
        $this->src = $this->content['src'] ?? '';
        $this->videoType = $this->content['videoType'] ?? 'youtube';
        $this->title = $this->content['title'] ?? '';
        $this->altText = $this->content['altText'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->autoplay = $this->content['autoplay'] ?? false;
        
        // Si hay un src pero no es una URL de YouTube, probablemente es un video local
        if (!empty($this->src) && !$this->isValidYouTubeUrl($this->src)) {
            $this->videoType = 'local';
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
            
            // Procesar archivos (imágenes y videos según el tipo de gestor)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    $extension = strtolower($extension);
                    
                    $validExtensions = [];
                    $fileType = '';
                    
                    // Definir extensiones válidas según el tipo de gestor
                    if ($this->fileManagerType === 'video') {
                        $validExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v'];
                        $fileType = 'video';
                    }
                    
                    if (!in_array($extension, $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = VideoHelper::optimizedUrl($path, $this->disk);
                    }
                    
                    $this->files[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'url' => $fileUrl,
                        'type' => $fileType,
                        'extension' => $extension,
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
        $this->selectedVideoFromManager = $url;
        $this->src = $url;
        $this->videoType = 'local';
        $this->showFileManager = false;
        $this->hasChanges = true;
    }
    
    public function openFileManager($type = 'video')
    {
        $this->fileManagerType = $type;
        $this->showFileManager = true;
        $this->refreshFiles();
    }
    
    public function updatedLocalVideoFile()
    {
        $this->validate([
            'localVideoFile' => 'file|mimes:mp4,webm,ogg,avi,mov,wmv,flv,m4v|max:102400', // Aumentado a 100MB
        ]);

        if ($this->localVideoFile) {
            try {
                $path = FileUpload::storeWithOriginalName($this->localVideoFile, 'videos', 'public');
                
                if (!$path) {
                    throw new \Exception('Error al guardar el archivo');
                }
                
                // Convertir el path relativo a URL completa
                $this->src = Storage::disk('public')->url($path);
                $this->videoType = 'local';
                $this->hasChanges = true;
                
                // Limpiar el archivo temporal
                $this->localVideoFile = null;
                
                session()->flash('video-success', 'Video subido correctamente');
                
            } catch (\Exception $e) {
                $this->addError('localVideoFile', 'Error al subir el video: ' . $e->getMessage());
            }
        }
    }
    
    public function removeVideo()
    {
        $this->src = '';
        $this->selectedVideoFromManager = null;
        $this->localVideoFile = null;
        $this->hasChanges = true;
    }
    
    public function updateContent()
    {
        $this->hasChanges = true;
    }
    
    public function getYouTubeEmbedUrl($url)
    {
        if (empty($url)) return '';
        
        // Si ya es una URL de embed, devolverla tal cual
        if (strpos($url, 'youtube.com/embed/') !== false) {
            return $url;
        }
        
        // Convertir URL de watch a embed
        if (strpos($url, 'youtube.com/watch') !== false) {
            $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $url);
            $videoId = explode('&', $videoId)[0];
            return "https://www.youtube.com/embed/" . $videoId;
        }
        
        // Convertir URL corta de YouTube
        if (strpos($url, 'youtu.be') !== false) {
            $videoId = str_replace(['https://youtu.be/', 'http://youtu.be/'], '', $url);
            $videoId = explode('?', $videoId)[0];
            return "https://www.youtube.com/embed/" . $videoId;
        }
        
        return $url;
    }
    
    private function isValidYouTubeUrl($url)
    {
        return preg_match('/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)[\w-]+/', $url);
    }
    
    public function saveChanges()
    {
        // Validación base
        $this->validate([
            'title' => 'nullable|string|max:255',
            'colspan' => 'required|integer|min:1|max:12',
            'videoType' => 'required|in:youtube,local',
        ]);
        
        // Validación específica según tipo de video
        if ($this->videoType === 'youtube') {
            $this->validate([
                'src' => 'required|string',
            ]);
            
            // Validar que sea una URL válida de YouTube
            if (!$this->isValidYouTubeUrl($this->src)) {
                $this->addError('src', 'Por favor, ingresa una URL válida de YouTube.');
                return;
            }
            
            // Convertir a URL de embed
            $finalSrc = $this->getYouTubeEmbedUrl($this->src);
        } else {
            // Para video local
            $this->validate([
                'src' => 'required|string',
            ]);
            
            $finalSrc = $this->src;
        }
        
        // Mantener el tipo como 'youtube' independientemente del tipo de video
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'type' => 'youtube', // Siempre mantener como youtube
            'src' => $finalSrc,
            'title' => $this->title,
            'altText' => $this->altText ?? '',
            'colspan' => $this->colspan,
            'videoType' => $this->videoType,
            'autoplay' => $this->autoplay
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
            if (!empty($this->title)) {
                $details = ': "' . $this->title . '"';
            } elseif (!empty($this->src)) {
                $details = ' (ID: ' . $this->getYouTubeId($this->src) . ')';
            }
            
            $description = "modificó el componente Video de YouTube{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Video de YouTube'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Video de YouTube',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }
    
    public function changeVideoType($type)
    {
        $this->videoType = $type;
        if ($type === 'youtube') {
            $this->selectedVideoFromManager = null;
        }
        $this->hasChanges = true;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.youtube');
    }
}
