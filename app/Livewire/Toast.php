<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class Toast extends Component
{
    public $show = false; // show or hide the toast
    public $text; // text to display in the toast
    public $variant = 'success'; // variant of the toast (success, error, warning, info)
    public $position = 'bottom-right'; // position of the toast (top right, top left, bottom right, bottom left)

    public $heading;

    public $duration = 0; // if duration is 0, the toast will be shown indefinitely

    #[On('showToastMessage')]
    public function showToast($params)
    {
        $this->text = $params['text'] ?? '';
        $this->heading = $params['heading'] ?? '';
        $this->variant = $params['variant'] ?? 'success';
        $this->position = $params['position'] ?? 'bottom-right';
        $this->duration = $params['duration'] ?? 0;
        $this->show = true;
    }

    public function render()
    {
        return view('livewire.toast');
    }
}