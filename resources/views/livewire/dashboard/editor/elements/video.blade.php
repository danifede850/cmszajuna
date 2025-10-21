<?php /* @var App\Livewire\Dashboard\Editor\Elements\Video $this */ ?>
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'play'">
    @if(isset($content['videos']) && count($content['videos']) > 0)
        <!-- Mostrar videos -->
        <div class="space-y-4">
            @foreach($content['videos'] as $index => $video)
                @if(!empty($video['src']))
                    @php
                        $style = '';
                        if (isset($video['useCustomSize']) && $video['useCustomSize']) {
                            $styles = [];
                            if (!empty($video['width'])) {
                                $styles[] = 'width: ' . $video['width'] . ($video['widthUnit'] ?? 'px');
                            }
                            if (!empty($video['height'])) {
                                $styles[] = 'height: ' . $video['height'] . ($video['heightUnit'] ?? 'px');
                            }
                            $style = implode('; ', $styles);
                        }
                        
                        // Configuración del fondo
                        $backgroundColor = $video['backgroundColor'] ?? '#000000';
                        $showTitle = $video['showTitle'] ?? true;
                        $titlePosition = $video['titlePosition'] ?? 'top';
                    @endphp
                    
                    <div class="w-full p-1 rounded-t-lg border border-gray-200 dark:border-zinc-700" style="background-color: {{ $backgroundColor }};">
                        <!-- Título encima del video -->
                        @if(!empty($video['title']) && $showTitle && $titlePosition === 'top')
                            <div class="px-4 py-3 text-center">
                                <h3 class="text-lg font-semibold text-white drop-shadow-lg">{{ $video['title'] }}</h3>
                            </div>
                        @endif
                        
                        <div class="relative">
                            <video 
                                class="w-full h-full object-cover" 
                                controls 
                                controlsList="nodownload" 
                                preload="metadata"
                                @if(isset($video['autoplay']) && $video['autoplay']) autoplay muted @endif
                                @if($style) style="{{ $style }}" @endif
                                @if(!empty($video['altText'])) aria-label="{{ e($video['altText']) }}" @endif
                                @if(!empty($video['title'])) title="{{ e($video['title']) }}" @endif
                            >
                                <source src="{{ $video['src'] }}" type="video/mp4">
                                <source src="{{ $video['src'] }}" type="video/webm">
                                <source src="{{ $video['src'] }}" type="video/ogg">
                                Tu navegador no soporta el elemento de video.
                                @if(!empty($video['altText']))
                                    <p>{{ e($video['altText']) }}</p>
                                @endif
                            </video>
                        </div>
                        
                        <!-- Título debajo del video -->
                        @if(!empty($video['title']) && $showTitle && $titlePosition === 'bottom')
                            <div class="px-4 py-3 text-center">
                                <h3 class="text-lg font-semibold text-white drop-shadow-lg">{{ $video['title'] }}</h3>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <!-- Placeholder cuando no hay videos -->
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                </svg>
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay videos agregados</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para añadir videos</flux:text>
            
            <!-- Botón para refrescar la vista -->
            <div class="mt-4">
                <flux:button wire:click="refreshView" variant="ghost" size="sm" class="text-blue-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Actualizar vista
                </flux:button>
            </div>
        </div>
    @endif

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="video-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Gestionar videos</flux:heading>
                <flux:text class="mt-2">Añade, edita y organiza videos en este componente.</flux:text>
            </div>

            <!-- Lista de videos existentes -->
            @if(isset($content['videos']) && count($content['videos']) > 0)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Videos ({{ count($content['videos']) }})</flux:heading>
                    
                    <div class="mt-4 space-y-3">
                        @foreach($content['videos'] as $index => $video)
                            <div class="border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-600">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3">
                                            <!-- Miniatura del video -->
                                            @if(!empty($video['src']))
                                                <video class="w-20 h-12 object-cover rounded border" controls muted preload="metadata">
                                                    <source src="{{ $video['src'] }}" type="video/mp4">
                                                </video>
                                            @else
                                                <div class="w-20 h-12 bg-gray-100 dark:bg-zinc-700 rounded border flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 002 2v8a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            <!-- Información del video -->
                                            <div class="flex-1 flex flex-col min-w-0">
                                                <h4 class="font-medium text-gray-900 dark:text-zinc-100">
                                                    {{ $video['title'] ?? 'Sin título' }}
                                                </h4>
                                                <p class="text-sm text-gray-500 dark:text-zinc-400">
                                                    {{ !empty($video['src']) ? pathinfo($video['src'], PATHINFO_FILENAME) . '.' . pathinfo($video['src'], PATHINFO_EXTENSION) : 'Sin archivo' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Botones de acción -->
                                    <div class="flex items-center space-x-2 ml-4">
                                        <!-- Editar -->
                                        <button wire:click="editVideo({{ $index }})" 
                                                class="p-1 text-blue-500 hover:text-blue-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        
                                        <!-- Eliminar -->
                                        <button @click="if(confirm('¿Estás seguro de que quieres eliminar este video?')) { $wire.removeVideo({{ $index }}) }" 
                                                class="p-1 text-red-500 hover:text-red-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            
            <!-- Formulario para añadir/editar video -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">
                    {{ $editingVideoIndex !== null ? 'Editar video' : 'Añadir nuevo video' }}
                </flux:heading>
                
                <div class="mt-4 space-y-4 p-4">
                    <!-- Título del video -->
                    <div class="flex items-center gap-2">
                        <flux:field class="flex-1">
                            <flux:label>Título del video</flux:label>
                            <flux:input 
                                wire:model="{{ $editingVideoIndex !== null ? 'editVideoTitle' : 'newVideoTitle' }}" 
                                placeholder="Ej: Video promocional del curso" 
                                required
                            />
                        </flux:field>
                        <x-help.tooltip content="{{ config('help.video.title') }}" />
                    </div>

                    <!-- Archivo de video -->
                    <div>
                        <flux:field>
                            <flux:label>Archivo de video</flux:label>
                            <flux:input 
                                type="file" 
                                wire:model="{{ $editingVideoIndex !== null ? 'editVideoFile' : 'newVideoFile' }}" 
                                accept="video/*"
                            />
                        </flux:field>
                        <div wire:loading wire:target="newVideoFile,editVideoFile" class="text-sm text-blue-500 mt-1">
                            Subiendo video...
                        </div>
                    </div>

                    <!-- O usar gestor de archivos -->
                    <div class="text-center">
                        <span class="text-sm text-gray-500">- o -</span>
                    </div>

                    <div>
                        <flux:button 
                            wire:click="$toggle('showFileManager')" 
                            variant="ghost" 
                            class="w-full"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            Seleccionar del gestor de archivos
                        </flux:button>
                    </div>

                    <!-- Video seleccionado del gestor -->
                    @if($selectedVideoFromManager)
                        <div class="border rounded-lg p-3 bg-green-50 dark:bg-green-900/20 dark:border-green-700">
                            <div class="flex items-center space-x-3 mb-2">
                                <video class="w-16 h-10 object-cover rounded border flex-shrink-0" controls muted preload="metadata">
                                    <source src="{{ $selectedVideoFromManager }}" type="video/mp4">
                                </video>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs text-green-700 dark:text-green-300 font-semibold mb-1 whitespace-normal break-all">
                                        ✅ Video seleccionado:
                                    </p>
                                    <div class="max-w-xs overflow-x-auto">
                                        <p class="text-sm text-green-700 dark:text-green-300 whitespace-normal break-all">
                                            {{ pathinfo($selectedVideoFromManager, PATHINFO_FILENAME) }}.{{ pathinfo($selectedVideoFromManager, PATHINFO_EXTENSION) }}
                                        </p>
                                    </div>
                                </div>
                                <button wire:click="$set('selectedVideoFromManager', null)" 
                                        class="text-red-500 hover:text-red-700 flex-shrink-0 ml-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path> 
                                    </svg>
                                </button>
                            </div>
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded p-2">
                                <p class="text-xs text-blue-700 dark:text-blue-300 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Ahora completa el título y haz clic en "{{ $editingVideoIndex !== null ? 'Actualizar video' : 'Añadir video' }}" para agregarlo al componente.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Texto alternativo para accesibilidad -->
                    <div class="flex items-start gap-2">
                        <flux:field class="flex-1">
                            <flux:label>Texto alternativo (accesibilidad)</flux:label>
                            <flux:textarea 
                                wire:model="{{ $editingVideoIndex !== null ? 'editVideoAltText' : 'newVideoAltText' }}" 
                                placeholder="Describe brevemente el contenido del video para usuarios con discapacidad visual..."
                                rows="3"
                            />
                            <div class="mt-1">
                                <p class="text-xs text-gray-500 dark:text-zinc-400">
                                    Mejora la accesibilidad describiendo qué se muestra en el video. Máximo 500 caracteres.
                                </p>
                            </div>
                        </flux:field>
                        <x-help.tooltip content="{{ config('help.video.altText') }}" />
                    </div>

                    <!-- Configuraciones avanzadas -->
                    <div x-data="{ showAdvanced: false }" class="border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-600">
                        <button @click="showAdvanced = !showAdvanced" 
                                class="flex items-center justify-between w-full text-left">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                Configuraciones avanzadas
                            </span>
                            <svg class="w-4 h-4 transition-transform" :class="showAdvanced ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="showAdvanced" x-transition class="mt-4 space-y-4 p-4">
                            <!-- Tamaño personalizado -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <flux:checkbox wire:model.live="useCustomSize" label="Usar tamaño personalizado" />
                                    <x-help.tooltip content="{{ config('help.video.useCustomSize') }}" />
                                </div>
                                
                                @if($useCustomSize)
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="col-span-2 flex items-start gap-2">
                                                <flux:input 
                                                    wire:model.live="width" 
                                                    label="Ancho" 
                                                    type="number" 
                                                    min="0" 
                                                    step="0.1"
                                                    placeholder="800"
                                                    class="flex-1"
                                                />
                                                <x-help.tooltip content="{{ config('help.video.width') }}" />
                                            </div>
                                            <div>
                                                <flux:field>
                                                    <flux:label>Unidad</flux:label>
                                                    <flux:select wire:model.live="widthUnit">
                                                        <option value="px">px</option>
                                                        <option value="%">%</option>
                                                        <option value="rem">rem</option>
                                                        <option value="em">em</option>
                                                    </flux:select>
                                                </flux:field>
                                            </div>
                                        </div>
                                        
                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="col-span-2 flex items-start gap-2">
                                                <flux:input 
                                                    wire:model.live="height" 
                                                    label="Alto" 
                                                    type="number" 
                                                    min="0" 
                                                    step="0.1"
                                                    placeholder="450"
                                                    class="flex-1"
                                                />
                                                <x-help.tooltip content="{{ config('help.video.height') }}" />
                                            </div>
                                            <div>
                                                <flux:field>
                                                    <flux:label>Unidad</flux:label>
                                                    <flux:select wire:model.live="heightUnit">
                                                        <option value="px">px</option>
                                                        <option value="%">%</option>
                                                        <option value="rem">rem</option>
                                                        <option value="em">em</option>
                                                    </flux:select>
                                                </flux:field>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Color de fondo -->
                            <div class="flex items-start gap-2">
                                <flux:field class="flex-1">
                                    <flux:label>Color de fondo</flux:label>
                                    <div class="flex items-center gap-2">
                                        <flux:input 
                                            wire:model.live="backgroundColor" 
                                            type="color" 
                                            class="w-12 h-8" 
                                        />
                                        <flux:input 
                                            wire:model.live="backgroundColor" 
                                            type="text" 
                                            placeholder="#000000" 
                                            class="flex-1"
                                        />
                                    </div>
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.video.backgroundColor') }}" />
                            </div>

                            <!-- Configuración del título -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <flux:checkbox wire:model.live="showTitle" label="Mostrar título" />
                                    <x-help.tooltip content="{{ config('help.video.showTitle') }}" />
                                </div>
                                
                                @if($showTitle)
                                    <div class="flex items-start gap-2">
                                        <flux:field class="flex-1">
                                            <flux:label>Posición del título</flux:label>
                                            <flux:select wire:model.live="titlePosition">
                                                <option value="top">Encima del video</option>
                                                <option value="bottom">Debajo del video</option>
                                            </flux:select>
                                        </flux:field>
                                        <x-help.tooltip content="{{ config('help.video.titlePosition') }}" />
                                    </div>
                                @endif
                            </div>

                            <!-- Configuración de autoplay -->
                            <div class="space-y-3">
                                <div class="flex items-center gap-2">
                                    <flux:checkbox wire:model.live="autoplay" label="Reproducción automática" />
                                    <x-help.tooltip content="{{ config('help.video.autoplay') }}" />
                                </div>
                                
                                @if($autoplay)
                                    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg p-3">
                                        <div class="flex items-start">
                                            <svg class="w-5 h-5 text-amber-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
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
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex justify-end space-x-3 pt-4">
                        @if($editingVideoIndex !== null)
                            <flux:button wire:click="cancelEditVideo" variant="ghost">
                                Cancelar
                            </flux:button>
                            <flux:button wire:click="updateVideo" variant="primary">
                                Actualizar video
                            </flux:button>
                        @else
                            <flux:button wire:click="addVideo" variant="primary">
                                Añadir video
                            </flux:button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Configuración del bloque -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700" 
                 x-data="{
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
                <flux:heading size="sm">Configuración del bloque</flux:heading>
                <div class="mt-4">
                    <div class="flex items-center gap-2">
                        <flux:input 
                            x-model="currentColspan" 
                            @change="validateColspan()"
                            label="Ancho (1-12)" 
                            type="number" 
                            min="1" 
                            x-bind:max="parentColumns" 
                            class="flex-1" />
                        <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
                    </div>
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
                            <p class="text-sm text-amber-700 dark:text-amber-300">
                                {{ session('colspan-warning') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Gestor de archivos -->
            @if($showFileManager)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex justify-between items-center mb-3">
                        <flux:heading size="sm">Seleccionar video existente</flux:heading>
                        <flux:button wire:click="$toggle('showFileManager')" variant="ghost" size="sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </flux:button>
                    </div>
                    
                    <!-- Navegación de directorios -->
                    <div class="flex items-center space-x-1 mb-3 p-2 bg-white dark:bg-zinc-900 rounded-lg">
                        <button wire:click="goToParentDirectory" class="p-1 rounded hover:bg-gray-200 dark:hover:bg-zinc-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        
                        <div class="text-xs text-gray-600 dark:text-zinc-300 truncate">
                            <span wire:click="navigateTo('')" class="cursor-pointer hover:underline">Root</span>
                            @if($currentPath)
                                @foreach(explode('/', $currentPath) as $index => $folder)
                                    <span class="mx-1">/</span>
                                    <span 
                                        wire:click="navigateTo('{{ implode('/', array_slice(explode('/', $currentPath), 0, $index + 1)) }}')"
                                        class="cursor-pointer hover:underline"
                                    >
                                        {{ $folder }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    
                    <!-- Directorios -->
                    @if(count($directories) > 0)
                        <div class="mb-3">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Carpetas:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($directories as $directory)
                                    <div wire:click="navigateTo('{{ $directory['path'] }}')" 
                                         class="flex items-center p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                        </svg>
                                        <span class="text-sm truncate">{{ $directory['name'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Archivos de videos -->
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Videos:</p>
                        @if(count($files) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($files as $file)
                                    <div wire:click="selectVideoFromManager('{{ $file['url'] }}')" 
                                         class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                        <div class="w-full aspect-video rounded-lg overflow-hidden mb-2">
                                            @if(!empty($file['url']))
                                                <video 
                                                    src="{{ $file['url'] }}" 
                                                    class="w-full h-full object-cover bg-black" 
                                                    preload="metadata" 
                                                    muted 
                                                    playsinline
                                                ></video>
                                            @else
                                                <div class="w-full h-full bg-gray-100 dark:bg-zinc-800 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <p class="text-xs truncate">{{ $file['name'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-white dark:bg-zinc-900 rounded-lg text-center">
                                <p class="text-zinc-500 dark:text-zinc-400">No hay videos en esta carpeta</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Botones finales -->
            <div class="flex justify-between">
                <flux:button wire:click="refreshView" variant="ghost" class="text-blue-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Actualizar vista
                </flux:button>
                
                <div class="flex space-x-3">
                    <flux:button @click="$flux.modal('edit-element-{{ $content['id'] }}').close()" variant="ghost">
                        Cerrar
                    </flux:button>
                    
                    <flux:button wire:click="saveChanges" variant="primary">
                        Guardar configuración
                    </flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>
