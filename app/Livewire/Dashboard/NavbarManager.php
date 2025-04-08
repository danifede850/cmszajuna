<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\NavbarLink;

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
        $this->navItems = NavbarLink::orderBy('order')->get()->toArray();
        
        // Si no hay elementos en la base de datos, crear elementos por defecto
        if (count($this->navItems) === 0) {
            NavbarLink::create([
                'name' => 'Inicio',
                'url' => '/',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 1
            ]);
            
            NavbarLink::create([
                'name' => 'Acerca de',
                'url' => '/about',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 2
            ]);
            
            NavbarLink::create([
                'name' => 'Contacto',
                'url' => '/contact',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 3
            ]);
            
            $this->navItems = NavbarLink::orderBy('order')->get()->toArray();
        }
    }
    
    public function addNavItem()
    {
        $this->validate([
            'newItemLabel' => 'required|min:2',
            'newItemUrl' => 'required'
        ]);
        
        // Obtener el último orden
        $lastOrder = NavbarLink::max('order') ?? 0;
        
        NavbarLink::create([
            'name' => $this->newItemLabel,
            'url' => $this->newItemUrl,
            'target' => $this->newItemTarget,
            'active' => true,
            'notification' => $this->newItemHasBell,
            'order' => $lastOrder + 1
        ]);
        
        // Recargar los elementos
        $this->loadNavbarItems();
        
        // Resetear los campos
        $this->reset(['newItemLabel', 'newItemUrl', 'newItemTarget', 'newItemHasBell']);
        
        session()->flash('message', 'Elemento añadido correctamente');
    }
    
    public function editItem($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $this->editingItem = $itemId;
            $this->editItemLabel = $item->name;
            $this->editItemUrl = $item->url;
            $this->editItemTarget = $item->target ?? '_self';
            $this->editItemHasBell = $item->notification;
        }
    }
    
    public function updateItem()
    {
        $this->validate([
            'editItemLabel' => 'required|min:2',
            'editItemUrl' => 'required'
        ]);
        
        if ($this->editingItem !== null) {
            $item = NavbarLink::find($this->editingItem);
            
            if ($item) {
                // Guardar el orden actual
                $currentOrder = $item->order;
                
                $item->update([
                    'name' => $this->editItemLabel,
                    'url' => $this->editItemUrl,
                    'target' => $this->editItemTarget,
                    'notification' => $this->editItemHasBell
                ]);
                
                // Asegurar que mantiene su posición
                if ($item->order != $currentOrder) {
                    $item->update(['order' => $currentOrder]);
                }
                
                // Recargar los elementos
                $this->loadNavbarItems();
                
                session()->flash('message', 'Elemento actualizado correctamente');
            }
            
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
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $item->delete();
            
            // Reordenar los elementos restantes
            $this->reorderItems();
            
            // Recargar los elementos
            $this->loadNavbarItems();
            
            session()->flash('message', 'Elemento eliminado correctamente');
        }
    }
    
    public function toggleActive($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            // Guardar el estado y orden actual
            $currentOrder = $item->order;
            
            $item->update([
                'active' => !$item->active
            ]);
            
            // Asegurar que mantiene su posición
            if ($item->order != $currentOrder) {
                $item->update(['order' => $currentOrder]);
            }
            
            // Recargar los elementos
            $this->loadNavbarItems();
            
            session()->flash('message', 'Estado actualizado correctamente');
        }
    }
    
    public function toggleBell($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            // Guardar el estado y orden actual
            $currentOrder = $item->order;
            
            $item->update([
                'notification' => !$item->notification
            ]);
            
            // Asegurar que mantiene su posición
            if ($item->order != $currentOrder) {
                $item->update(['order' => $currentOrder]);
            }
            
            // Recargar los elementos
            $this->loadNavbarItems();
            
            session()->flash('message', 'Notificación actualizada correctamente');
        }
    }
    
    public function moveItem($itemId, $direction)
    {
        $item = NavbarLink::find($itemId);
        
        if (!$item) {
            return;
        }
        
        // Obtener el elemento adyacente
        $adjacentItem = null;
        
        if ($direction === 'up') {
            $adjacentItem = NavbarLink::where('order', '<', $item->order)
                ->orderBy('order', 'desc')
                ->first();
        } else {
            $adjacentItem = NavbarLink::where('order', '>', $item->order)
                ->orderBy('order', 'asc')
                ->first();
        }
        
        if ($adjacentItem) {
            // Intercambiar órdenes
            $tempOrder = $item->order;
            $item->update(['order' => $adjacentItem->order]);
            $adjacentItem->update(['order' => $tempOrder]);
            
            // Recargar los elementos
            $this->loadNavbarItems();
            
            session()->flash('message', 'Posición actualizada correctamente');
        }
    }
    
    private function reorderItems()
    {
        $items = NavbarLink::orderBy('order')->get();
        
        foreach ($items as $index => $item) {
            $item->update(['order' => $index + 1]);
        }
    }
    
    public function render()
    {
        return view('livewire.dashboard.navbar-manager');
    }
}
