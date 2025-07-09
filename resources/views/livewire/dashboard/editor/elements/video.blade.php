<?php /* @var App\Livewire\Dashboard\Editor\Elements\Video $this */ ?>
<div class="col-span-{{ $content['colspan'] ?? 1 }}">
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']" :noColspan="true">
        @if (($content['src']) != '')
            @php
                $style = '';
                if (isset($content['useCustomSize']) && $content['useCustomSize']) {
                    $styles = [];
                    if (!empty($content['width'])) {
                        $styles[] = 'width: ' . $content['width'] . ($content['widthUnit'] ?? 'px');
                    }
                    if (!empty($content['height'])) {
                        $styles[] = 'height: ' . $content['height'] . ($content['heightUnit'] ?? 'px');
                    }
                    $style = implode('; ', $styles);
                }
                
                // Configuración del fondo
                $backgroundColor = $content['backgroundColor'] ?? '#000000';
                $showTitle = $content['showTitle'] ?? true;
                $titlePosition = $content['titlePosition'] ?? 'top';
            @endphp
            @php
                $previewClasses = (!isset($content['useCustomSize']) || !$content['useCustomSize']) ? 'w-full h-full object-cover' : 'object-cover';
                $previewStyle = $style;
            @endphp
            
            <div class="w-full p-1 rounded-t-lg" style="background-color: {{ $backgroundColor }};">
                <!-- Título encima del video -->
                @if(!empty($content['title']) && $showTitle && $titlePosition === 'top')
                    <div class="px-4 py-3 text-center">
                        <h3 class="text-lg font-semibold text-white drop-shadow-lg">{{ $content['title'] }}</h3>
                    </div>
                @endif
                
                <div class="relative">
                    <video 
                        class="{{ $previewClasses }}" 
                        controls 
                        controlsList="nodownload" 
                        preload="metadata"
                        @if($previewStyle) style="{{ $previewStyle }}" @endif
                    >
                        <source src="{{ $content['src'] }}" type="video/mp4">
                        <source src="{{ $content['src'] }}" type="video/webm">
                        <source src="{{ $content['src'] }}" type="video/ogg">
                        Tu navegador no soporta el elemento de video.
                    </video>
                </div>
                
                <!-- Título debajo del video -->
                @if(!empty($content['title']) && $showTitle && $titlePosition === 'bottom')
                    <div class="px-4 py-3 text-center">
                        <h3 class="text-lg font-semibold text-white drop-shadow-lg">{{ $content['title'] }}</h3>
                    </div>
                @endif
            </div>
        @else
            <div
                class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <flux:text class="text-zinc-500 dark:text-zinc-400">No hay video seleccionado</flux:text>
                <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para
                    seleccionar un video</flux:text>
            </div>
        @endif
    </x-dashboard.editor.card-elements>

    <!-- Modal dentro del mismo div raíz -->
    <div
        x-data="{
            closeModal(name) {
                $flux.modal(name).close();
            }
        }"
        @close-modal.window="closeModal($event.detail.name)"
    >
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[600px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="video-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar video</flux:heading>
                    <flux:text class="mt-2">Gestiona el video.</flux:text>
                </div>
                
                <!-- Seleccionar video -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Seleccionar video</flux:heading>
                    
                    <div class="grid grid-cols-12 gap-4 mt-4">
                        <div class="col-span-12">
                            <div class="flex flex-col space-y-4">
                                <!-- Subir nuevo video -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Subir nuevo video
                                    </label>
                                    <div class="flex items-center space-x-2">
                                        <flux:input 
                                            type="file" 
                                            wire:model="videoFile" 
                                            accept="video/*"
                                            class="flex-grow"
                                        />
                                    </div>
                                    @error('videoFile') 
                                        <span class="text-red-500 dark:text-red-400 text-xs block mt-1">{{ $message }}</span> 
                                    @enderror
                                    <div wire:loading wire:target="videoFile" class="text-sm text-blue-500 mt-1">
                                        Subiendo video...
                                    </div>
                                    @if(session('video-success'))
                                        <div class="text-green-600 dark:text-green-400 text-xs mt-1">
                                            {{ session('video-success') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- O usar gestor de archivos -->
                                <div class="text-center text-sm text-gray-500">- o -</div>

                                <div>
                                    <flux:button 
                                        wire:click="$toggle('showFileManager')" 
                                        variant="ghost" 
                                        class="w-full"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                        </svg>
                                        Seleccionar del gestor de archivos
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                        
                        @if($content['src'])
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Video actual:</p>
                                    <div class="flex items-center">
                                        <video src="{{ $content['src'] }}" class="h-16 w-auto object-contain mr-2" controls muted preload="metadata"></video>
                                        <div class="text-xs text-gray-600 dark:text-gray-400 break-all">
                                            {{ basename($content['src']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-span-12">
                            <div class="flex items-center gap-2">
                                <flux:input 
                                    wire:model="title" 
                                    label="Título del video (opcional)" 
                                    placeholder="Título que aparecerá sobre el video" 
                                    class="flex-1" 
                                />
                                <x-help-tooltip content="Título opcional que se muestra sobre el video" />
                            </div>
                            @error('title') 
                                <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Configuración del tamaño del video -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Tamaño del video</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        <!-- Control para activar tamaño personalizado -->
                        <div>
                            <div class="flex items-center gap-2">
                                <flux:checkbox wire:model.live="useCustomSize" wire:change="updateSize" label="Usar tamaño personalizado" />
                                <x-help-tooltip content="Activa esta opción para definir un tamaño específico para el video" />
                            </div>
                        </div>
                        
                        @if($useCustomSize)
                            <!-- Configuración del ancho -->
                            <div class="grid grid-cols-12 gap-2">
                                <div class="col-span-8">
                                    <flux:input 
                                        wire:model.live="width" 
                                        wire:change="updateSize"
                                        label="Ancho" 
                                        type="number" 
                                        min="0" 
                                        step="0.1"
                                        placeholder="Ej: 800"
                                    />
                                </div>
                                <div class="col-span-4">
                                    <flux:field>
                                        <flux:label>Unidad</flux:label>
                                        <flux:select wire:model.live="widthUnit" wire:change="updateSize">
                                            <option value="px">px</option>
                                            <option value="%">%</option>
                                            <option value="rem">rem</option>
                                            <option value="em">em</option>
                                            <option value="vw">vw</option>
                                            <option value="vh">vh</option>
                                        </flux:select>
                                    </flux:field>
                                </div>
                            </div>
                            
                            <!-- Configuración del alto -->
                            <div class="grid grid-cols-12 gap-2">
                                <div class="col-span-8">
                                    <flux:input 
                                        wire:model.live="height" 
                                        wire:change="updateSize"
                                        label="Alto" 
                                        type="number" 
                                        min="0" 
                                        step="0.1"
                                        placeholder="Ej: 450"
                                    />
                                </div>
                                <div class="col-span-4">
                                    <flux:field>
                                        <flux:label>Unidad</flux:label>
                                        <flux:select wire:model.live="heightUnit" wire:change="updateSize">
                                            <option value="px">px</option>
                                            <option value="%">%</option>
                                            <option value="rem">rem</option>
                                            <option value="em">em</option>
                                            <option value="vw">vw</option>
                                            <option value="vh">vh</option>
                                        </flux:select>
                                    </flux:field>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-blue-700 dark:text-blue-300 text-xs font-medium">Unidades disponibles:</p>
                                        <ul class="text-blue-600 dark:text-blue-400 text-xs mt-1 space-y-1">
                                            <li><strong>px:</strong> Píxeles (fijo)</li>
                                            <li><strong>%:</strong> Porcentaje del contenedor padre</li>
                                            <li><strong>rem:</strong> Relativo al tamaño de fuente raíz</li>
                                            <li><strong>em:</strong> Relativo al tamaño de fuente del elemento</li>
                                            <li><strong>vw:</strong> Porcentaje del ancho de la ventana</li>
                                            <li><strong>vh:</strong> Porcentaje del alto de la ventana</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                                    
                <!-- Configuración de fondo y título -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Fondo y título</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        <!-- Mostrar título -->
                        <div>
                            <div class="flex items-center gap-2">
                                <flux:checkbox wire:model.live="showTitle" wire:change="updateBackground" label="Mostrar título" />
                                <x-help-tooltip content="Activa esta opción para mostrar el título del video" />
                            </div>
                        </div>
                        
                        @if($showTitle)
                            <!-- Posición del título -->
                            <div>
                                <flux:field>
                                    <flux:label>Posición del título</flux:label>
                                    <flux:select wire:model.live="titlePosition" wire:change="updateBackground">
                                        <option value="top">Encima del video</option>
                                        <option value="bottom">Debajo del video</option>
                                    </flux:select>
                                </flux:field>
                            </div>
                        @endif
                        
                        <!-- Color de fondo -->
                        <div>
                            <flux:field>
                                <flux:label>Color de fondo</flux:label>
                                <div class="flex items-center gap-2">
                                    <flux:input 
                                        wire:model.live="backgroundColor" 
                                        wire:change="updateBackground"
                                        type="color" 
                                        class="w-12 h-8" 
                                    />
                                    <flux:input 
                                        wire:model.live="backgroundColor" 
                                        wire:change="updateBackground"
                                        type="text" 
                                        placeholder="#000000" 
                                        class="flex-1"
                                    />
                                    <x-help-tooltip content="Color de fondo que aparecerá detrás del video y título" />
                                </div>
                            </flux:field>
                            @error('backgroundColor') 
                                <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                            @enderror
                        </div>
                        
                        <!-- Vista previa del fondo -->
                        <div class="bg-white dark:bg-zinc-900 rounded-lg p-3 border">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-2">Vista previa:</p>
                            <div class="w-full h-20 rounded-lg flex items-center justify-center" style="background-color: {{ $backgroundColor }};">
                                @if($showTitle && !empty($title))
                                    <span class="text-white text-sm font-semibold drop-shadow-lg">{{ $title ?: 'Título del video' }}</span>
                                @else
                                    <span class="text-white text-xs opacity-75">Fondo del video</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                                    
                <!-- Configuración del bloque -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Configuración del bloque</flux:heading>
                    <div class="mt-4">
                        <flux:input wire:model="colspan" label="Ancho (1-12)" type="number" min="1" max="12" />
                        <div class="mt-2">
                            <flux:button wire:click="updateColspan" variant="primary" size="sm">
                                Actualizar ancho
                            </flux:button>
                        </div>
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
                                            <div class="w-full aspect-video bg-gray-100 dark:bg-zinc-800 rounded-lg flex items-center justify-center mb-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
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

                <div class="flex justify-between items-center">
                    <div>
                        @if($hasChanges)
                            <span class="text-amber-500 dark:text-amber-400 text-sm flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                Cambios sin guardar
                            </span>
                        @endif
                    </div>
                    <div class="flex space-x-3">
                        <flux:button @click="$flux.modal('edit-element-{{ $content['id'] }}').close()" variant="ghost">
                            Cancelar
                        </flux:button>
                        
                        <flux:button wire:click="saveChanges" variant="primary" @class(['opacity-50 cursor-not-allowed' => !$hasChanges])>
                            <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                            <div wire:loading wire:target="saveChanges">Guardando...</div>
                        </flux:button>
                    </div>
                </div>
            </div>
        </flux:modal>
    </div>
</div> 