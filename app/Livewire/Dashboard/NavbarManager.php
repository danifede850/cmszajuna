<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\NavbarLink;
use App\Models\Page;
use App\Models\PageActivity;
use App\Traits\LogsPageActivity;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NavbarManager extends Component
{
    use LogsPageActivity;
    public $navItems = [];
    public $newItemLabel = '';
    public $newItemElementType = 'element'; // 'section' o 'element'
    public $newItemCategory = 'button'; // 'title' o 'button'
    public $newItemUrl = '';
    public $newItemTarget = '_self';
    public $newItemHasBell = false;
    public $newItemType = 'url'; // 'url' o 'page'
    public $newItemSlug = '';
    public $editingItem = null;
    public $editItemLabel = '';
    public $editItemElementType = 'element';
    public $editItemCategory = 'button';
    public $editItemUrl = '';
    public $editItemTarget = '_self';
    public $editItemHasBell = false;
    
    // Propiedades para el CRUD de páginas
    public $showPageManager = false;
    public $pages = [];
    public $editingPage = null;
    public $newPageName = '';
    public $newPageSlug = '';
    public $newPageIsHomepage = false;
    public $editPageName = '';
    public $editPageSlug = '';
    public $editPageIsHomepage = false;
    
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
                'active' => false,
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
                'active' => false,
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
                'active' => false,
                'order' => 3,
                'page_id' => $contactPage->id
            ]);
            
            $navbarLinks = NavbarLink::orderBy('order')->get();
        }

        $pagesBySlug = Page::all()->keyBy('slug');
        $currentHomepage = Page::where('is_homepage', true)->first();

        $this->navItems = $navbarLinks->map(function ($link) use ($pagesBySlug, $currentHomepage) {
            // Obtener los datos básicos del enlace
            $itemData = [
                'id' => $link->id,
                'name' => $link->name,
                'element_type' => $link->element_type ?? 'element',
                'category' => $link->category ?? 'button',
                'url' => $link->url,
                'target' => $link->target,
                'active' => $link->active,
                'notification' => $link->notification,
                'order' => $link->order,
                'page_id' => $link->page_id,
                'is_homepage' => false,
                'can_be_homepage' => false
            ];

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
        
        $this->validate($rules, [
            'newItemUrl.required' => 'La URL es obligatoria.',
        ]);
        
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
            'element_type' => $this->newItemElementType,
            'category' => $this->newItemCategory,
            'url' => $url,
            'target' => $this->newItemTarget,
            'active' => false,
            'notification' => $this->newItemHasBell,
            'order' => $lastOrder + 1
        ]);
        
        $this->loadNavbarItems();
        
        $this->reset(['newItemLabel', 'newItemElementType', 'newItemCategory', 'newItemUrl', 'newItemTarget', 'newItemHasBell', 'newItemType', 'newItemSlug']);
        
        $elementTypeText = $this->newItemElementType === 'section' ? 'Sección' : 'Elemento';
        $categoryText = $this->newItemCategory === 'title' ? 'Título' : 'Botón';
        
        if ($this->newItemType === 'page') {
            session()->flash('message', "{$elementTypeText} ({$categoryText}) añadido en estado borrador con página creada. Actívalo para que aparezca en el menú.");
        } else {
            session()->flash('message', "{$elementTypeText} ({$categoryText}) añadido en estado borrador. Actívalo para que aparezca en el menú.");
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
                'element_type' => 'element',
                'category' => 'button',
                'url' => $page->is_homepage ? '/' : '/' . $page->slug,
                'target' => '_self',
                'active' => false,
                'notification' => false,
                'order' => $lastOrder + 1,
                'page_id' => $page->id
            ]);
            
            session()->flash('message', 'Página añadida al menú como Elemento (Botón) en estado borrador. Actívala para que aparezca publicada.');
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
            $this->editItemElementType = $item->element_type ?? 'element';
            $this->editItemCategory = $item->category ?? 'button';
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
                    'element_type' => $this->editItemElementType,
                    'category' => $this->editItemCategory,
                    'url' => $this->editItemUrl,
                    'target' => $this->editItemTarget,
                    'notification' => $this->editItemHasBell
                ]);
                
                if ($item->order != $currentOrder) {
                    $item->update(['order' => $currentOrder]);
                }
                
                $this->loadNavbarItems();
                
                $elementTypeText = $this->editItemElementType === 'section' ? 'Sección' : 'Elemento';
                $categoryText = $this->editItemCategory === 'title' ? 'Título' : 'Botón';
                session()->flash('message', "{$elementTypeText} ({$categoryText}) actualizado correctamente");
            }
            
            $this->reset(['editingItem', 'editItemLabel', 'editItemElementType', 'editItemCategory', 'editItemUrl', 'editItemTarget', 'editItemHasBell']);
        }
    }
    
    public function cancelEdit()
    {
        $this->reset(['editingItem', 'editItemLabel', 'editItemElementType', 'editItemCategory', 'editItemUrl', 'editItemTarget', 'editItemHasBell']);
    }
    
    public function deleteItem($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $item->delete();
            
            $this->reorderItems();
            
            $this->loadNavbarItems();
            
            session()->flash('message', 'Elemento del menú eliminado correctamente');
        }
    }
    
    public function toggleActive($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $currentOrder = $item->order;
            $oldStatus = $item->active;
            
            $item->update([
                'active' => !$item->active
            ]);
            
            if ($item->order != $currentOrder) {
                $item->update(['order' => $currentOrder]);
            }
            
            // Registrar actividad si es una página
            if ($item->page_id && Auth::id()) {
                $newStatus = $item->active ? 'publicada' : 'borrador';
                $oldStatusText = $oldStatus ? 'publicada' : 'borrador';
                
                PageActivity::create([
                    'user_id' => Auth::id(),
                    'page_id' => $item->page_id,
                    'action_type' => 'status_changed',
                    'section_name' => null,
                    'components_used' => null,
                    'description' => "Cambió el estado de la página \"{$item->page->name}\" de {$oldStatusText} a {$newStatus}",
                    'details' => [
                        'old_status' => $oldStatus,
                        'new_status' => $item->active,
                        'old_status_text' => $oldStatusText,
                        'new_status_text' => $newStatus,
                        'navbar_link_id' => $item->id
                    ]
                ]);
            }
            
            $this->loadNavbarItems();
            
            session()->flash('message', 'Estado de publicación actualizado correctamente');
        }
    }
    
    public function toggleBell($itemId)
    {
        $item = NavbarLink::find($itemId);
        
        if ($item) {
            $currentOrder = $item->order;
            $currentNotification = $item->notification;
            
            // Debug: Log del estado actual
            \Log::info("Toggle Bell - Item ID: {$itemId}, Current notification: " . ($currentNotification ? 'true' : 'false'));
            
            // Toggle del estado de notificación
            $newNotification = !$currentNotification;
            
            $item->update([
                'notification' => $newNotification
            ]);
            
            // Debug: Verificar que se actualizó correctamente
            $item->refresh();
            \Log::info("Toggle Bell - After update, notification: " . ($item->notification ? 'true' : 'false'));
            
            // Asegurar que el orden no cambie
            if ($item->order != $currentOrder) {
                $item->update(['order' => $currentOrder]);
            }
            
            // Recargar los elementos
            $this->loadNavbarItems();
            
            $status = $newNotification ? 'activada' : 'desactivada';
            session()->flash('message', "Icono de notificación {$status} correctamente");
        } else {
            session()->flash('error', 'No se pudo encontrar el elemento del menú');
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
    
    // =====================================================
    // FUNCIONES CRUD PARA PÁGINAS
    // =====================================================
    
    public function togglePageManager()
    {
        $this->showPageManager = !$this->showPageManager;
        if ($this->showPageManager) {
            $this->loadPages();
        }
    }
    
    public function loadPages()
    {
        $this->pages = Page::orderBy('order', 'asc')->orderBy('created_at', 'desc')->get()->toArray();
    }
    
    public function createPage()
    {
        $this->validate([
            'newPageName' => 'required|min:2|max:255',
            'newPageSlug' => 'nullable|string|max:255|unique:pages,slug',
        ]);
        
        // Generar slug si no se proporciona
        if (empty($this->newPageSlug)) {
            $this->newPageSlug = Str::slug($this->newPageName);
        } else {
            $this->newPageSlug = Str::slug($this->newPageSlug);
        }
        
        // Verificar unicidad del slug
        $existingPage = Page::where('slug', $this->newPageSlug)->first();
        if ($existingPage) {
            $this->addError('newPageSlug', 'Ya existe una página con este slug.');
            return;
        }
        
        // Si se marca como página principal, desmarcar la actual
        if ($this->newPageIsHomepage) {
            Page::where('is_homepage', true)->update(['is_homepage' => false]);
        }
        
        $page = Page::create([
            'name' => $this->newPageName,
            'slug' => $this->newPageSlug,
            'is_homepage' => $this->newPageIsHomepage,
            'view' => [],
            'order' => Page::max('order') + 1
        ]);
        
        // Registrar actividad de creación de página
        if (Auth::id()) {
            PageActivity::create([
                'user_id' => Auth::id(),
            'page_id' => $page->id,
            'action_type' => 'created',
            'section_name' => null,
            'components_used' => null,
            'description' => "Creó la página \"{$page->name}\"" . ($page->is_homepage ? ' como página principal' : ''),
            'details' => [
                'is_homepage' => $page->is_homepage,
                'slug' => $page->slug,
                'page_type' => 'new_page'
            ]
        ]);
        }
        
        $this->reset(['newPageName', 'newPageSlug', 'newPageIsHomepage']);
        $this->loadPages();
        $this->loadNavbarItems();
        
        // Emitir evento global para que otros componentes actualicen sus listas de páginas
        $this->dispatch('pages-updated');
        
        // Marcar que las páginas han sido actualizadas para sincronizar con el editor
        $this->js('localStorage.setItem("pages-last-updated", Date.now())');
        
        session()->flash('message', 'Página creada correctamente. Puedes añadirla al menú de navegación si lo deseas.');
    }
    
    public function editPage($pageId)
    {
        try {
            $page = Page::find($pageId);
            if (!$page) {
                session()->flash('error', 'Página no encontrada.');
                return;
            }
            
            $this->editingPage = $pageId;
            $this->editPageName = $page->name;
            $this->editPageSlug = $page->slug;
            $this->editPageIsHomepage = $page->is_homepage;
            
            // Limpiar errores previos
            $this->resetErrorBag();
            
            // Opcional: Emitir evento para debug
            $this->dispatch('page-edit-started', ['pageId' => $pageId, 'pageName' => $page->name]);
            
        } catch (\Exception $e) {
            session()->flash('error', 'Error al cargar la página: ' . $e->getMessage());
        }
    }
    
    public function updatePage()
    {
        $this->validate([
            'editPageName' => 'required|min:2|max:255',
            'editPageSlug' => 'required|string|max:255|unique:pages,slug,' . $this->editingPage,
        ]);
        
        $page = Page::find($this->editingPage);
        if (!$page) {
            session()->flash('error', 'Página no encontrada.');
            return;
        }
        
        // Asegurar que el slug esté bien formateado
        $this->editPageSlug = Str::slug($this->editPageSlug);
        
        // Si se marca como página principal, desmarcar la actual
        if ($this->editPageIsHomepage && !$page->is_homepage) {
            Page::where('is_homepage', true)->update(['is_homepage' => false]);
        }
        
        $oldSlug = $page->slug;
        $oldIsHomepage = $page->is_homepage;
        $oldName = $page->name;
        
        $page->update([
            'name' => $this->editPageName,
            'slug' => $this->editPageSlug,
            'is_homepage' => $this->editPageIsHomepage,
        ]);
        
        // Registrar actividad de actualización de página
        $changes = [];
        if ($oldName !== $this->editPageName) {
            $changes[] = "nombre de \"{$oldName}\" a \"{$this->editPageName}\"";
        }
        if ($oldSlug !== $this->editPageSlug) {
            $changes[] = "slug de \"{$oldSlug}\" a \"{$this->editPageSlug}\"";
        }
        if ($oldIsHomepage !== $this->editPageIsHomepage) {
            $changes[] = $this->editPageIsHomepage ? "estableció como página principal" : "removió como página principal";
        }
        
        if (!empty($changes) && Auth::id()) {
            PageActivity::create([
                'user_id' => Auth::id(),
                'page_id' => $page->id,
                'action_type' => 'page_updated',
                'section_name' => null,
                'components_used' => null,
                'description' => "Actualizó la página \"{$this->editPageName}\": " . implode(', ', $changes),
                'details' => [
                    'old_name' => $oldName,
                    'new_name' => $this->editPageName,
                    'old_slug' => $oldSlug,
                    'new_slug' => $this->editPageSlug,
                    'old_is_homepage' => $oldIsHomepage,
                    'new_is_homepage' => $this->editPageIsHomepage,
                    'changes' => $changes
                ]
            ]);
        }
        
        // Actualizar enlaces de navegación relacionados
        $navbarLinks = NavbarLink::where('page_id', $page->id)->get();
        foreach ($navbarLinks as $link) {
            $newUrl = $this->editPageIsHomepage ? '/' : '/' . $this->editPageSlug;
            $link->update([
                'name' => $this->editPageName,
                'url' => $newUrl
            ]);
        }
        
        $this->reset(['editingPage', 'editPageName', 'editPageSlug', 'editPageIsHomepage']);
        $this->loadPages();
        $this->loadNavbarItems();
        
        // Emitir evento global para que otros componentes actualicen sus listas de páginas
        $this->dispatch('pages-updated');
        $this->dispatch('page-updated-successfully');
        
        // Marcar que las páginas han sido actualizadas para sincronizar con el editor
        $this->js('localStorage.setItem("pages-last-updated", Date.now())');
        
        session()->flash('message', 'Página actualizada correctamente.');
    }
    
    public function cancelEditPage()
    {
        $this->reset(['editingPage', 'editPageName', 'editPageSlug', 'editPageIsHomepage']);
        $this->resetErrorBag();
    }
    
    public function deletePage($pageId)
    {
        $page = Page::find($pageId);
        if (!$page) {
            session()->flash('error', 'Página no encontrada.');
            return;
        }
        
        // No permitir eliminar la página principal si es la única
        if ($page->is_homepage) {
            $totalPages = Page::count();
            if ($totalPages <= 1) {
                session()->flash('error', 'No se puede eliminar la única página principal del sitio.');
                return;
            }
        }
        
        // Registrar actividad de eliminación de página antes de eliminar
        if (Auth::id()) {
            PageActivity::create([
                'user_id' => Auth::id(),
            'page_id' => $page->id,
            'action_type' => 'deleted',
            'section_name' => null,
            'components_used' => null,
            'description' => "Eliminó la página \"{$page->name}\"" . ($page->is_homepage ? ' (página principal)' : ''),
            'details' => [
                'page_name' => $page->name,
                'page_slug' => $page->slug,
                'was_homepage' => $page->is_homepage,
                'page_type' => 'deleted_page'
            ]
        ]);
        }
        
        // Los enlaces de navegación relacionados se eliminarán automáticamente 
        // por la restricción de clave foránea CASCADE
        
        // Eliminar la página
        $page->delete();
        
        // Si era la página principal, asignar otra como principal
        if ($page->is_homepage) {
            $newHomepage = Page::first();
            if ($newHomepage) {
                $newHomepage->update(['is_homepage' => true]);
                
                // Actualizar enlaces de navegación
                $homeLink = NavbarLink::where('url', '/')->first();
                if ($homeLink) {
                    $homeLink->update(['page_id' => $newHomepage->id]);
                }
            }
        }
        
        $this->loadPages();
        $this->loadNavbarItems();
        
        // Emitir evento global para que otros componentes actualicen sus listas de páginas
        $this->dispatch('pages-updated');
        
        // Marcar que las páginas han sido actualizadas para sincronizar con el editor
        $this->js('localStorage.setItem("pages-last-updated", Date.now())');
        
        session()->flash('message', 'Página eliminada correctamente.');
    }
    
    public function setPageAsHomepage($pageId)
    {
        $page = Page::find($pageId);
        if (!$page) {
            session()->flash('error', 'Página no encontrada.');
            return;
        }
        
        if ($page->is_homepage) {
            session()->flash('message', 'Esta página ya es la página principal.');
            return;
        }
        
        // Desmarcar página principal actual
        Page::where('is_homepage', true)->update(['is_homepage' => false]);
        
        // Marcar nueva página principal
        $page->update(['is_homepage' => true]);
        
        // Actualizar enlaces de navegación
        $navbarLinks = NavbarLink::where('page_id', $page->id)->get();
        foreach ($navbarLinks as $link) {
            $link->update(['url' => '/']);
        }
        
        // Actualizar enlaces que apuntaban a '/' pero tenían otro page_id
        $homeLinks = NavbarLink::where('url', '/')->where('page_id', '!=', $page->id)->get();
        foreach ($homeLinks as $link) {
            $link->update(['page_id' => $page->id]);
        }
        
        $this->loadPages();
        $this->loadNavbarItems();
        
        // Emitir evento global para que otros componentes actualicen sus listas de páginas
        $this->dispatch('pages-updated');
        
        session()->flash('message', "'{$page->name}' establecida como página principal.");
    }
    
    public function duplicatePage($pageId)
    {
        $page = Page::find($pageId);
        if (!$page) {
            session()->flash('error', 'Página no encontrada.');
            return;
        }
        
        $newSlug = $page->slug . '-copia';
        $counter = 1;
        
        // Asegurar que el slug sea único
        while (Page::where('slug', $newSlug)->exists()) {
            $newSlug = $page->slug . '-copia-' . $counter;
            $counter++;
        }
        
        $newPage = Page::create([
            'name' => $page->name . ' (Copia)',
            'slug' => $newSlug,
            'is_homepage' => false, // La copia nunca es página principal
            'view' => $page->view,
            'order' => Page::max('order') + 1
        ]);
        
        $this->loadPages();
        
        // Emitir evento global para que otros componentes actualicen sus listas de páginas
        $this->dispatch('pages-updated');
        
        session()->flash('message', 'Página duplicada correctamente.');
    }
    
    public function addPageToMenu($pageId)
    {
        $page = Page::find($pageId);
        if (!$page) {
            session()->flash('error', 'Página no encontrada.');
            return;
        }
        
        // Verificar si ya existe un enlace para esta página
        $existingLink = NavbarLink::where('page_id', $page->id)->first();
        if ($existingLink) {
            session()->flash('message', 'Esta página ya está en el menú de navegación.');
            return;
        }
        
        // Crear el enlace de navegación
        $url = $page->is_homepage ? '/' : '/' . $page->slug;
        NavbarLink::create([
            'name' => $page->name,
            'element_type' => 'element',
            'category' => 'button',
            'url' => $url,
            'target' => '_self',
            'active' => false,
            'notification' => false,
            'order' => NavbarLink::max('order') + 1,
            'page_id' => $page->id
        ]);
        
        $this->loadNavbarItems();
        
        // Emitir evento global para que otros componentes actualicen sus listas de páginas
        $this->dispatch('pages-updated');
        
        session()->flash('message', "Página '{$page->name}' añadida al menú como Elemento (Botón) en estado borrador. Actívala para que aparezca publicada.");
    }
    
    public function render()
    {
        // Debug: Verificar el estado de los elementos
        if (!empty($this->navItems)) {
            \Log::info("NavItems loaded: " . count($this->navItems) . " items");
            foreach ($this->navItems as $item) {
                \Log::info("Item {$item['id']}: notification = " . ($item['notification'] ? 'true' : 'false'));
            }
        }
        
        return view('livewire.dashboard.navbar-manager');
    }
}
