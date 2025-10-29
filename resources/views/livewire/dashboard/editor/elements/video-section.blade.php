<div class="col-span-{{ $this->getValidColspan() }}">
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'play'">
    <!-- Vista previa del VideoSection -->
    <div class="border border-black rounded-lg shadow-lg p-6 relative" style="overflow: visible;">
        @if($videoPosition === 'right')
            <!-- Layout: Texto izquierda, Video derecha -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                <!-- Contenido de texto -->
                <div class="space-y-4">
                    <!-- Botón informativo -->
                    <div class="flex items-center">
                        <!-- Círculo verde con icono -->
                        <div class="w-9 h-9 bg-green-500 rounded-full flex items-center justify-center mr-2">
                            @if(!empty($selectedZajunaIcon))
                                <i class="{{ $selectedZajunaIcon }} text-white" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($buttonIcon))
                                <img src="{{ $buttonIcon }}" alt="Icono" class="w-5 h-5 object-contain">
                            @else
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>
                        <!-- Texto del botón -->
                        <div class="px-4 py-1.5 text-sm font-medium rounded-lg"
                             style="background-color: #04324d; color: white; position: absolute;left: 46px; z-index: -10;">
                            {{ $buttonText }}
                        </div>
                    </div>

                    <!-- Párrafos de contenido -->
                    <div class="space-y-3" 
                         style="font-family: {{ $fontFamily === 'system' ? 'system-ui, -apple-system, sans-serif' : $fontFamily }}; 
                                font-size: {{ $textSize }}px; 
                                color: {{ $textColor }}; 
                                text-align: {{ $textAlign }}; 
                                line-height: {{ $lineHeight }}; 
                                font-weight: {{ $fontWeight }};">
                        @foreach($paragraphs as $paragraph)
                            <p class="leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $paragraph) !!}</p>
                        @endforeach
                        
                        @if(!empty($additionalText))
                            <p class="leading-relaxed" 
                               style="font-size: {{ $additionalTextSize }}px; 
                                      color: {{ $additionalTextColor }};">
                                {!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $additionalText) !!}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Video embebido o placeholder -->
                <div class="relative">
                    @if(!empty($videoUrl))
                        @php
                            $embedUrl = $videoUrl;
                            
                            // Convertir URL de YouTube a embed
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $videoUrl);
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                            }
                            
                            // Convertir URL de Vimeo a embed
                            if (strpos($videoUrl, 'vimeo.com') !== false) {
                                $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $videoUrl);
                                $embedUrl = "https://player.vimeo.com/video/" . $videoId;
                            }
                            
                            // DEBUG: Mostrar valor de autoplay
                            // echo "<!-- DEBUG: autoplay = " . ($autoplay ? 'true' : 'false') . " -->";
                            
                            // Agregar autoplay SOLO si está explícitamente activado
                            if ($autoplay === true) {
                                $separator = strpos($embedUrl, '?') !== false ? '&' : '?';
                                $embedUrl .= $separator . 'autoplay=1&mute=1';
                            }
                        @endphp
                        
                        <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg">
                            <iframe 
                                src="{{ $embedUrl }}"
                                class="absolute top-0 left-0 w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                title="{{ $videoTitle ?? 'Video' }}">
                            </iframe>
                        </div>
                    @else
                        <div class="relative w-full h-0 pb-[56.25%] bg-gray-200 rounded-lg overflow-hidden shadow-lg">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-sm">Sin video configurado</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- Layout: Video izquierda, Texto derecha -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                <!-- Video embebido o placeholder -->
                <div class="relative">
                    @if(!empty($videoUrl))
                        @php
                            $embedUrl = $videoUrl;
                            
                            // Convertir URL de YouTube a embed
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                $videoId = str_replace(['https://www.youtube.com/watch?v=', 'http://www.youtube.com/watch?v='], '', $videoUrl);
                                $videoId = explode('&', $videoId)[0];
                                $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                            }
                            
                            // Convertir URL de Vimeo a embed
                            if (strpos($videoUrl, 'vimeo.com') !== false) {
                                $videoId = str_replace(['https://vimeo.com/', 'http://vimeo.com/'], '', $videoUrl);
                                $embedUrl = "https://player.vimeo.com/video/" . $videoId;
                            }
                            
                            // DEBUG: Mostrar valor de autoplay
                            // echo "<!-- DEBUG: autoplay = " . ($autoplay ? 'true' : 'false') . " -->";
                            
                            // Agregar autoplay SOLO si está explícitamente activado
                            if ($autoplay === true) {
                                $separator = strpos($embedUrl, '?') !== false ? '&' : '?';
                                $embedUrl .= $separator . 'autoplay=1&mute=1';
                            }
                        @endphp
                        
                        <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg">
                            <iframe 
                                src="{{ $embedUrl }}"
                                class="absolute top-0 left-0 w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                title="{{ $videoTitle ?? 'Video' }}">
                            </iframe>
                        </div>
                    @else
                        <div class="relative w-full h-0 pb-[56.25%] bg-gray-200 rounded-lg overflow-hidden shadow-lg">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-gray-500 text-sm">Sin video configurado</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Contenido de texto -->
                <div class="space-y-4">
                    <!-- Botón informativo -->
                    <div class="flex items-center">
                        <!-- Círculo verde con icono -->
                        <div class="w-9 h-9 bg-green-500 rounded-full flex items-center justify-center mr-2">
                            @if(!empty($selectedZajunaIcon))
                                <i class="{{ $selectedZajunaIcon }} text-white" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($buttonIcon))
                                <img src="{{ $buttonIcon }}" alt="Icono" class="w-5 h-5 object-contain">
                            @else
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            @endif
                        </div>
                        <!-- Texto del botón -->
                        <div class="px-4 py-1.5 text-sm font-medium rounded-lg"
                             style="background-color: #04324d; color: white;">
                            {{ $buttonText }}
                        </div>
                    </div>

                    <!-- Párrafos de contenido -->
                    <div class="space-y-3" 
                         style="font-family: {{ $fontFamily === 'system' ? 'system-ui, -apple-system, sans-serif' : $fontFamily }}; 
                                font-size: {{ $textSize }}px; 
                                color: {{ $textColor }}; 
                                text-align: {{ $textAlign }}; 
                                line-height: {{ $lineHeight }}; 
                                font-weight: {{ $fontWeight }};">
                        @foreach($paragraphs as $paragraph)
                            <p class="leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $paragraph) !!}</p>
                        @endforeach
                        
                        @if(!empty($additionalText))
                            <p class="leading-relaxed" 
                               style="font-size: {{ $additionalTextSize }}px; 
                                      color: {{ $additionalTextColor }};">
                                {!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $additionalText) !!}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="video-section-edit-{{ $content['id'] }}">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="lg">Editar Sección de Video</flux:heading>
                    <flux:text class="mt-2">Configura el contenido, video y diseño de la sección.</flux:text>
                </div>
                
                <!-- Botón de guardar prominente -->
                <div class="flex items-center gap-3 pr-[17px]">
                    @if($hasChanges)
                        <div class="text-sm text-blue-600 dark:text-blue-400 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Cambios pendientes
                        </div>
                    @endif
                    
                </div>
            </div>

            <!-- Configuración del botón informativo -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Botón informativo</flux:heading>
                
                <div class="space-y-4 mt-4">
                    <div x-data="{ maxLength: 50 }">
                        <div class="flex items-start gap-2 p-4">
                            <flux:field class="flex-1">
                                <flux:label>Texto del botón</flux:label>
                                <flux:input 
                                    wire:model.live="buttonText" 
                                    placeholder="Ej: Información importante" 
                                    maxlength="50"
                                    x-on:input="$wire.buttonText = $event.target.value" />
                                @error('buttonText') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.video_section.button_text') }}" />
                        </div>
                        <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <span>Máximo 50 caracteres</span>
                            <span x-text="($wire.buttonText?.length || 0) + '/' + maxLength" 
                                  :class="($wire.buttonText?.length || 0) > maxLength ? 'text-red-500' : 'text-green-600'"></span>
                        </div>
                    </div>
                    
                    <!-- Vista previa del icono seleccionado -->
                    @if($selectedZajunaIcon)
                        <div class="p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                            <div class="flex items-center gap-3 pr-[17px]">
                                <div class="flex-shrink-0">
                                    <i class="{{ $selectedZajunaIcon }} text-gray-700 dark:text-gray-300" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ $selectedZajunaIcon }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Icono Zajuna</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <flux:button wire:click="clearZajunaIcon" variant="ghost" size="xs" class="text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">
                                        <flux:icon name="trash" class="w-4 h-4" />
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    @elseif(!empty($buttonIcon))
                        <div class="p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                            <div class="flex items-center gap-3 pr-[17px]">
                                <div class="flex-shrink-0">
                                    <img src="{{ $buttonIcon }}" alt="Icono actual" class="w-10 h-10 object-contain rounded border">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">Imagen personalizada</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Archivo subido</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <flux:button wire:click="removeIcon" variant="ghost" size="xs" class="text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">
                                        <flux:icon name="trash" class="w-4 h-4" />
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="space-y-3">
                        <!-- Selector de iconos Zajuna -->
                        <flux:button wire:click="$toggle('showZajunaIcons')" variant="primary" class="w-full justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            Iconos Zajuna ({{ count($availableZajunaIcons) }} disponibles)
                        </flux:button>
                        
                        <!-- Separador con "o" -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-zinc-50 dark:bg-zinc-800 text-gray-500 dark:text-gray-400">o</span>
                            </div>
                        </div>
                        
                        <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="w-full justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                            </svg>
                            Seleccionar del gestor
                        </flux:button>
                        
                        <!-- Separador con "o" -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-zinc-50 dark:bg-zinc-800 text-gray-500 dark:text-gray-400">o</span>
                            </div>
                        </div>
                        
                        <flux:input type="file" wire:model="iconFile" label="Subir imagen" accept="image/*" class="w-full" />
                    </div>
                    @error('iconFile') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Gestor de archivos (cuando está activado) -->
            @if($showFileManager)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex justify-between items-center mb-3">
                        <flux:heading size="sm">Seleccionar imagen existente</flux:heading>
                        <flux:button wire:click="$toggle('showFileManager')" variant="ghost" size="sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </flux:button>
                    </div>
                    
                    <!-- Navegación de directorios -->
                    <div class="mb-3">
                        <div class="flex items-center text-sm text-zinc-500 dark:text-zinc-400 mb-2">
                            <span>Ruta: /{{ $currentPath ?: 'raíz' }}</span>
                        </div>
                        
                        @if(!empty($currentPath))
                            <flux:button wire:click="navigateUp" variant="ghost" size="sm" class="mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                                </svg>
                                Volver arriba
                            </flux:button>
                        @endif
                        
                        @if(count($directories) > 0)
                            <div class="mb-3">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Carpetas:</p>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach($directories as $directory)
                                        <div wire:click="navigateToDirectory('{{ $directory['path'] }}')" 
                                             class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-5l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            <p class="text-xs truncate">{{ $directory['name'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Lista de imágenes -->
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Imágenes:</p>
                        @if(count($files) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($files as $file)
                                    <div wire:click="selectImageFromManager('{{ $file['url'] }}')" 
                                         class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                        <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="w-full aspect-square object-cover mb-1 rounded">
                                        <p class="text-xs truncate">{{ $file['name'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-white dark:bg-zinc-900 rounded-lg text-center">
                                <p class="text-zinc-500 dark:text-zinc-400">No hay imágenes en esta carpeta</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

             <!-- Selector de iconos Zajuna -->
             @if($showZajunaIcons)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex justify-between items-center mb-3">
                        <flux:heading size="sm">Seleccionar icono Zajuna ({{ count($availableZajunaIcons) }} disponibles)</flux:heading>
                        <flux:button wire:click="$toggle('showZajunaIcons')" variant="ghost" size="sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </flux:button>
                    </div>
                    
                    <div class="max-h-80 overflow-y-auto">
                        <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-4">
                            @foreach($availableZajunaIcons as $iconClass)
                                @php
                                    $iconTranslations = [
                                        '247' => 'Número 247',
                                        'a' => 'Letra A',
                                        'a-' => 'Letra A-',
                                        'add' => 'Agregar',
                                        'administration-server' => 'Servidor Administración',
                                        'alert' => 'Alerta',
                                        'api' => 'API',
                                        'assitent' => 'Asistente',
                                        'calendar-check' => 'Calendario Verificado',
                                        'calendar' => 'Calendario',
                                        'camp' => 'Campo',
                                        'campesena' => 'Campesena',
                                        'cancel' => 'Cancelar',
                                        'certificated' => 'Certificado',
                                        'change-image' => 'Cambiar Imagen',
                                        'change' => 'Cambiar',
                                        'clock' => 'Reloj',
                                        'closed-eyes' => 'Ojos Cerrados',
                                        'color' => 'Color',
                                        'computer' => 'Computadora',
                                        'conference' => 'Conferencia',
                                        'contrast' => 'Contraste',
                                        'conversation-1' => 'Conversación 1',
                                        'conversation' => 'Conversación',
                                        'cv' => 'CV',
                                        'dashboard' => 'Panel',
                                        'data-analyze' => 'Análisis Datos',
                                        'dislexia' => 'Dislexia',
                                        'document' => 'Documento',
                                        'down' => 'Abajo',
                                        'download-1' => 'Descargar 1',
                                        'download' => 'Descargar',
                                        'edit-text' => 'Editar Texto',
                                        'edit' => 'Editar',
                                        'educate' => 'Educar',
                                        'email' => 'Correo',
                                        'employment-sector' => 'Sector Empleo',
                                        'evidence-a' => 'Evidencia A',
                                        'evidence' => 'Evidencia',
                                        'excelent' => 'Excelente',
                                        'facebook' => 'Facebook',
                                        'facetime' => 'Facetime',
                                        'farmer' => 'Agricultor',
                                        'feedback' => 'Retroalimentación',
                                        'feel1' => 'Sentir 1',
                                        'feel' => 'Sentir',
                                        'field' => 'Campo',
                                        'folder' => 'Carpeta',
                                        'graduate' => 'Graduado',
                                        'hans' => 'Hans',
                                        'help-world' => 'Ayuda Mundial',
                                        'help' => 'Ayuda',
                                        'home' => 'Inicio',
                                        'id' => 'ID',
                                        'instagram' => 'Instagram',
                                        'instruction' => 'Instrucción',
                                        'instructors' => 'Instructores',
                                        'integration' => 'Integración',
                                        'investigation-1' => 'Investigación 1',
                                        'investigation' => 'Investigación',
                                        'key' => 'Llave',
                                        'lawer' => 'Abogado',
                                        'left' => 'Izquierda',
                                        'level' => 'Nivel',
                                        'library' => 'Biblioteca',
                                        'listen' => 'Escuchar',
                                        'loading' => 'Cargando',
                                        'location' => 'Ubicación',
                                        'locker' => 'Casillero',
                                        'logo-zajuna' => 'Logo Zajuna',
                                        'logout-a' => 'Cerrar Sesión A',
                                        'logout' => 'Cerrar Sesión',
                                        'math' => 'Matemáticas',
                                        'meet' => 'Reunión',
                                        'menu' => 'Menú',
                                        'message' => 'Mensaje',
                                        'metadata' => 'Metadatos',
                                        'name' => 'Nombre',
                                        'navegation' => 'Navegación',
                                        'notebook' => 'Cuaderno',
                                        'notification-c' => 'Notificación C',
                                        'notification' => 'Notificación',
                                        'numbers' => 'Números',
                                        'open-eye' => 'Ojo Abierto',
                                        'open-eye-2' => 'Ojo Abierto 2',
                                        'paper' => 'Papel',
                                        'pdf-download' => 'PDF Descarga',
                                        'person' => 'Persona',
                                        'point-refer' => 'Punto Referencia',
                                        'pqr' => 'PQR',
                                        'preview-picture' => 'Vista Previa',
                                        'process' => 'Proceso',
                                        'profile' => 'Perfil',
                                        'prosecution' => 'Prosecución',
                                        'red' => 'Rojo',
                                        'relation' => 'Relación',
                                        'relation-1' => 'Relación 1',
                                        'relation-2' => 'Relación 2',
                                        'resotore' => 'Restaurar',
                                        'review' => 'Revisar',
                                        'review-time' => 'Tiempo Revisión',
                                        'right' => 'Derecha',
                                        'search' => 'Buscar',
                                        'security' => 'Seguridad',
                                        'seeds' => 'Semillas',
                                        'send-mensagge' => 'Enviar Mensaje',
                                        'server-1' => 'Servidor 1',
                                        'server' => 'Servidor',
                                        'settings-2' => 'Configuración 2',
                                        'settings-doc' => 'Configuración Doc',
                                        'settings-folder' => 'Configuración Carpeta',
                                        'settings-red' => 'Configuración Roja',
                                        'settings-world' => 'Configuración Mundial',
                                        'settings-1' => 'Configuración 1',
                                        'settings' => 'Configuración',
                                        'social-media' => 'Redes Sociales',
                                        'sofia-plus' => 'Sofia Plus',
                                        'star' => 'Estrella',
                                        'support-1' => 'Soporte 1',
                                        'support' => 'Soporte',
                                        'team' => 'Equipo',
                                        'teamwork' => 'Trabajo Equipo',
                                        'test' => 'Prueba',
                                        'time-line' => 'Línea Tiempo',
                                        'time' => 'Tiempo',
                                        'touch' => 'Tocar',
                                        'training' => 'Entrenamiento',
                                        'up' => 'Arriba',
                                        'upgrade' => 'Actualizar',
                                        'upload' => 'Subir',
                                        'user-review' => 'Revisión Usuario',
                                        'user-sena' => 'Usuario SENA',
                                        'verficated' => 'Verificado',
                                        'verificate' => 'Verificar',
                                        'verified' => 'Verificado',
                                        'video' => 'Video',
                                        'voice' => 'Voz',
                                        'voice-assistant' => 'Asistente Voz',
                                        'win' => 'Ganar',
                                        'x' => 'X',
                                        'youtube' => 'YouTube'
                                    ];
                                    $iconName = str_replace('zicon-', '', $iconClass);
                                    $translatedName = $iconTranslations[$iconName] ?? ucwords(str_replace('-', ' ', $iconName));
                                @endphp
                                <div wire:click="selectZajunaIcon('{{ $iconClass }}')" 
                                     class="group cursor-pointer p-3 rounded-lg border-2 transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20
                                            @if($selectedZajunaIcon === $iconClass) border-blue-500 bg-blue-100 dark:bg-blue-900/40 @else border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 @endif
                                            min-h-[80px]"
                                     style="pointer-events: auto;">
                                    <div class="flex flex-col items-center gap-2 h-full justify-center" style="pointer-events: none;">
                                        <i class="{{ $iconClass }} text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 
                                                   @if($selectedZajunaIcon === $iconClass) text-blue-600 dark:text-blue-400 @endif flex-shrink-0" 
                                           style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; pointer-events: none;"></i>
                                        <span class="text-xs text-center text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 
                                                     @if($selectedZajunaIcon === $iconClass) text-blue-600 dark:text-blue-400 font-medium @endif
                                                     w-full px-1 leading-tight break-words"
                                              style="pointer-events: none;">
                                            {{ $translatedName }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                        💡 Haz clic en cualquier icono para seleccionarlo.
                    </div>
                </div>
            @endif

            <!-- Configuración del video -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Video</flux:heading>
                
                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Selecciona un video:</p>
                    
                    <div class="space-y-3">
                        <!-- Botón para abrir gestor de archivos de video -->
                        <flux:button wire:click="$toggle('showVideoFileManager')" variant="primary" class="w-full justify-center">
                            📁 Seleccionar del gestor de archivos
                        </flux:button>
                        
                        <!-- Separador con "o" -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-zinc-50 dark:bg-zinc-800 text-gray-500 dark:text-gray-400">o</span>
                            </div>
                        </div>
                        
                        <!-- Campo para subir archivo de video -->
                        <flux:field>
                            <flux:label>Subir archivo de video</flux:label>
                            <flux:input wire:model="videoFile" type="file" accept="video/*" class="w-full" />
                            <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Formatos soportados: MP4, WebM, OGG, AVI, MOV, MKV, FLV, WMV (máx. 100MB)
                            </flux:text>
                            @error('videoFile')
                                <flux:text class="text-xs text-red-500 mt-1">{{ $message }}</flux:text>
                            @enderror
                        </flux:field>
                        
                        <!-- Separador con "o" -->
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-zinc-50 dark:bg-zinc-800 text-gray-500 dark:text-gray-400">o</span>
                            </div>
                        </div>
                        
                        <!-- Campo para URL de YouTube o Vimeo -->
                        <flux:field>
                            <flux:label>URL de YouTube o Vimeo</flux:label>
                            <flux:input wire:model.live="videoUrl" placeholder="https://www.youtube.com/watch?v=... o https://vimeo.com/..." />
                            <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Solo URLs de YouTube o Vimeo
                            </flux:text>
                            @error('videoUrl') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </flux:field>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <div class="col-span-4">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Posición del video</flux:label>
                                <flux:select wire:model.live="videoPosition">
                                    <option value="right">Derecha</option>
                                    <option value="left">Izquierda</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.video_section.video_position') }}" />
                        </div>
                    </div>
                    
                    <!-- Texto Alternativo (Accesibilidad) -->
                    <div class="col-span-12">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Texto alternativo del video (accesibilidad)</flux:label>
                                <flux:textarea wire:model.live="videoAltText" rows="3" placeholder="Describe el contenido del video para usuarios con discapacidades visuales..." />
                                <div class="flex justify-between items-center mt-1">
                                    <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                        Describe el contenido del video para accesibilidad
                                    </flux:text>
                                    <span class="text-xs {{ strlen($videoAltText ?? '') > 450 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                                        {{ strlen($videoAltText ?? '') }}/500 caracteres
                                    </span>
                                </div>
                            </flux:field>
                            <x-help.tooltip content="Texto alternativo para accesibilidad. Describe el contenido del video para usuarios con discapacidades visuales y lectores de pantalla." />
                        </div>
                    </div>
                </div>

                <!-- Configuración de autoplay -->
                <div class="mt-4">
                    <div class="space-y-3">
                        <div class="flex items-center gap-2">
                            <flux:checkbox wire:model.live="autoplay" label="Reproducción automática" />
                            <x-help.tooltip content="Activa esta opción para que el video se reproduzca automáticamente al cargar. Nota: algunos navegadores bloquean la reproducción automática." />
                        </div>
                        
                        <!-- DEBUG: Información del estado actual -->
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            Estado actual: {{ $autoplay ? 'AUTOPLAY ACTIVADO' : 'AUTOPLAY DESACTIVADO' }}
                        </div>
                        
                        <!-- DEBUG: Botón para forzar autoplay off -->
                        @if($autoplay)
                            <div class="mt-2">
                                <flux:button wire:click="forceAutoplayOff" variant="ghost" size="xs" class="text-red-600">
                                    🔧 Forzar autoplay OFF (DEBUG)
                                </flux:button>
                            </div>
                        @endif
                        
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

                @if(!empty($videoUrl))
                    <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-green-700 dark:text-green-300 text-sm">Video configurado correctamente</span>
                            </div>
                            @if(!str_contains($videoUrl, 'youtube.com') && !str_contains($videoUrl, 'vimeo.com'))
                                <span class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 px-2 py-1 rounded">
                                    Archivo local
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Gestor de archivos de video -->
            @if($showVideoFileManager)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex justify-between items-center mb-3">
                        <flux:heading size="sm">Seleccionar video existente</flux:heading>
                        <flux:button wire:click="$toggle('showVideoFileManager')" variant="ghost" size="sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </flux:button>
                    </div>
                    
                    <!-- Navegación de directorios -->
                    @if(!empty($currentPath))
                        <div class="mb-3">
                            <flux:button wire:click="navigateUpVideo" variant="ghost" size="sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                                </svg>
                                Volver
                            </flux:button>
                            <span class="text-sm text-gray-600 dark:text-gray-400 ml-2">{{ $currentPath }}</span>
                        </div>
                    @endif
                    
                    <!-- Lista de directorios -->
                    @if(count($directories) > 0)
                        <div class="mb-4">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-2">Carpetas:</p>
                            <div class="space-y-1">
                                @foreach($directories as $directory)
                                    <button wire:click="navigateToDirectoryVideo('{{ $directory['path'] }}')" 
                                            class="w-full text-left p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded text-sm flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-5l-2-2H5a2 2 0 00-2 2z"></path>
                                        </svg>
                                        {{ $directory['name'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Lista de videos -->
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Videos:</p>
                        @if(count($videoFiles) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($videoFiles as $file)
                                    <div wire:click="selectVideoFromManager('{{ $file['url'] }}')" 
                                         class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                        <div class="w-full aspect-square mb-1 rounded overflow-hidden">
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
                                                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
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

            <!-- Gestión de párrafos -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Párrafos de contenido</flux:heading>
                
                <!-- Información sobre formato de texto -->
                <div class="mt-2 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-blue-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-blue-700 dark:text-blue-300 text-sm font-medium">Formato de texto</p>
                            <p class="text-blue-600 dark:text-blue-400 text-xs mt-1 font-bold">
                                Usa <strong>**texto**</strong> para hacer texto en negrita. 
                                Ejemplo: **Este texto estará en negrita**
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Añadir nuevo párrafo -->
                <div class="mt-4">
                    <div class="flex gap-2">
                        <div class="flex-1" x-data="{ maxLength: 500 }">
                            <flux:textarea 
                                wire:model="newParagraph" 
                                placeholder="Escribe un nuevo párrafo..." 
                                rows="3" 
                                class="w-full"
                                maxlength="500"
                                x-on:input="$wire.newParagraph = $event.target.value" />
                            <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                                <span>Máximo 500 caracteres</span>
                                <span x-text="($wire.newParagraph?.length || 0) + '/' + maxLength" 
                                      :class="($wire.newParagraph?.length || 0) > maxLength ? 'text-red-500' : ''"></span>
                            </div>
                        </div>
                        <flux:button wire:click="addParagraph" variant="primary" class="self-end">
                            Añadir
                        </flux:button>
                    </div>
                </div>

                <!-- Lista de párrafos -->
                @if(count($paragraphs) > 0)
                    <div class="mt-4 space-y-3">
                        @foreach($paragraphs as $index => $paragraph)
                            <div class="flex items-start gap-3 p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                <div class="flex-1">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $paragraph }}</p>
                                </div>
                                
                                <div class="flex gap-1">
                                    @if($index > 0)
                                        <flux:button wire:click="moveParagraphUp({{ $index }})" variant="ghost" size="xs" title="Mover arriba">
                                            <flux:icon name="chevron-up" class="w-3 h-3" />
                                        </flux:button>
                                    @endif
                                    
                                    @if($index < count($paragraphs) - 1)
                                        <flux:button wire:click="moveParagraphDown({{ $index }})" variant="ghost" size="xs" title="Mover abajo">
                                            <flux:icon name="chevron-down" class="w-3 h-3" />
                                        </flux:button>
                                    @endif
                                    
                                    <flux:button wire:click="removeParagraph({{ $index }})" variant="ghost" size="xs" title="Eliminar">
                                        <flux:icon name="trash" class="w-3 h-3 text-red-500" />
                                    </flux:button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Configuración de estilo de texto -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Estilo del texto</flux:heading>
                
                <div class="mt-4 space-y-4">
                    <!-- Configuración de párrafos principales -->
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <flux:heading size="xs" class="text-blue-700 dark:text-blue-300 mb-3">📝 Párrafos principales</flux:heading>
                        
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 p-5">
                            <div>
                                <flux:input wire:model.live="textSize" label="Tamaño (px)" type="number" min="10" max="48" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Color del texto</flux:label>
                                        <flux:input wire:model.live="textColor" type="color" />
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.video_section.text_color') }}" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Tipo de letra</flux:label>
                                    <flux:select wire:model.live="fontFamily">
                                        <option value="system">Sistema</option>
                                        <option value="serif">Serif</option>
                                        <option value="sans-serif">Sans Serif</option>
                                        <option value="monospace">Monospace</option>
                                        <option value="cursive">Cursiva</option>
                                        <option value="fantasy">Fantasía</option>
                                    </flux:select>
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.video_section.font_family') }}" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Alineación</flux:label>
                                    <flux:select wire:model.live="textAlign">
                                        <option value="left">Izquierda</option>
                                        <option value="center">Centro</option>
                                        <option value="right">Derecha</option>
                                        <option value="justify">Justificado</option>
                                    </flux:select>
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.video_section.text_align') }}" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Peso de letra</flux:label>
                                    <flux:select wire:model.live="fontWeight">
                                        <option value="300">Ligera</option>
                                        <option value="normal">Normal</option>
                                        <option value="500">Media</option>
                                        <option value="600">Semi-negrita</option>
                                        <option value="bold">Negrita</option>
                                        <option value="800">Extra negrita</option>
                                    </flux:select>
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.video_section.font_weight') }}" />
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Altura de línea</flux:label>
                                    <flux:select wire:model.live="lineHeight">
                                        <option value="1">Compacto (1.0)</option>
                                        <option value="1.25">Estrecho (1.25)</option>
                                        <option value="1.5">Normal (1.5)</option>
                                        <option value="1.75">Cómodo (1.75)</option>
                                        <option value="2">Espacioso (2.0)</option>
                                    </flux:select>
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.video_section.line_height') }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Configuración del texto adicional -->
                    <div class="p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <flux:heading size="xs" class="text-green-700 dark:text-green-300 mb-3">➕ Texto adicional</flux:heading>
                        
                        <div class="grid grid-cols-2 gap-4 p-4">
                            <div>
                                <flux:input wire:model.live="additionalTextSize" label="Tamaño (px)" type="number" min="8" max="32" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Color del texto</flux:label>
                                        <flux:input wire:model.live="additionalTextColor" type="color" />
                                    </flux:field>
                                    <x-help.tooltip content="{{ config('help.video_section.additional_text_color') }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Vista previa del estilo -->
                    <div class="p-4 bg-white dark:bg-zinc-900 border rounded-lg">
                        <flux:heading size="xs" class="mb-3">👁️ Vista previa del estilo</flux:heading>
                        
                        <div style="font-family: {{ $fontFamily === 'system' ? 'system-ui, -apple-system, sans-serif' : $fontFamily }}; 
                                    font-size: {{ $textSize }}px; 
                                    color: {{ $textColor }}; 
                                    text-align: {{ $textAlign }}; 
                                    line-height: {{ $lineHeight }}; 
                                    font-weight: {{ $fontWeight }};">
                            <p class="mb-2">Este es un ejemplo de cómo se verán los párrafos principales con la configuración actual.</p>
                        </div>
                        
                        <div style="font-family: {{ $fontFamily === 'system' ? 'system-ui, -apple-system, sans-serif' : $fontFamily }}; 
                                    font-size: {{ $additionalTextSize }}px; 
                                    color: {{ $additionalTextColor }}; 
                                    text-align: {{ $textAlign }};">
                            <p class="mt-3">Y este es un ejemplo del texto adicional.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Texto adicional -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Texto adicional (opcional)</flux:heading>
                
                <div class="mt-4" x-data="{ maxLength: 300 }">
                    <flux:textarea 
                        wire:model.live="additionalText" 
                        label="Texto adicional" 
                        placeholder="Texto secundario opcional..." 
                        rows="2" 
                        maxlength="300"
                        x-on:input="$wire.additionalText = $event.target.value" />
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <span class="font-bold">
                            Este texto aparecerá en letra más pequeña debajo de los párrafos principales. 
                            También puedes usar **texto** para negrita. Máximo 300 caracteres.
                        </span>
                        <span x-text="($wire.additionalText?.length || 0) + '/' + maxLength" 
                              :class="($wire.additionalText?.length || 0) > maxLength ? 'text-red-500' : 'text-blue-600'"></span>
                    </div>
                </div>
            </div>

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

           


            <!-- Acciones del footer -->
            <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3 pr-[17px]">
                    @if($hasChanges)
                        <span class="text-sm text-amber-600 dark:text-amber-400">
                            ⚠️ Tienes cambios sin guardar
                        </span>
                    @endif
                    <flux:button wire:click="saveChanges" variant="primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        Guardar Cambios
                    </flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>
</div> 