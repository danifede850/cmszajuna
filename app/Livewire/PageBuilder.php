<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class PageBuilder extends Component
{
    public $page;
    public $pageData;

    public function mount()
    {
        $this->pageData = is_array($this->page->view) ? [...$this->page->view] : [];
    }

    public function addSection()
    {
        $newSection = [
            'id' => uniqid(),
            'type' => 'section',
            'columns' => 1,
            'colspan' => 1,
            'data' => []
        ];

        $this->pageData = array_values([...$this->pageData, $newSection]);
    }

    #[On('section-updated')]
    public function handleSectionUpdate($data)
    {

        // Buscamos dentro de pageData el elemento que tenga el id igual a $data['id'] y reemplazamos el data de la sección con el data de $data
        $this->pageData = array_map(function ($section) use ($data) {
            if ($section['id'] === $data['id']) {
                $section['data'] = $data['data'];
                return $data;
            } else {
                if (isset($section['data']) && is_array($section['data'])) {
                    $section['data'] = $this->recursiveUpdate($section['data'], $data);
                }
            }
            return $section;
        }, $this->pageData);
    }

    private function recursiveUpdate($sections, $newData)
    {
        return array_map(function ($section) use ($newData) {
            if ($section['id'] === $newData['id']) {
                return $newData;
            }
            if (isset($section['data']) && is_array($section['data'])) {
                $section['data'] = $this->recursiveUpdate($section['data'], $newData);
            }
            return $section;
        }, $sections);
    }


    #[On('delete-section')]
    public function deleteSection($sectionId)
    {
        // Buscamos dentro de pageData el elemento que tenga id igual a sectionId y lo eliminamos
        $this->pageData = array_values(array_filter($this->pageData, function ($section) use ($sectionId) {
            return $section['id'] !== $sectionId;
        }));

        $this->dispatch('showToastMessage', [
            'text' => 'Sección eliminada correctamente',
            'variant' => 'success',
            'duration' => 3000
        ]);
    }

    public function render()
    {
        return view('livewire.page-builder')->with([
            'sections' => collect($this->pageData)->values()
        ]);
    }
}
