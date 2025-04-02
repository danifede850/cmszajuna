<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class EditorBody extends Component
{
    public $pageContent = 0;

    public function render()
    {
        return view('livewire.dashboard.editor-body');
    }
}
