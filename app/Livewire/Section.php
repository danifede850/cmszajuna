<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
class Section extends Component
{
    public $data;

    public $parentId;

    public function addSubSection()
    {
        $newSection = [
            'id' => uniqid(),
            'type' => 'section',
            'columns' => 1,
            'colspan' => 1,
            'data' => []
        ];

        $this->data['data'] = array_values([...($this->data['data'] ?? []), $newSection]);

        // Usar el método updateData para emitir el evento
        $this->updateData($this->data);

        $this->dispatch('showToastMessage', [
            'text' => 'Sección agregada correctamente',
            'variant' => 'success',
            'duration' => 3000
        ]);
    }

    #[On('delete-data.{data.id}')]
    public function deleteData($sectionId)
    {
        $this->data['data'] = array_values(array_filter($this->data['data'], function ($section) use ($sectionId) {
            return $section['id'] !== $sectionId;
        }));

        $this->updateData($this->data);

        $this->dispatch('showToastMessage', [
            'text' => 'Sección eliminada correctamente',
            'variant' => 'success',
            'duration' => 3000
        ]);
    }

    /**
     * Solicita la eliminación de esta sección
     * Este método se ejecuta en el componente HIJO que desea ser eliminado
     */
    public function delete()
    {
        $this->modal('delete-section-' . $this->data['id'])->close();
        // Verificar que este componente tenga un padre definido
        if (!$this->parentId) {
            $this->dispatch('delete-section', $sectionId = $this->data['id']);
            $this->updateData();
        }

        // Emitir evento específico para el padre
        // El nombre del evento incluye el ID del padre para que solo él lo escuche
        // El parámetro es el ID de este componente para que el padre sepa cuál eliminar
        $this->dispatch("delete-data.{$this->parentId}", sectionId: $this->data['id']);

    }

    public function updateData()
    {
        $this->dispatch('section-updated', $this->data);
    }


    public function render()
    {
        return view('livewire.section')->with([
            'subsections' => collect($this->data['data'] ?? [])->values()
        ]);
    }
}
