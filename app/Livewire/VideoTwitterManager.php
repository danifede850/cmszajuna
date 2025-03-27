<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Str;

class VideoTwitterManager extends Component
{
    public $embeds = [];
    public $embedUrl = '';
    public $embedType = 'youtube'; // Por defecto, YouTube
    public $embedTitle = '';
    public $embedWidth = '100%';
    public $embedHeight = '400px';
    public $previewEmbed = null;

    protected $rules = [
        'embedUrl' => 'required|url',
        'embedTitle' => 'required|string|max:255',
        'embedType' => 'required|in:youtube,twitter,instagram,tiktok',
    ];

    /**
     * Añade un nuevo contenido embebido a la lista
     */
    public function addEmbed()
    {
        $this->validate();

        $embedCode = $this->generateEmbedCode();

        if (!$embedCode) {
            session()->flash('error', 'No se pudo generar el código embebido. Verifica la URL.');
            return;
        }

        $this->embeds[] = [
            'id' => count($this->embeds) + 1,
            'type' => $this->embedType,
            'title' => $this->embedTitle,
            'url' => $this->embedUrl,
            'code' => $embedCode,
            'width' => $this->embedWidth,
            'height' => $this->embedHeight,
        ];

        // Reiniciar los campos
        $this->reset(['embedUrl', 'embedTitle']);
    }

    /**
     * Genera el código HTML para embeber según el tipo y la URL
     */
    protected function generateEmbedCode()
    {
        switch ($this->embedType) {
            case 'youtube':
                return $this->generateYouTubeEmbed();
            case 'twitter':
                return $this->generateTwitterEmbed();
            case 'instagram':
                return $this->generateInstagramEmbed();
            case 'tiktok':
                return $this->generateTiktokEmbed();
            default:
                return null;
        }
    }

    /**
     * Genera el código embebido para YouTube
     */
    protected function generateYouTubeEmbed()
    {
        // Patrones de URL de YouTube
        $patterns = [
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/',
            '/youtu\.be\/([a-zA-Z0-9_-]+)/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/',
        ];

        $videoId = null;
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $this->embedUrl, $matches)) {
                $videoId = $matches[1];
                break;
            }
        }

        if (!$videoId) {
            return null;
        }

        return "<iframe width=\"{$this->embedWidth}\" height=\"{$this->embedHeight}\" src=\"https://www.youtube.com/embed/{$videoId}\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" allowfullscreen></iframe>";
    }

    /**
     * Genera el código embebido para Twitter
     */
    protected function generateTwitterEmbed()
    {
        // Extraer el ID del tweet de la URL
        if (preg_match('/twitter\.com\/\w+\/status\/(\d+)/', $this->embedUrl, $matches)) {
            $tweetId = $matches[1];
            return "<blockquote class=\"twitter-tweet\" data-dnt=\"true\"><a href=\"{$this->embedUrl}\"></a></blockquote><script async src=\"https://platform.twitter.com/widgets.js\" charset=\"utf-8\"></script>";
        }
        return null;
    }

    /**
     * Genera el código embebido para Instagram
     */
    protected function generateInstagramEmbed()
    {
        // Extraer el ID del post de Instagram
        if (preg_match('/instagram\.com\/p\/([a-zA-Z0-9_-]+)/', $this->embedUrl, $matches)) {
            $postId = $matches[1];
            return "<blockquote class=\"instagram-media\" data-instgrm-permalink=\"{$this->embedUrl}\" data-instgrm-version=\"14\"></blockquote><script async src=\"//www.instagram.com/embed.js\"></script>";
        }
        return null;
    }

    /**
     * Genera el código embebido para TikTok
     */
    protected function generateTiktokEmbed()
    {
        // Extraer el ID del video de TikTok
        if (preg_match('/tiktok\.com\/@[^\/]+\/video\/(\d+)/', $this->embedUrl, $matches)) {
            $videoId = $matches[1];
            return "<blockquote class=\"tiktok-embed\" cite=\"{$this->embedUrl}\" data-video-id=\"{$videoId}\"></blockquote><script async src=\"https://www.tiktok.com/embed.js\"></script>";
        }
        return null;
    }

    /**
     * Ver la vista previa de un embed específico
     */
    public function viewEmbed($index)
    {
        if (isset($this->embeds[$index])) {
            $this->previewEmbed = $index;
        }
    }

    /**
     * Volver a la vista de edición
     */
    public function returnToEdit()
    {
        $this->previewEmbed = null;
    }

    /**
     * Eliminar un embed de la lista
     */
    public function removeEmbed($index)
    {
        if (isset($this->embeds[$index])) {
            unset($this->embeds[$index]);
            $this->embeds = array_values($this->embeds); // Reindexar el array
        }
    }

    public function render()
    {
        return view('livewire.video-twitter-manager');
    }
}
