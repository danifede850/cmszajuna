<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;
use Livewire\Attributes\On;

class PlaylistVideos extends Component
{
    public $content;
    public $searchTerm = '';
    public $filteredVideos = [];
    public $currentUserType = null; // Pestaña activa del manual
    public $availableUserTypes = []; // Pestañas disponibles del manual
    public $showUncategorizedVideos = false; // Controlar si mostrar videos sin categoría
    
    // Propiedades para paginación
    public $currentPage = 1;
    public $videosPerPage = 9; // 3 filas x 3 videos = 9 videos por página
    public $totalPages = 1;
    public $paginatedVideos = [];

    public function mount()
    {
        // Inicializar contenido por defecto si no existe
        if (!isset($this->content['videos']) || !is_array($this->content['videos'])) {
            $this->content['videos'] = [];
        }
        
        if (!isset($this->content['title'])) {
            $this->content['title'] = 'Lista de Reproducción';
        }
        
        // Inicializar categorías disponibles desde el contenido
        $this->availableUserTypes = $this->content['availableUserTypes'] ?? [];
        
        // Detectar categorías automáticamente si no hay configuradas
        if (empty($this->availableUserTypes)) {
            $this->availableUserTypes = $this->detectCategoriesFromVideos();
        }
        
        // NO asignar currentUserType por defecto - dejar que muestre todos los videos
        $this->currentUserType = $this->content['userType'] ?? null;
        
        $this->filterVideos();
    }

    public function hydrate()
    {
        // Solo filtrar videos sin emitir eventos
        $this->filterVideos();
    }

    public function updatedSearchTerm()
    {
        $this->currentPage = 1; // Resetear a primera página cuando se busque
        $this->filterVideos();
    }

    public function goToPage($page)
    {
        if ($page >= 1 && $page <= $this->totalPages) {
            $this->currentPage = $page;
            $this->paginateVideos();
        }
    }

    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
            $this->paginateVideos();
        }
    }

    public function nextPage()
    {
        if ($this->currentPage < $this->totalPages) {
            $this->currentPage++;
            $this->paginateVideos();
        }
    }

    #[On('manual-tab-changed')]
    public function handleManualTabChange($activeTabIndex = null, $activeTabLabel = null, $activeTabValue = null, $availableTabs = [])
    {
        // Actualizar las pestañas disponibles
        $this->availableUserTypes = $availableTabs ?? [];
        
        // Cambiar el tipo de usuario activo basado en la pestaña del manual
        $this->currentUserType = $activeTabValue ?? $activeTabLabel ?? '';
        $this->currentPage = 1; // Resetear a primera página
        $this->filterVideos();
        
        // Limpiar búsqueda al cambiar de pestaña
        $this->searchTerm = '';
    }

    #[On('manual-tabs-updated')]
    public function handleManualTabsUpdate($availableTabs = [])
    {
        // Actualizar las pestañas disponibles
        $this->availableUserTypes = $availableTabs ?? [];
        
        // Si hay pestañas pero no hay tipo activo, no filtrar
        if (!empty($this->availableUserTypes) && empty($this->currentUserType)) {
            // Dejar currentUserType vacío para mostrar todos los videos hasta que se seleccione una pestaña
        }
        
        $this->filterVideos();
    }

    public function filterVideos()
    {
        $videos = $this->content['videos'] ?? [];
        
        // Si no hay tipo de usuario seleccionado O si no hay manual vinculado, mostrar todos
        if (empty($this->currentUserType) || empty($this->availableUserTypes)) {
            $this->filteredVideos = $this->sortVideosByCategory($videos);
        } else {
            // Filtrar por tipo de usuario (pestaña del manual) primero
            $videosByUserType = array_filter($videos, function($video) {
                return ($video['userType'] ?? '') === $this->currentUserType;
            });
            
            // Si se quiere mostrar videos sin categoría, mostrar SOLO esos videos
            if ($this->showUncategorizedVideos) {
                $videosByUserType = array_filter($videos, function($video) {
                    return empty($video['userType'] ?? '');
                });
            }
            
            // Luego filtrar por término de búsqueda si existe
            if (empty($this->searchTerm)) {
                $this->filteredVideos = $videosByUserType;
            } else {
                $this->filteredVideos = array_filter($videosByUserType, function($video) {
                    $searchLower = strtolower($this->searchTerm);
                    return str_contains(strtolower($video['title'] ?? ''), $searchLower) ||
                           str_contains(strtolower($video['description'] ?? ''), $searchLower);
                });
            }
            
            // Si no hay videos en la categoría seleccionada, mostrar todos los videos
            if (empty($this->filteredVideos)) {
                $this->filteredVideos = $this->sortVideosByCategory($videos);
            }
        }
        
        // Aplicar búsqueda también a todos los videos si no hay filtro de usuario
        if (empty($this->currentUserType) && !empty($this->searchTerm)) {
            $this->filteredVideos = array_filter($videos, function($video) {
                $searchLower = strtolower($this->searchTerm);
                return str_contains(strtolower($video['title'] ?? ''), $searchLower) ||
                       str_contains(strtolower($video['description'] ?? ''), $searchLower);
            });
        }
        
        // Calcular paginación
        $this->calculatePagination();
        $this->paginateVideos();
    }

    private function calculatePagination()
    {
        $totalVideos = count($this->filteredVideos);
        $this->totalPages = max(1, ceil($totalVideos / $this->videosPerPage));
        
        // Asegurar que currentPage esté dentro del rango válido
        if ($this->currentPage > $this->totalPages) {
            $this->currentPage = $this->totalPages;
        }
    }

    private function paginateVideos()
    {
        $startIndex = ($this->currentPage - 1) * $this->videosPerPage;
        $this->paginatedVideos = array_slice($this->filteredVideos, $startIndex, $this->videosPerPage);
    }

    public function getYoutubeId($url)
    {
        // Extraer ID de YouTube de diferentes formatos de URL
        if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $url, $matches)) {
            return $matches[1];
        }
        if (preg_match('/youtu\.be\/([^?]+)/', $url, $matches)) {
            return $matches[1];
        }
        if (preg_match('/youtube\.com\/embed\/([^?]+)/', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }

    public function getThumbnail($url)
    {
        $youtubeId = $this->getYoutubeId($url);
        if ($youtubeId) {
            return "https://img.youtube.com/vi/{$youtubeId}/maxresdefault.jpg";
        }
        return null;
    }
    
    public function toggleUncategorizedVideos()
    {
        $this->showUncategorizedVideos = !$this->showUncategorizedVideos;
        $this->currentPage = 1; // Reset a la primera página
        $this->filterVideos();
    }

    /**
     * Ordenar videos por categoría
     */
    private function sortVideosByCategory($videos)
    {
        // Obtener el orden de las categorías desde availableUserTypes
        $categoryOrder = [];
        foreach ($this->availableUserTypes as $index => $category) {
            $categoryOrder[$category['value']] = $index;
        }
        
        // Ordenar videos por categoría
        usort($videos, function($a, $b) use ($categoryOrder) {
            $categoryA = $a['userType'] ?? '';
            $categoryB = $b['userType'] ?? '';
            
            // Si ambas categorías están en el orden definido
            if (isset($categoryOrder[$categoryA]) && isset($categoryOrder[$categoryB])) {
                return $categoryOrder[$categoryA] - $categoryOrder[$categoryB];
            }
            
            // Si solo una está en el orden definido, la que está definida va primero
            if (isset($categoryOrder[$categoryA])) {
                return -1;
            }
            if (isset($categoryOrder[$categoryB])) {
                return 1;
            }
            
            // Si ninguna está definida, ordenar alfabéticamente
            return strcmp($categoryA, $categoryB);
        });
        
        return $videos;
    }
    
    /**
     * Detectar categorías automáticamente desde los videos existentes
     */
    private function detectCategoriesFromVideos()
    {
        $videos = $this->content['videos'] ?? [];
        $categories = [];
        $categoryIndex = 0;
        
        foreach ($videos as $video) {
            $userType = $video['userType'] ?? '';
            if (!empty($userType) && !in_array($userType, array_column($categories, 'value'))) {
                $categories[] = [
                    'index' => $categoryIndex++,
                    'label' => ucfirst($userType),
                    'value' => $userType
                ];
            }
        }
        
        return $categories;
    }
    
    /**
     * Cambiar filtro de categoría desde el frontend
     */
    public function selectCategory($categoryValue)
    {
        $this->currentUserType = $categoryValue === 'all' ? null : $categoryValue;
        $this->currentPage = 1;
        $this->searchTerm = ''; // Limpiar búsqueda al cambiar categoría
        $this->filterVideos();
    }
    
    /**
     * Obtener estadísticas de videos por categoría
     */
    public function getCategoryStats()
    {
        $videos = $this->content['videos'] ?? [];
        $stats = ['all' => count($videos)];
        $validCategories = collect($this->availableUserTypes)->pluck('value')->toArray();
        
        foreach ($this->availableUserTypes as $category) {
            $count = count(array_filter($videos, function($video) use ($category) {
                return ($video['userType'] ?? '') === $category['value'];
            }));
            $stats[$category['value']] = $count;
        }
        
        // Contar videos sin categoría
        $uncategorized = count(array_filter($videos, function($video) {
            return empty($video['userType']);
        }));
        
        if ($uncategorized > 0) {
            $stats['Sin categoría'] = $uncategorized;
        }
        
        // Contar videos con categorías inválidas
        $invalidCategories = count(array_filter($videos, function($video) use ($validCategories) {
            $userType = $video['userType'] ?? '';
            return !empty($userType) && !in_array($userType, $validCategories);
        }));
        
        if ($invalidCategories > 0) {
            $stats['Categorías inválidas'] = $invalidCategories;
        }
        
        return $stats;
    }

    /**
     * Validar categorías de videos
     */
    public function validateVideoCategories()
    {
        $invalidVideos = [];
        $validCategories = collect($this->availableUserTypes)->pluck('value')->toArray();
        
        foreach ($this->content['videos'] as $index => $video) {
            $userType = $video['userType'] ?? '';
            if (!empty($userType) && !in_array($userType, $validCategories)) {
                $invalidVideos[] = [
                    'index' => $index,
                    'title' => $video['title'] ?? 'Sin título',
                    'category' => $userType
                ];
            }
        }
        
        return $invalidVideos;
    }
    
    public function render()
    {
        return view('livewire.landing.elements.playlist-videos');
    }
} 