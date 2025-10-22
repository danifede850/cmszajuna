<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;
use App\Helpers\VideoHelper;

class SenaTv extends Component
{
    use WithFileUploads;
    
    public $content;
    
    // Propiedades para edición
    public $src;
    public $videoType = 'youtube'; // 'youtube' o 'local'
    public $localVideoFile;
    public $title;
    public $description;
    public $altText; // Texto alternativo para accesibilidad
    public $showEpisodes = true;
    public $episodes = [];
    public $colspan;
    public $autoplay; // Propiedad para reproducción automática
    public $hasChanges = false;
    
    // Propiedades para vista previa dinámica
    public $currentVideo;
    public $currentTitle;
    public $currentDescription;
    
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
        $this->title = $this->content['title'] ?? 'Programa SENA TV';
        $this->description = $this->content['description'] ?? 'Contenido educativo del SENA';
        $this->altText = $this->content['altText'] ?? '';
        $this->showEpisodes = $this->content['showEpisodes'] ?? true;
        $this->episodes = $this->content['episodes'] ?? $this->getDefaultEpisodes();
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->autoplay = $this->content['autoplay'] ?? false;
        
        // Inicializar video actual para vista previa
        $this->currentVideo = $this->getYouTubeEmbedUrl($this->src);
        $this->currentTitle = $this->title;
        $this->currentDescription = $this->description;
        
        // Si hay un src pero no es una URL de YouTube, probablemente es un video local
        if (!empty($this->src) && !$this->isValidYouTubeUrl($this->src)) {
            $this->videoType = 'local';
        }
        
        // Añadir el video principal a la lista de episodios
        $this->updateMainVideoInEpisodes();
        
        $this->refreshFiles();
    }
    
    private function getDefaultEpisodes()
    {
        return [
            [
                'id' => 1,
                'title' => 'SENA TV Episodio 115',
                'description' => 'En esta emisión tendremos crónicas e historias de vida que inspiran para aprender, emprender y disfrutar del talento que tenemos cada uno de los colombianos.',
                'altText' => '',
                'thumbnail' => '',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'duration' => '30:00',
                'date' => now()->format('Y-m-d')
            ],
            [
                'id' => 2,
                'title' => 'SENA TV Episodio 114',
                'description' => 'En esta emisión tendremos crónicas e historias de vida que inspiran para aprender, emprender y disfrutar del talento que tenemos cada uno de los colombianos.',
                'altText' => '',
                'thumbnail' => '',
                'url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
                'duration' => '30:00',
                'date' => now()->subDay()->format('Y-m-d')
            ],
            [
                'id' => 3,
                'title' => 'SENA TV Episodio 113',
                'description' => 'En esta emisión tendremos crónicas e historias de vida que inspiran para aprender, emprender y disfrutar del talento que tenemos cada uno de los colombianos.',
                'altText' => '',
                'thumbnail' => '',
                'url' => 'https://www.youtube.com/watch?v=9bZkp7q19f0',
                'duration' => '30:00',
                'date' => now()->subDays(2)->format('Y-m-d')
            ]
        ];
    }
    
    public function refreshFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (videos)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    $extension = strtolower($extension);
                    
                    $validExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'wmv', 'flv', 'm4v'];
                    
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
                        'type' => 'video',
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
            'localVideoFile' => 'file|mimes:mp4,webm,ogg,avi,mov,wmv,flv,m4v|max:102400', // 100MB
        ]);

        if ($this->localVideoFile) {
            try {
                $path = FileUpload::storeWithOriginalName($this->localVideoFile, 'videos/sena-tv', 'public');
                
                if (!$path) {
                    throw new \Exception('Error al guardar el archivo');
                }
                
                // Convertir el path relativo a URL completa
                $this->src = Storage::disk('public')->url($path);
                $this->videoType = 'local';
                $this->hasChanges = true;
                
                // Limpiar el archivo temporal
                $this->localVideoFile = null;
                
                session()->flash('video-success', 'Video de SENA TV subido correctamente');
                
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
        // Solo actualizar vista previa sin disparar eventos globales
        $this->updatePreviewOnly();
    }
    
    public function updatePreview()
    {
        // Si estamos viendo el video principal, actualizar la vista previa
        $mainVideoUrl = $this->getYouTubeEmbedUrl($this->src);
        if ($this->currentVideo === $this->getYouTubeEmbedUrl($this->content['src'] ?? '') || 
            $this->currentVideo === $mainVideoUrl || 
            empty($this->currentVideo)) {
            $this->currentVideo = $mainVideoUrl;
            $this->currentTitle = $this->title;
            $this->currentDescription = $this->description;
        }
        
        // Actualizar el video principal en la lista de episodios
        $this->updateMainVideoInEpisodes();

        // Sincronizar con la vista previa global (editor/page) en tiempo real
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'type' => 'sena-tv',
            'src' => $this->videoType === 'youtube' ? $this->getYouTubeEmbedUrl($this->src) : $this->src,
            'title' => $this->title,
            'description' => $this->description,
            'altText' => $this->altText ?? '',
            'showEpisodes' => $this->showEpisodes,
            'episodes' => $this->episodes,
            'colspan' => $this->colspan,
            'videoType' => $this->videoType,
            'autoplay' => $this->autoplay,
        ]);
    }
    
    /**
     * Actualiza solo la vista previa local sin disparar eventos globales
     */
    public function updatePreviewOnly()
    {
        // Si estamos viendo el video principal, actualizar la vista previa
        $mainVideoUrl = $this->getYouTubeEmbedUrl($this->src);
        if ($this->currentVideo === $this->getYouTubeEmbedUrl($this->content['src'] ?? '') || 
            $this->currentVideo === $mainVideoUrl || 
            empty($this->currentVideo)) {
            $this->currentVideo = $mainVideoUrl;
            $this->currentTitle = $this->title;
            $this->currentDescription = $this->description;
        }
        
        // Actualizar el video principal en la lista de episodios
        $this->updateMainVideoInEpisodes();
    }
    
    private function updateMainVideoInEpisodes()
    {
        if (empty($this->src) || empty($this->title)) {
            return;
        }
        
        // Construir una lista limpia SIN duplicar el principal ni mantener banderas antiguas
        $cleanEpisodes = [];
        $currentMainUrl = $this->src;
        
        foreach ($this->episodes as $episode) {
            $episodeUrl = $episode['url'] ?? '';
            // Descartar entradas que sean el mismo URL del principal o que estén marcadas como isMain
            if (!empty($episode['isMain']) || ($episodeUrl !== '' && $episodeUrl === $currentMainUrl)) {
                continue;
            }
            // Asegurarse que ninguna entrada subsista con isMain=true
            if (isset($episode['isMain'])) {
                $episode['isMain'] = false;
            }
            $cleanEpisodes[] = $episode;
        }
        
        // Crear el episodio principal única vez
        $mainEpisode = [
            'id' => 'main',
            'title' => $this->title,
            'description' => $this->description,
            'url' => $this->src,
            'duration' => '30:00',
            'date' => now()->format('Y-m-d'),
            'isMain' => true,
        ];
        
        // Reemplazar la lista: principal primero y luego el resto
        $this->episodes = array_merge([$mainEpisode], $cleanEpisodes);
        $this->hasChanges = true;
    }
    
    // Listeners para actualizar vista previa en tiempo real
    public function updatedSrc()
    {
        $this->updatePreviewOnly();
    }
    
    public function updatedTitle()
    {
        $this->updatePreviewOnly();
    }
    
    public function updatedDescription()
    {
        $this->updatePreviewOnly();
    }
    
    // Listeners adicionales para tiempo real (mientras escribes)
    public function updating($property, $value)
    {
        // Actualizar en tiempo real mientras se escribe
        if (in_array($property, ['src', 'title', 'description'])) {
            // Temporalmente actualizar las propiedades para la vista previa
            $tempSrc = $property === 'src' ? $value : $this->src;
            $tempTitle = $property === 'title' ? $value : $this->title;
            $tempDescription = $property === 'description' ? $value : $this->description;
            
            // Actualizar vista previa con valores temporales (sin disparar eventos globales)
            $this->updatePreviewWithValuesOnly($tempSrc, $tempTitle, $tempDescription);
        }
    }
    
    private function updatePreviewWithValues($src, $title, $description)
    {
        // Si estamos viendo el video principal, actualizar la vista previa
        $mainVideoUrl = $this->getYouTubeEmbedUrl($src);
        if ($this->currentVideo === $this->getYouTubeEmbedUrl($this->content['src'] ?? '') || 
            $this->currentVideo === $this->getYouTubeEmbedUrl($this->src) || 
            empty($this->currentVideo)) {
            $this->currentVideo = $mainVideoUrl;
            $this->currentTitle = $title;
            $this->currentDescription = $description;
        }
        
        // Actualizar el video principal en la lista de episodios con valores temporales
        $this->updateMainVideoInEpisodesWithValues($src, $title, $description);

        // Sincronizar con la vista previa global (editor/page) en tiempo real
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'type' => 'sena-tv',
            'src' => $this->videoType === 'youtube' ? $this->getYouTubeEmbedUrl($src) : $src,
            'title' => $title,
            'description' => $description,
            'showEpisodes' => $this->showEpisodes,
            'episodes' => $this->episodes,
            'colspan' => $this->colspan,
            'videoType' => $this->videoType,
            'autoplay' => $this->autoplay,
        ]);
    }
    
    /**
     * Actualiza vista previa con valores temporales sin disparar eventos globales
     */
    private function updatePreviewWithValuesOnly($src, $title, $description)
    {
        // Si estamos viendo el video principal, actualizar la vista previa
        $mainVideoUrl = $this->getYouTubeEmbedUrl($src);
        if ($this->currentVideo === $this->getYouTubeEmbedUrl($this->content['src'] ?? '') || 
            $this->currentVideo === $this->getYouTubeEmbedUrl($this->src) || 
            empty($this->currentVideo)) {
            $this->currentVideo = $mainVideoUrl;
            $this->currentTitle = $title;
            $this->currentDescription = $description;
        }
        
        // Actualizar el video principal en la lista de episodios con valores temporales
        $this->updateMainVideoInEpisodesWithValues($src, $title, $description);
    }
    
    private function updateMainVideoInEpisodesWithValues($src, $title, $description)
    {
        if (empty($src) || empty($title)) {
            return;
        }
        
        // Buscar si ya existe un episodio marcado como principal
        $mainEpisodeIndex = null;
        foreach ($this->episodes as $index => $episode) {
            if (isset($episode['isMain']) && $episode['isMain']) {
                $mainEpisodeIndex = $index;
                break;
            }
        }
        
        // Crear o actualizar el episodio principal
        $mainEpisode = [
            'id' => 'main',
            'title' => $title,
            'description' => $description,
            'url' => $src,
            'duration' => '30:00',
            'date' => now()->format('Y-m-d'),
            'isMain' => true,
        ];
        
        if ($mainEpisodeIndex !== null) {
            // Actualizar el episodio principal existente
            $this->episodes[$mainEpisodeIndex] = $mainEpisode;
        } else {
            // Añadir el episodio principal al inicio de la lista
            array_unshift($this->episodes, $mainEpisode);
        }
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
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
        
        // Validar episodios
        $this->validateEpisodes();
        
        // Asegurar que el video principal está reflejado en la lista de episodios
        $this->updateMainVideoInEpisodes();

        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'type' => 'sena-tv',
            'src' => $finalSrc,
            'title' => $this->title,
            'description' => $this->description,
            'showEpisodes' => $this->showEpisodes,
            'episodes' => $this->episodes,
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
            
            $description = "modificó el componente SENA TV{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['SENA TV'],
                'description' => $description,
                'details' => [
                    'element_type' => 'SENA TV',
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
    
    public function addEpisode()
    {
        $newEpisode = [
            'id' => count($this->episodes) + 1,
            'title' => 'SENA TV Episodio ' . (count($this->episodes) + 1),
            'description' => 'Descripción del episodio...',
            'thumbnail' => '',
            'url' => '',
            'duration' => '30:00',
            'date' => now()->format('Y-m-d')
        ];
        
        $this->episodes[] = $newEpisode;
        $this->hasChanges = true;
    }
    
    public function validateEpisodes()
    {
        foreach ($this->episodes as $index => $episode) {
            // Validar título del episodio
            if (empty($episode['title'])) {
                $this->addError('episodes.'.$index.'.title', 'El título del episodio es obligatorio.');
            } elseif (strlen($episode['title']) > 255) {
                $this->addError('episodes.'.$index.'.title', 'El título del episodio no puede exceder los 255 caracteres.');
            }
            
            // Validar descripción del episodio
            if (!empty($episode['description']) && strlen($episode['description']) > 500) {
                $this->addError('episodes.'.$index.'.description', 'La descripción del episodio no puede exceder los 500 caracteres.');
            }
            
            // Validar URL del episodio
            if (!empty($episode['url'])) {
                if (!$this->isValidYouTubeUrl($episode['url'])) {
                    $this->addError('episodes.'.$index.'.url', 'La URL del episodio debe ser una URL válida de YouTube.');
                }
            }
        }
    }
    
    public function removeEpisode($index)
    {
        if (isset($this->episodes[$index])) {
            unset($this->episodes[$index]);
            $this->episodes = array_values($this->episodes); // Reindexar el array
            $this->hasChanges = true;
        }
    }
    
    public function updateEpisode($index, $field, $value)
    {
        if (isset($this->episodes[$index])) {
            $this->episodes[$index][$field] = $value;
            $this->hasChanges = true;
        }
    }
    
    public function toggleShowEpisodes()
    {
        $this->showEpisodes = !$this->showEpisodes;
        $this->hasChanges = true;
    }
    
    public function selectEpisode($episodeIndex)
    {
        if (!isset($this->episodes[$episodeIndex])) {
            return;
        }

        $selectedEpisode = $this->episodes[$episodeIndex];
        $selectedUrl = $selectedEpisode['url'] ?? '';
        if (empty($selectedUrl)) {
            return;
        }

        $previousMainUrl = $this->src;
        $previousMain = null;
        if (!empty($previousMainUrl) && !empty($this->title)) {
            $previousMain = [
                'id' => uniqid('prev_'),
                'title' => $this->title,
                'description' => $this->description,
                'url' => $previousMainUrl,
                'duration' => '30:00',
                'date' => now()->format('Y-m-d'),
                'isMain' => false,
            ];
        }

        // Actualizar los campos principales al seleccionado
        $this->src = $selectedUrl;
        $this->title = $selectedEpisode['title'] ?? '';
        $this->description = $selectedEpisode['description'] ?? '';

        // Reconstruir lista de episodios:
        // 1) Nuevo principal al inicio
        // 2) Anterior principal (si existe y no es el mismo URL) como episodio normal
        // 3) Resto de episodios sin el seleccionado, sin duplicar el anterior principal y sin el marcador isMain previo
        $remaining = [];
        foreach ($this->episodes as $i => $ep) {
            if ($i === $episodeIndex) {
                continue; // omitir el seleccionado, se recrea como principal
            }
            $epUrl = $ep['url'] ?? '';
            if (!empty($ep['isMain'])) {
                $ep['isMain'] = false; // degradar cualquier marca de principal residual
            }
            // Evitar duplicar el anterior principal
            if ($previousMainUrl && $epUrl === $previousMainUrl) {
                continue;
            }
            $remaining[] = $ep;
        }

        $mainEpisode = [
            'id' => 'main',
            'title' => $this->title,
            'description' => $this->description,
            'url' => $this->src,
            'duration' => '30:00',
            'date' => now()->format('Y-m-d'),
            'isMain' => true,
        ];

        $this->episodes = array_merge(
            [$mainEpisode],
            ($previousMain && $previousMainUrl !== $selectedUrl) ? [$previousMain] : [],
            $remaining
        );

        // Sincronizar vista previa inmediata
        $this->updatePreviewOnly();
        $this->hasChanges = true;
    }
    
    public function resetToMainVideo()
    {
        $this->currentVideo = $this->getYouTubeEmbedUrl($this->src);
        $this->currentTitle = $this->title;
        $this->currentDescription = $this->description;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.sena-tv');
    }
}
