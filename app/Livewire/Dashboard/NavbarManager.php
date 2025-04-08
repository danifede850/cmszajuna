<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;

class NavbarManager extends Component
{
    public $navItems = [];
    public $newItemLabel = '';
    public $newItemUrl = '';
    public $newItemTarget = '_self';
    public $newItemHasBell = false;
    public $editingItem = null;
    public $editItemLabel = '';
    public $editItemUrl = '';
    public $editItemTarget = '_self';
    public $editItemHasBell = false;
    
    public function mount()
    {
        $this->loadNavbarItems();
    }
    
    public function loadNavbarItems()
    {
        if (Storage::disk('local')->exists('navbar/items.json')) {
            $navbarData = Storage::disk('local')->get('navbar/items.json');
            $this->navItems = json_decode($navbarData, true) ?: [];
        } else {
            // Cargar datos por defecto si no existe el archivo
            $this->navItems = [
                [
                    'id' => uniqid(),
                    'label' => 'Inicio',
                    'url' => '/',
                    'target' => '_self',
                    'active' => true,
                    'has_bell' => false
                ],
                [
                    'id' => uniqid(),
                    'label' => 'Acerca de',
                    'url' => '/about',
                    'target' => '_self',
                    'active' => true,
                    'has_bell' => false
                ],
                [
                    'id' => uniqid(),
                    'label' => 'Contacto',
                    'url' => '/contact',
                    'target' => '_self',
                    'active' => true,
                    'has_bell' => false
                ]
            ];
            
            $this->saveNavbarItems();
        }
    }
    
    public function saveNavbarItems()
    {
        // Asegurar que el directorio existe
        if (!Storage::disk('local')->exists('navbar')) {
            Storage::disk('local')->makeDirectory('navbar');
        }
        
        // Guardar los datos en un archivo JSON
        $jsonData = json_encode($this->navItems, JSON_PRETTY_PRINT);
        $saved = Storage::disk('local')->put('navbar/items.json', $jsonData);
        
        if ($saved) {
            session()->flash('message', 'Elementos del navbar guardados correctamente');
        } else {
            session()->flash('error', 'Error al guardar los elementos del navbar');
        }
    }
    
    public function addNavItem()
    {
        $this->validate([
            'newItemLabel' => 'required|min:2',
            'newItemUrl' => 'required'
        ]);
        
        $this->navItems[] = [
            'id' => uniqid(),
            'label' => $this->newItemLabel,
            'url' => $this->newItemUrl,
            'target' => $this->newItemTarget,
            'active' => true,
            'has_bell' => $this->newItemHasBell
        ];
        
        $this->saveNavbarItems();
        
        // Resetear los campos
        $this->reset(['newItemLabel', 'newItemUrl', 'newItemTarget', 'newItemHasBell']);
    }
    
    public function editItem($itemId)
    {
        foreach ($this->navItems as $index => $item) {
            if ($item['id'] == $itemId) {
                $this->editingItem = $index;
                $this->editItemLabel = $item['label'];
                $this->editItemUrl = $item['url'];
                $this->editItemTarget = $item['target'];
                $this->editItemHasBell = $item['has_bell'] ?? false;
                break;
            }
        }
    }
    
    public function updateItem()
    {
        $this->validate([
            'editItemLabel' => 'required|min:2',
            'editItemUrl' => 'required'
        ]);
        
        if ($this->editingItem !== null) {
            $this->navItems[$this->editingItem]['label'] = $this->editItemLabel;
            $this->navItems[$this->editingItem]['url'] = $this->editItemUrl;
            $this->navItems[$this->editingItem]['target'] = $this->editItemTarget;
            $this->navItems[$this->editingItem]['has_bell'] = $this->editItemHasBell;
            
            $this->saveNavbarItems();
            
            // Resetear los campos
            $this->reset(['editingItem', 'editItemLabel', 'editItemUrl', 'editItemTarget', 'editItemHasBell']);
        }
    }
    
    public function cancelEdit()
    {
        $this->reset(['editingItem', 'editItemLabel', 'editItemUrl', 'editItemTarget', 'editItemHasBell']);
    }
    
    public function deleteItem($itemId)
    {
        foreach ($this->navItems as $index => $item) {
            if ($item['id'] == $itemId) {
                array_splice($this->navItems, $index, 1);
                break;
            }
        }
        
        $this->saveNavbarItems();
    }
    
    public function toggleActive($itemId)
    {
        foreach ($this->navItems as $index => $item) {
            if ($item['id'] == $itemId) {
                $this->navItems[$index]['active'] = !$item['active'];
                break;
            }
        }
        
        $this->saveNavbarItems();
    }
    
    public function toggleBell($itemId)
    {
        foreach ($this->navItems as $index => $item) {
            if ($item['id'] == $itemId) {
                $this->navItems[$index]['has_bell'] = !($item['has_bell'] ?? false);
                break;
            }
        }
        
        $this->saveNavbarItems();
    }
    
    public function moveItem($itemId, $direction)
    {
        foreach ($this->navItems as $index => $item) {
            if ($item['id'] == $itemId) {
                if ($direction === 'up' && $index > 0) {
                    // Intercambiar con el elemento anterior
                    $temp = $this->navItems[$index - 1];
                    $this->navItems[$index - 1] = $this->navItems[$index];
                    $this->navItems[$index] = $temp;
                } elseif ($direction === 'down' && $index < count($this->navItems) - 1) {
                    // Intercambiar con el elemento siguiente
                    $temp = $this->navItems[$index + 1];
                    $this->navItems[$index + 1] = $this->navItems[$index];
                    $this->navItems[$index] = $temp;
                }
                break;
            }
        }
        
        $this->saveNavbarItems();
    }
    
    public function render()
    {
        return view('livewire.dashboard.navbar-manager');
    }
}
