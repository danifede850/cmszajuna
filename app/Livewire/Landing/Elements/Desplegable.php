<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class Desplegable extends Component
{
    public $content;
    
    public function mount()
    {
        // Inicializar valores predeterminados si no existen
        if (!isset($this->content['pdfUrl'])) {
            $this->content['pdfUrl'] = '';
        }
        
        if (!isset($this->content['videoUrl'])) {
            $this->content['videoUrl'] = '';
        }
        
        if (!isset($this->content['showOfferButton'])) {
            $this->content['showOfferButton'] = false;
        }
        
        if (!isset($this->content['offerUrl'])) {
            $this->content['offerUrl'] = '#';
        }
        
        if (!isset($this->content['offerText'])) {
            $this->content['offerText'] = 'Ver oferta';
        }
        
        if (!isset($this->content['tipoFormacion'])) {
            $this->content['tipoFormacion'] = '';
        }
        
        if (!isset($this->content['sniesCode'])) {
            $this->content['sniesCode'] = '110731';
        }
    }
    
    public function render()
    {
        return view('livewire.landing.elements.desplegable');
    }
} 