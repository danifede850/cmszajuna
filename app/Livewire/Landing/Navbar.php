<?php

namespace App\Livewire\Landing;

use App\Models\NavbarLink;
use Livewire\Component;

class Navbar extends Component
{
    public $isOpen = false;
    public $menu;

    public function mount()
    {
        $this->menu = NavbarLink::all();
    }

    public function toggleMenu()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function render()
    {
        return view('livewire.landing.navbar');
    }
}
