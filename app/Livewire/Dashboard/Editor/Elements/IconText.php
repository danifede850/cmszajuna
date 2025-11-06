<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Helpers\FileUpload;

class IconText extends Component
{
    use WithFileUploads;

    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $description;
    public $image;
    public $alt; // Texto alternativo para accesibilidad
    public $textColor;
    public $iconBackgroundColor; // Color de fondo del icono
    public $colspan;
    public $hasChanges = false;
    
    // Propiedades para gestor de archivos
    public $showFileManager = false;
    public $selectedImageFromManager = null;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    // Propiedades para iconos Zajuna
    public $selectedZajunaIcon = '';
    public $showZajunaIcons = false;
    public $useZajunaIcon = false;
    
    // Lista completa de iconos disponibles en la fuente zajuna
    public $availableZajunaIcons = [
        'zicon-247', 'zicon-a', 'zicon-a-', 'zicon-add', 'zicon-administration-server',
        'zicon-alert', 'zicon-api', 'zicon-assitent', 'zicon-calendar', 'zicon-calendar-check',
        'zicon-camp', 'zicon-campesena', 'zicon-cancel', 'zicon-certificated', 'zicon-change',
        'zicon-change-image', 'zicon-clock', 'zicon-closed-eyes', 'zicon-color', 'zicon-computer',
        'zicon-conference', 'zicon-contrast', 'zicon-conversation', 'zicon-conversation-1', 'zicon-cv',
        'zicon-dashboard', 'zicon-data-analyze', 'zicon-dislexia', 'zicon-document', 'zicon-down',
        'zicon-download', 'zicon-download-1', 'zicon-edit', 'zicon-edit-text', 'zicon-educate',
        'zicon-email', 'zicon-employment-sector', 'zicon-evidence', 'zicon-evidence-a', 'zicon-excelent',
        'zicon-facebook', 'zicon-facetime', 'zicon-farmer', 'zicon-feedback', 'zicon-feel',
        'zicon-feel1', 'zicon-field', 'zicon-folder', 'zicon-graduate', 'zicon-hans',
        'zicon-help', 'zicon-help-world', 'zicon-home', 'zicon-id', 'zicon-instagram',
        'zicon-instruction', 'zicon-instructors', 'zicon-integration', 'zicon-investigation', 'zicon-investigation-1',
        'zicon-key', 'zicon-lawer', 'zicon-left', 'zicon-level', 'zicon-library',
        'zicon-listen', 'zicon-loading', 'zicon-location', 'zicon-locker', 'zicon-logout',
        'zicon-logout-a', 'zicon-logo-zajuna', 'zicon-math', 'zicon-meet', 'zicon-menu',
        'zicon-message', 'zicon-metadata', 'zicon-name', 'zicon-navegation', 'zicon-notebook',
        'zicon-notification', 'zicon-notification-c', 'zicon-numbers', 'zicon-open-eye', 'zicon-open-eye-2',
        'zicon-paper', 'zicon-pdf-download', 'zicon-person', 'zicon-point-refer', 'zicon-pqr',
        'zicon-preview-picture', 'zicon-process', 'zicon-profile', 'zicon-prosecution', 'zicon-red',
        'zicon-relation', 'zicon-relation-1', 'zicon-relation-2', 'zicon-resotore', 'zicon-review',
        'zicon-review-time', 'zicon-right', 'zicon-search', 'zicon-security', 'zicon-seeds',
        'zicon-send-mensagge', 'zicon-server', 'zicon-server-1', 'zicon-settings', 'zicon-settings-1',
        'zicon-settings-2', 'zicon-settings-doc', 'zicon-settings-folder', 'zicon-settings-red', 'zicon-settings-world',
        'zicon-social-media', 'zicon-sofia-plus', 'zicon-star', 'zicon-support', 'zicon-support-1',
        'zicon-team', 'zicon-teamwork', 'zicon-test', 'zicon-time', 'zicon-time-line',
        'zicon-touch', 'zicon-training', 'zicon-up', 'zicon-upgrade', 'zicon-upload',
        'zicon-user-review', 'zicon-user-sena', 'zicon-verficated', 'zicon-verificate', 'zicon-verified',
        'zicon-video', 'zicon-voice', 'zicon-voice-assistant', 'zicon-win', 'zicon-x', 'zicon-youtube'
    ];

    public function mount()
    {
        // Asegurar que $content es un array
        if (!is_array($this->content)) {
            $this->content = [];
        }
        
        // Asegurar que tiene un ID único
        if (!isset($this->content['id'])) {
            $this->content['id'] = random_int(10000000, 99999999);
        }
        
        // Asegurar que tiene un tipo
        if (!isset($this->content['type'])) {
            $this->content['type'] = 'icon-text';
        }
        
        // Inicializar valores por defecto
        $this->content['description'] = $this->content['description'] ?? '';
        $this->content['image'] = $this->content['image'] ?? '';
        $this->content['alt'] = $this->content['alt'] ?? '';
        $this->content['textColor'] = $this->content['textColor'] ?? '#374151';
        $this->content['iconBackgroundColor'] = $this->content['iconBackgroundColor'] ?? '#3B82F6';
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->content['zajunaIcon'] = $this->content['zajunaIcon'] ?? '';
        $this->content['useZajunaIcon'] = $this->content['useZajunaIcon'] ?? false;
        
        // Cargar valores en las propiedades de edición
        $this->description = $this->content['description'];
        $this->image = $this->content['image'];
        $this->alt = $this->content['alt'];
        $this->textColor = $this->content['textColor'];
        $this->iconBackgroundColor = $this->content['iconBackgroundColor'];
        $this->colspan = $this->content['colspan'];
        $this->selectedZajunaIcon = $this->content['zajunaIcon'];
        $this->useZajunaIcon = $this->content['useZajunaIcon'];
        
        // Inicializar gestor de archivos
        $this->refreshFiles();
    }
    
    public function updatedDescription()
    {
        $this->content['description'] = $this->description;
        $this->hasChanges = true;
    }
    
    public function updatedAlt()
    {
        $this->content['alt'] = $this->alt;
        $this->hasChanges = true;
    }
    
    public function updatedTextColor()
    {
        $this->content['textColor'] = $this->textColor;
        $this->hasChanges = true;
    }
    
    public function updatedIconBackgroundColor()
    {
        $this->content['iconBackgroundColor'] = $this->iconBackgroundColor;
        $this->hasChanges = true;
    }
    
    public function updatedColspan()
    {
        $this->content['colspan'] = $this->colspan;
        $this->hasChanges = true;
    }
    
    public function updatedUseZajunaIcon()
    {
        // Convertir a boolean
        $this->useZajunaIcon = $this->useZajunaIcon === 'true' || $this->useZajunaIcon === true;
        $this->content['useZajunaIcon'] = $this->useZajunaIcon;
        $this->hasChanges = true;
        
        // Limpiar datos según el modo seleccionado
        if ($this->useZajunaIcon) {
            // Modo icono: limpiar imagen
            $this->content['image'] = '';
            $this->image = '';
        } else {
            // Modo imagen: limpiar icono
            $this->content['zajunaIcon'] = '';
            $this->selectedZajunaIcon = '';
        }
    }

    public function updatedImage()
    {
        if ($this->image && is_object($this->image)) {
            // Es un archivo subido
            $this->validate([
                'image' => 'required|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            ]);

            $imagePath = FileUpload::storeWithOriginalName($this->image, 'images', 'public');
            $this->content['image'] = Storage::url($imagePath);
            $this->hasChanges = true;
        }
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
    
    public function refreshFiles()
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
            if (!empty($this->currentPath)) {
                $this->currentPath = '';
                $this->refreshFiles();
            }
        }
    }
    
    public function navigateTo($path)
    {
        $this->currentPath = $path;
        $this->refreshFiles();
    }
    
    public function goToParentDirectory()
    {
        if (empty($this->currentPath)) {
            return;
        }
        
        $parentPath = Str::beforeLast($this->currentPath, '/');
        $this->navigateTo($parentPath);
    }
    
    public function selectImageFromManager($url)
    {
        $this->selectedImageFromManager = $url;
        $this->showFileManager = false;
        $this->content['image'] = $url;
        $this->image = $url;
        $this->hasChanges = true;
    }
    
    public function selectZajunaIcon($icon)
    {
        $this->selectedZajunaIcon = $icon;
        $this->content['zajunaIcon'] = $icon;
        $this->content['useZajunaIcon'] = true;
        $this->useZajunaIcon = true;
        $this->hasChanges = true;
        $this->showZajunaIcons = false;
    }
    
    public function toggleIconMode()
    {
        $this->useZajunaIcon = !$this->useZajunaIcon;
        $this->content['useZajunaIcon'] = $this->useZajunaIcon;
        $this->hasChanges = true;
    }

    public function saveChanges()
    {
        $this->validate([
            'description' => 'required|string|max:1000',
            'alt' => 'nullable|string|max:500',
            'textColor' => 'required|string',
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'description.required' => 'La descripción es obligatoria.',
            'description.max' => 'La descripción no puede exceder los 1000 caracteres.',
            'alt.max' => 'El texto alternativo no puede exceder los 500 caracteres.',
            'textColor.required' => 'El color del texto es obligatorio.',
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);
        
        // Validación condicional: debe tener imagen o icono
        if (!$this->useZajunaIcon && empty($this->image)) {
            $this->addError('image', 'Debes seleccionar una imagen o un icono.');
            return;
        }
        
        if ($this->useZajunaIcon && empty($this->selectedZajunaIcon)) {
            $this->addError('selectedZajunaIcon', 'Debes seleccionar un icono Zajuna.');
            return;
        }
        
        // Actualizar el contenido local
        $this->content['description'] = $this->description;
        $this->content['alt'] = $this->alt;
        $this->content['textColor'] = $this->textColor;
        $this->content['iconBackgroundColor'] = $this->iconBackgroundColor;
        $this->content['colspan'] = $this->colspan;
        $this->content['zajunaIcon'] = $this->selectedZajunaIcon;
        $this->content['useZajunaIcon'] = $this->useZajunaIcon;
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'description' => $this->description,
            'image' => $this->content['image'],
            'alt' => $this->alt,
            'textColor' => $this->textColor,
            'iconBackgroundColor' => $this->iconBackgroundColor,
            'colspan' => $this->colspan,
            'zajunaIcon' => $this->selectedZajunaIcon,
            'useZajunaIcon' => $this->useZajunaIcon
        ]);
        
        // Registrar actividad granular
        $this->logComponentActivity();
        
        $this->hasChanges = false;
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
            if (!empty($this->description)) {
                $text = strip_tags($this->description);
                $details = ': "' . (strlen($text) > 50 ? substr($text, 0, 47) . '...' : $text) . '"';
            }
            
            $description = "modificó el componente Icono con Texto{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Icono con Texto'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Icono con Texto',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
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
        return view('livewire.dashboard.editor.elements.icon-text');
    }
}