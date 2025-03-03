<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Page;
use Flux\Flux;
class PagesLinks extends Component
{
    public $isOpen = false;
    public $pages;
    public $name;

    public function mount()
    {
        $this->pages = Page::all();
    }
    
    public function createPage()
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);
        
        Page::create([
            'name' => $this->name,
        ]);
        
        $this->reset('name');
        
        $this->modal('create-page')->close();
        $this->pages = Page::all();
        $this->dispatch('showToastMessage', [
            'text' => 'Página creada correctamente',
            'heading' => 'Página creada',
            'variant' => 'success',
            'position' => 'top-right',
            'duration' => 5000,
        ]);
    }

    public function toggleDropdown()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function render()
    {
        return view('livewire.pages-links');
    }
}
