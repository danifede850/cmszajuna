<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class VideoSection extends Component
{
    public $content;
    
    // Propiedades para edición
    public $buttonText;
    public $buttonColor;
    public $buttonTextColor;
    public $videoUrl;
    public $videoTitle;
    public $videoPosition;
    public $paragraphs = [];
    public $newParagraph = '';
    public $additionalText;
    public $colspan;
    public $hasChanges = false;
    
    public function mount()
    {
        // Valores por defecto
        $this->buttonText = $this->content['buttonText'] ?? '¿Qué es esto?';
        $this->buttonColor = $this->content['buttonColor'] ?? '#22c55e';
        $this->buttonTextColor = $this->content['buttonTextColor'] ?? '#ffffff';
        $this->videoUrl = $this->content['videoUrl'] ?? '';
        $this->videoTitle = $this->content['videoTitle'] ?? 'Video Informativo';
        $this->videoPosition = $this->content['videoPosition'] ?? 'right';
        $this->paragraphs = $this->content['paragraphs'] ?? [
            'Es una iniciativa transformadora para nuestros campesinos y campesinas, marcando un antes y un después en su desarrollo profesional y personal.',
            'Esta estrategia resalta la importancia de la radio como un poderoso medio de difusión cultural y educativo, capaz de fortalecer competencias, conocimientos y habilidades esenciales en el campo, mejorando así la competitividad y productividad del sector rural.'
        ];
        $this->additionalText = $this->content['additionalText'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 12;
    }
    
    public function addParagraph()
    {
        if (!empty(trim($this->newParagraph))) {
            $this->paragraphs[] = trim($this->newParagraph);
            $this->newParagraph = '';
            $this->hasChanges = true;
        }
    }
    
    public function removeParagraph($index)
    {
        array_splice($this->paragraphs, $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveParagraphUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->paragraphs[$index];
        $this->paragraphs[$index] = $this->paragraphs[$index - 1];
        $this->paragraphs[$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveParagraphDown($index)
    {
        if ($index >= count($this->paragraphs) - 1) return;
        
        $temp = $this->paragraphs[$index];
        $this->paragraphs[$index] = $this->paragraphs[$index + 1];
        $this->paragraphs[$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function updateContent()
    {
        $this->hasChanges = true;
    }
    
    public function updateColspan()
    {
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > 12) $this->colspan = 12;
        $this->hasChanges = true;
    }
    
    public function resetToDefaults()
    {
        $this->buttonText = '¿Qué es esto?';
        $this->buttonColor = '#22c55e';
        $this->buttonTextColor = '#ffffff';
        $this->videoUrl = '';
        $this->videoTitle = 'Video Informativo';
        $this->videoPosition = 'right';
        $this->paragraphs = [
            'Es una iniciativa transformadora para nuestros campesinos y campesinas, marcando un antes y un después en su desarrollo profesional y personal.',
            'Esta estrategia resalta la importancia de la radio como un poderoso medio de difusión cultural y educativo, capaz de fortalecer competencias, conocimientos y habilidades esenciales en el campo, mejorando así la competitividad y productividad del sector rural.'
        ];
        $this->additionalText = '';
        $this->colspan = 12;
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'buttonText' => $this->buttonText,
            'buttonColor' => $this->buttonColor,
            'buttonTextColor' => $this->buttonTextColor,
            'videoUrl' => $this->videoUrl,
            'videoTitle' => $this->videoTitle,
            'videoPosition' => $this->videoPosition,
            'paragraphs' => $this->paragraphs,
            'additionalText' => $this->additionalText,
            'colspan' => $this->colspan
        ]);
        
        $this->hasChanges = false;
    }
    
    private function getVideoEmbedUrl($url)
    {
        if (empty($url)) return '';
        
        // Convertir URL de YouTube a embed
        if (strpos($url, 'youtube.com/watch') !== false) {
            $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $url);
            $videoId = explode('&', $videoId)[0];
            return "https://www.youtube.com/embed/" . $videoId;
        }
        
        // Convertir URL de Vimeo a embed
        if (strpos($url, 'vimeo.com') !== false) {
            $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $url);
            return "https://player.vimeo.com/video/" . $videoId;
        }
        
        return $url;
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.video-section');
    }
} 