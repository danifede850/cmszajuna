<div>
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'play'">
        <!-- Vista previa del VideoSection -->
        <div class="border border-black rounded-lg shadow-lg p-6 relative" style="overflow: visible;">
            @if($videoPosition === 'right')
                <!-- Layout: Texto izquierda, Video derecha -->
                <div class="flex items-center" style="position: absolute; top: 5px; left: 5px; z-index: 20;">
                    <!-- Círculo verde con icono -->
                    <div class="w-9 h-9 bg-green-500 rounded-full flex items-center justify-center" style="
    position: relative;
    left: 10px;
    /* width: 3rem; */
    z-index: 11;
">
                        @if(!empty($buttonIcon))
                            <img src="{{ $buttonIcon }}" alt="Icono" class="w-5 h-5 object-contain">
                        @else
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @endif
                    </div>
                    <!-- Texto del botón -->
                    <div class="px-3 py-1.5 text-sm font-medium rounded-r-xl"
                         style="background-color: #04324d; color: white;">
                        {{ $buttonText }}
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                    <!-- Contenido de texto -->
                    <div class="space-y-4">
                        <!-- Botón informativo -->

                        <!-- Párrafos de contenido -->
                        <div class="space-y-3 font-bold">
                            @foreach($paragraphs as $paragraph)
                                <p class="text-gray-700 text-sm leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $paragraph) !!}</p>
                            @endforeach
                            
                            @if(!empty($additionalText))
                                <p class="text-gray-600 text-xs leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $additionalText) !!}</p>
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
                        <div class="flex items-center" style="position: absolute; top: 5px; left: 5px; z-index: 20;">
                            <!-- Círculo verde con icono -->
                            <div class="w-9 h-9 bg-green-500 rounded-full flex items-center justify-center" style="
    position: relative;
    left: 10px;
    /* width: 3rem; */
    z-index: 11;
">
                                @if(!empty($buttonIcon))
                                    <img src="{{ $buttonIcon }}" alt="Icono" class="w-5 h-5 object-contain">
                                @else
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                @endif
                            </div>
                            <!-- Texto del botón -->
                            <div class="px-3 py-1.5 text-sm font-medium rounded-r-xl"
                                 style="background-color: #04324d; color: white;">
                                {{ $buttonText }}
                            </div>
                        </div>

                        <!-- Párrafos de contenido -->
                        <div class="space-y-3">
                            @foreach($paragraphs as $paragraph)
                                <p class="text-gray-700 text-sm leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $paragraph) !!}</p>
                            @endforeach
                            
                            @if(!empty($additionalText))
                                <p class="text-gray-600 text-xs leading-relaxed">{!! preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $additionalText) !!}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </x-dashboard.editor.card-elements>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[1000px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="video-section-edit-{{ $content['id'] }}">
            <div class="flex items-center justify-between">
                <div>
                    <flux:heading size="lg">Editar Sección de Video</flux:heading>
                    <flux:text class="mt-2">Configura el contenido, video y diseño de la sección.</flux:text>
                </div>
                
                <!-- Botón de guardar prominente -->
                <div class="flex items-center gap-3">
                    @if($hasChanges)
                        <div class="text-sm text-blue-600 dark:text-blue-400 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Cambios pendientes
                        </div>
                    @endif
                    <flux:button wire:click="saveChanges" variant="primary" class="px-6 py-2">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        Guardar Cambios
                    </flux:button>
                </div>
            </div>

            <!-- Configuración del botón -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del botón</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-12">
                        <flux:input wire:model.live="buttonText" label="Texto del botón" placeholder="¿Qué es esto?" />
                    </div>
                    
                    <!-- Sección de icono personalizado -->
                    <div class="col-span-12">
                        <flux:field>
                            <flux:label>Icono del botón</flux:label>
                            
                            @if(!empty($buttonIcon))
                                <div class="mt-2 mb-3">
                                    <div class="flex items-center gap-3 p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                            <img src="{{ $buttonIcon }}" alt="Icono actual" class="w-6 h-6 object-contain">
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Icono personalizado</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Actualmente configurado</p>
                                        </div>
                                        <flux:button wire:click="removeIcon" variant="ghost" size="xs" class="text-red-500">
                                            <flux:icon name="trash" class="w-4 h-4" />
                                        </flux:button>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Diseño mejorado responsive -->
                            <div class="space-y-3">
                                <!-- Botón del gestor -->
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
                                
                                <!-- Input de archivo -->
                                <div>
                                    <input type="file" wire:model="iconFile" accept="image/*" 
                                           class="w-full text-sm border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-zinc-800 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                            </div>
                            
                            @error('iconFile') 
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                            @enderror
                            
                            <!-- Indicador de carga -->
                            <div wire:loading wire:target="iconFile" class="mt-2">
                                <div class="flex items-center gap-2 text-blue-600 dark:text-blue-400">
                                    <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm">Subiendo icono...</span>
                                </div>
                            </div>
                            
                            <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Formatos permitidos: PNG, JPG, SVG (máx. 1MB). Si no seleccionas ninguna, se usará el icono por defecto.
                            </flux:text>
                        </flux:field>
                    </div>
                    
                    <div class="col-span-6">
                        <flux:field>
                            <flux:label>Color de fondo del botón</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model.live="buttonColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model.live="buttonColor" placeholder="#22c55e" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>
                    
                    <div class="col-span-6">
                        <flux:field>
                            <flux:label>Color del texto del botón</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model.live="buttonTextColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model.live="buttonTextColor" placeholder="#ffffff" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>
                </div>
            </div>

            <!-- Configuración del video -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del video</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-12">
                        <flux:input wire:model.live="videoUrl" label="URL del video" placeholder="https://www.youtube.com/watch?v=..." />
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Soporta URLs de YouTube y Vimeo</flux:text>
                    </div>
                    
                    <div class="col-span-8">
                        <flux:input wire:model.live="videoTitle" label="Título del video" placeholder="Video Informativo" />
                    </div>
                    
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Posición del video</flux:label>
                            <flux:select wire:model.live="videoPosition">
                                <option value="right">Derecha</option>
                                <option value="left">Izquierda</option>
                            </flux:select>
                        </flux:field>
                    </div>
                </div>

                @if(!empty($videoUrl))
                    <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-green-700 dark:text-green-300 text-sm">Video configurado correctamente</span>
                        </div>
                    </div>
                @endif
            </div>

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
                        <flux:textarea wire:model="newParagraph" placeholder="Escribe un nuevo párrafo..." rows="3" class="flex-1" />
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
                                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ \Illuminate\Support\Str::limit($paragraph, 120) }}</p>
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

            <!-- Texto adicional -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Texto adicional (opcional)</flux:heading>
                
                <div class="mt-4">
                    <flux:textarea wire:model.live="additionalText" label="Texto adicional" placeholder="Texto secundario opcional..." rows="2" />
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-bold">
                        Este texto aparecerá en letra más pequeña debajo de los párrafos principales. 
                        También puedes usar **texto** para negrita.
                    </flux:text>
                </div>
            </div>

            <!-- Configuración del layout -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del layout</flux:heading>
                <div class="mt-4">
                    <flux:input wire:model.live="colspan" label="Ancho (1-12)" type="number" min="1" max="12" />
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Define cuántas columnas ocupa el componente (1 = estrecho, 12 = ancho completo)</flux:text>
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

            <!-- Acciones del footer -->
            <div class="flex justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                <flux:button wire:click="resetToDefaults" variant="ghost" size="sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Restaurar valores por defecto
                </flux:button>
                
                <div class="flex items-center gap-3">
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
</div> 