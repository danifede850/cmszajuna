<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class CampesenaDesplegable extends Component
{
    use WithFileUploads;
    
    public $content;
    public $parentId;
    public $pageId;
    public $hasChanges = false;
    public $colspan;
    
    // Propiedad para el título general
    public $generalTitle;
    
    // Propiedades para colores personalizables
    public $titleBackgroundColor;
    public $iconBackgroundColor;
    public $barBackgroundColor;
    
    // Propiedades para gestionar múltiples desplegables
    public $desplegables = [];
    
    // Propiedades para agregar nuevo desplegable
    public $newDesplegableTitle = '';
    public $newDesplegableZajunaIcon = null;
    
    // Propiedades para editar desplegable
    public $editingDesplegableIndex = null;
    public $editDesplegableTitle = '';
    public $editDesplegableZajunaIcon = null;
    
    // Propiedades para iconos Zajuna
    public $showZajunaIcons = false;
    public $availableZajunaIcons = [];
    
    // Propiedades para gestionar elementos dentro de un desplegable
    public $selectedDesplegableIndex = null;
    public $newElementName = '';
    public $newElementInfoPrograma = '';
    public $newElementVerVideo = '';
    public $newElementDescargarApp = '';
    public $newElementCartilla = '';
    public $editingElementIndex = null;
    public $editElementName = '';
    public $editElementInfoPrograma = '';
    public $editElementVerVideo = '';
    public $editElementDescargarApp = '';
    public $editElementCartilla = '';
    

    
    public function mount()
    {
        $this->content['icon'] = $this->content['icon'] ?? 'chevron-down';
        $this->content['type'] = $this->content['type'] ?? 'campesena-desplegable';
        $this->colspan = $this->content['colspan'] ?? 1;
        
        // Inicializar título general
        $this->generalTitle = $this->content['generalTitle'] ?? 'Catálogo 2024';
        
        // Inicializar colores personalizables
        $this->titleBackgroundColor = $this->content['titleBackgroundColor'] ?? '#04324d';
        $this->iconBackgroundColor = $this->content['iconBackgroundColor'] ?? '#04324d';
        $this->barBackgroundColor = $this->content['barBackgroundColor'] ?? '#39a900';
        
        // Migrar datos antiguos a nueva estructura si es necesario
        $this->migrateLegacyData();
        
        $this->desplegables = $this->content['desplegables'] ?? [];
        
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
    
    private function migrateLegacyData()
    {
        // Migración deshabilitada - el componente siempre debe iniciarse limpio
        // Si necesitas migrar datos manualmente, hazlo desde el panel de administración
    }
    
    // Métodos para gestionar desplegables
    public function addDesplegable()
    {
        $this->validate([
            'newDesplegableTitle' => 'required|string|max:255',
            'newDesplegableZajunaIcon' => 'nullable|string',
        ], [
            'newDesplegableTitle.required' => 'El título del desplegable es obligatorio.',
            'newDesplegableTitle.max' => 'El título del desplegable no puede exceder los 255 caracteres.',
        ]);
        
        $this->desplegables[] = [
            'id' => uniqid(),
            'title' => $this->newDesplegableTitle,
            'zajunaIcon' => $this->newDesplegableZajunaIcon,
            'elements' => []
        ];
        
        $this->reset(['newDesplegableTitle', 'newDesplegableZajunaIcon']);
        $this->hasChanges = true;
    }
    
    public function editDesplegable($index)
    {
        $this->editingDesplegableIndex = $index;
        $desplegable = $this->desplegables[$index];
        $this->editDesplegableTitle = $desplegable['title'];
        $this->editDesplegableZajunaIcon = $desplegable['zajunaIcon'] ?? null;
    }
    
    public function updateDesplegable()
    {
        if ($this->editingDesplegableIndex === null) return;
        
        $this->validate([
            'editDesplegableTitle' => 'required|string|max:255',
            'editDesplegableZajunaIcon' => 'nullable|string',
        ], [
            'editDesplegableTitle.required' => 'El título del desplegable es obligatorio.',
            'editDesplegableTitle.max' => 'El título del desplegable no puede exceder los 255 caracteres.',
        ]);
        
        $this->desplegables[$this->editingDesplegableIndex]['title'] = $this->editDesplegableTitle;
        $this->desplegables[$this->editingDesplegableIndex]['zajunaIcon'] = $this->editDesplegableZajunaIcon;
        
        $this->reset(['editDesplegableTitle', 'editDesplegableZajunaIcon', 'editingDesplegableIndex']);
        $this->hasChanges = true;
    }
    
    public function removeDesplegable($index)
    {
        array_splice($this->desplegables, $index, 1);
        // Si estábamos editando este desplegable, cancelar la edición
        if ($this->editingDesplegableIndex === $index) {
            $this->editingDesplegableIndex = null;
        }
        // Si estábamos gestionando elementos de este desplegable, resetear
        if ($this->selectedDesplegableIndex === $index) {
            $this->selectedDesplegableIndex = null;
        }
        $this->hasChanges = true;
    }
    
    public function moveDesplegableUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->desplegables[$index];
        $this->desplegables[$index] = $this->desplegables[$index - 1];
        $this->desplegables[$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveDesplegableDown($index)
    {
        if ($index >= count($this->desplegables) - 1) return;
        
        $temp = $this->desplegables[$index];
        $this->desplegables[$index] = $this->desplegables[$index + 1];
        $this->desplegables[$index + 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    // Métodos para gestionar elementos dentro de un desplegable
    public function selectDesplegableForElements($index)
    {
        $this->selectedDesplegableIndex = $index;
        $this->editingElementIndex = null; // Resetear edición de elementos
    }
    
    public function addElement()
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        $this->validate([
            'newElementName' => 'required|string|max:255',
            'newElementInfoPrograma' => 'nullable|string',
            'newElementVerVideo' => 'nullable|string',
            'newElementDescargarApp' => 'nullable|string',
            'newElementCartilla' => 'nullable|string',
        ], [
            'newElementName.required' => 'El nombre del elemento es obligatorio.',
            'newElementName.max' => 'El nombre del elemento no puede exceder los 255 caracteres.',
        ]);
        
        $this->desplegables[$this->selectedDesplegableIndex]['elements'][] = [
            'id' => uniqid(),
            'name' => $this->newElementName,
            'infoPrograma' => $this->newElementInfoPrograma ?? '',
            'verVideo' => $this->newElementVerVideo ?? '',
            'descargarApp' => $this->newElementDescargarApp ?? '',
            'cartilla' => $this->newElementCartilla ?? '',
        ];
        
        $this->reset(['newElementName', 'newElementInfoPrograma', 'newElementVerVideo', 'newElementDescargarApp', 'newElementCartilla']);
        $this->hasChanges = true;
    }
    
    public function editElement($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        $this->editingElementIndex = $elementIndex;
        $element = $this->desplegables[$this->selectedDesplegableIndex]['elements'][$elementIndex];
        $this->editElementName = $element['name'];
        $this->editElementInfoPrograma = $element['infoPrograma'] ?? '';
        $this->editElementVerVideo = $element['verVideo'] ?? '';
        $this->editElementDescargarApp = $element['descargarApp'] ?? '';
        $this->editElementCartilla = $element['cartilla'] ?? '';
    }
    
    public function updateElement()
    {
        if ($this->editingElementIndex === null || $this->selectedDesplegableIndex === null) return;
        
        $this->validate([
            'editElementName' => 'required|string|max:255',
            'editElementInfoPrograma' => 'nullable|string',
            'editElementVerVideo' => 'nullable|string',
            'editElementDescargarApp' => 'nullable|string',
            'editElementCartilla' => 'nullable|string',
        ], [
            'editElementName.required' => 'El nombre del elemento es obligatorio.',
            'editElementName.max' => 'El nombre del elemento no puede exceder los 255 caracteres.',
        ]);
        
        $this->desplegables[$this->selectedDesplegableIndex]['elements'][$this->editingElementIndex] = [
            'id' => $this->desplegables[$this->selectedDesplegableIndex]['elements'][$this->editingElementIndex]['id'],
            'name' => $this->editElementName,
            'infoPrograma' => $this->editElementInfoPrograma,
            'verVideo' => $this->editElementVerVideo,
            'descargarApp' => $this->editElementDescargarApp,
            'cartilla' => $this->editElementCartilla,
        ];
        
        $this->reset(['editElementName', 'editElementInfoPrograma', 'editElementVerVideo', 'editElementDescargarApp', 'editElementCartilla', 'editingElementIndex']);
        $this->hasChanges = true;
    }
    
    public function removeElement($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        array_splice($this->desplegables[$this->selectedDesplegableIndex]['elements'], $elementIndex, 1);
        $this->hasChanges = true;
    }
    
    public function moveElementUp($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null || $elementIndex <= 0) return;
        
        $elements = &$this->desplegables[$this->selectedDesplegableIndex]['elements'];
        $temp = $elements[$elementIndex];
        $elements[$elementIndex] = $elements[$elementIndex - 1];
        $elements[$elementIndex - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveElementDown($elementIndex)
    {
        if ($this->selectedDesplegableIndex === null) return;
        
        $elements = &$this->desplegables[$this->selectedDesplegableIndex]['elements'];
        if ($elementIndex >= count($elements) - 1) return;
        
        $temp = $elements[$elementIndex];
        $elements[$elementIndex] = $elements[$elementIndex + 1];
        $elements[$elementIndex + 1] = $temp;
        
        $this->hasChanges = true;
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
    
    // Métodos para iconos Zajuna
    public function selectZajunaIconForNew($iconClass)
    {
        $this->newDesplegableZajunaIcon = $iconClass;
        $this->showZajunaIcons = false;
    }
    
    public function selectZajunaIconForEdit($iconClass)
    {
        $this->editDesplegableZajunaIcon = $iconClass;
        $this->showZajunaIcons = false;
    }
    
    public function clearZajunaIconForNew()
    {
        $this->newDesplegableZajunaIcon = null;
    }
    
    public function clearZajunaIconForEdit()
    {
        $this->editDesplegableZajunaIcon = null;
    }
    
    // Métodos para actualizar colores
    public function updateTitleBackgroundColor()
    {
        $this->hasChanges = true;
    }
    
    public function updateIconBackgroundColor()
    {
        $this->hasChanges = true;
    }
    
    public function updateBarBackgroundColor()
    {
        $this->hasChanges = true;
    }
    
    public function saveChanges()
    {
        $this->validate([
            'generalTitle' => 'required|string|max:255',
            'titleBackgroundColor' => 'required|string',
            'iconBackgroundColor' => 'required|string',
            'barBackgroundColor' => 'required|string',
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'generalTitle.required' => 'El título general es obligatorio.',
            'generalTitle.max' => 'El título general no puede exceder los 255 caracteres.',
            'titleBackgroundColor.required' => 'El color del título es obligatorio.',
            'iconBackgroundColor.required' => 'El color del icono es obligatorio.',
            'barBackgroundColor.required' => 'El color de la barra es obligatorio.',
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);
        
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'generalTitle' => $this->generalTitle,
            'titleBackgroundColor' => $this->titleBackgroundColor,
            'iconBackgroundColor' => $this->iconBackgroundColor,
            'barBackgroundColor' => $this->barBackgroundColor,
            'desplegables' => $this->desplegables,
            'colspan' => $this->colspan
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
            if (!empty($this->content['items'])) {
                $itemsCount = count($this->content['items']);
                $details = ' (' . $itemsCount . ' elemento' . ($itemsCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Campesena Desplegable{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Campesena Desplegable'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Campesena Desplegable',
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
        return view('livewire.dashboard.editor.elements.campesena-desplegable');
    }
} 