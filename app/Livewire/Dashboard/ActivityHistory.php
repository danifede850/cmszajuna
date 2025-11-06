<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\PageActivity;
use Livewire\WithPagination;

class ActivityHistory extends Component
{
    use WithPagination;
    
    public $searchTerm = '';
    public $filterAction = '';
    public $filterDate = '';
    
    public function updatingSearchTerm()
    {
        $this->resetPage();
    }
    
    public function updatingFilterAction()
    {
        $this->resetPage();
    }
    
    public function updatingFilterDate()
    {
        $this->resetPage();
    }
    
    public function clearDateFilter()
    {
        $this->filterDate = '';
        $this->resetPage();
    }
    
    protected function getUserColor($userId)
    {
        $colors = ['blue', 'green', 'purple', 'amber', 'rose', 'indigo', 'cyan', 'emerald', 'teal', 'orange'];
        return $colors[$userId % count($colors)];
    }
    
    public function render()
    {
        $query = PageActivity::with(['user', 'page'])
            ->orderBy('created_at', 'desc');
            
        // Aplicar filtro de búsqueda
        if (!empty($this->searchTerm)) {
            $query->where(function ($q) {
                $q->whereHas('user', function ($userQuery) {
                    $userQuery->where('name', 'like', '%' . $this->searchTerm . '%');
                })
                ->orWhereHas('page', function ($pageQuery) {
                    $pageQuery->where('name', 'like', '%' . $this->searchTerm . '%');
                })
                ->orWhere('section_name', 'like', '%' . $this->searchTerm . '%')
                ->orWhere('description', 'like', '%' . $this->searchTerm . '%');
            });
        }
        
        // Aplicar filtro por tipo de acción
        if (!empty($this->filterAction)) {
            $query->where('action_type', $this->filterAction);
        }
        
        // Aplicar filtro por fecha específica
        if (!empty($this->filterDate)) {
            try {
                $filterDate = \Carbon\Carbon::parse($this->filterDate);
                $startOfDay = $filterDate->copy()->startOfDay();
                $endOfDay = $filterDate->copy()->endOfDay();
                $query->whereBetween('created_at', [$startOfDay, $endOfDay]);
            } catch (\Exception $e) {
                // Si hay error en el parsing, ignorar el filtro
            }
        }
        
        $activities = $query->paginate(20);
        
        // Formatear los datos para la vista
        $formattedActivities = $activities->getCollection()->map(function ($activity) {
            // Manejar actividades granulares
            if (in_array($activity->action_type, ['element_added', 'element_edited', 'element_deleted', 'element_moved', 'element_copied'])) {
                $actionText = match ($activity->action_type) {
                    'element_added' => 'agregó',
                    'element_edited' => 'modificó',
                    'element_deleted' => 'eliminó',
                    'element_moved' => 'movió',
                    'element_copied' => 'copió',
                    default => 'modificó'
                };
            } else {
                // Actividades tradicionales y nuevas
                $actionText = match ($activity->action_type) {
                    'created' => 'creó',
                    'edited' => 'editó',
                    'deleted' => 'eliminó',
                    'status_changed' => 'cambió estado de',
                    'page_updated' => 'actualizó',
                    default => 'modificó'
                };
            }
            
            // Procesar los detalles de componentes si existen
            $componentsDetails = [];
            $isFirstSave = false;
            
            if (!empty($activity->details)) {
                $details = $activity->details;
                $componentsDetails = $details['components_details'] ?? [];
                $isFirstSave = $details['is_first_save'] ?? false;
            }
            
            return [
                'id' => $activity->id,
                'user' => [
                    'id' => $activity->user->id,
                    'name' => $activity->user->name,
                    'initials' => $activity->user->initials(),
                    'color' => $this->getUserColor($activity->user->id)
                ],
                'page' => [
                    'id' => $activity->page->id,
                    'name' => $activity->page->name,
                    'slug' => $activity->page->slug
                ],
                'action_type' => $activity->action_type,
                'action_text' => $actionText,
                'section_name' => $activity->section_name,
                'components_used' => $activity->components_used ?? [],
                'components_details' => $componentsDetails,
                'is_first_save' => $isFirstSave,
                'description' => $activity->description,
                'created_at' => $activity->created_at,
                'time_ago' => $activity->created_at->locale('es')->diffForHumans(),
                'formatted_date' => $activity->created_at->setTimezone('America/Bogota')->format('d/m/Y H:i')
            ];
        });
        
        $activities->setCollection(collect($formattedActivities));
        
        return view('livewire.dashboard.activity-history', [
            'activities' => $activities
        ]);
    }
}
