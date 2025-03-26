<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class AddContentButton extends Component
{
    public array $content = [
        ["label" => "Sección", "type" => "section", "icon" => "layout-panel-top", "data" => [
            "type" => "section",
            "columns" => 1,
            "colspan" => 1,
            "data" => [],
        ]],
        ["label" => "Menú", "type" => "menu", "icon" => "", "data" => []],
        ["label" => "Slider", "type" => "slider", "icon" => "", "data" => []],
    ];

    public $parentId;

    public function addContent($type)
    {   
        //necesito mostrar la data del content segun el $type pero solo necesito la data
        $item = array_filter($this->content, function($item) use ($type) {
            return $item['type'] === $type;
        });
        
        $this->dispatch('addContent', item: $item[0]['data'], parentId: $this->parentId);
    }

    public function render()
    {
        return view('livewire.dashboard.add-content-button');
    }
}
