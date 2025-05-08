<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    @if (count($content['items']) > 0)
        <!-- Mostrar videos en contenedores individuales con flex y gap -->
        <div class="flex flex-col gap-2">
            @foreach ($content['items'] as $item)
                <div class="rounded-lg overflow-hidden" style="background-color: {{ $item['background'] ?? '#f3f4f6' }};">
                    @if(isset($item['title']) && $item['title'])
                        <h3 class="text-lg font-semibold py-1 text-center">{{ $item['title'] }}</h3>
                    @endif
                    
                    <div class="w-full aspect-video">
                        @php
                            $videoUrl = $item['src'] ?? '';
                            // Eliminar @ si existe al principio de la URL
                            if (substr($videoUrl, 0, 1) === '@') {
                                $videoUrl = substr($videoUrl, 1);
                            }
                            // Detectar si es una URL de YouTube
                            $isYouTube = preg_match('/youtube\.com\/watch\?v=([^&]+)/', $videoUrl, $matches) || 
                                        preg_match('/youtu\.be\/([^?]+)/', $videoUrl, $matches);
                            $youtubeId = $isYouTube ? ($matches[1] ?? '') : '';
                        @endphp

                        @if($isYouTube && !empty($youtubeId))
                            <iframe class="w-full h-full rounded-lg" 
                                src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen>
                            </iframe>
                        @else
                            <video class="w-full h-full rounded-lg" controls autoplay="false" preload="metadata">
                                <source src="{{ $videoUrl }}" type="video/mp4">
                                <source src="{{ $videoUrl }}" type="video/webm">
                                <source src="{{ $videoUrl }}" type="video/ogg">
                                Tu navegador no soporta el elemento de video.
                            </video>
                        @endif
                    </div>
                </div>
                @if(!$loop->last)
                    <div class="border-b border-gray-100 dark:border-gray-800 w-1/5 mx-auto opacity-50 my-1"></div>
                @endif
            @endforeach
        </div>
    @elseif ($content['src'] != '')
        <div class="w-full aspect-video" style="background-color: {{ $content['background'] ?? '#f3f4f6' }};">
            @php
                $videoUrl = $content['src'] ?? '';
                // Eliminar @ si existe al principio de la URL
                if (substr($videoUrl, 0, 1) === '@') {
                    $videoUrl = substr($videoUrl, 1);
                }
                // Detectar si es una URL de YouTube
                $isYouTube = preg_match('/youtube\.com\/watch\?v=([^&]+)/', $videoUrl, $matches) || 
                            preg_match('/youtu\.be\/([^?]+)/', $videoUrl, $matches);
                $youtubeId = $isYouTube ? ($matches[1] ?? '') : '';
            @endphp

            @if($isYouTube && !empty($youtubeId))
                <iframe class="w-full h-full rounded-lg" 
                    src="https://www.youtube.com/embed/{{ $youtubeId }}" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            @else
                <video class="w-full h-full rounded-lg" controls autoplay="false" preload="metadata">
                    <source src="{{ $videoUrl }}" type="video/mp4">
                    <source src="{{ $videoUrl }}" type="video/webm">
                    <source src="{{ $videoUrl }}" type="video/ogg">
                    Tu navegador no soporta el elemento de video.
                </video>
            @endif
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center rounded-lg bg-zinc-50 dark:bg-zinc-800">
            <div class="text-zinc-400 mb-2">
                <flux:icon name="video" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-400">No hay videos cargados</flux:text>
            <flux:text class="text-xs text-zinc-500 mt-1">Haga clic en el icono de editar para
                cargar videos</flux:text>
        </div>
    @endif
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[600px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="video-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar Videos</flux:heading>
                <flux:text class="mt-2">Gestiona los videos.</flux:text>
            </div>

            <!-- Añadir nuevo video -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Añadir nuevo video</flux:heading>
                
                <div class="mb-2 px-2 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs rounded">
                    <p class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Puedes agregar videos de dos formas:
                    </p>
                    <ul class="ml-5 mt-1 list-disc">
                        <li>URL: Introduce el enlace directo al video o una URL de YouTube</li>
                        <li>Archivo: Sube un archivo de video MP4, WebM u Ogg</li>
                    </ul>
                    <p class="mt-1 ml-5 font-medium">
                        Formato URL: El sistema soporta URLs con @ al inicio (ej: @https://www.youtube.com/watch?v=XXXX)
                    </p>
                </div>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-12">
                        <flux:input wire:model="title" label="Título del video" placeholder="Título del video (opcional)" />
                        @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-span-12">
                        <label class="block text-sm font-medium mb-1">Color de fondo</label>
                        <input type="color" wire:model="background" class="w-full h-10 rounded border border-gray-300 dark:border-gray-600">
                    </div>
                    
                    <div class="col-span-12">
                        <div class="flex gap-4 mb-3">
                            <div class="flex items-center">
                                <input type="radio" name="uploadType" id="url-option" value="url" x-data="" x-init="$el.checked = true" class="mr-2">
                                <label for="url-option">URL</label>
                            </div>
                            <div class="flex items-center">
                                <input type="radio" name="uploadType" id="file-option" value="file" class="mr-2">
                                <label for="file-option">Archivo</label>
                            </div>
                        </div>
                        
                        <div x-data="{ uploadType: 'url' }" x-init="
                            $watch('uploadType', value => {
                                document.getElementById('url-option').checked = value === 'url';
                                document.getElementById('file-option').checked = value === 'file';
                            });
                            
                            document.getElementById('url-option').addEventListener('change', function() {
                                if(this.checked) uploadType = 'url';
                            });
                            
                            document.getElementById('file-option').addEventListener('change', function() {
                                if(this.checked) uploadType = 'file';
                            });
                        ">
                            <div x-show="uploadType === 'url'">
                                <flux:input wire:model="src" label="URL del video" placeholder="URL del video (MP4 o YouTube)" />
                                <div class="mt-1 text-xs text-gray-500">
                                    Puedes usar URLs directas de video (MP4) o URLs de YouTube (ej: https://www.youtube.com/watch?v=XXXX).<br>
                                    El sistema automáticamente añadirá un @ al principio de la URL si es necesario.
                                </div>
                                @error('src') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div x-show="uploadType === 'file'">
                                <flux:input type="file" wire:model="videoFile" label="Subir video" accept="video/*" />
                                <div wire:loading wire:target="videoFile" class="mt-2 text-sm text-blue-500">
                                    Subiendo video...
                                </div>
                                @error('videoFile') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12">
                        <flux:button wire:click="addItem" variant="primary" class="w-full">
                            <div wire:loading.remove wire:target="addItem,videoFile">Añadir video</div>
                            <div wire:loading wire:target="addItem,videoFile">Procesando...</div>
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Colspan configuración -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración de videos</flux:heading>
                <div class="mt-4">
                    <flux:input wire:model="colspan" label="Ancho (1-12)" type="number" min="1" max="12" />
                    <div class="mt-2">
                        <flux:button wire:click="updateColspan" variant="ghost" size="sm">
                            Actualizar ancho
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Edición de video -->
            @if($editingIndex !== null)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Editando video #{{ $editingIndex + 1 }}</flux:heading>
                    
                    <div class="grid grid-cols-12 gap-4 mt-4">
                        <div class="col-span-12">
                            <flux:input wire:model="title" label="Título del video" placeholder="Título del video (opcional)" />
                            @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12">
                            <label class="block text-sm font-medium mb-1">Color de fondo</label>
                            <input type="color" wire:model="background" class="w-full h-10 rounded border border-gray-300 dark:border-gray-600">
                        </div>
                        
                        <div class="col-span-12">
                            <flux:input wire:model="src" label="URL del video" placeholder="URL del video (MP4 o YouTube)" />
                            @error('src') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-12 flex space-x-2">
                            <flux:button wire:click="updateItem" variant="primary" class="flex-1">
                                <div wire:loading.remove wire:target="updateItem">Guardar cambios</div>
                                <div wire:loading wire:target="updateItem">Procesando...</div>
                            </flux:button>
                            
                            <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                Cancelar
                            </flux:button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Lista de videos -->
            @if(count($content['items']) > 0)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Videos ({{ count($content['items']) }})</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        @foreach($content['items'] as $index => $item)
                            <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                <div class="w-24 h-16 flex-shrink-0 overflow-hidden rounded">
                                    @php
                                        $videoUrl = $item['src'] ?? '';
                                        // Eliminar @ si existe al principio de la URL
                                        if (substr($videoUrl, 0, 1) === '@') {
                                            $videoUrl = substr($videoUrl, 1);
                                        }
                                        // Detectar si es una URL de YouTube
                                        $isYouTube = preg_match('/youtube\.com\/watch\?v=([^&]+)/', $videoUrl, $matches) || 
                                                    preg_match('/youtu\.be\/([^?]+)/', $videoUrl, $matches);
                                        $youtubeId = $isYouTube ? ($matches[1] ?? '') : '';
                                    @endphp

                                    @if($isYouTube && !empty($youtubeId))
                                        <div class="w-full h-full bg-black flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                                            </svg>
                                        </div>
                                    @else
                                        <video class="w-full h-full object-cover">
                                            <source src="{{ $videoUrl }}" type="video/mp4">
                                        </video>
                                    @endif
                                </div>
                                
                                <div class="ml-4 flex-grow">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">
                                        {{ $item['title'] ? $item['title'] : 'Video #' . ($index + 1) }}
                                    </p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ $item['src'] }}</p>
                                </div>
                                
                                <div class="flex flex-col space-y-1">
                                    <button wire:click="moveItemUp({{ $index }})" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 p-1" @if($index === 0) disabled @endif>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                    
                                    <button wire:click="moveItemDown({{ $index }})" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 p-1" @if($index === count($content['items']) - 1) disabled @endif>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                                
                                <div class="ml-4 flex space-x-1">
                                    <button wire:click="editItem({{ $index }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    
                                    <button wire:click="removeItem({{ $index }})" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Botón de guardar -->
            @if($hasChanges)
                <div class="flex justify-end">
                    <flux:button wire:click="saveChanges" variant="primary">
                        <div wire:loading.remove wire:target="saveChanges">Guardar todos los cambios</div>
                        <div wire:loading wire:target="saveChanges">Guardando...</div>
                    </flux:button>
                </div>
            @endif
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements> 