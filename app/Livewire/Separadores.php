<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class Separadores extends Component
{
    use WithFileUploads;

    public $separators = [];
    public $separatorName;
    public $separatorColor = '#0b3556';
    public $separatorIcon;
    public $iconBackground = '#4CAF50';
    public $textColor = '#FFFFFF'; // Nuevo atributo para el color del texto
    public $customIcon;
    public $previewSeparator = null; // Variable para controlar la visualización del separador
    public $separatorVisibility = []; // Array para controlar la visibilidad de cada separador

    public function addSeparator()
    {
        $this->separators[] = [
            'name' => $this->separatorName,
            'color' => $this->separatorColor,
            'icon' => $this->separatorIcon,
            'iconBg' => $this->iconBackground,
            'textColor' => $this->textColor, // Guardar el color del texto
            'customIcon' => $this->customIcon ? $this->customIcon->store('icons', 'public') : null,
        ];

        // Añadir el estado de visibilidad para el nuevo separador (por defecto visible)
        $this->separatorVisibility[] = true;

        // Restablecer los valores después de agregar un separador
        $this->separatorName = '';
        $this->separatorColor = '#0b3556';
        $this->separatorIcon = '';
        $this->iconBackground = '#4CAF50';
        $this->textColor = '#FFFFFF';
        $this->customIcon = null;
    }

    public function viewSeparator($index)
    {
        if (isset($this->separators[$index])) {
            $this->previewSeparator = $index;
        }
    }

    public function returnToEdit()
    {
        $this->previewSeparator = null;
    }

    public function toggleSeparatorVisibility($index)
    {
        // Verificar que el índice existe
        if (isset($this->separatorVisibility[$index])) {
            // Invertir el estado de visibilidad
            $this->separatorVisibility[$index] = !$this->separatorVisibility[$index];
        }
    }

    public function render()
    {
        return view('livewire.separadores', [
            'separators' => $this->separators
        ]);
    }
}
