<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Niveles extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    
    // Propiedades para edición
    public $image;
    public $alt;
    public $description;
    public $colspan;
    
    public function mount()
    {
        $this->alt = $this->content['alt'] ?? 'Nivel';
        $this->description = $this->content['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.';
        $this->colspan = $this->content['colspan'] ?? 1;
    }
    
    public function updatedImage()
    {
        $this->validate([
            'image' => 'image|max:5120', // 5MB Max
        ]);
    }
    
    public function saveChanges()
    {
        // Validar los datos
        $this->validate([
            'alt' => 'required|string|max:255',
            'description' => 'required|string',
            'colspan' => 'required|numeric|min:1|max:12',
        ]);
        
        // Preparar objeto de actualización
        $updateObject = [
            'alt' => $this->alt,
            'description' => $this->description,
            'colspan' => $this->colspan,
        ];
        
        // Procesar imagen si fue subida
        if ($this->image) {
            // Obtener la extensión del archivo
            $extension = $this->image->getClientOriginalExtension();
            
            // Generar un nombre de archivo único con la extensión
            $filename = 'niveles_' . time() . '.' . $extension;
            
            // Guardar la imagen en public/images para acceso directo
            $path = $this->image->storeAs('images', $filename, 'public');
            
            // Obtener la URL completa para la imagen
            $url = url('storage/' . $path);
            
            $updateObject['image'] = $url;
        }
        
        // Enviar evento para actualizar el elemento
        $this->dispatch('edit-element', id: $this->content['id'], object: $updateObject);
        
        // Cerrar modal - usar dispatch en lugar de dispatchBrowserEvent
        $this->dispatch('close-modal', name: 'edit-element-' . $this->content['id']);
    }

    public function addNewLevel()
    {
        // Crear un nuevo nivel con valores predeterminados
        $newLevel = [
            'type' => 'niveles',
            'alt' => 'Nuevo Nivel',
            'description' => 'Descripción del nuevo nivel',
            'colspan' => 1,
            'icon' => 'layers',
        ];
        
        // Enviar evento para añadir el nuevo elemento
        $this->dispatch('add-new-element', type: 'niveles', parentId: $this->parentId, object: $newLevel);
        
        // Cerrar el modal actual
        $this->dispatch('close-modal', name: 'edit-element-' . $this->content['id']);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.niveles');
    }
}