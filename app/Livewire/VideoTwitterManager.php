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
    public $embedHeight = '600px';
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
            // Para Twitter, permitir cualquier URL de Twitter/X o nombre de usuario
            $rules['embedUrl'] = 'required';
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
            session()->flash('message', 'Contenido agregado correctamente');
        }

        // Reiniciar los campos
        $this->reset(['embedUrl', 'embedTitle', 'editingEmbedIndex']);
        
        // Forzar una actualización del componente
        $this->dispatch('twitter-widget-added', ['type' => $this->embedType]);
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

        // Procesar dimensiones
        $width = $this->processInputDimension($this->embedWidth);
        $height = $this->processInputDimension($this->embedHeight);
        
        // Crear un contenedor para manejar correctamente porcentajes en la altura
        if (strpos($height, '%') !== false) {
            // Si es porcentaje, usar un div con el padding-bottom correcto para mantener proporción 16:9
            // pero permitiendo altura personalizada
            return "<div style=\"position:relative;width:{$width};height:{$height};\"><iframe style=\"position:absolute;top:0;left:0;width:100%;height:100%;\" src=\"https://www.youtube.com/embed/{$videoId}\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" allowfullscreen></iframe></div>";
        } else {
            // Si es una altura fija, usar el iframe directamente
            return "<iframe width=\"{$width}\" height=\"{$height}\" src=\"https://www.youtube.com/embed/{$videoId}\" frameborder=\"0\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\" allowfullscreen></iframe>";
        }
    }

    /**
     * Genera el código embebido para Twitter
     */
    protected function generateTwitterEmbed()
    {
        // Limpiar la URL de espacios y caracteres especiales
        $url = trim($this->embedUrl);
        
        // Procesar el ancho y alto ingresados por el usuario
        $width = $this->processInputDimension($this->embedWidth);
        $height = $this->processInputDimension($this->embedHeight);
        
        // Determinar el estilo de altura para manejar porcentajes correctamente
        $heightStyle = '';
        if (strpos($height, '%') !== false) {
            $heightStyle = 'style="height:' . $height . ';min-height:500px;" ';
            $height = '100%'; // Usar 100% en el atributo height del iframe
        }
        
        // Si es solo un nombre de usuario (con o sin @)
        if (preg_match('/^@?([a-zA-Z0-9_]+)$/', $url, $matches)) {
            $username = $matches[1];
            
            // Crear un iframe directo con soporte para altura en porcentaje
            return '<iframe ' . $heightStyle . 'src="https://syndication.twitter.com/srv/timeline-profile/screen-name/' . $username . '" height="' . $height . '" width="' . $width . '" allowtransparency="true" frameborder="0" sandbox="allow-same-origin allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe>';
        }
        
        // Si contiene x.com, normalizar a twitter.com
        $url = str_replace('x.com', 'twitter.com', $url);
        
        // Para tweets individuales
        if (strpos($url, '/status/') !== false) {
            preg_match('/twitter\.com\/(?:[^\/]+)\/status\/(\d+)/', $url, $matches);
            if (isset($matches[1])) {
                $tweetId = $matches[1];
                return '<iframe ' . $heightStyle . 'src="https://platform.twitter.com/embed/Tweet.html?id=' . $tweetId . '" height="' . $height . '" width="' . $width . '" allowtransparency="true" frameborder="0" sandbox="allow-same-origin allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe>';
            }
        }
        
        // Extraer el nombre de usuario si es una URL de perfil
        if (preg_match('/twitter\.com\/([a-zA-Z0-9_]+)/', $url, $matches)) {
            $username = $matches[1];
            
            // Si parece ser un perfil (no contiene /status/, /lists/, etc.)
            if (!strpos($url, '/status/') && !strpos($url, '/lists/') && !strpos($url, '/search')) {
                return '<iframe ' . $heightStyle . 'src="https://syndication.twitter.com/srv/timeline-profile/screen-name/' . $username . '" height="' . $height . '" width="' . $width . '" allowtransparency="true" frameborder="0" sandbox="allow-same-origin allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe>';
            }
        }
        
        // Si es una lista
        if (strpos($url, '/lists/') !== false) {
            preg_match('/twitter\.com\/([^\/]+)\/lists\/([^\/\?]+)/', $url, $matches);
            if (isset($matches[1]) && isset($matches[2])) {
                $username = $matches[1];
                $listSlug = $matches[2];
                return '<iframe ' . $heightStyle . 'src="https://syndication.twitter.com/srv/timeline-list/owned_lists/' . $username . '/' . $listSlug . '" height="' . $height . '" width="' . $width . '" allowtransparency="true" frameborder="0" sandbox="allow-same-origin allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe>';
            }
        }
        
        // Para búsquedas
        if (strpos($url, '/search') !== false) {
            preg_match('/twitter\.com\/search\?q=([^&]+)/', $url, $matches);
            if (isset($matches[1])) {
                $query = urlencode($matches[1]);
                return '<iframe ' . $heightStyle . 'src="https://syndication.twitter.com/srv/timeline-search/query/' . $query . '" height="' . $height . '" width="' . $width . '" allowtransparency="true" frameborder="0" sandbox="allow-same-origin allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe>';
            }
        }
        
        // Para cualquier otra URL de Twitter, intentamos obtener el nombre de usuario nuevamente
        if (preg_match('/twitter\.com\/([a-zA-Z0-9_]+)/', $url, $matches)) {
            $username = $matches[1] ?? '';
            if ($username) {
                return '<iframe ' . $heightStyle . 'src="https://syndication.twitter.com/srv/timeline-profile/screen-name/' . $username . '" height="' . $height . '" width="' . $width . '" allowtransparency="true" frameborder="0" sandbox="allow-same-origin allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe>';
            }
        }
        
        // Fallback: para cualquier otra URL, mostramos un mensaje de error
        session()->flash('error', 'No se pudo generar el timeline para la URL proporcionada. Por favor, intenta con un nombre de usuario (ej. @usuario) o URL de perfil (ej. twitter.com/usuario).');
        return null;
    }

    /**
     * Procesa una dimensión de entrada y asegura que tenga un formato válido para CSS
     */
    protected function processInputDimension($value)
    {
        // Limpiar espacios
        $value = trim($value);
        
        // Si está vacío, usar valor predeterminado
        if (empty($value)) {
            return '100%';
        }
        
        // Si ya tiene una unidad (%, px, em, rem, vw, vh, etc.), devolverlo tal cual
        if (preg_match('/^\d*\.?\d+(px|%|em|rem|vw|vh|vmin|vmax|cm|mm|in|pt|pc)$/i', $value)) {
            return $value;
        }
        
        // Si es un número decimal, agregar px
        if (is_numeric($value)) {
            return $value . 'px';
        }
        
        // Si es una fracción (por ejemplo, 1/2)
        if (preg_match('/^(\d+)\/(\d+)$/', $value, $matches)) {
            $numerator = (float)$matches[1];
            $denominator = (float)$matches[2];
            if ($denominator > 0) {
                $percentage = ($numerator / $denominator) * 100;
                return $percentage . '%';
            }
        }
        
        // Si no se puede interpretar, usar el valor predeterminado
        return $value;
    }

    /**
     * Genera el código embebido para Instagram
     */
    protected function generateInstagramEmbed()
    {
        // Extraer el ID del post de Instagram
        if (preg_match('/instagram\.com\/p\/([a-zA-Z0-9_-]+)/', $this->embedUrl, $matches)) {
            $postId = $matches[1];
            
            // Procesar dimensiones
            $width = $this->processInputDimension($this->embedWidth);
            $height = $this->processInputDimension($this->embedHeight);
            
            // Si la altura es un porcentaje, crear un contenedor con la altura deseada
            if (strpos($height, '%') !== false) {
                return "<div style=\"width:{$width};height:{$height};overflow:auto;min-height:450px;\"><blockquote class=\"instagram-media\" data-instgrm-permalink=\"{$this->embedUrl}\" data-instgrm-version=\"14\" style=\"width:100%; max-width:100%; min-width:326px;\"></blockquote><script async src=\"//www.instagram.com/embed.js\"></script></div>";
            } else {
                return "<blockquote class=\"instagram-media\" data-instgrm-permalink=\"{$this->embedUrl}\" data-instgrm-version=\"14\" style=\"width:{$width}; max-width:100%; min-width:326px; height:{$height};\"></blockquote><script async src=\"//www.instagram.com/embed.js\"></script>";
            }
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
            
            // Procesar dimensiones
            $width = $this->processInputDimension($this->embedWidth);
            $height = $this->processInputDimension($this->embedHeight);
            
            // Si la altura es un porcentaje, crear un contenedor con la altura deseada
            if (strpos($height, '%') !== false) {
                return "<div style=\"width:{$width};height:{$height};overflow:auto;min-height:600px;\"><blockquote class=\"tiktok-embed\" cite=\"{$this->embedUrl}\" data-video-id=\"{$videoId}\" style=\"width:100%; max-width:100%;\"></blockquote><script async src=\"https://www.tiktok.com/embed.js\"></script></div>";
            } else {
                return "<blockquote class=\"tiktok-embed\" cite=\"{$this->embedUrl}\" data-video-id=\"{$videoId}\" style=\"width:{$width}; height:{$height}; max-width:100%;\"></blockquote><script async src=\"https://www.tiktok.com/embed.js\"></script>";
            }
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
        $this->embedHeight = '600px';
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
