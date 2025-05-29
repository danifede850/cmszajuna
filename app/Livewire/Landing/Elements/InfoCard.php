<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class InfoCard extends Component
{
    public $content = [];

    public function mount($content = [])
    {
        $this->content = array_merge([
            'number' => '1',
            'title' => 'Material de apoyo',
            'description' => 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.',
            'bgColor' => '#22c55e',
            'textColor' => '#ffffff',
            'backgroundColor' => '#f3f4f6',
            'colspan' => 6
        ], $content);
        
        // Sanitizar el contenido para evitar errores SQL
        $this->content = $this->sanitizeContent($this->content);
    }

    private function sanitizeContent($content)
    {
        if (is_array($content)) {
            foreach ($content as $key => $value) {
                if (is_string($value)) {
                    $content[$key] = addslashes($value);
                } elseif (is_array($value)) {
                    $content[$key] = $this->sanitizeContent($value);
                }
            }
        }
        
        return $content;
    }

    public function render()
    {
        return view('livewire.landing.elements.info-card');
    }
} 