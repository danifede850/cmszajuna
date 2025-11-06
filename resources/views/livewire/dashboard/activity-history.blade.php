<div class="bg-gradient-to-br from-zinc-50 to-zinc-100 dark:from-zinc-900 dark:to-zinc-800 min-h-screen">
    <!-- Header -->
    <div class="p-3">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-zinc-900 dark:text-white">Historial de Actividades</h1>
                <p class="text-zinc-500 dark:text-zinc-400 mt-1">Registro de cambios en el contenido del sitio</p>
            </div>
            <div class="flex items-center space-x-2">
                <flux:button 
                    variant="ghost" 
                    icon="arrow-left" 
                    href="{{ route('dashboard.admin') }}" 
                    wire:navigate
                    class="text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100">
                    Volver al Panel
                </flux:button>
                <flux:button variant="ghost" icon="arrow-path" wire:click="$refresh" class="relative">
                    Actualizar
                </flux:button>
            </div>
        </div>
    </div>
    
    <!-- Contenido principal -->
    <div class="p-3">
        <div class="bg-white dark:bg-zinc-800 rounded-xl overflow-hidden">
            <!-- Filtros -->
            <div class="p-3 border-b border-zinc-200 dark:border-zinc-700">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Búsqueda -->
                    <div>
                        <flux:input 
                            wire:model.live.debounce.300ms="searchTerm" 
                            icon="magnifying-glass" 
                            placeholder="Buscar actividades..." 
                            class="w-full" />
                    </div>
                    
                    <!-- Filtro por tipo de acción -->
                    <div>
                        <select 
                            wire:model.live="filterAction"
                            class="w-full rounded-md border-zinc-300 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <option value="">Todos los tipos</option>
                            <optgroup label="Páginas">
                                <option value="created">Creación de página</option>
                                <option value="edited">Edición de página</option>
                                <option value="deleted">Eliminación de página</option>
                                <option value="status_changed">Cambio de estado</option>
                                <option value="page_updated">Actualización de página</option>
                            </optgroup>
                            <optgroup label="Elementos">
                                <option value="element_added">Elemento agregado</option>
                                <option value="element_edited">Elemento editado</option>
                                <option value="element_deleted">Elemento eliminado</option>
                                <option value="element_moved">Elemento movido</option>
                                <option value="element_copied">Elemento copiado</option>
                            </optgroup>
                        </select>
                    </div>
                    
                    <!-- Filtro por fecha -->
                    <div class="flex gap-2">
                        <input 
                            type="date" 
                            wire:model.live="filterDate"
                            placeholder="Filtrar por fecha"
                            class="flex-1 rounded-md border-zinc-300 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-100 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" />
                        
                        @if(!empty($filterDate))
                        <flux:button 
                            variant="ghost" 
                            icon="x-mark" 
                            wire:click="clearDateFilter"
                            class="text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200"
                            title="Limpiar filtro de fecha">
                        </flux:button>
                        @endif
                    </div>
                </div>
                
                <!-- Indicadores de filtros activos -->
                @if(!empty($searchTerm) || !empty($filterAction) || !empty($filterDate))
                <div class="mt-3 flex flex-wrap gap-2">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Filtros activos:</span>
                    
                    @if(!empty($searchTerm))
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">
                        Búsqueda: "{{ $searchTerm }}"
                    </span>
                    @endif
                    
                    @if(!empty($filterAction))
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                        Tipo: {{ $filterAction }}
                    </span>
                    @endif
                    
                    @if(!empty($filterDate))
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">
                        Fecha: {{ \Carbon\Carbon::parse($filterDate)->format('d/m/Y') }}
                    </span>
                    @endif
                </div>
                @endif
            </div>
            
            <!-- Lista de actividades -->
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($activities as $activity)
                <div class="p-4 hover:bg-zinc-50 dark:hover:bg-zinc-700/50 transition-colors">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-4">
                            <div class="h-10 w-10 flex items-center justify-center rounded-full 
                                bg-{{ $activity['user']['color'] }}-100 
                                dark:bg-{{ $activity['user']['color'] }}-800 
                                text-{{ $activity['user']['color'] }}-600 
                                dark:text-{{ $activity['user']['color'] }}-300">
                                <span class="text-sm font-semibold">{{ $activity['user']['initials'] }}</span>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="font-medium text-zinc-900 dark:text-white">{{ $activity['user']['name'] }}</span> 
                                    
                                    @if(in_array($activity['action_type'], ['element_added', 'element_edited', 'element_deleted', 'element_moved', 'element_copied']))
                                        {{-- Actividades granulares - mostrar description completo --}}
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $activity['description'] }}</span>
                                        <span class="text-zinc-500 dark:text-zinc-400">en la página</span>
                                        <a href="{{ $activity['page']['slug'] == 'home' ? '/' : '/' . $activity['page']['slug'] }}" 
                                           target="_blank"
                                           class="font-medium text-blue-600 dark:text-blue-400 hover:underline">
                                            {{ $activity['page']['name'] }}
                                        </a>
                                    @elseif($activity['action_type'] == 'status_changed' || $activity['action_type'] == 'page_updated')
                                        {{-- Cambios de estado o actualizaciones de página --}}
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $activity['description'] }}</span>
                                    @else
                                        {{-- Actividades tradicionales --}}
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $activity['action_text'] }}</span>
                                        <a href="{{ $activity['page']['slug'] == 'home' ? '/' : '/' . $activity['page']['slug'] }}" 
                                           target="_blank"
                                           class="font-medium text-blue-600 dark:text-blue-400 hover:underline">
                                            {{ $activity['page']['name'] }}
                                        </a>
                                    @endif
                                </div>
                                <div class="text-sm text-zinc-500 dark:text-zinc-400">
                                    <span title="{{ $activity['time_ago'] }}">{{ $activity['formatted_date'] }}</span>
                                </div>
                            </div>
                            
                            @if(!empty($activity['section_name']))
                            <p class="mt-1 text-sm text-zinc-700 dark:text-zinc-300">
                                Sección: 
                                <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 px-1.5 py-0.5 rounded font-mono text-xs">
                                    {{ $activity['section_name'] }}
                                </span>
                            </p>
                            @endif
                            
                            <!-- Detalles de los componentes modificados o agregados -->
                            @if(!empty($activity['components_details']))
                            <div class="mt-2 border-l-2 border-zinc-200 dark:border-zinc-700 pl-3">
                                <p class="text-xs font-medium text-zinc-600 dark:text-zinc-400">
                                    Cambios realizados:
                                </p>
                                <ul class="mt-1 space-y-1">
                                    @foreach($activity['components_details'] as $componentDetail)
                                    <li class="text-sm">
                                        <span class="
                                            @if($componentDetail['type'] == 'Sección') text-emerald-600 dark:text-emerald-400
                                            @elseif($componentDetail['type'] == 'Texto') text-purple-600 dark:text-purple-400
                                            @elseif($componentDetail['type'] == 'Imagen') text-amber-600 dark:text-amber-400
                                            @elseif($componentDetail['type'] == 'Video') text-green-600 dark:text-green-400
                                            @elseif($componentDetail['type'] == 'Formulario') text-indigo-600 dark:text-indigo-400
                                            @elseif($componentDetail['type'] == 'Mapa') text-blue-600 dark:text-blue-400
                                            @elseif($componentDetail['type'] == 'Galería') text-red-600 dark:text-red-400
                                            @elseif($componentDetail['type'] == 'Pestañas') text-teal-600 dark:text-teal-400
                                            @elseif($componentDetail['type'] == 'HTML') text-rose-600 dark:text-rose-400
                                            @elseif($componentDetail['type'] == 'Tarjetas') text-cyan-600 dark:text-cyan-400
                                            @elseif($componentDetail['type'] == 'Carrusel') text-orange-600 dark:text-orange-400
                                            @else text-zinc-600 dark:text-zinc-400
                                            @endif
                                            font-medium">
                                            {{ $componentDetail['type'] }}
                                        </span> 
                                        <span class="
                                            @if($componentDetail['action'] == 'agregado' || $componentDetail['action'] == 'agregada') text-emerald-600 dark:text-emerald-400
                                            @elseif($componentDetail['action'] == 'eliminado' || $componentDetail['action'] == 'eliminada') text-red-600 dark:text-red-400
                                            @else text-blue-600 dark:text-blue-400
                                            @endif
                                            font-medium">
                                            {{ $componentDetail['action'] }}
                                        </span>
                                        @if($componentDetail['type'] != 'Sección')
                                        <span class="text-zinc-500 dark:text-zinc-400">
                                            (posición {{ $componentDetail['position'] }})
                                        </span>
                                        @endif
                                        : 
                                        <span class="text-zinc-700 dark:text-zinc-300">{{ $componentDetail['details'] }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            
                            @if(!empty($activity['components_used']))
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach($activity['components_used'] as $component)
                                <span class="
                                    @if($component == 'Texto') bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300
                                    @elseif($component == 'Imagen') bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300
                                    @elseif($component == 'Video') bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300
                                    @elseif($component == 'Formulario') bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300
                                    @elseif($component == 'Mapa') bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300
                                    @elseif($component == 'Galería') bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300
                                    @elseif($component == 'Pestañas') bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300
                                    @elseif($component == 'HTML') bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300
                                    @elseif($component == 'Tarjetas') bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300
                                    @elseif($component == 'Carrusel') bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300
                                    @else bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300
                                    @endif
                                    px-1.5 py-0.5 rounded text-xs">
                                    {{ $component }}
                                </span>
                                @endforeach
                            </div>
                            @endif
                            
                            @if(!empty($activity['description']))
                            <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $activity['description'] }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center">
                    <p class="text-zinc-500 dark:text-zinc-400">No se encontraron actividades</p>
                </div>
                @endforelse
            </div>
            
            <!-- Paginación -->
            <div class="p-3 border-t border-zinc-200 dark:border-zinc-700">
                {{ $activities->links() }}
            </div>
        </div>
    </div>
</div>
