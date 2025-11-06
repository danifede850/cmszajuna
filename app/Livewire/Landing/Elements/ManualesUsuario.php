<?php

namespace App\Livewire\Landing\Elements;

use Livewire\Component;
use Livewire\Attributes\On;

class ManualesUsuario extends Component
{
    public $content;
    public $activeTab = 0;

    public function mount()
    {
        // Asegurar que activeTab esté dentro del rango válido
        if (!isset($this->content['tabs']) || !is_array($this->content['tabs']) || count($this->content['tabs']) === 0) {
            $this->activeTab = 0;
        } elseif ($this->activeTab >= count($this->content['tabs'])) {
            $this->activeTab = 0;
        }
        
        // No emitir evento aquí, se hará después del render
    }

    public function hydrate()
    {
        // Emitir evento después de que el componente esté hidratado
        $this->emitTabChange();
    }

    public function setActiveTab($index)
    {
        // Validar que el índice esté dentro del rango válido
        if (isset($this->content['tabs']) && $index >= 0 && $index < count($this->content['tabs'])) {
            $this->activeTab = $index;
            
            // Emitir evento cuando cambie la pestaña
            $this->emitTabChange();
        }
    }
    
    public function emitTabChange()
    {
        if (!isset($this->content['tabs']) || !is_array($this->content['tabs'])) {
            return;
        }
        
        // Obtener todas las pestañas disponibles
        $availableTabs = [];
        foreach ($this->content['tabs'] as $index => $tab) {
            $availableTabs[] = [
                'index' => $index,
                'label' => $tab['label'] ?? "Pestaña " . ($index + 1),
                'value' => $tab['label'] ?? "pestana_" . ($index + 1)
            ];
        }
        
        $activeTab = $this->content['tabs'][$this->activeTab] ?? null;
        
        $eventData = [
            'activeTabIndex' => $this->activeTab,
            'activeTabLabel' => $activeTab['label'] ?? '',
            'activeTabValue' => $activeTab['label'] ?? '',
            'availableTabs' => $availableTabs
        ];
        
        // Enviar evento global para que otros componentes se enteren
        $this->dispatch('manual-tab-changed', 
            activeTabIndex: $this->activeTab,
            activeTabLabel: $activeTab['label'] ?? '',
            activeTabValue: $activeTab['label'] ?? '',
            availableTabs: $availableTabs
        );
        
        // También enviar evento de pestañas actualizadas para sincronización inicial
        $this->dispatch('manual-tabs-updated', availableTabs: $availableTabs);
    }
    
    // Método público para que otros componentes puedan solicitar las pestañas
    public function requestTabs()
    {
        $this->emitTabChange();
    }
    
    // Escuchar cuando otros componentes soliciten las pestañas
    #[On('request-manual-tabs')]
    public function handleTabsRequest()
    {
        $this->emitTabChange();
    }
    
    // Método público para ser llamado desde JavaScript
    public function triggerTabSync()
    {
        $this->emitTabChange();
    }

    public function render()
    {
        return view('livewire.landing.elements.manuales-usuario');
    }
} 