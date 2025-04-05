<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Login extends Component
{
    public $content;
    
    public function render()
    {
        return view('livewire.landing.elements.login');
    }
}
