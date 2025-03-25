<?php

namespace App\Livewire;

use Livewire\Component;

class MenuManager extends Component
{
    public $menuItems = [];
    public $name;
    public $icon;
    public $background;
    public $iconBackground;
    public $hoverColor;
    public $url;
    public $editingIndex = null;
    public $previewMode = false;
    public $menuWidth = 'w-full'; // Valor por defecto

    public function togglePreview()
    {
        $this->previewMode = !$this->previewMode;
    }

    public function addItem()
    {
        if ($this->editingIndex !== null) {
            $this->menuItems[$this->editingIndex] = [
                'name' => $this->name,
                'icon' => $this->icon,
                'background' => $this->background,
                'iconBackground' => $this->iconBackground,
                'hoverColor' => $this->hoverColor ?? '#ffffff',
                'url' => $this->url ?? '#',
                'width' => $this->menuWidth,
            ];
            $this->editingIndex = null;
        } else {
            $this->menuItems[] = [
                'name' => $this->name,
                'icon' => $this->icon,
                'background' => $this->background,
                'iconBackground' => $this->iconBackground,
                'hoverColor' => $this->hoverColor ?? '#ffffff',
                'url' => $this->url ?? '#',
                'width' => $this->menuWidth,
            ];
        }

        $this->reset(['name', 'icon', 'background', 'iconBackground', 'hoverColor', 'url']);
    }

    public function editItem($index)
    {
        $this->name = $this->menuItems[$index]['name'];
        $this->icon = $this->menuItems[$index]['icon'];
        $this->background = $this->menuItems[$index]['background'];
        $this->iconBackground = $this->menuItems[$index]['iconBackground'];
        $this->hoverColor = $this->menuItems[$index]['hoverColor'] ?? '#ffffff';
        $this->url = $this->menuItems[$index]['url'] ?? '#';
        $this->menuWidth = $this->menuItems[$index]['width'] ?? 'w-full';
        $this->editingIndex = $index;
    }

    public function deleteItem($index)
    {
        unset($this->menuItems[$index]);
        $this->menuItems = array_values($this->menuItems);
    }

    public function setMenuWidth($width)
    {
        $this->menuWidth = $width;
    }

    public function render()
    {
        return view('livewire.menu-manager');
    }
}
