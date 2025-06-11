<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'play'">
    <!-- Vista previa de la lista de reproducción -->
    @if (count($content['videos'] ?? []) > 0)
        <div class="p-4">
            <h3 class="text-lg font-semibold mb-4 text-center">{{ $componentTitle }}</h3>
            
            <!-- Mini cuadrícula de vista previa -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                @foreach(array_slice($content['videos'], 0, 6) as $video)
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
                                <span class="px-2 py-1 text-xs font-semibold rounded-full text-white bg-blue-600">
                                    {{ $video['userType'] ?? 'Sin categoría' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-2">
                            <h4 class="text-sm font-medium truncate">{{ $video['title'] ?? 'Sin título' }}</h4>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if(count($content['videos']) > 6)
                <p class="text-center text-gray-500 text-sm">Y {{ count($content['videos']) - 6 }} videos más...</p>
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
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[900px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Editar Lista de Reproducción</flux:heading>
                <flux:text class="mt-2">Gestiona los videos de la lista de reproducción y configura el tipo de usuario.</flux:text>
            </div>
            
            <!-- Configuración del componente -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del componente</flux:heading>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <flux:input 
                        wire:model.live="componentTitle" 
                        wire:change="updateComponentTitle"
                        label="Título del componente" 
                        placeholder="Lista de Reproducción" 
                    />
                    
                    <flux:field>
                        <flux:label>Categoría por defecto</flux:label>
                        <flux:select wire:model.live="defaultUserType" wire:change="updateDefaultUserType">
                            @if(count($availableUserTypes) > 0)
                                <option value="">Seleccionar categoría</option>
                                @foreach($availableUserTypes as $type)
                                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                @endforeach
                            @else
                                <option value="">Primero sincroniza con Manual de Usuario</option>
                            @endif
                        </flux:select>
                    </flux:field>
                    
                    <flux:input 
                        wire:model.live="colspan" 
                        wire:change="updateColspan" 
                        label="Ancho (1-12)" 
                        type="number" 
                        min="1" 
                        max="12" 
                    />
                </div>
                
                <!-- Estado de Sincronización y Botón -->
                <div class="mt-4 space-y-3">
                    @if($currentActiveTab)
                        <div class="p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg">
                            <div class="flex items-start gap-2">
                                <flux:icon name="check-circle" class="w-5 h-5 text-green-600 mt-0.5" />
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                                        ✅ Sincronizado con Manual de Usuario
                                    </p>
                                    <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                                        Pestaña activa: <strong>{{ $currentActiveTab }}</strong><br>
                                        Las categorías se actualizan automáticamente desde las pestañas del manual.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif(count($availableUserTypes) > 0)
                        <div class="p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg">
                            <div class="flex items-start gap-2">
                                <flux:icon name="check-circle" class="w-5 h-5 text-green-600 mt-0.5" />
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                                        ✅ Sincronizado automáticamente ({{ count($availableUserTypes) }} categorías)
                                    </p>
                                    <p class="text-sm text-green-700 dark:text-green-300 mt-1">
                                        @foreach($availableUserTypes as $index => $type)
                                            <span class="inline-block bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200 px-2 py-0.5 rounded text-xs mr-1 mb-1">{{ $type['label'] }}</span>
                                        @endforeach
                                    </p>
                                    <p class="text-xs text-green-600 dark:text-green-400 mt-2">
                                        💡 Las categorías se actualizan automáticamente cuando editas las pestañas del Manual de Usuario
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-3 bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-700 rounded-lg">
                            <div class="flex items-start gap-2">
                                <flux:icon name="exclamation-triangle" class="w-5 h-5 text-orange-600 mt-0.5" />
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-orange-800 dark:text-orange-200">
                                        ⚠️ Sin categorías configuradas
                                    </p>
                                    <p class="text-sm text-orange-700 dark:text-orange-300 mt-1">
                                        Para que funcione correctamente, primero debes:<br>
                                        <strong>1.</strong> Agregar un Manual de Usuario a esta página<br>
                                        <strong>2.</strong> Hacer clic en "Sincronizar" para obtener las pestañas<br>
                                        <strong>3.</strong> Las pestañas del manual aparecerán como categorías aquí
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Botones de Sincronización Manual (solo si no hay categorías) -->
                    @if(count($availableUserTypes) == 0)
                        <div class="flex justify-between items-center gap-2">
                            <div class="flex gap-2">
                                <flux:button wire:click="syncWithManual" variant="outline" size="sm" icon="arrow-path">
                                    Obtener pestañas del Manual
                                </flux:button>
                                <flux:button wire:click="addVisibleTabs" variant="filled" size="sm" icon="plus">
                                    Agregar "instructor" (test)
                                </flux:button>
                            </div>
                            
                            <span class="text-xs text-gray-500">
                                Solo si la sincronización automática falla
                            </span>
                        </div>
                    @else
                        <!-- Información de estado -->
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500">
                                🔄 Sincronización automática activa
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ count($availableUserTypes) }} categorías disponibles
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Lista de videos existentes -->
            @if (count($content['videos'] ?? []) > 0)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Videos ({{ count($content['videos']) }})</flux:heading>
                    
                    <div class="mt-4 space-y-3 max-h-64 overflow-y-auto">
                        @foreach ($content['videos'] as $index => $video)
                            <div class="flex items-center justify-between p-3 bg-white dark:bg-zinc-700 rounded-lg border">
                                <div class="flex items-center gap-3 flex-1">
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
                                    
                                    <!-- Información del video -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-medium text-zinc-800 dark:text-zinc-200 truncate">{{ $video['title'] }}</h4>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400 truncate">{{ $video['description'] ?? 'Sin descripción' }}</p>
                                        <span class="inline-block mt-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $video['userType'] ?? 'Sin categoría' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Acciones -->
                                <div class="flex gap-1 flex-shrink-0">
                                    <!-- Mover arriba -->
                                    @if($index > 0)
                                        <flux:button size="sm" icon="chevron-up" variant="ghost" wire:click="moveVideoUp({{ $index }})">
                                        </flux:button>
                                    @endif
                                    
                                    <!-- Mover abajo -->
                                    @if($index < count($content['videos']) - 1)
                                        <flux:button size="sm" icon="chevron-down" variant="ghost" wire:click="moveVideoDown({{ $index }})">
                                        </flux:button>
                                    @endif
                                    
                                    <!-- Editar -->
                                    <flux:button size="sm" icon="pencil" variant="ghost" wire:click="editVideo({{ $index }})">
                                    </flux:button>
                                    
                                    <!-- Eliminar -->
                                    <flux:button size="sm" icon="trash" variant="ghost" class="text-red-600 hover:text-red-800" wire:click="removeVideo({{ $index }})">
                                    </flux:button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Formulario para agregar/editar video -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">
                    {{ $editingIndex !== null ? 'Editar Video' : 'Agregar Nuevo Video' }}
                </flux:heading>
                
                <div class="mt-4 space-y-4">
                    <flux:input 
                        wire:model="title" 
                        label="Título del video" 
                        placeholder="Ej: Conozca el CMS de Zajuna"
                        required 
                    />
                    @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    
                    <flux:input 
                        wire:model="url" 
                        label="URL del video (YouTube)" 
                        placeholder="https://www.youtube.com/watch?v=..."
                        required 
                    />
                    @error('url') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    
                    <div>
                        <flux:field>
                            <flux:label>Descripción del video</flux:label>
                            <flux:textarea 
                                wire:model="description" 
                                placeholder="Descripción breve del contenido del video..."
                                rows="3"
                            />
                        </flux:field>
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <flux:field>
                        <flux:label>Categoría (Pestaña del Manual)</flux:label>
                        <flux:select wire:model="userType" required>
                            @if(count($availableUserTypes) > 0)
                                <option value="">Seleccionar categoría</option>
                                @foreach($availableUserTypes as $type)
                                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                @endforeach
                            @else
                                <option value="">⚠️ Primero sincroniza con Manual de Usuario</option>
                            @endif
                        </flux:select>
                        <flux:text class="text-xs text-gray-500">
                            @if(count($availableUserTypes) > 0)
                                Esta categoría debe coincidir con una pestaña del Manual de Usuario para que se sincronicen automáticamente.
                            @else
                                Primero debes sincronizar con el Manual de Usuario para obtener las categorías disponibles.
                            @endif
                        </flux:text>
                    </flux:field>
                    @error('userType') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    
                    <!-- Vista previa de la URL -->
                    @if($url && $this->getThumbnail($url))
                        <div class="p-3 bg-white dark:bg-zinc-900 rounded border">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Vista previa:</p>
                            <div class="flex items-center gap-3">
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
            <div class="flex justify-end">
                @if($hasChanges)
                    <flux:button wire:click="saveChanges" variant="primary">
                        Guardar cambios
                    </flux:button>
                @else
                    <flux:modal.close>
                        <flux:button variant="ghost">Cerrar</flux:button>
                    </flux:modal.close>
                @endif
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