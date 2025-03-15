<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Page;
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
    public function handleSectionUpdate($payload)
    {
        $this->pageData = $this->findAndUpdateSection(
            $this->pageData, 
            $payload['sectionId'], 
            $payload['newData']
        );
    }
    
    private function findAndUpdateSection($data, $sectionId, $newData)
    {
        $updated = false;
        
        foreach ($data as $key => $section) {
            if ($section['id'] === $sectionId) {
                $data[$key] = $newData;
                $updated = true;
                break;
            }
            
            if (!empty($section['data'])) {
                $updatedData = $this->findAndUpdateSection($section['data'], $sectionId, $newData);
                if ($updatedData !== $section['data']) {
                    $data[$key]['data'] = $updatedData;
                    $updated = true;
                }
            }   
        }

        return $data;
    }

    #[On('delete-section')]
    public function deleteSection($sectionId)
    {
        //Eliminamos la sección de la página dentro de data de pageData
        $this->pageData = array_filter($this->pageData, function($section) use ($sectionId) {
            return $section['id'] !== $sectionId;
        });

        $this->dispatch('showToastMessage', [
            'text' => 'Sección eliminada correctamente',
            'variant' => 'success',
            'duration' => 3000
        ]);

        if (count($this->pageData) === 0) {
            $this->pageData = [];
        }
    }

    public function render()
    {
        return view('livewire.page-builder')->with([
            'sections' => collect($this->pageData)->values()
        ]);
    }
}
