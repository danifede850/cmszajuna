<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class InfoCard extends Component
{
    public $content = [];

    public function mount($content = [])
    {
        $this->content = array_merge([
            'colspan' => 6,
            'items' => []
        ], $content);
        
        // Convert old format to new format if needed
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            if (isset($content['number']) || isset($content['title'])) {
                $this->content['items'] = [
                    [
                        'number' => $content['number'] ?? '1',
                        'title' => $content['title'] ?? 'Material de apoyo',
                        'description' => $content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.',
                        'bgColor' => $content['bgColor'] ?? '#22c55e',
                        'textColor' => $content['textColor'] ?? '#ffffff',
                        'backgroundColor' => $content['backgroundColor'] ?? '#f3f4f6',
                    ]
                ];
            }
        }
        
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