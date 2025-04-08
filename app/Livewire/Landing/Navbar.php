<?php

namespace App\Livewire\Landing;

use App\Models\NavbarLink;
use Livewire\Component;

class Navbar extends Component
{
    public $menu;

    public function mount()
    {
        // Obtener solo los enlaces activos y ordenarlos por el campo order
        $this->menu = NavbarLink::where('active', true)
            ->orderBy('order')
            ->get();
    }

    public function render()
    {
        return view('livewire.landing.navbar');
    }
}
