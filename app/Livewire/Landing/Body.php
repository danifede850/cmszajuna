<?php

namespace App\Livewire\Landing;

// Eliminar la importación de Page si ya no se usa aquí
// use App\Models\Page;
use Livewire\Component;

class Body extends Component
{
    // Esta propiedad pública recibirá el array de datos de la página desde la vista
    public $pageContent;

    // Eliminar el método mount, ya que $pageContent se inyecta directamente
    // public function mount()
    // {
    //     $this->pageContent = Page::where('id', 1)->first()->view;
    // }

    public function render()
    {
        // La vista livewire.landing.body ahora tendrá acceso a $this->pageContent
        return view('livewire.landing.body');
    }
}
