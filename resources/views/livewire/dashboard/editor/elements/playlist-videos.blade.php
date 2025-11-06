<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'play'">
    <!-- Vista previa de la lista de reproducción -->
    @if (count($content['videos'] ?? []) > 0)
        <div class="p-4">
            <h3 class="text-lg font-semibold mb-4 text-center">{{ $componentTitle }}</h3>
            
            <!-- Mini cuadrícula de vista previa -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                @php
                    // Lógica inteligente para mostrar videos en la vista previa
                    $allVideos = $content['videos'] ?? [];
                    $uncategorizedVideos = collect($allVideos)->where('userType', '')->values()->toArray();
                    $categorizedVideos = collect($allVideos)->where('userType', '!=', '')->values()->toArray();
                    
                    $previewVideos = [];
                    
                    // PRIORIDAD ABSOLUTA: Videos sin categoría se muestran TODOS primero
                    if (!empty($uncategorizedVideos)) {
                        $previewVideos = $uncategorizedVideos; // Mostrar TODOS los videos sin categoría
                        
                        // Si hay videos sin categoría Y videos categorizados, mostrar una mezcla
                        if (!empty($categorizedVideos)) {
                            $remainingSlots = 6 - count($uncategorizedVideos);
                            if ($remainingSlots > 0) {
                                $previewVideos = array_merge($previewVideos, array_slice($categorizedVideos, 0, $remainingSlots));
                            }
                        }
                    } else {
                        // Si NO hay videos sin categoría, mostrar videos categorizados
                        $previewVideos = array_slice($categorizedVideos, 0, 6);
                    }
                    
                    // Si no hay videos en absoluto, mostrar los primeros 6 disponibles
                    if (empty($previewVideos)) {
                        $previewVideos = array_slice($allVideos, 0, 6);
                    }
                    
                    // Limitar a 6 videos máximo para la vista previa
                    $previewVideos = array_slice($previewVideos, 0, 6);
                @endphp
                @foreach($previewVideos as $video)
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-lg overflow-hidden">
                        <div class="relative aspect-video bg-gray-200">
                            @php
                                $thumbnail = $this->getThumbnail($video['url'] ?? '');
                            @endphp
                            
                            @if($thumbnail)
                                <img 
                                    src="{{ $thumbnail }}" 
                                    alt="{{ $video['title'] ?? 'Video' }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                    <flux:icon name="play" class="w-8 h-8 text-gray-500" />
                                </div>
                            @endif
                            
                            <!-- Badge de tipo de usuario -->
                            <div class="absolute top-2 right-2">
                                @if(!empty($video['userType']))
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full text-white bg-blue-600">
                                        {{ $video['userType'] }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full text-gray-700 bg-gray-300 dark:bg-gray-600 dark:text-gray-300">
                                        Sin categoría
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="p-2">
                            <h4 class="text-sm font-medium truncate">{{ $video['title'] ?? 'Sin título' }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @php
                $uncategorizedCount = collect($content['videos'])->where('userType', '')->count();
                $categorizedCount = collect($content['videos'])->where('userType', '!=', '')->count();
            @endphp
            
            @if(count($content['videos']) > 6)
                <p class="text-center text-gray-500 text-sm">Y {{ count($content['videos']) - 6 }} videos más...</p>
            @endif
            
            @if(!empty($uncategorizedVideos))
                <div class="mt-2 p-2 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg">
                    <p class="text-center text-amber-700 dark:text-amber-300 text-sm">
                        📺 Mostrando videos sin categoría ({{ count($uncategorizedVideos) }} video{{ count($uncategorizedVideos) > 1 ? 's' : '' }})
                    </p>
                </div>
            @elseif(!empty($categorizedVideos))
                <div class="mt-2 p-2 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg">
                    <p class="text-center text-blue-700 dark:text-blue-300 text-sm">
                        🎯 Mostrando videos con categoría ({{ count($categorizedVideos) }} video{{ count($categorizedVideos) > 1 ? 's' : '' }})
                    </p>
                </div>
            @endif
            
            <!-- Indicador de categorías -->
            @if($uncategorizedCount > 0 || $categorizedCount > 0)
                <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg">
                    <div class="flex items-center justify-center gap-4 text-sm">
                        @if($uncategorizedCount > 0)
                            <div class="flex items-center gap-1">
                                <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                                <span class="text-gray-600 dark:text-gray-400">{{ $uncategorizedCount }} sin categoría</span>
                            </div>
                        @endif
                        @if($categorizedCount > 0)
                            <div class="flex items-center gap-1">
                                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                <span class="text-blue-600 dark:text-blue-400">{{ $categorizedCount }} con categoría</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
            <flux:icon name="play" class="w-12 h-12 mx-auto mb-2 opacity-50" />
            <p>No hay videos configurados</p>
            <p class="text-sm">Haz clic en editar para agregar videos</p>
        </div>
    @endif

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]" x-on:open="$wire.resetModalState()">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Editar Lista de Reproducción</flux:heading>
                <flux:text class="mt-2">Gestiona los videos de la lista de reproducción y configura el tipo de usuario.</flux:text>
            </div>
            
            <!-- Configuración del componente -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del componente</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <div>
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Título del componente</flux:label>
                                <x-help.tooltip content="{{ config('help.playlist_videos.component_title') }}" />
                            </div>
                            <flux:input 
                                wire:model.live="componentTitle" 
                                wire:change="updateComponentTitle"
                                placeholder="Lista de Reproducción" 
                            />
                        </flux:field>
                    </div>
                    
                    <div>
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Categoría por defecto (opcional)</flux:label>
                                <x-help.tooltip content="{{ config('help.playlist_videos.default_category') }}" />
                            </div>
                            <flux:select wire:model.live="defaultUserType" wire:change="updateDefaultUserType">
                                @if(count($availableUserTypes) > 0)
                                    <option value="">Sin categoría por defecto</option>
                                    @foreach($availableUserTypes as $type)
                                        <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                    @endforeach
                                @else
                                    <option value="">Sin categoría (las categorías son opcionales)</option>
                                @endif
                            </flux:select>
                            <flux:text class="text-xs text-gray-500">
                                Las categorías son completamente opcionales. Los videos pueden funcionar sin ninguna categoría.
                            </flux:text>
                        </flux:field>
                    </div>
                    
                    <!-- Configuración de autoplay -->
                    <div>
                        <div class="space-y-3">
                            <div class="flex items-center gap-2">
                                <flux:checkbox wire:model.live="autoplay" label="Reproducción automática" />
                                <x-help.tooltip content="Activa esta opción para que los videos se reproduzcan automáticamente al seleccionarlos. Nota: algunos navegadores bloquean la reproducción automática." />
                            </div>
                            
                            @if($autoplay)
                                <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg p-3">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-amber-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        <div>
                                            <p class="text-sm text-amber-700 dark:text-amber-300 font-medium">Advertencia sobre reproducción automática</p>
                                            <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">
                                                Los navegadores modernos pueden bloquear la reproducción automática de videos con sonido. 
                                                Para mejor compatibilidad, considera usar videos sin sonido o con muted.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Modo de sincronización -->
                    <div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <flux:label>Sincronización con Manuales de Usuario</flux:label>
                                    <x-help.tooltip content="Controla si las categorías se sincronizan automáticamente desde el componente Manuales de Usuario o si deseas hacerlo manualmente." />
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs {{ $syncModeAuto ? 'text-green-700 dark:text-green-300' : 'text-gray-600 dark:text-gray-300' }}">
                                        {{ $syncModeAuto ? 'Automática' : 'Manual' }}
                                    </span>
                                    <flux:switch wire:model.live="syncModeAuto" wire:change="updateSyncMode" />
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <flux:button size="sm" variant="ghost" icon="arrow-path" wire:click="syncWithManual">
                                    Sincronizar ahora
                                </flux:button>
                                <flux:text class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ $syncModeAuto ? 'Se intentará sincronizar automáticamente cuando el Manual cambie.' : 'La sincronización automática está desactivada. Usa "Sincronizar ahora" cuando lo necesites.' }}
                                </flux:text>
                            </div>
                        </div>
                    </div>
                    
                    <div x-data="{
                        parentColumns: 12,
                        currentColspan: {{ $colspan ?? 1 }},
                        init() {
                            this.getParentColumns();
                        },
                        getParentColumns() {
                            try {
                                const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
                                const parentSection = this.findParentSection(editorPage, {{ $parentId ?? 'null' }});
                                if (parentSection && parentSection.columns) {
                                    this.parentColumns = parentSection.columns;
                                }
                            } catch (e) {
                                console.log('Error obteniendo columnas padre:', e);
                            }
                        },
                        findParentSection(content, parentId) {
                            if (!parentId) return null;
                            for (let item of content) {
                                if (item.id == parentId && item.type === 'section') {
                                    return item;
                                }
                                if (item.data && item.data.length > 0) {
                                    const found = this.findParentSection(item.data, parentId);
                                    if (found) return found;
                                }
                            }
                            return null;
                        },
                        validateColspan() {
                            if (this.currentColspan > this.parentColumns) {
                                this.currentColspan = this.parentColumns;
                                alert(`El ancho se ha limitado a ${this.parentColumns} columnas para evitar desbordamiento en la sección padre.`);
                            }
                            $wire.set('colspan', this.currentColspan);
                        }
                     }">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Ancho (1-12)</flux:label>
                                <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
                            </div>
                            <flux:input 
                                x-model="currentColspan" 
                                @change="validateColspan()"
                                type="number" 
                                min="1" 
                                x-bind:max="parentColumns" 
                            />
                            @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </flux:field>
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Define cuántas columnas ocupa el componente. 
                            <span x-show="parentColumns < 12">
                                Máximo: <span x-text="parentColumns"></span> columnas (según la sección padre).
                            </span>
                            <span x-show="parentColumns >= 12">
                                Máximo: 12 columnas.
                            </span>
                        </flux:text>
                        
                        @if(session('colspan-warning'))
                            <div class="mt-2 p-2 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <p class="text-amber-800 dark:text-amber-200 text-xs">{{ session('colspan-warning') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Gestión de categorías (opcional) -->
                <div class="mt-4 space-y-4">
                    @if(count($availableUserTypes) > 0)
                        <!-- Estado de sincronización automática -->
                        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg">
                            <div class="flex items-start gap-3">
                                <!-- Icono de check verde -->
                                <div class="flex-shrink-0 w-6 h-6 bg-green-100 dark:bg-green-800 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                
                                <div class="flex-1">
                                    <!-- Título principal -->
                                    <p class="text-sm font-medium text-green-800 dark:text-green-200 mb-2">
                                        Sincronizado automáticamente ({{ count($availableUserTypes) }} {{ count($availableUserTypes) === 1 ? 'categoría' : 'categorías' }})
                                    </p>
                                    
                                    <!-- Tags de categorías -->
                                    <div class="flex flex-wrap gap-1 mb-3">
                                        @foreach($availableUserTypes as $type)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200">
                                                {{ $type['label'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Texto explicativo con icono de bombilla -->
                                    <div class="flex items-start gap-2 p-4">
                                        <svg class="w-4 h-4 text-green-600 dark:text-green-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <p class="text-xs text-green-700 dark:text-green-300 leading-relaxed">
                                            Las categorías se actualizan automáticamente cuando editas las pestañas del Manual de Usuario
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Footer con estado de sincronización -->
                            <div class="mt-4 pt-3 border-t border-green-200 dark:border-green-700 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-green-100 dark:bg-green-800 rounded flex items-center justify-center">
                                        <svg class="w-3 h-3 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <span class="text-xs text-gray-700 dark:text-gray-300 font-medium">
                                        Sincronización automática activa
                                    </span>
                                </div>
                                
                                <div class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ count($availableUserTypes) }} {{ count($availableUserTypes) === 1 ? 'categoría disponible' : 'categorías disponibles' }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gestión de categorías con desplegable -->
                        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <flux:icon name="tag" class="w-5 h-5 text-blue-600" />
                                    <p class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                        🏷️ Categorías disponibles ({{ count($availableUserTypes) }})
                                    </p>
                                </div>
                                <flux:button 
                                    wire:click="toggleCategoryManager" 
                                    variant="ghost" 
                                    size="sm"
                                    icon="cog-6-tooth"
                                >
                                    Gestionar
                                </flux:button>
                            </div>
                            
                            <!-- Vista compacta de categorías -->
                            <div class="flex flex-wrap gap-1 mb-3">
                                @foreach($availableUserTypes as $index => $type)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200">
                                        {{ $type['label'] }}
                                    </span>
                                @endforeach
                            </div>
                            
                            <!-- Desplegable de gestión de categorías -->
                            @if($showCategoryManager)
                                <div class="mt-4 p-3 bg-white dark:bg-blue-900/50 border border-blue-200 dark:border-blue-600 rounded-lg">
                                    <div class="space-y-3">
                                        @foreach($availableUserTypes as $index => $type)
                                            <div class="flex items-center gap-2 p-2 bg-gray-50 dark:bg-gray-800 rounded border">
                                                <!-- Botones de reordenamiento -->
                                                <div class="flex flex-col gap-1">
                                                    @if($index > 0)
                                                        <flux:button 
                                                            size="xs" 
                                                            icon="chevron-up" 
                                                            variant="ghost" 
                                                            wire:click="moveCategoryUp({{ $index }})"
                                                            class="p-1 w-6 h-6"
                                                        />
                                                    @endif
                                                    @if($index < count($availableUserTypes) - 1)
                                                        <flux:button 
                                                            size="xs" 
                                                            icon="chevron-down" 
                                                            variant="ghost" 
                                                            wire:click="moveCategoryDown({{ $index }})"
                                                            class="p-1 w-6 h-6"
                                                        />
                                                    @endif
                                                </div>
                                                
                                                <!-- Campo de edición -->
                                                <div class="flex-1">
                                                    @if($editingCategoryIndex === $index)
                                                        <div class="flex items-center gap-2">
                                                            <flux:input 
                                                                wire:model="editingCategoryName" 
                                                                wire:keydown.enter="updateCategory"
                                                                wire:keydown.escape="cancelEditCategory"
                                                                class="flex-1 text-sm"
                                                                autofocus
                                                            />
                                                            <flux:button 
                                                                size="xs" 
                                                                wire:click="updateCategory" 
                                                                variant="ghost"
                                                                class="text-green-600 hover:text-green-800"
                                                            >
                                                                <flux:icon name="check" class="w-4 h-4" />
                                                            </flux:button>
                                                            <flux:button 
                                                                size="xs" 
                                                                wire:click="cancelEditCategory" 
                                                                variant="ghost"
                                                                class="text-red-600 hover:text-red-800"
                                                            >
                                                                <flux:icon name="x" class="w-4 h-4" />
                                                            </flux:button>
                                                        </div>
                                                    @else
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                                                {{ $type['label'] }}
                                                            </span>
                                                            <div class="flex gap-1">
                                                                <flux:button 
                                                                    size="xs" 
                                                                    wire:click="editCategory({{ $index }})" 
                                                                    variant="ghost"
                                                                    class="text-blue-600 hover:text-blue-800"
                                                                >
                                                                    <flux:icon name="pencil" class="w-4 h-4" />
                                                                </flux:button>
                                                                <flux:button 
                                                                    size="xs" 
                                                                    wire:click="deleteCategory({{ $index }})" 
                                                                    variant="ghost"
                                                                    class="text-red-600 hover:text-red-800"
                                                                >
                                                                    <flux:icon name="trash" class="w-4 h-4" />
                                                                </flux:button>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Botones de acción -->
                                    <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-600 flex justify-between">
                                        <flux:button 
                                            wire:click="toggleCategoryManager" 
                                            variant="ghost" 
                                            size="sm"
                                        >
                                            Cerrar
                                        </flux:button>
                                        <div class="flex gap-2">
                                            <flux:button 
                                                wire:click="sortCategoriesAlphabetically" 
                                                variant="ghost" 
                                                size="sm"
                                                icon="bars-3"
                                            >
                                                Ordenar A-Z
                                            </flux:button>
                                            <flux:button 
                                                wire:click="resetCategoryOrder" 
                                                variant="ghost" 
                                                size="sm"
                                                icon="arrow-path"
                                            >
                                                Restaurar orden
                                            </flux:button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Estado sin sincronización -->
                        <div class="p-4 bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <div class="flex items-start gap-3">
                                <!-- Icono de información -->
                                <div class="flex-shrink-0 w-6 h-6 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                
                                <div class="flex-1">
                                    <!-- Título principal -->
                                    <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mb-2">
                                        Sin sincronización automática
                                    </p>
                                    
                                    <!-- Texto explicativo con icono de bombilla -->
                                    <div class="flex items-start gap-2 p-4">
                                        <svg class="w-4 h-4 text-gray-600 dark:text-gray-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        <p class="text-xs text-gray-700 dark:text-gray-300 leading-relaxed">
                                            Agrega un componente "Manual de Usuario" a esta página para sincronizar automáticamente las categorías, o crea categorías manualmente.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Footer con estado de sincronización -->
                            <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 bg-gray-100 dark:bg-gray-700 rounded flex items-center justify-center">
                                        <svg class="w-3 h-3 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <span class="text-xs text-gray-600 dark:text-gray-400 font-medium">
                                        Sincronización automática inactiva
                                    </span>
                                </div>
                                
                                <div class="text-xs text-gray-500 dark:text-gray-500">
                                    0 categorías disponibles
                                </div>
                            </div>
                        </div>
                        
                        <!-- Componente listo para usar sin categorías -->
                        <div class="p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg">
                            <div class="flex items-start gap-2 p-4">
                                <flux:icon name="check-circle" class="w-5 h-5 text-green-600 mt-0.5" />
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                                        ✅ Componente listo para usar
                                    </p>
                                    <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                                        Puedes agregar videos directamente sin necesidad de crear categorías.
                                        Las categorías son opcionales y se pueden agregar más tarde si las necesitas.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    
                    <!-- Información sobre compatibilidad con Manuales Usuario -->
                    <div class="p-2 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded text-xs text-blue-700 dark:text-blue-300">
                        <p class="font-medium">ℹ️ Compatibilidad:</p>
                        <p>Si tienes un componente "Manuales Usuario" en la página, sus pestañas aparecerán automáticamente como categorías adicionales.</p>
                    </div>
                </div>
            </div>

            <!-- Estadísticas y validación de categorías -->
            @if (count($content['videos'] ?? []) > 0)
                @php
                    $categoryStats = $this->getCategoryStats();
                    $invalidVideos = $this->validateVideoCategories();
                @endphp
                
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700 mb-4">
                    <flux:heading size="sm">Estadísticas de Categorías</flux:heading>
                    
                    <div class="mt-3 space-y-2">
                        @foreach($categoryStats as $category => $count)
                            @php
                                $isInvalid = $category === 'Categorías inválidas';
                                $isUncategorized = $category === 'Sin categoría';
                                $colorClass = $isInvalid ? 'text-orange-600' : ($isUncategorized ? 'text-gray-600' : 'text-green-600');
                            @endphp
                            <div class="flex justify-between items-center {{ $colorClass }}">
                                <span class="text-sm">{{ $category }}:</span>
                                <span class="font-semibold">{{ $count }} video{{ $count > 1 ? 's' : '' }}</span>
                            </div>
                        @endforeach
                    </div>
                    
                    @if(count($invalidVideos) > 0)
                        <div class="mt-4 p-3 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-700 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center text-orange-800 dark:text-orange-200">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="font-medium">Videos con categorías no válidas:</span>
                                </div>
                                <flux:button 
                                    wire:click="fixInvalidCategories" 
                                    variant="ghost" 
                                    size="sm"
                                    class="text-orange-700 hover:text-orange-800"
                                >
                                    Corregir automáticamente
                                </flux:button>
                            </div>
                            <ul class="mt-2 text-sm text-orange-700 dark:text-orange-300">
                                @foreach($invalidVideos as $video)
                                    <li>• "{{ $video['title'] }}" - Categoría: "{{ $video['category'] }}"</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Lista de videos existentes -->
            @if (count($content['videos'] ?? []) > 0)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex items-center justify-between mb-4">
                        <flux:heading size="sm">
                            Videos 
                            @if($selectedCategoryFilter)
                                - {{ $selectedCategoryFilter === 'all' ? 'Todas las categorías' : $selectedCategoryFilter }}
                            @endif
                            ({{ count($filteredVideosForEditing) }})
                        </flux:heading>
                        <div class="flex gap-2">
                            <flux:button 
                                wire:click="sortVideosByCategory" 
                                variant="ghost" 
                                size="sm"
                                icon="chevrons-up-down"
                            >
                                Ordenar por Categoría
                            </flux:button>
                            @if($selectedCategoryFilter && $selectedCategoryFilter !== 'all')
                                <flux:button 
                                    wire:click="clearCategoryFilter" 
                                    variant="ghost" 
                                    size="sm"
                                    icon="x-mark"
                                >
                                    Limpiar filtro
                                </flux:button>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Botones de filtro por categoría -->
                    @if(count($availableUserTypes) > 0)
                        <div class="mb-4 p-3 bg-white dark:bg-zinc-700 rounded-lg border">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                🔍 Filtrar por categoría:
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <!-- Botón "Todas" -->
                                <button 
                                    wire:click="filterVideosByCategory('all')"
                                    class="px-3 py-1.5 text-xs font-medium rounded-full border transition-colors duration-200
                                        {{ $selectedCategoryFilter === 'all' || !$selectedCategoryFilter 
                                            ? 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-800 dark:text-blue-200 dark:border-blue-600' 
                                            : 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-300 dark:border-gray-500 dark:hover:bg-gray-500' }}"
                                >
                                    Todas ({{ count($content['videos']) }})
                                </button>
                                
                                <!-- Botones de categorías -->
                                @foreach($availableUserTypes as $category)
                                    @php
                                        $categoryVideoCount = collect($content['videos'])->where('userType', $category['value'])->count();
                                        $isSelected = $selectedCategoryFilter === $category['value'];
                                    @endphp
                                    <button 
                                        wire:click="filterVideosByCategory('{{ $category['value'] }}')"
                                        class="px-3 py-1.5 text-xs font-medium rounded-full border transition-colors duration-200
                                            {{ $isSelected 
                                                ? 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-800 dark:text-blue-200 dark:border-blue-600' 
                                                : 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-300 dark:border-gray-500 dark:hover:bg-gray-500' }}"
                                    >
                                        {{ $category['label'] }} ({{ $categoryVideoCount }})
                                    </button>
                                @endforeach
                                
                                <!-- Botón para videos sin categoría -->
                                @php
                                    $uncategorizedCount = collect($content['videos'])->where('userType', '')->count();
                                @endphp
                                @if($uncategorizedCount > 0)
                                    <button 
                                        wire:click="filterVideosByCategory('uncategorized')"
                                        class="px-3 py-1.5 text-xs font-medium rounded-full border transition-colors duration-200
                                            {{ $selectedCategoryFilter === 'uncategorized' 
                                                ? 'bg-orange-100 text-orange-800 border-orange-300 dark:bg-orange-800 dark:text-orange-200 dark:border-orange-600' 
                                                : 'bg-gray-100 text-gray-700 border-gray-300 hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-300 dark:border-gray-500 dark:hover:bg-gray-500' }}"
                                    >
                                        Sin categoría ({{ $uncategorizedCount }})
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <div class="mt-4 space-y-3 max-h-64 overflow-y-auto">
                        @foreach ($filteredVideosForEditing as $videoData)
                            @php
                                $index = $videoData['originalIndex'];
                                $video = $videoData['video'];
                            @endphp
                            <div class="bg-white dark:bg-zinc-700 rounded-lg border overflow-hidden">
                                <!-- Header con título y badge -->
                                <div class="flex items-start justify-between p-3 border-b border-gray-100 dark:border-zinc-600">
                                    <div class="flex items-center gap-3 pr-[17px] flex-1 min-w-0">
                                        <!-- Miniatura -->
                                        <div class="w-16 h-12 bg-gray-200 rounded overflow-hidden flex-shrink-0">
                                            @php
                                                $thumbnail = $this->getThumbnail($video['url'] ?? '');
                                            @endphp
                                            
                                            @if($thumbnail)
                                                <img src="{{ $thumbnail }}" alt="{{ $video['title'] }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                                    <flux:icon name="play" class="w-4 h-4 text-gray-500" />
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <!-- Título y categoría -->
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium text-zinc-800 dark:text-zinc-200 truncate">{{ $video['title'] ?? 'Sin título' }}</h4>
                                            @if(!empty($video['userType']))
                                                <span class="inline-block mt-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200">
                                                    {{ $video['userType'] }}
                                                </span>
                                            @else
                                                <span class="inline-block mt-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                                                    Sin categoría
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Acciones en el header -->
                                    <div class="flex gap-1 flex-shrink-0 ml-2">
                                        <!-- Botones de posición -->
                                        <div class="flex flex-col gap-1 border-r border-gray-200 dark:border-gray-600 pr-2 mr-1">
                                            <!-- Mover arriba -->
                                            <button 
                                                wire:click="moveVideoUp({{ $index }})"
                                                class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-200
                                                    {{ $loop->first ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-50 dark:hover:bg-blue-800' }}"
                                                @if($loop->first) disabled @endif
                                                title="Mover hacia arriba"
                                            >
                                                <svg class="w-4 h-4 {{ $loop->first ? 'text-gray-400' : 'text-gray-600 dark:text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                                </svg>
                                            </button>
                                            
                                            <!-- Mover abajo -->
                                            <button 
                                                wire:click="moveVideoDown({{ $index }})"
                                                class="p-1 rounded hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-200
                                                    {{ $loop->last ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-50 dark:hover:bg-blue-800' }}"
                                                @if($loop->last) disabled @endif
                                                title="Mover hacia abajo"
                                            >
                                                <svg class="w-4 h-4 {{ $loop->last ? 'text-gray-400' : 'text-gray-600 dark:text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <!-- Botones de acción -->
                                        <div class="flex gap-1">
                                            <!-- Editar -->
                                            <button 
                                                wire:click="editVideo({{ $index }})"
                                                class="p-1 rounded hover:bg-blue-50 dark:hover:bg-blue-800 text-blue-600 dark:text-blue-400 transition-colors duration-200"
                                                title="Editar video"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </button>
                                            
                                            <!-- Eliminar -->
                                            <button 
                                                wire:click="removeVideo({{ $index }})"
                                                class="p-1 rounded hover:bg-red-50 dark:hover:bg-red-800 text-red-600 dark:text-red-400 transition-colors duration-200"
                                                title="Eliminar video"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Descripción en su propia sección -->
                                @if(!empty($video['description']))
                                    <div class="p-3">
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed break-words">{{ $video['description'] }}</p>
                                    </div>
                                @else
                                    <div class="p-3">
                                        <p class="text-sm text-zinc-500 dark:text-zinc-500 italic">Sin descripción</p>
                                    </div>
                                @endif
                                
                                <!-- Botones de posición en la parte inferior -->
                                <div class="px-3 pb-3 border-t border-gray-100 dark:border-zinc-600 pt-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                Posición {{ $loop->iteration }} de {{ count($filteredVideosForEditing) }}
                                            </span>
                                        </div>
                                        
                                        <div class="flex items-center gap-2">
                                            <!-- Mover al inicio -->
                                            @if(!$loop->first)
                                                <button 
                                                    wire:click="moveVideoToTop({{ $index }})"
                                                    class="px-2 py-1 text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors duration-200"
                                                    title="Mover al inicio"
                                                >
                                                    ⬆️ Inicio
                                                </button>
                                            @endif
                                            
                                            <!-- Mover arriba -->
                                            @if(!$loop->first)
                                                <button 
                                                    wire:click="moveVideoUp({{ $index }})"
                                                    class="px-2 py-1 text-xs bg-blue-100 dark:bg-blue-800 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-700 transition-colors duration-200"
                                                    title="Mover hacia arriba"
                                                >
                                                    ⬆️ Arriba
                                                </button>
                                            @endif
                                            
                                            <!-- Mover abajo -->
                                            @if(!$loop->last)
                                                <button 
                                                    wire:click="moveVideoDown({{ $index }})"
                                                    class="px-2 py-1 text-xs bg-blue-100 dark:bg-blue-800 text-blue-700 dark:text-blue-300 rounded hover:bg-blue-200 dark:hover:bg-blue-700 transition-colors duration-200"
                                                    title="Mover hacia abajo"
                                                >
                                                    ⬇️ Abajo
                                                </button>
                                            @endif
                                            
                                            <!-- Mover al final -->
                                            @if(!$loop->last)
                                                <button 
                                                    wire:click="moveVideoToBottom({{ $index }})"
                                                    class="px-2 py-1 text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors duration-200"
                                                    title="Mover al final"
                                                >
                                                    ⬇️ Final
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Formulario para agregar/editar video -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700 overflow-hidden">
                <flux:heading size="sm">
                    {{ $editingIndex !== null ? 'Editar Video' : 'Agregar Nuevo Video' }}
                </flux:heading>
                
                <div class="mt-4 space-y-4 w-full p-4">
                    <div class="w-full">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Título del video</flux:label>
                                <x-help.tooltip content="{{ config('help.playlist_videos.video_title') }}" />
                            </div>
                            <flux:input 
                                wire:model="title" 
                                placeholder="Ej: Conozca el CMS de Zajuna"
                                required 
                            />
                        </flux:field>
                        @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="w-full">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>URL del video (YouTube)</flux:label>
                                <x-help.tooltip content="{{ config('help.playlist_videos.video_url') }}" />
                            </div>
                            <flux:input 
                                wire:model="url" 
                                placeholder="https://www.youtube.com/watch?v=..."
                                required 
                            />
                        </flux:field>
                        @error('url') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="w-full">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Descripción del video</flux:label>
                                <x-help.tooltip content="{{ config('help.playlist_videos.video_description') }}" />
                            </div>
                            <flux:textarea 
                                wire:model="description" 
                                placeholder="Descripción breve del contenido del video..."
                                rows="3"
                                class="w-full resize-none"
                            />
                        </flux:field>
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Texto Alternativo (Accesibilidad) -->
                    <div class="w-full">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Texto alternativo del video (accesibilidad)</flux:label>
                                <flux:textarea 
                                    wire:model.live="altText" 
                                    rows="3" 
                                    placeholder="Describe el contenido del video para usuarios con discapacidades visuales..."
                                    class="w-full resize-none"
                                />
                                <div class="flex justify-between items-center mt-1">
                                    <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                        Describe el contenido del video para accesibilidad
                                    </flux:text>
                                    <span class="text-xs {{ strlen($altText ?? '') > 450 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                                        {{ strlen($altText ?? '') }}/500 caracteres
                                    </span>
                                </div>
                            </flux:field>
                            <x-help.tooltip content="Texto alternativo para accesibilidad. Describe el contenido del video para usuarios con discapacidades visuales y lectores de pantalla." />
                        </div>
                    </div>
                    
                    <!-- Categoría (opcional) -->
                    @if(count($availableUserTypes) > 0)
                        <div class="w-full">
                            <flux:field>
                                <div class="flex items-center gap-2">
                                    <flux:label>Categoría (opcional)</flux:label>
                                    <x-help.tooltip content="{{ config('help.playlist_videos.video_category') }}" />
                                </div>
                                <flux:select wire:model="userType" class="w-full">
                                    <option value="">Sin categoría</option>
                                    @foreach($availableUserTypes as $type)
                                        <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                    @endforeach
                                </flux:select>
                                <flux:text class="text-xs text-gray-500 break-words">
                                    Las categorías te permiten organizar videos por tipo de usuario. Son completamente opcionales.
                                </flux:text>
                            </flux:field>
                            @error('userType') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                    @else
                        <!-- Sin categorías disponibles -->
                        <div class="w-full">
                            <div class="p-3 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded">
                                <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">
                                    📂 Video sin categoría
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                    Este video no tendrá categoría asignada. Puedes crear categorías más tarde si las necesitas.
                                </p>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Vista previa de la URL -->
                    @if($url && $this->getThumbnail($url))
                        <div class="p-3 bg-white dark:bg-zinc-900 rounded border">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Vista previa:</p>
                            <div class="flex items-center gap-3 pr-[17px]">
                                <img src="{{ $this->getThumbnail($url) }}" alt="Preview" class="w-20 h-12 object-cover rounded">
                                <div>
                                    <p class="text-sm font-medium">{{ $title ?: 'Título del video' }}</p>
                                    <p class="text-xs text-gray-500">YouTube Video</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="flex gap-2 pt-2">
                        @if ($editingIndex !== null)
                            <flux:button wire:click="updateVideo" variant="primary">
                                Actualizar Video
                            </flux:button>
                            <flux:button wire:click="cancelEdit" variant="ghost">
                                Cancelar
                            </flux:button>
                        @else
                            <flux:button wire:click="addVideo" variant="primary">
                                Agregar Video
                            </flux:button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Botones del modal -->
            <div class="flex justify-end gap-2">
                <flux:button wire:click="saveChanges" variant="primary">
                    Guardar cambios
                </flux:button>
                <flux:modal.close>
                    <flux:button variant="ghost">Cerrar</flux:button>
                </flux:modal.close>
            </div>
</div> 
    </flux:modal>
    
    <!-- Script para escuchar eventos de sincronización desde ManualesUsuario -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Escuchar eventos JavaScript globales de manual-tabs-updated
            window.addEventListener('manual-tabs-updated', function(event) {
                console.log('PlaylistVideos: Recibiendo evento JS manual-tabs-updated', event.detail);
                
                if (event.detail && event.detail.availableTabs) {
                    @this.call('handleManualTabsUpdate', event.detail.availableTabs);
                }
            });
            
            console.log('PlaylistVideos: Listener de manual-tabs-updated registrado');
        });
    </script>
</x-dashboard.editor.card-elements> 