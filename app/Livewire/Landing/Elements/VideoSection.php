<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class VideoSection extends Component
{
    public $content = [];

    public function mount($content = [])
    {
        $this->content = array_merge([
            'colspan' => 12,
            'buttonText' => '¿Qué es esto?',
            'buttonColor' => '#22c55e',
            'buttonTextColor' => '#ffffff',
            'buttonIcon' => '', // Icono personalizado
            'paragraphs' => [
                'Es una **iniciativa transformadora** para nuestros campesinos y campesinas, marcando un antes y un después en su desarrollo profesional y personal.',
                'Esta estrategia resalta la importancia de la **radio como un poderoso medio** de difusión cultural y educativo, capaz de fortalecer competencias, conocimientos y habilidades esenciales en el campo, mejorando así la competitividad y productividad del sector rural.'
            ],
            'videoUrl' => '',
            'videoTitle' => 'Video Informativo',
            'videoAltText' => '',
            'videoPosition' => 'right', // left or right
            // Valores por defecto para estilo de texto
            'textColor' => '#374151',
            'textSize' => '16',
            'fontFamily' => 'system',
            'textAlign' => 'left',
            'lineHeight' => '1.5',
            'fontWeight' => 'normal',
            'additionalTextColor' => '#6b7280',
            'additionalTextSize' => '14'
        ], $content);
        
        // Sanitizar el contenido para evitar errores SQL
        $this->content = $this->sanitizeContent($this->content);
    }

    private function sanitizeContent($content)
    {
        if (is_array($content)) {
            foreach ($content as $key => $value) {
                if (is_string($value)) {
                    // Solo sanitizar ciertos campos, no todos los strings
                    if (in_array($key, ['buttonText', 'videoTitle', 'videoAltText', 'additionalText'])) {
                        $content[$key] = addslashes($value);
                    }
                    // No sanitizar los párrafos ni los valores de estilo
                } elseif (is_array($value)) {
                    $content[$key] = $this->sanitizeContent($value);
                }
            }
        }
        
        return $content;
    }

    private function getVideoEmbedUrl($url)
    {
        // Convertir URL de YouTube a embed
        if (strpos($url, 'youtube.com/watch') !== false) {
            $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $url);
            $videoId = explode('&', $videoId)[0]; // Remove additional parameters
            return "https://www.youtube.com/embed/" . $videoId;
        }
        
        // Convertir URL de Vimeo a embed
        if (strpos($url, 'vimeo.com') !== false) {
            $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $url);
            return "https://player.vimeo.com/video/" . $videoId;
        }
        
        return $url; // Return as is if already an embed URL or different format
    }

    public function render()
    {
        return view('livewire.landing.elements.video-section');
    }
} 