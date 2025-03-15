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
        $this->savePage();
    }

    private function savePage()
    {
        $this->page->view = $this->pageData;
        $this->page->save();
    }

    #[On('section-updated')]
    public function handleSectionUpdate($parentId, $data)
    {
        $this->pageData = $this->findAndUpdateSection(
            $this->pageData, 
            $parentId, 
            $data
        );
    }

    private function findAndUpdateSection($data, $parentId, $newData)
    {
        $updated = false;
        
        foreach ($data as $key => $section) {
            if ($section['id'] === $parentId) {
                $data[$key] = $newData;
                $updated = true;
                break;
            }
            
            if (!empty($section['data'])) {
                $data[$key]['data'] = $this->findAndUpdateSection($section['data'], $parentId, $newData);
                
                // Si se actualizó en un nivel más profundo, marcamos como actualizado
                if ($data[$key]['data'] !== $section['data']) {
                    $updated = true;
                }
            }
        }
        return $data;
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

        $this->savePage();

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
