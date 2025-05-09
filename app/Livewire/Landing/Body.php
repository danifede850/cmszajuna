<?php

namespace App\Livewire\Landing;

// Eliminar la importación de Page si ya no se usa aquí
// use App\Models\Page;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

class Body extends Component
{
    // Esta propiedad pública recibirá el array de datos de la página desde la vista
    public $pageContent = [];

    public function mount($pageContent = [])
    {
        // Validar que pageContent sea un array
        if (!is_array($pageContent)) {
            Log::warning('pageContent no es un array en Landing/Body');
            $this->pageContent = [];
        } else {
            $this->pageContent = $pageContent;
        }
        
        Log::info('Body montado con ' . count($this->pageContent) . ' elementos');
    }

    public function render()
    {
        try {
            // La vista livewire.landing.body ahora tendrá acceso a $this->pageContent
            return view('livewire.landing.body');
        } catch (\Exception $e) {
            Log::error('Error en render de Body: ' . $e->getMessage());
            return view('livewire.landing.body-error');
        }
    }
}
