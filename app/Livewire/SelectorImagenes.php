<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class SelectorImagenes extends Component
{
    public $showModal = false;
    public $imagenes = [];
    public $currentPath = '';
    public $disk = 'public';
    
    protected $listeners = ['openSelectorImagenes' => 'openModal'];
    
    public function mount()
    {
        $this->cargarImagenes();
    }
    
    public function cargarImagenes()
    {
        $this->imagenes = [];
        
        try {
            $files = Storage::disk($this->disk)->files($this->currentPath);
            
            foreach ($files as $path) {
                $extension = strtolower(File::extension($path));
                
                // Solo incluir imágenes
                if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
                    $this->imagenes[] = [
                        'nombre' => basename($path),
                        'ruta' => $path,
                        'url' => request()->getSchemeAndHttpHost() . '/storage/' . $path,
                        'extension' => $extension
                    ];
                }
            }
        } catch (\Exception $e) {
            // Si hay error, volver a la ruta raíz
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
                $this->cargarImagenes();
            }
        }
    }
    
    public function navegarDirectorio($directorio)
    {
        $this->currentPath = $directorio;
        $this->cargarImagenes();
    }
    
    public function volverDirectorio()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $partes = explode('/', $this->currentPath);
        array_pop($partes);
        $this->currentPath = implode('/', $partes);
        
        $this->cargarImagenes();
    }
    
    public function seleccionarImagen($url)
    {
        $this->dispatch('imagenSeleccionada', url: $url);
        $this->closeModal();
    }
    
    public function openModal()
    {
        $this->showModal = true;
    }
    
    public function closeModal()
    {
        $this->showModal = false;
    }
    
    public function render()
    {
        $directorios = [];
        
        try {
            $dirs = Storage::disk($this->disk)->directories($this->currentPath);
            
            foreach ($dirs as $dir) {
                $directorios[] = [
                    'nombre' => basename($dir),
                    'ruta' => $dir
                ];
            }
        } catch (\Exception $e) {
            // Si hay error, ignorar
        }
        
        return view('livewire.selector-imagenes', [
            'directorios' => $directorios
        ]);
    }
}
