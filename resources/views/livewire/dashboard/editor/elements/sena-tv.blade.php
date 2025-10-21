<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'tv'">
    @if (!empty($content['src']))
        <!-- Layout de dos columnas igual que en landing -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Columna izquierda: Video principal -->
            <div class="relative">
                @if(!empty($currentVideo))
                    @php
                        $videoSrc = $currentVideo;
                        // Agregar parámetro autoplay si está activado
                        if (isset($content['autoplay']) && $content['autoplay']) {
                            $separator = strpos($videoSrc, '?') !== false ? '&' : '?';
                            $videoSrc .= $separator . 'autoplay=1&mute=1';
                        }
                    @endphp
                    <iframe class="w-full aspect-video rounded-lg shadow-sm" 
                        src="{{ $videoSrc }}"
                        title="{{ $currentTitle }}" 
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" 
                        allowfullscreen
                        wire:key="preview-video-{{ $currentVideo }}">
                    </iframe>
                @else
                    <div class="w-full aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                        <div class="text-center text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                            </svg>
                            <p class="text-sm">Configura un video o selecciona un episodio</p>
                        </div>
                    </div>
                @endif
                
                <!-- Título del video principal -->
                <div class="mt-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900 dark:text-gray-100 mb-1">
                            {{ $currentTitle }}
                        </h3>
                        @if($currentVideo !== $src && !empty($src))
                            <button wire:click="resetToMainVideo" 
                                    class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                </svg>
                                Volver al principal
                            </button>
                        @endif
                    </div>
                    @if(!empty($currentDescription))
                        <p class="text-gray-600 dark:text-gray-400 text-xs leading-relaxed">
                            {{ $currentDescription }}
                        </p>
                    @endif
                </div>
            </div>
            
            <!-- Columna derecha: Lista de episodios -->
            <div>
                @if($showEpisodes && !empty($episodes))
                    <div class="space-y-2 p-2" style=" scrollbar-width: thin; scrollbar-color: #10b981 #f3f4f6; overflow-y: auto; max-height: 300px;">
                        @foreach($episodes as $index => $episode)
                            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:shadow-sm transition-all cursor-pointer relative {{ ($currentVideo === $this->getYouTubeEmbedUrl($episode['url'] ?? '')) ? 'ring-2 ring-green-500 bg-green-50 dark:bg-green-900/20' : '' }} {{ isset($episode['isMain']) && $episode['isMain'] ? 'border-blue-300 dark:border-blue-600' : '' }}"
                                 wire:click="selectEpisode({{ $index }})"
                                 wire:key="episode-preview-{{ $index }}">
                                @if(isset($episode['isMain']) && $episode['isMain'])
                                    <!-- Indicador de video principal -->
                                    <div class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs px-2 py-0.5 rounded-full font-bold z-10">
                                        PRINCIPAL
                                    </div>
                                @endif
                                <div class="flex gap-2 p-2">
                                    <!-- Thumbnail del episodio -->
                                    <div class="flex-shrink-0">
                                        <div class="w-20 h-12 rounded overflow-hidden relative bg-gray-200 dark:bg-gray-700">
                                            @php
                                                $thumbnailUrl = '';
                                                if (!empty($episode['url'])) {
                                                    // Extraer ID del video de YouTube
                                                    preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\n?#]+)/', $episode['url'], $matches);
                                                    if (!empty($matches[1])) {
                                                        $videoId = $matches[1];
                                                        $thumbnailUrl = "https://img.youtube.com/vi/{$videoId}/mqdefault.jpg";
                                                    }
                                                }
                                            @endphp
                                            
                                            @if($thumbnailUrl)
                                                <!-- Miniatura real de YouTube -->
                                                <img src="{{ $thumbnailUrl }}" 
                                                     alt="Miniatura de {{ $episode['title'] }}"
                                                     class="w-full h-full object-cover"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <!-- Fallback si falla la imagen -->
                                                <div class="w-full h-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center" style="display: none;">
                                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                                                    </svg>
                                                </div>
                                            @else
                                                <!-- Placeholder cuando no hay URL -->
                                                <div class="w-full h-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            
                                            <!-- Logo SENA -->
                                            <div class="absolute top-0.5 left-0.5">
                                                <div class="w-3 h-3 bg-black bg-opacity-40 rounded-full flex items-center justify-center">
                                                    <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            
                                            <!-- Botón de play / indicador de reproducción -->
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <div class="w-6 h-6 bg-black bg-opacity-70 rounded-full flex items-center justify-center">
                                                    @if($currentVideo === $this->getYouTubeEmbedUrl($episode['url'] ?? ''))
                                                        <!-- Indicador de reproducción activa -->
                                                        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                                    @else
                                                        <!-- Botón de play normal -->
                                                        <svg class="w-3 h-3 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z"/>
                                                        </svg>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Duración -->
                                            <div class="absolute bottom-0.5 right-0.5 bg-black bg-opacity-80 text-white text-xs px-1 rounded">
                                                {{ $episode['duration'] ?? '30:00' }}
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Información del episodio -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs font-semibold text-gray-900 dark:text-gray-100 mb-1 line-clamp-2 leading-tight">
                                            {{ $episode['title'] }}
                                        </h4>
                                        <p class="text-xs text-gray-600 dark:text-gray-400 line-clamp-2 leading-relaxed mb-1">
                                            {{ $episode['description'] }}
                                        </p>
                                        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-2 h-2" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                                </svg>
                                                SENA
                                            </span>
                                            @if(!empty($episode['date']))
                                                <span>{{ \Carbon\Carbon::parse($episode['date'])->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                        <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/>
                        </svg>
                        <p class="text-xs">No hay episodios</p>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                </svg>
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400 font-medium">SENA TV no configurado</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para añadir contenido de SENA TV</flux:text>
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
            <div class="space-y-6" wire:key="sena-tv-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar SENA TV</flux:heading>
                    <flux:text class="mt-2">Configura el contenido educativo de SENA TV con videos de YouTube o locales.</flux:text>
                </div>

                <!-- Configuración del video -->
                <div class="border rounded-lg p-4 bg-green-50 dark:bg-green-900/20 dark:border-green-700">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 10H3V8h18v8zM9 10v4l5-2-5-2z"/>
                        </svg>
                        <flux:heading size="sm" class="text-green-800 dark:text-green-200">Configuración de SENA TV</flux:heading>
                    </div>
                    
                    <!-- Selector de tipo de video -->
                    <div class="mt-4 mb-6">
                        <flux:text class="text-sm text-gray-600 dark:text-gray-400 mb-2">Fuente del contenido:</flux:text>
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
                                        <flux:label>URL del programa de SENA TV en YouTube</flux:label>
                                        <flux:input wire:model.live="src" wire:change="updateContent" placeholder="https://www.youtube.com/watch?v=... o https://youtu.be/..." />
                                        @error('src') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            Acepta URLs de YouTube en formato: youtube.com/watch?v=ID, youtu.be/ID o youtube.com/embed/ID
                                        </flux:text>
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.sena-tv.src') }}" />
                                </div>
                            </div>
                        @else
                            <!-- Configuración para video local -->
                            <div class="col-span-12">
                                <flux:text class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Seleccionar programa:</flux:text>
                                
                                <div class="flex gap-2 mb-4">
                                    <flux:button wire:click="openFileManager('video')" variant="outline" size="sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2V7z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z" />
                                        </svg>
                                        Explorar archivos
                                    </flux:button>
                                    
                                    @if($src && $videoType === 'local')
                                        <flux:button wire:click="removeVideo" variant="danger" size="sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Quitar video
                                        </flux:button>
                                    @endif
                                </div>
                                
                                @if($src && $videoType === 'local')
                                    <div class="mb-4 p-3 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-lg">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                            </svg>
                                            <flux:text class="text-sm text-green-700 dark:text-green-300">
                                                Programa seleccionado: {{ basename($src) }}
                                            </flux:text>
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Upload de archivo -->
                                <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4">
                                    <flux:field>
                                        <flux:label>Subir nuevo programa de SENA TV</flux:label>
                                        <flux:input type="file" wire:model="localVideoFile" accept="video/*" />
                                        <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                            Formatos soportados: MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V (máx. 100MB)
                                        </flux:text>
                                    </flux:field>
                                    @error('localVideoFile') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </div>
                                
                                @if (session()->has('video-success'))
                                    <div class="mt-2 p-3 bg-green-100 dark:bg-green-900/30 border border-green-300 dark:border-green-700 rounded-lg">
                                        <flux:text class="text-sm text-green-700 dark:text-green-300">
                                            {{ session('video-success') }}
                                        </flux:text>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Información del programa -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm" class="mb-4">Información del programa</flux:heading>
                    
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Título del programa</flux:label>
                                    <flux:input wire:model.live="title" wire:change="updateContent" placeholder="Ej: Aprendiendo con SENA TV - Tecnología Agropecuaria" />
                                    @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.sena-tv.title') }}" />
                            </div>
                        </div>
                        
                        <div class="col-span-12">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Descripción del contenido</flux:label>
                                    <flux:textarea wire:model.live="description" wire:change="updateContent" placeholder="Describe brevemente el contenido educativo del programa..." rows="3" />
                                    @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.sena-tv.description') }}" />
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
                        
                        <div class="col-span-6">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Colspan</flux:label>
                                    <flux:input wire:model.blur="colspan" wire:change="updateContent" type="number" max="12" min="1" />
                                    @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gestión de episodios -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/>
                            </svg>
                            <flux:heading size="sm">Lista de episodios</flux:heading>
                            @if($showEpisodes && count($episodes) > 3)
                                <span class="text-xs text-gray-500 dark:text-gray-400 bg-gray-200 dark:bg-gray-700 px-2 py-1 rounded-full">
                                    {{ count($episodes) }} episodios
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <flux:button wire:click="toggleShowEpisodes" variant="{{ $showEpisodes ? 'primary' : 'ghost' }}" size="sm">
                                {{ $showEpisodes ? 'Ocultar lista' : 'Mostrar lista' }}
                            </flux:button>
                            <flux:button wire:click="addEpisode" variant="outline" size="sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Añadir episodio
                            </flux:button>
                        </div>
                    </div>
                    
                    @if($showEpisodes && count($episodes) > 0)
                        <div class="space-y-4 max-h-96 pr-2" 
                             style="scrollbar-width: thin; scrollbar-color: #10b981 #f3f4f6; overflow-y: auto;">
                            @foreach($episodes as $index => $episode)
                                @if(isset($episode['isMain']) && $episode['isMain'])
                                    @continue
                                @endif
                                <div class="bg-white dark:bg-zinc-700 border border-zinc-200 dark:border-zinc-600 rounded-lg p-4">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label class="text-sm">Título del episodio</flux:label>
                                                    <x-help.tooltip content="{{ config('help.sena-tv.episode_title') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model.live="episodes.{{ $index }}.title" 
                                                    wire:change="updateContent"
                                                    placeholder="Título del episodio..."
                                                />
                                                @error('episodes.'.$index.'.title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>
                                        <flux:button 
                                            wire:click="removeEpisode({{ $index }})" 
                                            variant="danger" 
                                            size="sm"
                                            class="ml-2"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </flux:button>
                                    </div>
                                    
                                    <div class="grid grid-cols-12 gap-3">
                                        <div class="col-span-12">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label class="text-sm">Descripción</flux:label>
                                                    <x-help.tooltip content="{{ config('help.sena-tv.episode_description') }}" />
                                                </div>
                                                <flux:textarea 
                                                    wire:model.live="episodes.{{ $index }}.description" 
                                                    wire:change="updateContent"
                                                    placeholder="Descripción del episodio..."
                                                    rows="2"
                                                />
                                                @error('episodes.'.$index.'.description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>
                                        
                                        <div class="col-span-6">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label class="text-sm">URL del episodio</flux:label>
                                                    <x-help.tooltip content="{{ config('help.sena-tv.episode_url') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model.live="episodes.{{ $index }}.url" 
                                                    wire:change="updateContent"
                                                    placeholder="https://youtube.com/watch?v=..."
                                                />
                                                @error('episodes.'.$index.'.url') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>
                                        
                                        <div class="col-span-3">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label class="text-sm">Duración</flux:label>
                                                    <x-help.tooltip content="{{ config('help.sena-tv.episode_duration') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model.blur="episodes.{{ $index }}.duration" 
                                                    wire:change="updateContent"
                                                    placeholder="30:00"
                                                />
                                            </flux:field>
                                        </div>
                                        
                                        <div class="col-span-3">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label class="text-sm">Fecha</flux:label>
                                                    <x-help.tooltip content="{{ config('help.sena-tv.episode_date') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model.blur="episodes.{{ $index }}.date" 
                                                    wire:change="updateContent"
                                                    type="date"
                                                />
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif($showEpisodes)
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/>
                            </svg>
                            <p class="text-sm">No hay episodios configurados</p>
                            <p class="text-xs mt-1">Haz clic en "Añadir episodio" para comenzar</p>
                        </div>
                    @endif
                    
                    @if($showEpisodes && count($episodes) > 3)
                        <div class="mt-2 flex items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18"/>
                            </svg>
                            <span>Desplázate para ver más episodios</span>
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17l-4 4m0 0l-4-4m4 4V3"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <div class="flex">
                    <flux:spacer />
                    <flux:button wire:click="saveChanges" variant="primary">
                        Guardar cambios
                    </flux:button>
                </div>
            </div>
        </flux:modal>

        <!-- File Manager Modal -->
        @if($showFileManager)
            <flux:modal name="file-manager-{{ $content['id'] }}" class="md:w-[900px] overflow-y-auto max-h-[90vh]" variant="flyout">
                @livewire('file-manager.file-manager', [
                    'disk' => $disk,
                    'path' => $currentPath,
                    'files' => $files,
                    'directories' => $directories,
                    'type' => $fileManagerType,
                    'elementId' => $content['id']
                ], key('file-manager-sena-tv-'.$content['id']))
            </flux:modal>
        @endif
    </div>
</x-dashboard.editor.card-elements>
