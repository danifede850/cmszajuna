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

    public $parentId;
    public $pageId;

    public function mount()
    {
        $this->content['columns'] = $this->content['columns'] ?? 1;
        $this->content['colspan'] = $this->content['colspan'] ?? 1;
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
        $this->content['showSectionBg'] = $this->showSectionBg;
        $this->content['sectionBgColor'] = $this->sectionBgColor;
        $this->content['sectionBorderRadius'] = $this->sectionBorderRadius;
        $this->content['sectionPadding'] = $this->sectionPadding;
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.section');
    }
}
