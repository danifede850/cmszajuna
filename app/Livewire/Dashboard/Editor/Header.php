<?php

namespace App\Livewire\Dashboard\Editor;

use Livewire\Component;
use App\Models\Page;
use Illuminate\Support\Facades\Log;

class Header extends Component
{   
    public $pageId;
    public $pages;
    public $view = [];

    public function mount()
    {
        $this->pages = Page::orderBy('order')->get();
    }

    public function savePage()
    {
        $this->validate([
            'pageId' => 'required|exists:pages,id',
        ]);

        try {
            $page = Page::find($this->pageId);
            
            // Guardar el orden actual
            $currentOrder = $page->order;
            
            // Asegurar que $this->view sea un array
            if (empty($this->view) || !is_array($this->view)) {
                $this->view = [];
            }
            
            $page->view = $this->view;
            $page->save();
            
            // Asegurar que se mantiene el orden
            if ($page->order != $currentOrder) {
                $page->update(['order' => $currentOrder]);
            }

            $this->dispatch('showToastMessage', [
                'text' => 'Página guardada correctamente',
                'heading' => 'Página guardada',
                'variant' => 'success',
                'position' => 'top-right',
                'duration' => 5000,
            ]);

            $this->js('$flux.modal("save-page-modal").close()');
        } catch (\Exception $e) {
            Log::error('Error al guardar la página: ' . $e->getMessage());
            
            $this->dispatch('showToastMessage', [
                'text' => 'Error al guardar la página: ' . $e->getMessage(),
                'heading' => 'Error',
                'variant' => 'danger',
                'position' => 'top-right',
                'duration' => 5000,
            ]);
        }
    }

    public function refreshPagesList()
    {
        $this->pages = Page::orderBy('order')->get();
        
        $this->dispatch('showToastMessage', [
            'text' => 'Lista de páginas actualizada (' . $this->pages->count() . ' páginas)',
            'heading' => 'Actualizado',
            'variant' => 'info',
            'position' => 'top-right',
            'duration' => 3000,
        ]);
        
        Log::info('Páginas actualizadas: ' . $this->pages->count() . ' encontradas');
    }

    public function render()
    {
        return view('livewire.dashboard.editor.header');
    }
}
