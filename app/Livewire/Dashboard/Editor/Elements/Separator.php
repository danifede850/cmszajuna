<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Separator extends Component
{
    use WithFileUploads;
    
    public $content;
    
    // Propiedades para edición
    public $text;
    public $separatorIcon;
    public $iconFile; // Para el archivo de icono
    public $colspan;
    public $textAlign; // Nueva propiedad para alineación del texto
    public $showIcon; // Nueva propiedad para mostrar/ocultar icono
    public $hasChanges = false;
    
    // Propiedades para el gestor de archivos
    public $showFileManager = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    public function mount()
    {
        // Valores por defecto
        $this->text = $this->content['text'] ?? 'Separador';
        $this->separatorIcon = $this->content['separatorIcon'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->textAlign = $this->content['textAlign'] ?? 'left'; // Por defecto a la izquierda
        $this->showIcon = $this->content['showIcon'] ?? true; // Por defecto mostrar icono
    }
    
    public function updatedIconFile()
    {
        $this->validate([
            'iconFile' => 'image|max:1024', // Máximo 1MB
        ]);

        if ($this->iconFile) {
            $path = $this->iconFile->store('icons', 'public');
            $this->separatorIcon = '/storage/' . $path;
            $this->hasChanges = true;
        }
    }
    
    public function removeIcon()
    {
        $this->separatorIcon = '';
        $this->iconFile = null;
        $this->hasChanges = true;
    }
    
    public function updateContent()
    {
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'text' => $this->text,
            'separatorIcon' => $this->separatorIcon,
            'colspan' => $this->colspan,
            'textAlign' => $this->textAlign,
            'showIcon' => $this->showIcon
        ]);
        
        $this->hasChanges = false;
    }
    
    // Métodos para el gestor de archivos
    public function loadFiles()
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
            $this->currentPath = '';
        }
    }
    
    public function navigateToDirectory($directory)
    {
        $this->currentPath = $directory;
        $this->loadFiles();
    }
    
    public function navigateUp()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parts = explode('/', $this->currentPath);
        array_pop($parts);
        $this->currentPath = implode('/', $parts);
        $this->loadFiles();
    }
    
    public function selectImageFromManager($imageUrl)
    {
        $this->separatorIcon = $imageUrl;
        $this->showFileManager = false;
        $this->hasChanges = true;
    }
    
    public function updatedShowFileManager()
    {
        if ($this->showFileManager) {
            $this->loadFiles();
        }
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.separator');
    }
}
