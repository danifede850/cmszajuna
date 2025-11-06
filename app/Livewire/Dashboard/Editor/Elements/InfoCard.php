<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class InfoCard extends Component
{
    public $content;
    public $parentId;
    public $pageId;
    
    // Propiedades para edición
    public $number;
    public $title;
    public $description;
    public $bgColor;
    public $textColor;
    public $backgroundColor;
    public $colspan;
    public $editingIndex = null;
    public $hasChanges = false;
    
    // Propiedades para iconos Zajuna
    public $selectedZajunaIcon = '';
    public $showZajunaIcons = false;
    
    // Propiedades para formato de texto
    public $titleSize = 'lg';
    public $titleWeight = 'bold';
    public $titleAlign = 'left';
    public $titleStyle = 'normal';
    public $titleDecoration = 'none';
    public $titleColor = '#04324d';
    public $titleLink = '';
    public $titleLinkTarget = '_self';
    public $descriptionSize = 'base';
    public $descriptionWeight = 'normal';
    public $descriptionAlign = 'left';
    public $descriptionStyle = 'normal';
    public $descriptionDecoration = 'none';
    public $descriptionColor = '#374151';
    public $descriptionLineHeight = 'relaxed';
    public $descriptionLink = '';
    public $descriptionLinkTarget = '_self';
    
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
        if (!isset($this->content['items']) || !is_array($this->content['items'])) {
            // Si no existen items, convertir el contenido actual al primer item
            if (isset($this->content['title']) || isset($this->content['number'])) {
                $this->content['items'] = [
                    [
                        'id' => uniqid(),
                        'number' => $this->content['number'] ?? '1',
                        'title' => $this->content['title'] ?? 'Material de apoyo',
                        'description' => $this->content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.',
                        'bgColor' => $this->content['bgColor'] ?? '#22c55e',
                        'textColor' => $this->content['textColor'] ?? '#ffffff',
                        'backgroundColor' => $this->content['backgroundColor'] ?? '#f3f4f6',
                    ]
                ];
            } else {
                $this->content['items'] = [];
            }
        }
        
        $this->content['icon'] = $this->content['icon'] ?? 'information-circle';
        $this->colspan = $this->content['colspan'] ?? 1;
        $this->content['padding'] = $this->content['padding'] ?? '20px';
        
        // Inicializar icono seleccionado de zajuna si es aplicable
        $this->selectedZajunaIcon = $this->content['selectedZajunaIcon'] ?? '';
    }
    
    public function selectZajunaIcon($iconName)
    {
        $this->selectedZajunaIcon = $iconName;
        $this->showZajunaIcons = false;
        $this->hasChanges = true;
    }
    
    public function clearZajunaIcon()
    {
        $this->selectedZajunaIcon = '';
        $this->hasChanges = true;
    }
    
    public function addItem()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bgColor' => 'required|string',
            'textColor' => 'required|string',
            'backgroundColor' => 'required|string',
            'titleLink' => 'nullable|string',
            'titleLinkTarget' => 'nullable|string|in:_self,_blank',
            'descriptionLink' => 'nullable|string',
            'descriptionLinkTarget' => 'nullable|string|in:_self,_blank',
        ];
        
        // El número es requerido solo si no hay icono seleccionado
        if (empty($this->selectedZajunaIcon)) {
            $rules['number'] = 'required|string|max:3';
        } else {
            $rules['number'] = 'nullable|string|max:3';
        }
        
        $this->validate($rules);
        
        $this->content['items'][] = [
            'id' => uniqid(),
            'number' => $this->selectedZajunaIcon ? '' : $this->number, // Solo guardar número si no hay icono
            'title' => $this->title,
            'description' => $this->description,
            'bgColor' => $this->bgColor,
            'textColor' => $this->textColor,
            'backgroundColor' => $this->backgroundColor,
            'selectedZajunaIcon' => $this->selectedZajunaIcon, // Agregar icono seleccionado
            'titleLink' => $this->titleLink,
            'titleLinkTarget' => $this->titleLinkTarget,
            'descriptionLink' => $this->descriptionLink,
            'descriptionLinkTarget' => $this->descriptionLinkTarget,
        ];
        
        $this->reset(['number', 'title', 'description', 'bgColor', 'textColor', 'backgroundColor', 'titleLink', 'titleLinkTarget', 'descriptionLink', 'descriptionLinkTarget']);
        $this->resetToDefaults();
        $this->hasChanges = true;
    }
    
    public function editItem($index)
    {
        $this->editingIndex = $index;
        $item = $this->content['items'][$index];
        $this->number = $item['number'] ?? '1';
        $this->title = $item['title'] ?? 'Material de apoyo';
        $this->description = $item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.';
        $this->bgColor = $item['bgColor'] ?? '#22c55e';
        $this->textColor = $item['textColor'] ?? '#ffffff';
        $this->backgroundColor = $item['backgroundColor'] ?? '#f3f4f6';
        $this->selectedZajunaIcon = $item['selectedZajunaIcon'] ?? ''; // Cargar icono seleccionado
        $this->titleLink = $item['titleLink'] ?? '';
        $this->titleLinkTarget = $item['titleLinkTarget'] ?? '_self';
        $this->descriptionLink = $item['descriptionLink'] ?? '';
        $this->descriptionLinkTarget = $item['descriptionLinkTarget'] ?? '_self';
    }
    
    public function updateItem()
    {
        if ($this->editingIndex === null) return;
        
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'bgColor' => 'required|string',
            'textColor' => 'required|string',
            'backgroundColor' => 'required|string',
            'titleLink' => 'nullable|string',
            'titleLinkTarget' => 'nullable|string|in:_self,_blank',
            'descriptionLink' => 'nullable|string',
            'descriptionLinkTarget' => 'nullable|string|in:_self,_blank',
        ];
        
        // El número es requerido solo si no hay icono seleccionado
        if (empty($this->selectedZajunaIcon)) {
            $rules['number'] = 'required|string|max:3';
        } else {
            $rules['number'] = 'nullable|string|max:3';
        }
        
        $this->validate($rules);
        
        $item = &$this->content['items'][$this->editingIndex];
        $item['number'] = $this->selectedZajunaIcon ? '' : $this->number; // Solo guardar número si no hay icono
        $item['title'] = $this->title;
        $item['description'] = $this->description;
        $item['bgColor'] = $this->bgColor;
        $item['textColor'] = $this->textColor;
        $item['backgroundColor'] = $this->backgroundColor;
        $item['selectedZajunaIcon'] = $this->selectedZajunaIcon; // Guardar icono seleccionado
        $item['titleLink'] = $this->titleLink;
        $item['titleLinkTarget'] = $this->titleLinkTarget;
        $item['descriptionLink'] = $this->descriptionLink;
        $item['descriptionLinkTarget'] = $this->descriptionLinkTarget;
        
        $this->reset(['number', 'title', 'description', 'bgColor', 'textColor', 'backgroundColor', 'editingIndex', 'titleLink', 'titleLinkTarget', 'descriptionLink', 'descriptionLinkTarget']);
        $this->resetToDefaults();
        $this->hasChanges = true;
    }
    
    public function removeItem($index)
    {
        array_splice($this->content['items'], $index, 1);
        $this->hasChanges = true;
    }
    
    public function moveItemUp($index)
    {
        if ($index <= 0) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index - 1];
        $this->content['items'][$index - 1] = $temp;
        
        $this->hasChanges = true;
    }
    
    public function moveItemDown($index)
    {
        if ($index >= count($this->content['items']) - 1) return;
        
        $temp = $this->content['items'][$index];
        $this->content['items'][$index] = $this->content['items'][$index + 1];
        $this->content['items'][$index + 1] = $temp;
        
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
    
    public function resetToDefaults()
    {
        $this->number = '1';
        $this->title = 'Material de apoyo';
        $this->description = 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.';
        $this->bgColor = '#22c55e';
        $this->textColor = '#ffffff';
        $this->backgroundColor = '#f3f4f6';
        $this->selectedZajunaIcon = ''; // Limpiar icono seleccionado
        $this->titleLink = '';
        $this->titleLinkTarget = '_self';
        $this->descriptionLink = '';
        $this->descriptionLinkTarget = '_self';
    }
    
    /**
     * Aplica un preset de colores coordinados
     */
    public function applyColorPreset($preset)
    {
        $presets = [
            'green' => [
                'bgColor' => '#22c55e',
                'textColor' => '#ffffff',
                'backgroundColor' => '#f0fdf4'
            ],
            'blue' => [
                'bgColor' => '#3b82f6',
                'textColor' => '#ffffff',
                'backgroundColor' => '#eff6ff'
            ],
            'red' => [
                'bgColor' => '#ef4444',
                'textColor' => '#ffffff',
                'backgroundColor' => '#fef2f2'
            ],
            'orange' => [
                'bgColor' => '#f59e0b',
                'textColor' => '#ffffff',
                'backgroundColor' => '#fffbeb'
            ],
            'purple' => [
                'bgColor' => '#8b5cf6',
                'textColor' => '#ffffff',
                'backgroundColor' => '#faf5ff'
            ],
            'cyan' => [
                'bgColor' => '#06b6d4',
                'textColor' => '#ffffff',
                'backgroundColor' => '#ecfeff'
            ]
        ];
        
        if (isset($presets[$preset])) {
            $this->bgColor = $presets[$preset]['bgColor'];
            $this->textColor = $presets[$preset]['textColor'];
            $this->backgroundColor = $presets[$preset]['backgroundColor'];
            $this->hasChanges = true;
            
            // Forzar la actualización de la vista
            $this->dispatch('$refresh');
        }
    }
    
    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'items' => $this->content['items'], 
            'colspan' => $this->colspan,
            'selectedZajunaIcon' => $this->selectedZajunaIcon,
            'padding' => $this->content['padding'] ?? '20px'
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
            if (!empty($this->content['items']) && count($this->content['items']) > 0) {
                $itemsCount = count($this->content['items']);
                $details = ' (' . $itemsCount . ' elemento' . ($itemsCount != 1 ? 's' : '') . ')';
            }
            
            $description = "modificó el componente Tarjeta Informativa{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Tarjeta Informativa'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Tarjeta Informativa',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }
    
    public function updated($propertyName)
    {
        if ($propertyName !== 'showZajunaIcons') {
            $this->hasChanges = true;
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
        return view('livewire.dashboard.editor.elements.info-card');
    }
} 