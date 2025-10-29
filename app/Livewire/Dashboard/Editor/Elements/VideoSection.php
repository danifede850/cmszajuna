<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Helpers\FileUpload;
use App\Helpers\VideoHelper;

class VideoSection extends Component
{
    use WithFileUploads;

    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $buttonText;
    public $buttonColor;
    public $buttonTextColor;
    public $videoUrl;
    public $videoTitle;
    public $videoAltText; // Texto alternativo para accesibilidad
    public $videoPosition;
    public $paragraphs = [];
    public $newParagraph = '';
    public $additionalText;
    public $colspan;
    public $autoplay; // Propiedad para reproducción automática
    public $hasChanges = false;
    public $buttonIcon;
    public $iconFile;
    public $videoFile; // Archivo de video para subir
    
    // Propiedades para estilo de texto
    public $textColor;
    public $textSize;
    public $fontFamily;
    public $textAlign;
    public $lineHeight;
    public $fontWeight;
    public $additionalTextColor;
    public $additionalTextSize;
    
    // Propiedades para iconos Zajuna
    public $selectedZajunaIcon = null;
    public $showZajunaIcons = false;
    public $availableZajunaIcons = [];
    
    // Propiedades para el gestor de archivos
    public $showFileManager = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    // Propiedades para el gestor de archivos de video
    public $showVideoFileManager = false;
    public $videoFiles = [];
    
    public function mount()
    {
        // Valores por defecto
        $this->buttonText = $this->content['buttonText'] ?? '¿Qué es esto?';
        $this->buttonColor = $this->content['buttonColor'] ?? '#22c55e';
        $this->buttonTextColor = $this->content['buttonTextColor'] ?? '#ffffff';
        $this->videoUrl = $this->content['videoUrl'] ?? '';
        $this->videoTitle = $this->content['videoTitle'] ?? 'Video Informativo';
        $this->videoAltText = $this->content['videoAltText'] ?? '';
        $this->videoPosition = $this->content['videoPosition'] ?? 'right';
        $this->buttonIcon = $this->content['buttonIcon'] ?? '';
        $this->paragraphs = $this->content['paragraphs'] ?? [
            'Es una **iniciativa transformadora** para nuestros campesinos y campesinas, marcando un antes y un después en su desarrollo profesional y personal.',
            'Esta estrategia resalta la importancia de la **radio como un poderoso medio** de difusión cultural y educativo, capaz de fortalecer competencias, conocimientos y habilidades esenciales en el campo, mejorando así la competitividad y productividad del sector rural.'
        ];
        $this->additionalText = $this->content['additionalText'] ?? '';
        $this->colspan = $this->content['colspan'] ?? 1;
        // Forzar autoplay a false por defecto para evitar reproducción automática no deseada
        $this->autoplay = false;
        if (isset($this->content['autoplay']) && $this->content['autoplay'] === true) {
            $this->autoplay = true;
        }
        $this->selectedZajunaIcon = $this->content['selectedZajunaIcon'] ?? null;
        
        // Inicializar propiedades de estilo de texto
        $this->textColor = $this->content['textColor'] ?? '#374151';
        $this->textSize = $this->content['textSize'] ?? '16';
        $this->fontFamily = $this->content['fontFamily'] ?? 'system';
        $this->textAlign = $this->content['textAlign'] ?? 'left';
        $this->lineHeight = $this->content['lineHeight'] ?? '1.5';
        $this->fontWeight = $this->content['fontWeight'] ?? 'normal';
        $this->additionalTextColor = $this->content['additionalTextColor'] ?? '#6b7280';
        $this->additionalTextSize = $this->content['additionalTextSize'] ?? '14';
        
        // Lista de iconos Zajuna disponibles
        $this->availableZajunaIcons = [
            'zicon-247', 'zicon-a', 'zicon-a-', 'zicon-add', 'zicon-administration-server',
            'zicon-alert', 'zicon-api', 'zicon-assitent', 'zicon-calendar-check', 'zicon-calendar',
            'zicon-campesena', 'zicon-camp', 'zicon-cancel', 'zicon-certificated', 'zicon-change-image',
            'zicon-change', 'zicon-clock', 'zicon-closed-eyes', 'zicon-color', 'zicon-computer',
            'zicon-conference', 'zicon-contrast', 'zicon-conversation-1', 'zicon-conversation', 'zicon-cv',
            'zicon-dashboard', 'zicon-data-analyze', 'zicon-dislexia', 'zicon-document', 'zicon-down',
            'zicon-download-1', 'zicon-download', 'zicon-edit-text', 'zicon-edit', 'zicon-educate',
            'zicon-email', 'zicon-employment-sector', 'zicon-evidence-a', 'zicon-evidence', 'zicon-excelent',
            'zicon-facebook', 'zicon-facetime', 'zicon-farmer', 'zicon-feedback', 'zicon-feel',
            'zicon-feel1', 'zicon-field', 'zicon-folder', 'zicon-graduate', 'zicon-hans',
            'zicon-help-world', 'zicon-help', 'zicon-home', 'zicon-id', 'zicon-instagram',
            'zicon-instruction', 'zicon-instructors', 'zicon-integration', 'zicon-investigation-1', 'zicon-investigation',
            'zicon-key', 'zicon-lawer', 'zicon-left', 'zicon-level', 'zicon-library',
            'zicon-listen', 'zicon-loading', 'zicon-location', 'zicon-locker', 'zicon-logo-zajuna',
            'zicon-logout-a', 'zicon-logout', 'zicon-math', 'zicon-meet', 'zicon-menu',
            'zicon-message', 'zicon-metadata', 'zicon-name', 'zicon-navegation', 'zicon-notebook',
            'zicon-notification-c', 'zicon-notification', 'zicon-numbers', 'zicon-open-eye-2', 'zicon-open-eye',
            'zicon-paper', 'zicon-pdf-download', 'zicon-person', 'zicon-point-refer', 'zicon-pqr',
            'zicon-preview-picture', 'zicon-process', 'zicon-profile', 'zicon-prosecution', 'zicon-red',
            'zicon-relation-1', 'zicon-relation-2', 'zicon-relation', 'zicon-resotore', 'zicon-review-time',
            'zicon-review', 'zicon-right', 'zicon-search', 'zicon-security', 'zicon-seeds',
            'zicon-send-mensagge', 'zicon-server-1', 'zicon-server', 'zicon-settings-1', 'zicon-settings-2',
            'zicon-settings-doc', 'zicon-settings-folder', 'zicon-settings-red', 'zicon-settings-world', 'zicon-settings',
            'zicon-social-media', 'zicon-sofia-plus', 'zicon-star', 'zicon-support-1', 'zicon-support',
            'zicon-team', 'zicon-teamwork', 'zicon-test', 'zicon-time-line', 'zicon-time',
            'zicon-touch', 'zicon-training', 'zicon-up', 'zicon-upgrade', 'zicon-upload',
            'zicon-user-review', 'zicon-user-sena', 'zicon-verficated', 'zicon-verificate', 'zicon-verified',
            'zicon-video', 'zicon-voice', 'zicon-voice-assistant', 'zicon-win', 'zicon-x', 'zicon-youtube'
        ];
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
    
    public function updatedTextColor()
    {
        $this->hasChanges = true;
    }
    
    public function updatedTextSize()
    {
        $this->hasChanges = true;
    }
    
    public function updatedFontFamily()
    {
        $this->hasChanges = true;
    }
    
    public function updatedTextAlign()
    {
        $this->hasChanges = true;
    }
    
    public function updatedLineHeight()
    {
        $this->hasChanges = true;
    }
    
    public function updatedFontWeight()
    {
        $this->hasChanges = true;
    }
    
    public function updatedAdditionalTextColor()
    {
        $this->hasChanges = true;
    }
    
    public function updatedAdditionalTextSize()
    {
        $this->hasChanges = true;
    }
    
    // Método para forzar autoplay a false (para debugging)
    public function forceAutoplayOff()
    {
        $this->autoplay = false;
        $this->hasChanges = true;
        $this->saveChanges();
    }
    
        public function updateColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > $maxColspan) {
            $this->colspan = $maxColspan;
            session()->flash('colspan-warning', "El ancho se ha limitado a {$maxColspan} columnas para evitar desbordamiento en la sección.");
        }
        
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function updatedIconFile()
    {
        $this->validate([
            'iconFile' => 'image|max:1024', // Máximo 1MB
        ]);

        if ($this->iconFile) {
            $path = FileUpload::storeWithOriginalName($this->iconFile, 'icons', 'public');
            $this->buttonIcon = '/storage/' . $path;
            
            // Limpiar icono Zajuna cuando se sube archivo
            $this->selectedZajunaIcon = null;
            
            $this->hasChanges = true;
        }
    }
    
    public function removeIcon()
    {
        $this->buttonIcon = '';
        $this->iconFile = null;
        $this->selectedZajunaIcon = null;
        $this->hasChanges = true;
    }
    
    public function selectZajunaIcon($iconClass)
    {
        $this->selectedZajunaIcon = $iconClass;
        $this->showZajunaIcons = false;
        
        // Limpiar imagen seleccionada cuando se elige icono Zajuna
        $this->buttonIcon = '';
        $this->iconFile = null;
        $this->hasChanges = true;
    }
    
    public function clearZajunaIcon()
    {
        $this->selectedZajunaIcon = null;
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
        $this->buttonIcon = '';
        $this->selectedZajunaIcon = null;
        $this->paragraphs = [
            'Es una **iniciativa transformadora** para nuestros campesinos y campesinas, marcando un antes y un después en su desarrollo profesional y personal.',
            'Esta estrategia resalta la importancia de la **radio como un poderoso medio** de difusión cultural y educativo, capaz de fortalecer competencias, conocimientos y habilidades esenciales en el campo, mejorando así la competitividad y productividad del sector rural.'
        ];
        $this->additionalText = '';
        $this->colspan = 1;
        
        // Resetear estilos de texto a valores por defecto
        $this->textColor = '#374151';
        $this->textSize = '16';
        $this->fontFamily = 'system';
        $this->textAlign = 'left';
        $this->lineHeight = '1.5';
        $this->fontWeight = 'normal';
        $this->additionalTextColor = '#6b7280';
        $this->additionalTextSize = '14';
        
        $this->hasChanges = true;
    }
    
    public function cleanAndReset()
    {
        // Limpiar todos los datos y resetear a valores seguros
        $this->resetToDefaults();
        
        // Limpiar cualquier dato corrupto adicional
        $this->showFileManager = false;
        $this->showZajunaIcons = false;
        $this->iconFile = null;
        
        // Guardar inmediatamente para sobrescribir datos corruptos
        $this->saveChanges();
        
        $this->dispatch('toast', 
            type: 'success', 
            message: 'Componente limpiado y reseteado correctamente'
        );
    }
    
    public function updatedVideoFile()
    {
        if (!$this->videoFile) {
            return;
        }

        $this->validate([
            'videoFile' => 'required|file|mimes:mp4,webm,ogg,avi,mov,mkv,flv,wmv|max:102400', // 100MB max
        ]);

        try {
            $videoPath = FileUpload::storeWithOriginalName($this->videoFile, 'videos', 'public');

            if ($videoPath) {
                $this->videoUrl = Storage::disk('public')->url($videoPath);
                $this->hasChanges = true;

                // Limpiar el input después de subir
                $this->videoFile = null;
            } else {
                $this->addError('videoFile', 'Error al subir el video. Por favor, inténtalo de nuevo.');
            }
        } catch (\Exception $e) {
            $this->addError('videoFile', 'Error al procesar el video: ' . $e->getMessage());
        }
    }
    
    public function saveChanges()
    {
        // Validar campos obligatorios
        $this->validate([
            'buttonText' => 'required|string|max:255',
            'videoUrl' => 'required|string',
            'videoTitle' => 'required|string|max:255',
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'buttonText.required' => 'El texto del botón es obligatorio.',
            'buttonText.max' => 'El texto del botón no puede exceder los 255 caracteres.',
            'videoUrl.required' => 'La URL del video es obligatoria.',
            'videoUrl.string' => 'La URL del video debe ser una cadena de texto válida.',
            'videoTitle.required' => 'El título del video es obligatorio.',
            'videoTitle.max' => 'El título del video no puede exceder los 255 caracteres.',
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);
        
        // Validar que videoUrl sea una URL válida o una ruta de archivo local
        if (!filter_var($this->videoUrl, FILTER_VALIDATE_URL) && !str_starts_with($this->videoUrl, '/storage/')) {
            $this->addError('videoUrl', 'La URL del video debe ser una URL válida (YouTube/Vimeo) o usar el gestor de archivos para seleccionar un video local.');
            return;
        }

        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'buttonText' => $this->buttonText,
            'buttonColor' => $this->buttonColor,
            'buttonTextColor' => $this->buttonTextColor,
            'videoUrl' => $this->videoUrl,
            'videoTitle' => $this->videoTitle,
            'videoAltText' => $this->videoAltText ?? '',
            'videoPosition' => $this->videoPosition,
            'paragraphs' => $this->paragraphs,
            'additionalText' => $this->additionalText,
            'colspan' => $this->colspan,
            'autoplay' => $this->autoplay,
            'buttonIcon' => $this->buttonIcon,
            'selectedZajunaIcon' => $this->selectedZajunaIcon,
            'textColor' => $this->textColor,
            'textSize' => $this->textSize,
            'fontFamily' => $this->fontFamily,
            'textAlign' => $this->textAlign,
            'lineHeight' => $this->lineHeight,
            'fontWeight' => $this->fontWeight,
            'additionalTextColor' => $this->additionalTextColor,
            'additionalTextSize' => $this->additionalTextSize
        ]);
        
        // Registrar actividad granular
        $this->logComponentActivity();
        
        $this->hasChanges = false;
        
        // Cerrar el modal automáticamente después de guardar
        $this->dispatch('close-modal', name: 'edit-element-' . $this->content['id']);
    }
    
    /**
     * Registra la actividad del componente en el historial
     */
    private function logComponentActivity()
    {
        try {
            $pageId = $this->pageId ?? null;
            
            if (!$pageId) {
                $this->js("
                    const savedPageId = localStorage.getItem('editor-selected-page-id');
                    if (savedPageId) {
                        \$wire.set('pageId', savedPageId);
                        \$wire.logComponentActivityWithPageId(savedPageId);
                    }
                ");
                return;
            }
            
            $this->logComponentActivityWithPageId($pageId);
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad del componente: ' . $e->getMessage());
        }
    }
    
    /**
     * Registra la actividad con el pageId específico
     */
    public function logComponentActivityWithPageId($pageId)
    {
        try {
            $page = \App\Models\Page::find($pageId);
            if (!$page) return;
            
            // Generar descripción del componente
            $details = '';
            if (!empty($this->videoTitle)) {
                $details = ': "' . $this->videoTitle . '"';
            } elseif (!empty($this->videoUrl)) {
                $details = ': "' . basename($this->videoUrl) . '"';
            }
            
            $description = "modificó el componente Sección de Video{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Sección de Video'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Sección de Video',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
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
    
    
    public function getMaxColspanFromParent()
    {
        // Retornar 12 como máximo
        // La validación real se hace en el frontend con Alpine.js
        // que lee las columnas reales del padre desde localStorage
        return 12;
    }
    
    public function getValidColspan()
    {
        $maxColspan = $this->getMaxColspanFromParent();
        return min($this->content['colspan'] ?? 1, $maxColspan);
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.video-section');
    }
    
    // Métodos para el gestor de archivos
    public function loadFiles()
    {
        $this->files = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (sólo imágenes)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    
                    // Solo procesamos imágenes
                    $validExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = Storage::disk($this->disk)->url($path);
                    }
                    
                    $this->files[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'url' => $fileUrl,
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // Procesar directorios
            foreach ($directories as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                $this->directories[] = [
                    'name' => basename($path),
                    'path' => $path,
                ];
            }
        } catch (\Exception $e) {
            $this->currentPath = '';
        }
    }
    
    public function navigateToDirectory($directory)
    {
        $this->currentPath = $directory;
        $this->loadFiles();
    }
    
    public function navigateUp()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parts = explode('/', $this->currentPath);
        array_pop($parts);
        $this->currentPath = implode('/', $parts);
        $this->loadFiles();
    }
    
    public function selectImageFromManager($imageUrl)
    {
        $this->buttonIcon = $imageUrl;
        $this->showFileManager = false;
        
        // Limpiar icono Zajuna cuando se selecciona del gestor
        $this->selectedZajunaIcon = null;
        
        $this->hasChanges = true;
    }
    
    public function updatedShowFileManager()
    {
        if ($this->showFileManager) {
            $this->loadFiles();
        }
    }
    
    // Métodos para el gestor de archivos de video
    public function loadVideoFiles()
    {
        $this->videoFiles = [];
        $this->directories = [];
        
        try {
            $contents = Storage::disk($this->disk)->files($this->currentPath);
            $directories = Storage::disk($this->disk)->directories($this->currentPath);
            
            // Procesar archivos (sólo videos)
            foreach ($contents as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                try {
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                    
                    // Solo procesamos videos
                    $validExtensions = ['mp4', 'webm', 'ogg', 'avi', 'mov', 'mkv', 'flv', 'wmv'];
                    if (!in_array(strtolower($extension), $validExtensions)) {
                        continue;
                    }
                    
                    $fileUrl = '';
                    // Solo generar URL si el disco es público
                    if ($this->disk === 'public') {
                        $fileUrl = VideoHelper::optimizedUrl($path, $this->disk);
                    }
                    
                    $this->videoFiles[] = [
                        'name' => basename($path),
                        'path' => $path,
                        'url' => $fileUrl,
                        'extension' => strtolower($extension)
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            }
            
            // Procesar directorios
            foreach ($directories as $path) {
                if (!Storage::disk($this->disk)->exists($path)) {
                    continue;
                }
                
                $this->directories[] = [
                    'name' => basename($path),
                    'path' => $path,
                ];
            }
        } catch (\Exception $e) {
            $this->currentPath = '';
        }
    }
    
    public function selectVideoFromManager($videoUrl)
    {
        $this->videoUrl = $videoUrl;
        $this->showVideoFileManager = false;
        $this->hasChanges = true;
    }
    
    public function updatedShowVideoFileManager()
    {
        if ($this->showVideoFileManager) {
            $this->loadVideoFiles();
        }
    }
    
    // Navegación compartida para ambos gestores
    public function navigateToDirectoryVideo($directory)
    {
        $this->currentPath = $directory;
        if ($this->showVideoFileManager) {
            $this->loadVideoFiles();
        } else {
            $this->loadFiles();
        }
    }
    
    public function navigateUpVideo()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parts = explode('/', $this->currentPath);
        array_pop($parts);
        $this->currentPath = implode('/', $parts);
        
        if ($this->showVideoFileManager) {
            $this->loadVideoFiles();
        } else {
            $this->loadFiles();
        }
    }
} 