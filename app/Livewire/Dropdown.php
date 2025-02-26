<?php

namespace App\Livewire;

use Livewire\Component;

class Dropdown extends Component
{
    public $selectedOption = 'Selecciona una opción'; // Valor inicial
    public $isOpen = false;
    public $options = [
        ['label' => 'slider', 'url' => '/slider'],
        ['label' => 'menu', 'url' => '/opcion2'],
        ['label' => 'Opción 3', 'url' => '/opcion3'],
    ];

    public function toggleDropdown()
    {
        $this->isOpen = !$this->isOpen;
    }

    public function selectOption($option)
    {
        $this->selectedOption = $option['label'];
        $this->isOpen = false;
        return redirect($option['url']);
    }

    public function render()
    {
        return view('livewire.dropdown');
    }
}
