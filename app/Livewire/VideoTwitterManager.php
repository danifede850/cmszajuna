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
    public $editingEmbedIndex = null; // Índice del embed que se está editando

    protected $rules = [
        'embedUrl' => 'required',
        'embedTitle' => 'required|string|max:255',
        'embedType' => 'required|in:youtube,twitter,instagram,tiktok',
    ];

    /**
     * Reglas de validación dinámicas dependiendo del tipo de embed
     */
    protected function getValidationRules()
    {
        $rules = $this->rules;
        
        // Cambiar la validación de URL según el tipo de contenido seleccionado
        if ($this->embedType === 'twitter') {
            $rules['embedUrl'] = 'required'; // Para Twitter, permitir cualquier formato incluyendo solo nombres de usuario
        } else {
            $rules['embedUrl'] = 'required|url'; // Para otros tipos, requerir una URL válida
        }
        
        return $rules;
    }

    /**
     * Añade un nuevo contenido embebido a la lista o actualiza uno existente
     */
    public function addEmbed()
    {
        $this->validate($this->getValidationRules());

        $embedCode = $this->generateEmbedCode();

        if (!$embedCode) {
            session()->flash('error', 'No se pudo generar el código embebido. Verifica la URL.');
            return;
        }

        $embedData = [
            'type' => $this->embedType,
            'title' => $this->embedTitle,
            'url' => $this->embedUrl,
            'code' => $embedCode,
            'width' => $this->embedWidth,
            'height' => $this->embedHeight,
        ];

        // Si estamos editando, actualizar el embed existente
        if ($this->editingEmbedIndex !== null && isset($this->embeds[$this->editingEmbedIndex])) {
            $this->embeds[$this->editingEmbedIndex] = $embedData;
            $this->editingEmbedIndex = null; // Resetear el índice de edición
            session()->flash('message', 'Contenido actualizado correctamente');
        } else {
            // Si no estamos editando, agregar un nuevo embed
            $embedData['id'] = count($this->embeds) + 1;
            $this->embeds[] = $embedData;
        }

        // Reiniciar los campos
        $this->reset(['embedUrl', 'embedTitle', 'editingEmbedIndex']);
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
        // Si es una URL de timeline o perfil
        if (preg_match('/twitter\.com\/([a-zA-Z0-9_]+)(?:\/lists\/([a-zA-Z0-9_]+))?\/?$/', $this->embedUrl, $matches)) {
            $username = $matches[1];
            $listId = $matches[2] ?? null;
            
            if ($listId) {
                // Timeline de una lista específica
                return '<a class="twitter-timeline" href="https://twitter.com/' . $username . '/lists/' . $listId . '" data-width="' . $this->embedWidth . '" data-height="' . $this->embedHeight . '">Lista de Twitter</a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>';
            } else {
                // Timeline de un usuario
                return '<a class="twitter-timeline" href="https://twitter.com/' . $username . '" data-width="' . $this->embedWidth . '" data-height="' . $this->embedHeight . '">Tweets by ' . $username . '</a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>';
            }
        }
        
        // Si es un tweet individual
        if (preg_match('/twitter\.com\/[^\/]+\/status\/(\d+)/', $this->embedUrl, $matches)) {
            $tweetId = $matches[1];
            return '<blockquote class="twitter-tweet" data-width="' . $this->embedWidth . '" data-dnt="true"><a href="' . $this->embedUrl . '"></a></blockquote> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>';
        }
        
        // Si es solo un nombre de usuario (sin URL)
        if (preg_match('/^@?([a-zA-Z0-9_]+)$/', $this->embedUrl, $matches)) {
            $username = $matches[1];
            return '<a class="twitter-timeline" href="https://twitter.com/' . $username . '" data-width="' . $this->embedWidth . '" data-height="' . $this->embedHeight . '">Tweets by ' . $username . '</a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>';
        }
        
        // Si es una búsqueda
        if (preg_match('/twitter\.com\/search\?q=([^&]+)/', $this->embedUrl, $matches)) {
            $searchQuery = urlencode($matches[1]);
            return '<a class="twitter-timeline" href="https://twitter.com/search?q=' . $searchQuery . '" data-width="' . $this->embedWidth . '" data-height="' . $this->embedHeight . '">Resultados de búsqueda de Twitter</a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>';
        }
        
        // Si no coincide con ningún patrón, mostrar un mensaje de error
        session()->flash('error', 'URL de Twitter no válida. Por favor, ingresa una URL de tweet, perfil, lista o búsqueda de Twitter.');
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
            return "<blockquote class=\"instagram-media\" data-instgrm-permalink=\"{$this->embedUrl}\" data-instgrm-version=\"14\" style=\"width:{$this->embedWidth}; max-width:100%; min-width:326px;\"></blockquote><script async src=\"//www.instagram.com/embed.js\"></script>";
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
            return "<blockquote class=\"tiktok-embed\" cite=\"{$this->embedUrl}\" data-video-id=\"{$videoId}\" style=\"width:{$this->embedWidth}; max-width:100%;\"></blockquote><script async src=\"https://www.tiktok.com/embed.js\"></script>";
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
     * Editar un embed específico desde la vista previa
     */
    public function editEmbed($index)
    {
        if (isset($this->embeds[$index])) {
            // Cargar los datos del embed para editar
            $this->embedUrl = $this->embeds[$index]['url'];
            $this->embedType = $this->embeds[$index]['type'];
            $this->embedTitle = $this->embeds[$index]['title'];
            $this->embedWidth = $this->embeds[$index]['width'];
            $this->embedHeight = $this->embeds[$index]['height'];
            
            // Marcar que estamos editando este embed
            $this->editingEmbedIndex = $index;
            
            // Volver a la vista de edición
            $this->previewEmbed = null;
        }
    }

    /**
     * Actualiza rápidamente un embed sin salir de la vista previa
     */
    public function updateEmbedQuick($index, $title, $width, $height)
    {
        if (isset($this->embeds[$index])) {
            // Actualizar solo los campos editables
            $this->embeds[$index]['title'] = $title;
            $this->embeds[$index]['width'] = $width;
            $this->embeds[$index]['height'] = $height;
            
            // Regenerar el código para todos los tipos de embed que usan ancho/alto
            // Guardar valores temporalmente
            $this->embedUrl = $this->embeds[$index]['url'];
            $this->embedType = $this->embeds[$index]['type'];
            $this->embedWidth = $width;
            $this->embedHeight = $height;
            
            // Regenerar el código
            $newCode = $this->generateEmbedCode();
            if ($newCode) {
                $this->embeds[$index]['code'] = $newCode;
            }
            
            // Mostrar una notificación
            session()->flash('message', 'Contenido actualizado correctamente');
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

    /**
     * Cancela la edición de un embed
     */
    public function cancelEdit()
    {
        // Resetear los campos de edición
        $this->reset(['embedUrl', 'embedTitle', 'editingEmbedIndex', 'previewEmbed']);
        $this->embedType = 'youtube';
        $this->embedWidth = '100%';
        $this->embedHeight = '400px';
    }

    /**
     * Genera una vista previa del embed antes de agregarlo
     */
    public function generatePreview()
    {
        $this->validate($this->getValidationRules());

        $embedCode = $this->generateEmbedCode();

        if (!$embedCode) {
            session()->flash('error', 'No se pudo generar el código embebido. Verifica la URL.');
            return;
        }

        // Almacenar la vista previa 
        $this->previewEmbed = [
            'type' => $this->embedType,
            'title' => $this->embedTitle,
            'url' => $this->embedUrl,
            'code' => $embedCode,
            'width' => $this->embedWidth,
            'height' => $this->embedHeight,
        ];
    }

    public function render()
    {
        return view('livewire.video-twitter-manager');
    }
}
