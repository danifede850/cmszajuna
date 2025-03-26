<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Livewire\Attributes\On;
use Flux\Flux;

class EditorBody extends Component
{
    public $page = [];

    //Esta funcion debe ser un evento

    #[On('addContent')]
    public function addContent($item, $parentId)
    {
        // Inicializar $page como un arreglo si es null
        if ($this->page === null) {
            $this->page = [];
        }

        // Asignar ID único al nuevo elemento
        $item['id'] = uniqid();

        // Si no se proporciona data, inicializarlo como array vacío
        if (!isset($item['data'])) {
            $item['data'] = [];
        }

        // Si existe parentId, buscar el elemento padre y agregar a su data
        if ($parentId) {
            $found = false;
            $this->updateParentItemData($parentId, $item, $found);
            
            if ($found) {
                $this->dispatch('showToastMessage', ['text' => 'Contenido anidado agregado correctamente', 'duration' => 3000]);
            } else {
                // Elemento padre no encontrado
                $this->dispatch('showToastMessage', ['text' => 'Error: Elemento padre no encontrado', 'duration' => 3000]);
                return;
            }
        } else {
            // Agregar al nivel raíz
            $this->page[] = $item;
            $this->dispatch('showToastMessage', ['text' => 'Contenido agregado correctamente', 'duration' => 3000]);
        }

        // Cerrar el modal
        Flux::modal('add-content-' . $parentId)->close();
    }


    /**
     * Busca recursivamente un elemento por su ID en la estructura anidada
     * 
     * @param string $parentId ID del elemento a buscar
     * @param array &$items Array donde buscar (opcional, por defecto $this->page)
     * @return array|null El elemento encontrado o null si no existe
     */
    public function searchParentId($parentId, &$items = null)
    {
        // Si no se proporciona items, usar $this->page
        if ($items === null) {
            $items = &$this->page;
        }

        // Recorrer todos los elementos del nivel actual
        foreach ($items as &$item) {
            // Si encontramos el ID, devolver referencia al elemento
            if ($item['id'] === $parentId) {
                return $item;
            }

            // Si el elemento tiene hijos en 'data', buscar recursivamente
            if (isset($item['data']) && is_array($item['data'])) {
                $found = $this->searchParentId($parentId, $item['data']);
                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }
    
    /**
     * Actualiza la estructura de datos añadiendo un nuevo item al elemento padre
     * 
     * @param string $parentId ID del elemento padre
     * @param array $newItem Nuevo elemento a añadir
     * @param bool &$found Indica si se encontró el elemento padre
     * @param array &$items Array donde buscar (opcional, por defecto $this->page)
     * @return void
     */
    private function updateParentItemData($parentId, $newItem, &$found, &$items = null)
    {
        // Si no se proporciona items, usar $this->page
        if ($items === null) {
            $items = &$this->page;
        }
        
        // Recorrer todos los elementos del nivel actual
        foreach ($items as &$item) {
            // Si encontramos el ID, añadir el nuevo elemento
            if ($item['id'] === $parentId) {
                if (!isset($item['data'])) {
                    $item['data'] = [];
                }
                $item['data'][] = $newItem;
                $found = true;
                return;
            }
            
            // Si el elemento tiene hijos en 'data', buscar recursivamente
            if (isset($item['data']) && is_array($item['data'])) {
                $this->updateParentItemData($parentId, $newItem, $found, $item['data']);
                if ($found) {
                    return;
                }
            }
        }
    }

    // Método para limpiar la página y el localStorage
    public function clearPage()
    {
        $this->page = [];
        $this->dispatch('clearLocalStorage');
    }

    public function render()
    {
        return view('livewire.dashboard.editor-body');
    }
}
