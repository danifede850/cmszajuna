<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class Section extends Component
{
    public $item;
    public function render()
    {
        return view('livewire.dashboard.section');
    }
}
