<?php

namespace App\Livewire\Landing;

use App\Models\NavbarLink;
use Livewire\Component;

class Navbar extends Component
{
    public $menu;

    public function mount()
    {
        $this->menu = NavbarLink::all();
    }

    public function render()
    {
        return view('livewire.landing.navbar');
    }
}
