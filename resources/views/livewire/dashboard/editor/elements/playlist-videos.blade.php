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
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[900px] overflow-y-auto max-h-[90vh]" x-on:open="$wire.resetModalState()">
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
                        <flux:label>Categoría por defecto (opcional)</flux:label>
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
                        <flux:input 
                            x-model="currentColspan" 
                            @change="validateColspan()"
                            label="Ancho (1-12)" 
                            type="number" 
                            min="1" 
                            x-bind:max="parentColumns" 
                        />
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
                        <!-- Estado actual de categorías -->
                        <div class="p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg">
                            <div class="flex items-start gap-2">
                                <flux:icon name="tag" class="w-5 h-5 text-blue-600 mt-0.5" />
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                        🏷️ Categorías disponibles ({{ count($availableUserTypes) }})
                                    </p>
                                    <div class="mt-2 flex flex-wrap gap-1">
                                        @foreach($availableUserTypes as $index => $type)
                                            <div class="flex items-center gap-1 bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200 px-2 py-1 rounded text-xs">
                                                @if($editingCategoryIndex === $index)
                                                    <flux:input 
                                                        wire:model="editingCategoryName" 
                                                        wire:keydown.enter="updateCategory"
                                                        wire:keydown.escape="cancelEditCategory"
                                                        class="w-20 h-5 text-xs bg-white dark:bg-blue-900 border-0 rounded px-1"
                                                        autofocus
                                                    />
                                                    <flux:button size="xs" wire:click="updateCategory" variant="ghost" class="p-0 w-4 h-4">
                                                        <flux:icon name="check" class="w-3 h-3 text-green-600" />
                                                    </flux:button>
                                                    <flux:button size="xs" wire:click="cancelEditCategory" variant="ghost" class="p-0 w-4 h-4">
                                                        <flux:icon name="x" class="w-3 h-3 text-red-600" />
                                                    </flux:button>
                                                @else
                                                    <span>{{ $type['label'] }}</span>
                                                    <flux:button size="xs" wire:click="editCategory({{ $index }})" variant="ghost" class="p-0 w-4 h-4">
                                                        <flux:icon name="pencil" class="w-3 h-3" />
                                                    </flux:button>
                                                    <flux:button size="xs" wire:click="deleteCategory({{ $index }})" variant="ghost" class="p-0 w-4 h-4">
                                                        <flux:icon name="trash" class="w-3 h-3 text-red-600" />
                                                    </flux:button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Componente listo para usar sin categorías -->
                        <div class="p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg">
                            <div class="flex items-start gap-2">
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
                    
                    <!-- Agregar nueva categoría (opcional) -->
                    <div class="p-3 bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <div class="flex items-center gap-2 mb-2">
                            <flux:icon name="plus" class="w-4 h-4 text-gray-600 dark:text-gray-400" />
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Agregar categoría (opcional)
                            </p>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">
                            Las categorías son opcionales. Si no necesitas organizar videos por tipo de usuario, puedes omitir este paso.
                        </p>
                        <div class="flex gap-2">
                            <div class="flex items-start gap-2 flex-1">
                                <flux:field class="flex-1">
                                    <flux:input 
                                        wire:model="newCategoryName" 
                                        placeholder="Nombre de la categoría..."
                                        wire:keydown.enter="addCategory"
                                    />
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.playlist_videos.user_type') }}" />
                            </div>
                            <flux:button wire:click="addCategory" variant="primary" size="sm">
                                Agregar
                            </flux:button>
                        </div>
                        @error('newCategoryName') 
                            <span class="text-red-500 dark:text-red-400 text-xs mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                    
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
                        <flux:heading size="sm">Videos ({{ count($content['videos']) }})</flux:heading>
                        <flux:button 
                            wire:click="sortVideosByCategory" 
                            variant="ghost" 
                            size="sm"
                            icon="chevrons-up-down"
                        >
                            Ordenar por Categoría
                        </flux:button>
                    </div>
                    
                    <div class="mt-4 space-y-3 max-h-64 overflow-y-auto">
                        @foreach ($content['videos'] as $index => $video)
                            <div class="bg-white dark:bg-zinc-700 rounded-lg border overflow-hidden">
                                <!-- Header con título y badge -->
                                <div class="flex items-start justify-between p-3 border-b border-gray-100 dark:border-zinc-600">
                                    <div class="flex items-center gap-3 flex-1 min-w-0">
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
                
                <div class="mt-4 space-y-4 w-full">
                    <div class="w-full">
                        <flux:input 
                            wire:model="title" 
                            label="Título del video" 
                            placeholder="Ej: Conozca el CMS de Zajuna"
                            required 
                            class="w-full"
                        />
                        @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="w-full">
                        <flux:input 
                            wire:model="url" 
                            label="URL del video (YouTube)" 
                            placeholder="https://www.youtube.com/watch?v=..."
                            required 
                            class="w-full"
                        />
                        @error('url') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="w-full">
                        <flux:field>
                            <flux:label>Descripción del video</flux:label>
                            <flux:textarea 
                                wire:model="description" 
                                placeholder="Descripción breve del contenido del video..."
                                rows="3"
                                class="w-full resize-none"
                            />
                        </flux:field>
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Categoría (opcional) -->
                    @if(count($availableUserTypes) > 0)
                        <div class="w-full">
                            <flux:field>
                                <flux:label>Categoría (opcional)</flux:label>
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