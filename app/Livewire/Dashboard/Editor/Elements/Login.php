<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Login extends Component
{
    public $content;
    public $parentId;
    public $pageId;
    public $loginAdmin = false;
    public $isCAP = false;
    public $colspan;
    public $redes = [
        [
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/zajunacollege/',
            'image' => 'https://zajuna.sena.edu.co/img/icons/instagram-icon.svg',
        ],
        [
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/channel/UCnqQbO3sYhPmZpQ4Qw0w6xg',
            'image' => 'https://zajuna.sena.edu.co/img/icons/youtube-icon.svg',
        ],
        [
            'name' => 'Twitter',
            'url' => 'https://twitter.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/x-icon.svg',
        ],
    ];

    public function mount($content = [])
    {
        $this->content = $content;
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->isCAP = request()->url() === 'https://caplms.sena.edu.co/';
        if ($this->isCAP) {
            $this->loginAdmin = true;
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

    public function saveChanges()
    {
        // Validar campos obligatorios
        $this->validate([
            'colspan' => 'required|integer|min:1|max:12',
        ], [
            'colspan.required' => 'El ancho de columna es obligatorio.',
            'colspan.integer' => 'El ancho debe ser un número entero.',
            'colspan.min' => 'El ancho mínimo es 1 columna.',
            'colspan.max' => 'El ancho máximo es 12 columnas.',
        ]);

        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'colspan' => $this->colspan,
            'loginAdmin' => $this->loginAdmin,
            'isCAP' => $this->isCAP,
            'redes' => $this->redes
        ]);
        
        // Registrar actividad granular
        $this->logComponentActivity();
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
            if (!empty($this->title)) {
                $details = ': "' . $this->title . '"';
            }
            
            $description = "modificó el componente Login{$details}";
            
            // Registrar la actividad
            \App\Models\PageActivity::create([
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'page_id' => $pageId,
                'action_type' => 'element_edited',
                'section_name' => 'Principal',
                'components_used' => ['Login'],
                'description' => $description,
                'details' => [
                    'element_type' => 'Login',
                    'action' => 'modificado',
                    'details' => $details,
                    'granular' => true
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al registrar actividad granular: ' . $e->getMessage());
        }
    }

    public function toggleLogin()
    {
        $this->loginAdmin = !$this->loginAdmin;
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
        return view('livewire.dashboard.editor.elements.login');
    }
}
