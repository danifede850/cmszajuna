<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;

class SenaTv extends Component
{
    public $content;
    public $currentVideo;
    public $currentTitle;
    public $currentDescription;
    
    public function mount($content)
    {
        $this->content = $content;
        $this->currentVideo = $content['src'] ?? '';
        $this->currentTitle = $content['title'] ?? 'SENA TV';
        $this->currentDescription = $content['description'] ?? '';
    }
    
    public function selectEpisode($episodeIndex)
    {
        if (isset($this->content['episodes'][$episodeIndex])) {
            $episode = $this->content['episodes'][$episodeIndex];
            
            if (!empty($episode['url'])) {
                $this->currentVideo = $this->getYouTubeEmbedUrl($episode['url']);
                $this->currentTitle = $episode['title'];
                $this->currentDescription = $episode['description'];
            }
        }
    }
    
    public function getYouTubeEmbedUrl($url)
    {
        if (empty($url)) return '';
        
        // Si ya es una URL de embed, devolverla tal cual
        if (strpos($url, 'youtube.com/embed/') !== false) {
            return $url;
        }
        
        // Convertir URL de watch a embed
        if (strpos($url, 'youtube.com/watch') !== false) {
            $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $url);
            $videoId = explode('&', $videoId)[0];
            return "https://www.youtube.com/embed/" . $videoId;
        }
        
        // Convertir URL corta de YouTube
        if (strpos($url, 'youtu.be') !== false) {
            $videoId = str_replace(['https://youtu.be/', 'http://youtu.be/'], '', $url);
            $videoId = explode('?', $videoId)[0];
            return "https://www.youtube.com/embed/" . $videoId;
        }
        
        return $url;
    }
    
    private function isValidYouTubeUrl($url)
    {
        return preg_match('/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)[\w-]+/', $url);
    }
    
    public function render()
    {
        return view('livewire.landing.elements.sena-tv');
    }
}
