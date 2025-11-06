<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Helpers\FileUpload;

class Separator extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $text;
    public $separatorIcon;
    public $iconFile; // Para el archivo de icono
    public $colspan;
    public $textAlign; // Nueva propiedad para alineación del texto
    public $showIcon; // Nueva propiedad para mostrar/ocultar icono
    public $hasChanges = false;
    
    // Propiedades para el gestor de archivos
    public $showFileManager = false;
    public $files = [];
    public $directories = [];
    public $currentPath = '';
    public $disk = 'public';
    
    // Propiedades para iconos zajuna
    public $selectedZajunaIcon = '';
    public $showZajunaIcons = false;
    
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
        // Valores por defecto
        $this->text = $this->content['text'] ?? 'Separador';
        $this->separatorIcon = $this->content['separatorIcon'] ?? '';
        $this->colspan = max(1, min(12, $this->content['colspan'] ?? 1)); // Asegurar que esté entre 1 y 12
        $this->textAlign = $this->content['textAlign'] ?? 'left'; // Por defecto a la izquierda
        $this->showIcon = $this->content['showIcon'] ?? true; // Por defecto mostrar icono
        
        // Inicializar icono seleccionado de zajuna si es aplicable
        $this->selectedZajunaIcon = $this->content['selectedZajunaIcon'] ?? '';
    }
    
    public function selectZajunaIcon($iconName)
    {
        $this->selectedZajunaIcon = $iconName;
        $this->separatorIcon = ''; // Limpiar el icono de archivo
        $this->showZajunaIcons = false;
        $this->hasChanges = true;
    }
    
    public function clearZajunaIcon()
    {
        $this->selectedZajunaIcon = '';
        $this->hasChanges = true;
    }
    
    public function updatedIconFile()
    {
        $this->validate([
            'iconFile' => 'image|max:1024', // Máximo 1MB
        ]);

        if ($this->iconFile) {
            $path = FileUpload::storeWithOriginalName($this->iconFile, 'icons', 'public');
            $this->separatorIcon = '/storage/' . $path;
            $this->selectedZajunaIcon = ''; // Limpiar el icono de zajuna
            $this->hasChanges = true;
        }
    }
    
    public function removeIcon()
    {
        $this->separatorIcon = '';
        $this->selectedZajunaIcon = '';
        $this->iconFile = null;
        $this->hasChanges = true;
    }
    
    public function updatedColspan()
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
    
    public function getMaxColspanFromParent()
    {
        // Retornar 12 como máximo
        // La validación real se hace en el frontend con Alpine.js
        // que lee las columnas reales del padre desde localStorage
        return 12;
    }
    
    public function updateContent()
    {
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        // Validar campos obligatorios
        $this->validate([
            'text' => 'required|string|max:500',
            'textAlign' => 'required|string|in:left,center,right',
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'text.required' => 'El texto del separador es obligatorio.',
            'text.max' => 'El texto no puede exceder los 500 caracteres.',
            'textAlign.required' => 'La alineación del texto es obligatoria.',
            'textAlign.in' => 'La alineación debe ser: left, center o right.',
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);

        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'text' => $this->text,
            'separatorIcon' => $this->separatorIcon,
            'selectedZajunaIcon' => $this->selectedZajunaIcon,
            'colspan' => $this->colspan,
            'textAlign' => $this->textAlign,
            'showIcon' => $this->showIcon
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
            if (!empty($this->text)) {
                $details = ': "' . $this->text . '"';
            }
            
            $description = "modificó el componente Separador{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Separador'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Separador',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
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
        $this->separatorIcon = $imageUrl;
        $this->showFileManager = false;
        $this->hasChanges = true;
    }
    
    public function updatedShowFileManager()
    {
        if ($this->showFileManager) {
            $this->loadFiles();
        }
    }
    
    public function render()
    {
        return view('livewire.dashboard.editor.elements.separator');
    }
}
