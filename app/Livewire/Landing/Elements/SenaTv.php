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
        // Asegurar consistencia: colocar el principal al inicio de episodios
        $this->normalizeEpisodes();
        $this->currentVideo = $this->getYouTubeEmbedUrl($this->content['src'] ?? '');
        $this->currentTitle = $this->content['title'] ?? 'SENA TV';
        $this->currentDescription = $this->content['description'] ?? '';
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
    
    // Método para actualizar el contenido cuando llegan cambios desde el editor
    public function updateContent($newContent)
    {
        $this->content = $newContent;
        // Normalizar episodios con el nuevo principal
        $this->normalizeEpisodes();
        
        // Si estamos mostrando el video principal, actualizarlo
        $mainVideoUrl = $this->getYouTubeEmbedUrl($newContent['src'] ?? '');
        if ($this->currentVideo === $this->getYouTubeEmbedUrl($this->content['src'] ?? '') || 
            empty($this->currentVideo) || 
            $this->isMainVideo()) {
            $this->currentVideo = $mainVideoUrl;
            $this->currentTitle = $newContent['title'] ?? 'SENA TV';
            $this->currentDescription = $newContent['description'] ?? '';
        }
    }
    
    // Verificar si estamos mostrando el video principal
    private function isMainVideo()
    {
        $mainVideoUrl = $this->getYouTubeEmbedUrl($this->content['src'] ?? '');
        return $this->currentVideo === $mainVideoUrl;
    }

    // Reconstruye la lista de episodios poniendo el principal primero y evitando duplicados
    private function normalizeEpisodes(): void
    {
        $episodes = $this->content['episodes'] ?? [];
        $src = $this->content['src'] ?? '';
        $title = $this->content['title'] ?? '';
        $description = $this->content['description'] ?? '';

        if (empty($src) || empty($title)) {
            $this->content['episodes'] = $episodes;
            return;
        }

        $mainUrl = $src;

        // Filtrar duplicados del principal y limpiar banderas antiguas
        $remaining = [];
        foreach ($episodes as $ep) {
            $epUrl = $ep['url'] ?? '';
            if ($epUrl === $mainUrl) {
                continue; // evitar duplicar principal
            }
            if (!empty($ep['isMain'])) {
                $ep['isMain'] = false; // degradar marcas antiguas
            }
            $remaining[] = $ep;
        }

        $mainEpisode = [
            'id' => 'main',
            'title' => $title,
            'description' => $description,
            'url' => $mainUrl,
            'duration' => '30:00',
            'date' => now()->format('Y-m-d'),
            'isMain' => true,
        ];

        $this->content['episodes'] = array_merge([$mainEpisode], $remaining);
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
