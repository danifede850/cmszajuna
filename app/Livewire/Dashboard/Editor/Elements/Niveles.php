<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Niveles extends Component
{
    use WithFileUploads;
    
    public $content;
    
    // Propiedades para edición
    public $image;
    public $alt;
    public $description;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    
    public function mount()
    {
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // Si no existen items, convertir el contenido actual al primer item
            if (isset($this->content['alt']) || isset($this->content['description']) || isset($this->content['image'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'alt' => $this->content['alt'] ?? 'Nivel',
                        'description' => $this->content['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.',
                        'image' => $this->content['image'] ?? '',
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'layers';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:5120', // 5MB Max
        ]);
    }
    
    public function addItem()
    {
        $this->validate([
            'image' => 'nullable|image|max:5120',
            'alt' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        
        $imageUrl = '';
        if ($this->image) {
            // Obtener la extensión del archivo
            $extension = $this->image->getClientOriginalExtension();
            
            // Generar un nombre de archivo único con la extensión
            $filename = 'niveles_' . time() . '.' . $extension;
            
            // Guardar la imagen en public/images para acceso directo
            $path = $this->image->storeAs('images', $filename, 'public');
            
            // Obtener la URL completa para la imagen
            $imageUrl = url('storage/' . $path);
        }
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'alt' => $this->alt,
            'description' => $this->description,
            'image' => $imageUrl,
        ];
        
        $this->reset(['image', 'alt', 'description']);
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->alt = $item['alt'];
        $this->description = $item['description'];
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $this->validate([
            'image' => 'nullable|image|max:5120',
            'alt' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        
        $item = &$this->content['items'][$this->editingIndex];
        
        if ($this->image) {
            // Obtener la extensión del archivo
            $extension = $this->image->getClientOriginalExtension();
            
            // Generar un nombre de archivo único con la extensión
            $filename = 'niveles_' . time() . '.' . $extension;
            
            // Guardar la imagen en public/images para acceso directo
            $path = $this->image->storeAs('images', $filename, 'public');
            
            // Obtener la URL completa para la imagen
            $item['image'] = url('storage/' . $path);
        }
        
        $item['alt'] = $this->alt;
        $item['description'] = $this->description;
        
        $this->reset(['image', 'alt', 'description', 'editingIndex']);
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
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.niveles');
    }
}