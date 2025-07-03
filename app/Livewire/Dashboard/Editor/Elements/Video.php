<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Reactive;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class Video extends Component
{
    use WithFileUploads;
    
    public $content;
    public $videoFile;
    public $title;
    public $src;
    public $background;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    public $showFileManager = false;
    public $selectedVideoFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            $this->content['items'] = [];
        }
        
        $this->content['src'] = $this->content['src'] ?? '';
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->content['icon'] = $this->content['icon'] ?? 'video';
        $this->content['id'] = $this->content['id'] ?? uniqid('video_');
        $this->content['background'] = $this->content['background'] ?? '#f3f4f6';
        
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->background = $this->content['background'] ?? '#f3f4f6';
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
                    $validExtensions = ['mp4', 'webm', 'ogv', 'mov', 'avi'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = request()->getSchemeAndHttpHost() . '/storage/' . $path;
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
    
    public function selectVideoFromManager($url)
    {
        $this->selectedVideoFromManager = $url;
        $this->src = $url;
        $this->showFileManager = false;
    }
    
    public function updatedContentSrc($value)
    {
        $this->content['src'] = $value;
    }
    
    public function updatedVideoFile()
    {
        if ($this->videoFile) {
            $path = FileUpload::storeWithOriginalName($this->videoFile, 'videos', 'public');
            $this->src = Storage::url($path);
            $this->reset('videoFile');
        }
    }
    
    protected function validateVideoUrl($url)
    {
        // Permitir URLs con @ al principio
        if (substr($url, 0, 1) === '@') {
            // Es válido si después del @ hay una URL válida
            $urlWithoutAt = substr($url, 1);
            return filter_var($urlWithoutAt, FILTER_VALIDATE_URL) !== false;
        }
        
        // URL normal sin @
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    protected function isYoutubeUrl($url)
    {
        // Eliminar @ si existe al principio de la URL
        if (substr($url, 0, 1) === '@') {
            $url = substr($url, 1);
        }
        
        // Detectar si es una URL de YouTube
        return preg_match('/youtube\.com\/watch\?v=([^&]+)/', $url) || 
               preg_match('/youtu\.be\/([^?]+)/', $url);
    }
    
    public function addItem()
    {
        if (empty($this->src) && !$this->selectedVideoFromManager) {
            return;
        }
        
        $videoSrc = $this->src;
        
        if ($this->selectedVideoFromManager) {
            $videoSrc = $this->selectedVideoFromManager;
        }
        
        // Validar URL manualmente para permitir @ al principio
        if (!$this->validateVideoUrl($videoSrc) && !$this->selectedVideoFromManager) {
            $this->addError('src', 'La URL no es válida.');
            return;
        }
        
        $this->validate([
            'title' => 'nullable|string',
        ]);
        
        // Añadir @ al principio si no lo tiene
        if (substr($videoSrc, 0, 1) !== '@' && filter_var($videoSrc, FILTER_VALIDATE_URL)) {
            $videoSrc = '@' . $videoSrc;
        }
        
        $this->content['items'][] = [
            'id' => uniqid('video_item_'),
            'src' => $videoSrc,
            'title' => $this->title,
            'background' => $this->background,
            'is_youtube' => $this->isYoutubeUrl($videoSrc),
        ];
        
        $this->reset(['src', 'title', 'selectedVideoFromManager']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        
        $this->src = $item['src'] ?? '';
        $this->title = $item['title'] ?? '';
        $this->background = $item['background'] ?? '#f3f4f6';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $videoSrc = $this->src;
        
        if ($this->selectedVideoFromManager) {
            $videoSrc = $this->selectedVideoFromManager;
        }
        
        // Validar URL manualmente para permitir @ al principio
        if (!$this->validateVideoUrl($videoSrc) && !$this->selectedVideoFromManager) {
            $this->addError('src', 'La URL no es válida.');
            return;
        }
        
        $this->validate([
            'title' => 'nullable|string',
        ]);
        
        // Añadir @ al principio si no lo tiene
        if (substr($videoSrc, 0, 1) !== '@' && filter_var($videoSrc, FILTER_VALIDATE_URL)) {
            $videoSrc = '@' . $videoSrc;
        }
        
        $item = &$this->content['items'][$this->editingIndex];
        
        $item['src'] = $videoSrc;
        $item['title'] = $this->title;
        $item['background'] = $this->background;
        $item['is_youtube'] = $this->isYoutubeUrl($videoSrc);
        
        $this->reset(['src', 'title', 'editingIndex', 'selectedVideoFromManager']);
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
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        // Enviar todos los cambios de una sola vez
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'],
            'colspan' => $this->colspan,
            'background' => $this->background,
            'src' => $this->content['src'] ?? '',
            'title' => $this->content['title'] ?? ''
        ]);
        
        // Reiniciar estado de cambios
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.video');
    }
} 