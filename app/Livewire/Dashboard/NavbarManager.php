<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\NavbarLink;
use App\Models\Page;
use Illuminate\Support\Str;

class NavbarManager extends Component
{
    public $navItems = [];
    public $newItemLabel = '';
    public $newItemUrl = '';
    public $newItemTarget = '_self';
    public $newItemHasBell = false;
    public $newItemType = 'url'; // 'url' o 'page'
    public $newItemSlug = '';
    public $editingItem = null;
    public $editItemLabel = '';
    public $editItemUrl = '';
    public $editItemTarget = '_self';
    public $editItemHasBell = false;
    
    public function mount()
    {
        $this->loadNavbarItems();
        
        // Si se recibe una página para añadir al menú
        $pageId = request()->get('add_page');
        if ($pageId) {
            $page = Page::find($pageId);
            if ($page) {
                $this->newItemLabel = $page->name;
                $this->newItemType = 'page';
                $this->newItemSlug = $page->slug;
                $this->addNavItemFromPage($page);
            }
        }
    }
    
    public function loadNavbarItems()
    {
        $navbarLinks = NavbarLink::orderBy('order')->get();
        
        if ($navbarLinks->isEmpty()) {
            // Crear página de inicio por defecto si no existe
            $homePage = Page::where('is_homepage', true)->first();
            if (!$homePage) {
                $homePage = Page::create([
                    'name' => 'Inicio',
                    'slug' => 'home',
                    'is_homepage' => true,
                    'view' => [],
                    'order' => 1
                ]);
            }
            
            // Crear enlaces de navegación por defecto
            $homeLink = NavbarLink::create([
                'name' => 'Inicio',
                'url' => '/',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 1,
                'page_id' => $homePage->id
            ]);
            
            // Crear página "Acerca de"
            $aboutPage = Page::create([
                'name' => 'Acerca de',
                'slug' => 'about',
                'is_homepage' => false,
                'view' => [],
                'order' => 2
            ]);
            
            NavbarLink::create([
                'name' => 'Acerca de',
                'url' => '/about',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 2,
                'page_id' => $aboutPage->id
            ]);
            
            // Crear página "Contacto"
            $contactPage = Page::create([
                'name' => 'Contacto',
                'slug' => 'contact',
                'is_homepage' => false,
                'view' => [],
                'order' => 3
            ]);
            
            NavbarLink::create([
                'name' => 'Contacto',
                'url' => '/contact',
                'notification' => false,
                'target' => '_self',
                'active' => true,
                'order' => 3,
                'page_id' => $contactPage->id
            ]);
            
            $navbarLinks = NavbarLink::orderBy('order')->get();
        }

        $pagesBySlug = Page::all()->keyBy('slug');
        $currentHomepage = Page::where('is_homepage', true)->first();

        $this->navItems = $navbarLinks->map(function ($link) use ($pagesBySlug, $currentHomepage) {
            $itemData = $link->toArray();
            $itemData['page_id'] = $link->page_id;
            $itemData['is_homepage'] = false;
            $itemData['can_be_homepage'] = false;

            $url = $link->url;

            // Si ya tiene page_id, usamos ese
            if ($link->page_id) {
                $page = Page::find($link->page_id);
                if ($page) {
                    $itemData['is_homepage'] = $page->is_homepage;
                    $itemData['can_be_homepage'] = true;
                }
            } 
            // Si no tiene page_id, intentamos encontrar la página por la URL
            else if ($url === '/' && $currentHomepage) {
                $itemData['page_id'] = $currentHomepage->id;
                $itemData['is_homepage'] = true;
                $itemData['can_be_homepage'] = true;
                
                // Actualizamos el enlace con el page_id
                $link->update(['page_id' => $currentHomepage->id]);
            } 
            else if (str_starts_with($url, '/') && strlen($url) > 1) {
                $slug = ltrim($url, '/');
                if (isset($pagesBySlug[$slug])) {
                    $page = $pagesBySlug[$slug];
                    $itemData['page_id'] = $page->id;
                    $itemData['is_homepage'] = $page->is_homepage;
                    $itemData['can_be_homepage'] = true;
                    
                    // Actualizamos el enlace con el page_id
                    $link->update(['page_id' => $page->id]);
                }
            }

            return $itemData;
        })->toArray();
    }
    
    public function addNavItem()
    {
        $rules = [
            'newItemLabel' => 'required|min:2',
            'newItemType' => 'required|in:url,page',
        ];
        
        if ($this->newItemType === 'url') {
            $rules['newItemUrl'] = 'required';
        }
        
        $this->validate($rules);
        
        if ($this->newItemType === 'url') {
            $url = $this->newItemUrl;
        } else {
            // Si es tipo página, generamos un slug a partir del nombre
            $this->newItemSlug = $this->newItemSlug ?: Str::slug($this->newItemLabel);
            $url = '/' . $this->newItemSlug;
            
            // Validar que el slug no exista ya
            $existingPage = Page::where('slug', $this->newItemSlug)->first();
            if (!$existingPage) {
                // Crear una nueva página
                Page::create([
                    'name' => $this->newItemLabel,
                    'slug' => $this->newItemSlug,
                    'is_homepage' => false,
                    'view' => [],
                    'order' => Page::max('order') + 1
                ]);
            }
        }
        
        $lastOrder = NavbarLink::max('order') ?? 0;
        
        $navbarLink = NavbarLink::create([
            'name' => $this->newItemLabel,
            'url' => $url,
            'target' => $this->newItemTarget,
            'active' => true,
            'notification' => $this->newItemHasBell,
            'order' => $lastOrder + 1
        ]);
        
        $this->loadNavbarItems();
        
        $this->reset(['newItemLabel', 'newItemUrl', 'newItemTarget', 'newItemHasBell', 'newItemType', 'newItemSlug']);
        
        if ($this->newItemType === 'page') {
            session()->flash('message', 'Elemento añadido correctamente con página creada');
        } else {
            session()->flash('message', 'Elemento añadido correctamente');
        }
    }
    
    public function addNavItemFromPage($page)
    {
        $lastOrder = NavbarLink::max('order') ?? 0;
        
        // Verificar que no exista ya un enlace para esta página
        $existingLink = NavbarLink::where('page_id', $page->id)->first();
        
        if (!$existingLink) {
            // Si es página de inicio, verificar que no exista un enlace con URL "/"
            if ($page->is_homepage) {
                $homeLink = NavbarLink::where('url', '/')->first();
                if ($homeLink) {
                    // Actualizar el enlace existente
                    $homeLink->update([
                        'name' => $page->name,
                        'page_id' => $page->id
                    ]);
                    
                    session()->flash('message', 'Página de inicio actualizada en el menú');
                    $this->loadNavbarItems();
                    return;
                }
            }
            
            // Crear nuevo enlace
            $navbarLink = NavbarLink::create([
                'name' => $page->name,
                'url' => $page->is_homepage ? '/' : '/' . $page->slug,
                'target' => '_self',
                'active' => true,
                'notification' => false,
                'order' => $lastOrder + 1,
                'page_id' => $page->id
            ]);
            
            session()->flash('message', 'Página añadida al menú correctamente');
        } else {
            session()->flash('message', 'Esta página ya está en el menú');
        }
        
        $this->loadNavbarItems();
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
                $currentOrder = $item->order;
                
                $item->update([
                    'name' => $this->editItemLabel,
                    'url' => $this->editItemUrl,
                    'target' => $this->editItemTarget,
                    'notification' => $this->editItemHasBell
                ]);
                
                if ($item->order != $currentOrder) {
                    $item->update(['order' => $currentOrder]);
                }
                
                $this->loadNavbarItems();
                
                session()->flash('message', 'Elemento actualizado correctamente');
            }
            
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
            
            $this->reorderItems();
            
            $this->loadNavbarItems();
            
            session()->flash('message', 'Elemento eliminado correctamente');
        }
    }
    
    public function toggleActive($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $currentOrder = $item->order;
            
            $item->update([
                'active' => !$item->active
            ]);
            
            if ($item->order != $currentOrder) {
                $item->update(['order' => $currentOrder]);
            }
            
            $this->loadNavbarItems();
            
            session()->flash('message', 'Estado actualizado correctamente');
        }
    }
    
    public function toggleBell($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $currentOrder = $item->order;
            
            $item->update([
                'notification' => !$item->notification
            ]);
            
            if ($item->order != $currentOrder) {
                $item->update(['order' => $currentOrder]);
            }
            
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
            $tempOrder = $item->order;
            $item->update(['order' => $adjacentItem->order]);
            $adjacentItem->update(['order' => $tempOrder]);
            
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
    
    public function setHomepage($pageId)
    {
        $page = Page::find($pageId);

        if ($page && !$page->is_homepage) {
            $page->is_homepage = true;
            $page->save();

            $this->loadNavbarItems();

            session()->flash('message', "¡'{$page->name}' establecida como página principal!");
        } elseif ($page && $page->is_homepage) {
            session()->flash('message', "'{$page->name}' ya es la página principal.");
        } else {
            session()->flash('error', 'No se pudo encontrar la página para establecerla como principal.');
        }
    }
    
    public function render()
    {
        return view('livewire.dashboard.navbar-manager');
    }
}
