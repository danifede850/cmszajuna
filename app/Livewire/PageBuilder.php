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
    public function handleSectionUpdate($event)
    {
        $parentId = $event['parentId'];
        $data = $event['data'];
        
        $this->pageData = $this->findAndUpdateSection(
            $this->pageData, 
            $parentId, 
            $data
        );
    }

    private function findAndUpdateSection($sections, $parentId, $newData)
    {
        $updated = false;
        
        foreach ($sections as $key => $section) {
            if ($section['id'] === $parentId) {
                $sections[$key] = $newData;
                $updated = true;
                break;
            }
            
            if (!empty($section['data'])) {
                $sections[$key]['data'] = $this->findAndUpdateSection($section['data'], $parentId, $newData);
                
                // Si se actualizó en un nivel más profundo, marcamos como actualizado
                if ($sections[$key]['data'] !== $section['data']) {
                    $updated = true;
                }
            }
        }
        return $sections;
    }
    


    //public function handleSectionUpdate($payload)
    //{
    //    $this->pageData = $this->findAndUpdateSection(
    //        $this->pageData, 
    //        $payload['sectionId'], 
    //        $payload['newData']
    //    );
    //    
    //    $this->savePage();
    //    
    //    $this->dispatch('showToastMessage', [
    //        'text' => 'Sección actualizada correctamente',
    //        'variant' => 'success',
    //        'duration' => 3000
    //    ]);
    //}
    //
    //private function findAndUpdateSection($data, $sectionId, $newData)
    //{
    //    $updated = false;
    //    
    //    foreach ($data as $key => $section) {
    //        if ($section['id'] === $sectionId) {
    //            $data[$key] = $newData;
    //            $updated = true;
    //            break;
    //        }
    //        
    //        if (!empty($section['data'])) {
    //            $updatedData = $this->findAndUpdateSection($section['data'], $sectionId, $newData);
    //            if ($updatedData !== $section['data']) {
    //                $data[$key]['data'] = $updatedData;
    //                $updated = true;
    //            }
    //        }   
    //    }
//
    //    return $data;
    //}

    #[On('delete-section')]
    public function deleteSection($sectionId)
    {
        // Buscamos dentro de pageData el elemento que tenga id igual a sectionId y lo eliminamos
        $this->pageData = array_values(array_filter($this->pageData, function($section) use ($sectionId) {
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
