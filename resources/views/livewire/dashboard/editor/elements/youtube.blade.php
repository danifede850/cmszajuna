<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'video-camera'">
    @if (!empty($content['src']))
        <div class="relative">
            @php
                $videoSrc = $content['src'];
                // Agregar parámetro autoplay si está activado
                if (isset($content['autoplay']) && $content['autoplay']) {
                    $separator = strpos($videoSrc, '?') !== false ? '&' : '?';
                    $videoSrc .= $separator . 'autoplay=1&mute=1';
                }
            @endphp
            <iframe class="w-full aspect-video rounded-lg" 
                src="{{ $videoSrc }}"
                title="{{ $content['title'] ?? 'YouTube video player' }}" 
                frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" 
                allowfullscreen>
            </iframe>
            
            @if(!empty($content['title']))
                <div class="absolute bottom-2 left-2 bg-black bg-opacity-70 text-white px-3 py-1 rounded-md">
                    <h3 class="text-sm font-semibold">{{ $content['title'] }}</h3>
                </div>
            @endif
        </div>
        
        @if(!empty($content['description']))
            <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $content['description'] }}</p>
            </div>
        @endif
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="video-camera" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay video configurado</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para añadir un video</flux:text>
        </div>
    @endif

    <div
        x-data="{
            closeModal(name) {
                $flux.modal(name).close();
            }
        }"
        @close-modal.window="closeModal($event.detail.name)"
    >
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="youtube-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Video</flux:heading>
                    <flux:text class="mt-2">Configura el video de YouTube o sube un video local.</flux:text>
                </div>

                <!-- Configuración del video -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Configuración del video</flux:heading>
                    
                    <!-- Selector de tipo de video -->
                    <div class="mt-4 mb-6">
                        <flux:text class="text-sm text-gray-600 dark:text-gray-400 mb-2">Tipo de video:</flux:text>
                        <div class="flex space-x-2">
                            <flux:button 
                                wire:click="changeVideoType('youtube')" 
                                variant="{{ $videoType === 'youtube' ? 'primary' : 'ghost' }}"
                                size="sm"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                                YouTube
                            </flux:button>
                            <flux:button 
                                wire:click="changeVideoType('local')" 
                                variant="{{ $videoType === 'local' ? 'primary' : 'ghost' }}"
                                size="sm"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Video Local
                            </flux:button>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-12 gap-4">
                        @if($videoType === 'youtube')
                            <!-- Configuración para YouTube -->
                            <div class="col-span-12">
                                <div class="flex items-start gap-2 p-4">
                                    <flux:field class="flex-1">
                                        <flux:label>URL del video de YouTube</flux:label>
                                        <flux:input wire:model.blur="src" wire:change="updateContent" placeholder="https://www.youtube.com/watch?v=... o https://youtu.be/..." />
                                        @error('src') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            Acepta URLs de YouTube en formato: youtube.com/watch?v=ID, youtu.be/ID o youtube.com/embed/ID
                                        </flux:text>
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.youtube.src') }}" />
                                </div>
                            </div>
                        @else
                            <!-- Configuración para video local -->
                            <div class="col-span-12">
                                <flux:text class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Seleccionar video:</flux:text>
                                <div class="space-y-3">
                                    <flux:button wire:click="openFileManager('video')" variant="ghost" class="w-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2h4a1 1 0 011 1v16a1 1 0 01-1 1H3a1 1 0 01-1-1V5a1 1 0 011-1h4z" />
                                        </svg>
                                        Seleccionar del gestor de archivos
                                    </flux:button>
                                    
                                    <div class="text-center text-sm text-gray-500">ó</div>
                                    
                                    <flux:input type="file" wire:model="localVideoFile" accept="video/*" class="w-full" />
                                    @error('localVideoFile') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser un video (máx 50MB)' }}</span> @enderror
                                    <div wire:loading wire:target="localVideoFile" class="text-sm text-blue-500">
                                        Subiendo video...
                                    </div>
                                    <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                        Formatos soportados: MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V (máx 50MB)
                                    </flux:text>
                                </div>
                            </div>
                        @endif
                        
                        @if($src)
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Video actual:</p>
                                        <flux:button 
                                            x-on:click="$dispatch('open-modal', { name: 'delete-video-modal' })" 
                                            variant="ghost" 
                                            size="xs" 
                                            class="text-red-500"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </flux:button>
                                    </div>
                                    <div class="text-xs text-gray-600 dark:text-gray-400 truncate">
                                        {{ $videoType === 'youtube' ? 'YouTube: ' : 'Local: ' }}{{ basename($src) }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="col-span-12">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Título del video (opcional)</flux:label>
                                    <flux:input wire:model.blur="title" wire:change="updateContent" placeholder="Título que aparecerá sobre el video" />
                                    @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.videos.title') }}" />
                            </div>
                        </div>
                        
                        <!-- Texto Alternativo (Accesibilidad) -->
                        <div class="col-span-12">
                            <div class="flex items-center gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Texto alternativo del video (accesibilidad)</flux:label>
                                    <flux:textarea wire:model.live="altText" rows="3" placeholder="Describe el contenido del video para usuarios con discapacidades visuales..." />
                                    <div class="flex justify-between items-center mt-1">
                                        <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                            Describe el contenido y propósito del video para accesibilidad
                                        </flux:text>
                                        <span class="text-xs {{ strlen($altText ?? '') > 450 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                                            {{ strlen($altText ?? '') }}/500 caracteres
                                        </span>
                                    </div>
                                </flux:field>
                                <x-help.tooltip content="Texto alternativo para accesibilidad. Describe el contenido del video para usuarios con discapacidades visuales y lectores de pantalla." />
                            </div>
                        </div>

                        <!-- Configuración de autoplay -->
                        <div class="col-span-12">
                            <div class="space-y-3 p-4">
                                <div class="flex items-center gap-2">
                                    <flux:checkbox wire:model.live="autoplay" label="Reproducción automática" />
                                    <x-help.tooltip content="Activa esta opción para que el video se reproduzca automáticamente al cargar. Nota: algunos navegadores bloquean la reproducción automática." />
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
                    </div>
                </div>

                <!-- Vista previa del video -->
                @if($src && !$errors->has('src'))
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Vista previa</flux:heading>
                        <div class="mt-4">
                            <div class="w-full aspect-video rounded-lg overflow-hidden">
                                @if($videoType === 'youtube')
                                    @php
                                        $previewSrc = $this->getYouTubeEmbedUrl($src);
                                        if ($autoplay) {
                                            $separator = strpos($previewSrc, '?') !== false ? '&' : '?';
                                            $previewSrc .= $separator . 'autoplay=1&mute=1';
                                        }
                                    @endphp
                                    <iframe class="w-full h-full" 
                                        src="{{ $previewSrc }}" 
                                        title="Vista previa del video" 
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                @else
                                    <video class="w-full h-full" controls preload="metadata"
                                        @if($autoplay) autoplay muted @endif>
                                        <source src="{{ $src }}" type="video/mp4">
                                        <source src="{{ $src }}" type="video/webm">
                                        <source src="{{ $src }}" type="video/ogg">
                                        Tu navegador no soporta el elemento de video.
                                    </video>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Configuración del layout -->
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
                    <flux:heading size="sm">Configuración del layout</flux:heading>
                    <div class="mt-4">
                        <flux:input 
                            x-model="currentColspan" 
                            @change="validateColspan()"
                            label="Ancho (1-12)" 
                            type="number" 
                            min="1" 
                            x-bind:max="parentColumns" />
                        @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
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
                        
                        <!-- Archivos de video -->
                        <div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Videos:</p>
                            @if(count($files) > 0)
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    @foreach($files as $file)
                                        <div wire:click="selectVideoFromManager('{{ $file['url'] }}')" 
                                             class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700 transition-colors">
                                            <div class="w-full aspect-video mb-1 rounded overflow-hidden">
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
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <p class="text-xs truncate text-center">{{ $file['name'] }}</p>
                                            <p class="text-xs text-gray-500 text-center uppercase">{{ $file['extension'] }}</p>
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
                        <flux:button wire:click="saveChanges" variant="primary" >
                            <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                            <div wire:loading wire:target="saveChanges">Guardando...</div>
                        </flux:button>
                    </div>
            </div>
            </div>
        </flux:modal>
        <flux:modal name="delete-video-modal" class="min-w-[22rem]">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">¿Estás seguro de querer eliminar este video?</flux:heading>
            <flux:text class="mt-2">
                <p>Esta acción no se puede revertir.</p>
            </flux:text>
        </div>
        <div class="flex gap-2">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Cancelar</flux:button>
            </flux:modal.close>
            <form wire:submit.prevent="removeVideo">
                <flux:button type="submit" variant="danger">
                    Eliminar video
                </flux:button>
            </form>
        </div>
    </div>
</flux:modal>
        </div>
</x-dashboard.editor.card-elements>