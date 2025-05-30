<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class CampesenaDesplegable extends Component
{
    use WithFileUploads;
    
    public $content;
    public $hasChanges = false;
    public $colspan;
    
    // Propiedad para el título general
    public $generalTitle;
    
    // Propiedades para gestionar múltiples desplegables
    public $desplegables = [];
    
    // Propiedades para agregar nuevo desplegable
    public $newDesplegableTitle = '';
    public $newDesplegableIcon = 'academic-cap';
    
    // Propiedades para editar desplegable
    public $editingDesplegableIndex = null;
    public $editDesplegableTitle = '';
    public $editDesplegableIcon = 'academic-cap';
    
    // Propiedades para gestionar elementos dentro de un desplegable
    public $selectedDesplegableIndex = null;
    public $newElementName = '';
    public $newElementInfoPrograma = '';
    public $newElementVerVideo = '';
    public $newElementDescargarApp = '';
    public $newElementCartilla = '';
    public $editingElementIndex = null;
    public $editElementName = '';
    public $editElementInfoPrograma = '';
    public $editElementVerVideo = '';
    public $editElementDescargarApp = '';
    public $editElementCartilla = '';
    
    // Iconos disponibles para seleccionar
    public $availableIcons = [
        'academic-cap',
        'archive-box',
        'beaker',
        'book-open',
        'building-office',
        'chart-bar',
        'chat-bubble-bottom-center-text',
        'chat-bubble-left-right',
        'check-circle',
        'clipboard-document-check',
        'cog-6-tooth',
        'command-line',
        'computer-desktop',
        'cube',
        'document-text',
        'eye',
        'face-smile',
        'fire',
        'flag',
        'folder',
        'globe-alt',
        'heart',
        'home',
        'information-circle',
        'light-bulb',
        'map',
        'megaphone',
        'microphone',
        'pencil',
        'presentation-chart-line',
        'puzzle-piece',
        'rocket-launch',
        'shield-check',
        'sparkles',
        'star',
        'truck',
        'user-group',
        'wrench-screwdriver'
    ];
    
    public function mount()
    {
        $this->content['icon'] = $this->content['icon'] ?? 'chevron-down';
        $this->content['type'] = $this->content['type'] ?? 'campesena-desplegable';
        $this->colspan = $this->content['colspan'] ?? 1;
        
        // Inicializar título general
        $this->generalTitle = $this->content['generalTitle'] ?? 'Catálogo 2024';
        
        // Migrar datos antiguos a nueva estructura si es necesario
        $this->migrateLegacyData();
        
        $this->desplegables = $this->content['desplegables'] ?? [];
    }
    
    private function migrateLegacyData()
    {
        // Si existe la estructura antigua (title, selectedIcon, elements), migrar a nueva estructura
        if (isset($this->content['title']) && !isset($this->content['desplegables'])) {
            $this->content['desplegables'] = [[
                'id' => uniqid(),
                'title' => $this->content['title'] ?? 'Ambiental',
                'icon' => $this->content['selectedIcon'] ?? 'academic-cap',
                'elements' => $this->content['elements'] ?? []
            ]];
            
            // Limpiar propiedades antiguas
            unset($this->content['title'], $this->content['selectedIcon'], $this->content['elements'], $this->content['description']);
            $this->hasChanges = true;
        }
    }
    
    // Métodos para gestionar desplegables
    public function addDesplegable()
    {
        $this->validate([
            'newDesplegableTitle' => 'required|string|max:255',
            'newDesplegableIcon' => 'required|string',
        ]);
        
        $this->desplegables[] = [
            'id' => uniqid(),
            'title' => $this->newDesplegableTitle,
            'icon' => $this->newDesplegableIcon,
            'elements' => []
        ];
        
        $this->reset(['newDesplegableTitle', 'newDesplegableIcon']);
        $this->newDesplegableIcon = 'academic-cap'; // Reset al valor por defecto
        $this->hasChanges = true;
    }
    
    public function editDesplegable($index)
    {
        $this->editingDesplegableIndex = $index;
        $desplegable = $this->desplegables[$index];
        $this->editDesplegableTitle = $desplegable['title'];
        $this->editDesplegableIcon = $desplegable['icon'];
    }
    
    public function updateDesplegable()
    {
        if ($this->editingDesplegableIndex === null) return;
        
        $this->validate([
            'editDesplegableTitle' => 'required|string|max:255',
            'editDesplegableIcon' => 'required|string',
        ]);
        
        $this->desplegables[$this->editingDesplegableIndex]['title'] = $this->editDesplegableTitle;
        $this->desplegables[$this->editingDesplegableIndex]['icon'] = $this->editDesplegableIcon;
        
        $this->reset(['editDesplegableTitle', 'editDesplegableIcon', 'editingDesplegableIndex']);
        $this->hasChanges = true;
    }
    
    public function removeDesplegable($index)
    {
        array_splice($this->desplegables, $index, 1);
        // Si estábamos editando este desplegable, cancelar la edición
        if ($this->editingDesplegableIndex === $index) {
            $this->editingDesplegableIndex = null;
        }
        // Si estábamos gestionando elementos de este desplegable, resetear
        if ($this->selectedDesplegableIndex === $index) {
            $this->selectedDesplegableIndex = null;
        }
        $this->hasChanges = true;
    }
    
    public function moveDesplegableUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->desplegables[$index];
        $this->desplegables[$index] = $this->desplegables[$index - 1];
        $this->desplegables[$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveDesplegableDown($index)
    {
        if ($index >= count($this->desplegables) - 1) return;
        
        $temp = $this->desplegables[$index];
        $this->desplegables[$index] = $this->desplegables[$index + 1];
        $this->desplegables[$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    // Métodos para gestionar elementos dentro de un desplegable
    public function selectDesplegableForElements($index)
    {
        $this->selectedDesplegableIndex = $index;
        $this->editingElementIndex = null; // Resetear edición de elementos
    }
    
    public function addElement()
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        $this->validate([
            'newElementName' => 'required|string|max:255',
            'newElementInfoPrograma' => 'nullable|string',
            'newElementVerVideo' => 'nullable|string',
            'newElementDescargarApp' => 'nullable|string',
            'newElementCartilla' => 'nullable|string',
        ]);
        
        $this->desplegables[$this->selectedDesplegableIndex]['elements'][] = [
            'id' => uniqid(),
            'name' => $this->newElementName,
            'infoPrograma' => $this->newElementInfoPrograma ?? '',
            'verVideo' => $this->newElementVerVideo ?? '',
            'descargarApp' => $this->newElementDescargarApp ?? '',
            'cartilla' => $this->newElementCartilla ?? '',
        ];
        
        $this->reset(['newElementName', 'newElementInfoPrograma', 'newElementVerVideo', 'newElementDescargarApp', 'newElementCartilla']);
        $this->hasChanges = true;
    }
    
    public function editElement($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        $this->editingElementIndex = $elementIndex;
        $element = $this->desplegables[$this->selectedDesplegableIndex]['elements'][$elementIndex];
        $this->editElementName = $element['name'];
        $this->editElementInfoPrograma = $element['infoPrograma'] ?? '';
        $this->editElementVerVideo = $element['verVideo'] ?? '';
        $this->editElementDescargarApp = $element['descargarApp'] ?? '';
        $this->editElementCartilla = $element['cartilla'] ?? '';
    }
    
    public function updateElement()
    {
        if ($this->editingElementIndex === null || $this->selectedDesplegableIndex === null) return;
        
        $this->validate([
            'editElementName' => 'required|string|max:255',
            'editElementInfoPrograma' => 'nullable|string',
            'editElementVerVideo' => 'nullable|string',
            'editElementDescargarApp' => 'nullable|string',
            'editElementCartilla' => 'nullable|string',
        ]);
        
        $this->desplegables[$this->selectedDesplegableIndex]['elements'][$this->editingElementIndex] = [
            'id' => $this->desplegables[$this->selectedDesplegableIndex]['elements'][$this->editingElementIndex]['id'],
            'name' => $this->editElementName,
            'infoPrograma' => $this->editElementInfoPrograma,
            'verVideo' => $this->editElementVerVideo,
            'descargarApp' => $this->editElementDescargarApp,
            'cartilla' => $this->editElementCartilla,
        ];
        
        $this->reset(['editElementName', 'editElementInfoPrograma', 'editElementVerVideo', 'editElementDescargarApp', 'editElementCartilla', 'editingElementIndex']);
        $this->hasChanges = true;
    }
    
    public function removeElement($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        array_splice($this->desplegables[$this->selectedDesplegableIndex]['elements'], $elementIndex, 1);
        $this->hasChanges = true;
    }
    
    public function moveElementUp($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null || $elementIndex <= 0) return;
        
        $elements = &$this->desplegables[$this->selectedDesplegableIndex]['elements'];
        $temp = $elements[$elementIndex];
        $elements[$elementIndex] = $elements[$elementIndex - 1];
        $elements[$elementIndex - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveElementDown($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        $elements = &$this->desplegables[$this->selectedDesplegableIndex]['elements'];
        if ($elementIndex >= count($elements) - 1) return;
        
        $temp = $elements[$elementIndex];
        $elements[$elementIndex] = $elements[$elementIndex + 1];
        $elements[$elementIndex + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->validate([
            'generalTitle' => 'required|string|max:255',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'generalTitle' => $this->generalTitle,
            'desplegables' => $this->desplegables,
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.campesena-desplegable');
    }
} 