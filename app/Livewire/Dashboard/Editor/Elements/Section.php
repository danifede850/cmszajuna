<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Section extends Component
{
    public $content;
    public $showSectionBg;
    public $sectionBgColor;
    public $sectionBorderRadius;
    public $sectionPadding;
    public $colspan;

    public $parentId;
    public $pageId;

    public function mount()
    {
        $this->content['columns'] = $this->content['columns'] ?? 1;
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
        $this->colspan = $this->content['colspan'];
        $this->showSectionBg = $this->content['showSectionBg'] ?? false;
        $this->sectionBgColor = $this->content['sectionBgColor'] ?? '#f8f9fa';
        $this->sectionBorderRadius = $this->content['sectionBorderRadius'] ?? '12px';
        $this->sectionPadding = $this->content['sectionPadding'] ?? '20px';
    }
    
    public function updatedShowSectionBg()
    {
        $this->content['showSectionBg'] = $this->showSectionBg;
    }
    
    public function updateSectionConfig()
    {
        // Validar campos obligatorios
        $this->validate([
            'content.columns' => 'required|integer|min:1|max:12',
            'content.colspan' => 'required|integer|min:1|max:12',
            'sectionBgColor' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'sectionBorderRadius' => 'nullable|string|max:20',
            'sectionPadding' => 'nullable|string|max:20',
        ], [
            'content.columns.required' => 'El número de columnas es obligatorio.',
            'content.columns.integer' => 'El número de columnas debe ser un número entero.',
            'content.columns.min' => 'El número mínimo de columnas es 1.',
            'content.columns.max' => 'El número máximo de columnas es 12.',
            'content.colspan.required' => 'El ancho de columna es obligatorio.',
            'content.colspan.integer' => 'El ancho debe ser un número entero.',
            'content.colspan.min' => 'El ancho mínimo es 1 columna.',
            'content.colspan.max' => 'El ancho máximo es 12 columnas.',
            'sectionBgColor.regex' => 'El color de fondo debe ser un código hexadecimal válido.',
            'sectionBorderRadius.max' => 'El radio del borde no puede exceder los 20 caracteres.',
            'sectionPadding.max' => 'El padding no puede exceder los 20 caracteres.',
        ]);

        $this->content['showSectionBg'] = $this->showSectionBg;
        $this->content['sectionBgColor'] = $this->sectionBgColor;
        $this->content['sectionBorderRadius'] = $this->sectionBorderRadius;
        $this->content['sectionPadding'] = $this->sectionPadding;
    }
    
    public function updateColspan()
    {
        // Validar que el colspan no exceda las columnas de la sección padre
        $maxColspan = $this->getMaxColspanFromParent();
        
        if ($this->colspan < 1) $this->colspan = 1;
        if ($this->colspan > $maxColspan) {
            $this->colspan = $maxColspan;
            session()->flash('colspan-warning', "El ancho se ha limitado a {$maxColspan} columnas para evitar desbordamiento en la sección padre.");
        }
        
        $this->content['colspan'] = $this->colspan;
    }
    
    public function getMaxColspanFromParent()
    {
        // Si no hay parentId, retornar 12 (el máximo)
        if (!$this->parentId) {
            return 12;
        }
        
        // Obtener la página actual
        try {
            $page = \App\Models\Page::find($this->pageId);
            if (!$page) {
                return 12;
            }
            
            $content = $page->content;
            $parentSection = $this->findParentSection($content, $this->parentId);
            
            if ($parentSection && isset($parentSection['columns'])) {
                return (int) $parentSection['columns'];
            }
        } catch (\Exception $e) {
            \Log::warning('Error al obtener columnas del padre: ' . $e->getMessage());
        }
        
        return 12;
    }
    
    private function findParentSection($content, $parentId)
    {
        foreach ($content as $item) {
            if ($item['id'] == $parentId && $item['type'] === 'section') {
                return $item;
            }
            
            // Buscar recursivamente en elementos anidados
            if (isset($item['data']) && is_array($item['data'])) {
                $found = $this->findParentSection($item['data'], $parentId);
                if ($found) {
                    return $found;
                }
            }
        }
        
        return null;
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.section');
    }
}
