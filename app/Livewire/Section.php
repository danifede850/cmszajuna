<?php

namespace App\Livewire;

use Livewire\Component;
// use Livewire\Attributes\On;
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

        $this->dispatch('section-updated', [
            'sectionId' => $this->data['id'],
            'newData' => $this->data
        ]);

    }

    /**
     * Define los eventos que este componente escuchará
     * 
     * Para componentes padres: Escucha eventos de eliminación específicos
     * dirigidos a este componente usando su ID único
     */
    public function getListeners()
    {
        // Si no es un componente padre (no tiene ID), no necesita escuchar
        if (!isset($this->data['id'])) {
            return [];
        }
        
        // Escuchar evento específico de eliminación dirigido a este componente
        return [
            "delete-data.{$this->data['id']}" => 'deleteData',
        ];
    }

    /**
     * Elimina una subsección específica basada en su ID
     * Este método se ejecuta en el componente PADRE cuando un HIJO solicita ser eliminado
     *
     * @param string $sectionId ID del componente hijo que debe ser eliminado
     */
    public function deleteData($sectionId)
    {
        // Verificar que tengamos datos válidos para operar
        if (!isset($this->data['data']) || !is_array($this->data['data'])) {
            return;
        }
        
        // Número de elementos antes de la eliminación para verificación
        $countBefore = count($this->data['data']);
        
        // Filtrar la sección específica que debe ser eliminada
        $this->data['data'] = array_filter($this->data['data'], function($section) use ($sectionId) {
            return $section['id'] !== $sectionId;
        });
        
        // Verificar si realmente se eliminó algún elemento
        $countAfter = count($this->data['data']);
        
        // Solo continuar si realmente se eliminó algo
        if ($countBefore > $countAfter) {
            // Reindexar el array para mantener índices consecutivos
            $this->data['data'] = array_values($this->data['data']);
            
            // Mostrar notificación de éxito
            $this->dispatch('showToastMessage', [
                'text' => 'Sección eliminada correctamente',
                'variant' => 'success',
                'duration' => 3000
            ]);
    
            // Notificar que la sección fue actualizada
            $this->dispatch('section-updated', [
                'sectionId' => $this->data['id'],
                'newData' => $this->data
            ]);
        }
    }

    /**
     * Solicita la eliminación de esta sección
     * Este método se ejecuta en el componente HIJO que desea ser eliminado
     */
    public function delete()
    {
        // Verificar que este componente tenga un padre definido
        if (!$this->parentId) {
            // Si no hay padre, no hay quien procese la eliminación
            $this->dispatch('showToastMessage', [
                'text' => 'Sección eliminada correctamente',
                'variant' => 'success',
                'duration' => 3000
            ]);
            
            $this->dispatch('delete-section', $this->data['id']);
            $this->dispatch('section-updated', [
                'sectionId' => $this->data['id'],
                'newData' => $this->data
            ]);
        }
        
        // Emitir evento específico para el padre
        // El nombre del evento incluye el ID del padre para que solo él lo escuche
        // El parámetro es el ID de este componente para que el padre sepa cuál eliminar
        $this->dispatch("delete-data.{$this->parentId}", $this->data['id']);
        
        // Cerrar modal si existe
        if (method_exists($this, 'modal')) {
            $this->modal('delete-section-' . $this->data['id'])->close();
        }
    }

    public function updateData()
    {
        $this->dispatch('section-updated', [
            'sectionId' => $this->data['id'],
            'newData' => $this->data
        ]);
    }

    
    public function render()
    {
        return view('livewire.section')->with([
            'subsections' => collect($this->data['data'] ?? [])->values()
        ]);
    }
}
