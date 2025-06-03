<?php

namespace App\Livewire\Landing;

use App\Models\NavbarLink;
use Livewire\Component;

class Navbar extends Component
{
    public $menu;
    public $isPreview = false;

    public function mount()
    {
        // Verificar si estamos en modo vista previa
        $this->isPreview = request('preview') === 'editor';
        
        // Obtener solo los enlaces activos y ordenarlos por el campo order
        $menuItems = NavbarLink::where('active', true)
            ->orderBy('order')
            ->get();
            
        // Si estamos en modo vista previa, modificar las URLs para preservar el parámetro
        if ($this->isPreview) {
            $this->menu = $menuItems->map(function ($item) {
                // Solo modificar URLs internas (que no empiecen con http)
                if (!str_starts_with($item->url, 'http')) {
                    // Mantener el formato original pero agregar preview=editor
                    $url = ltrim($item->url, '/');
                    $separator = str_contains($url, '?') ? '&' : '?';
                    $item->url = $url . $separator . 'preview=editor';
                }
                return $item;
            });
        } else {
            $this->menu = $menuItems;
        }
    }

    public function render()
    {
        return view('livewire.landing.navbar');
    }
}
