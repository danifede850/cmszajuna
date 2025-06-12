<x-dashboard.editor.card-elements :content="$content" :icon="'image'">
    <!-- Vista previa del componente -->
    <div class="p-6 bg-white dark:bg-zinc-800">
        <div class="flex items-center space-x-4">
            <!-- Imagen a la izquierda -->
            <div class="flex-shrink-0">
                @if($content['image'])
                    <img src="{{ $content['image'] }}" 
                         alt="Imagen" 
                         class="w-20 h-20 object-cover rounded-lg">
                @else
                    <div class="w-20 h-20 bg-gray-200 dark:bg-zinc-700 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
            </div>
            
            <!-- Contenido a la derecha -->
            <div class="flex-1 min-w-0">
                <!-- Descripción -->
                @if($content['description'])
                    <p class="text-sm leading-relaxed" style="color: {{ $content['textColor'] ?? '#374151' }}">
                        {{ $content['description'] }}
                    </p>
                @else
                    <p class="text-sm text-gray-400 italic">
                        Sin descripción
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[600px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="icon-text-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar Imagen con Texto</flux:heading>
                <flux:text class="mt-2">Configura la imagen y contenido del componente.</flux:text>
            </div>
            
            <!-- Contenido -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Contenido</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-12">
                        <flux:textarea wire:model.live="description" label="Descripción" placeholder="Descripción del componente..." rows="3" />
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Configuración de la imagen -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Seleccionar imagen</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-12">
                        <div class="flex space-x-2">
                            <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                </svg>
                                Seleccionar del gestor
                            </flux:button>
                            
                            <div class="text-center">ó</div>
                            
                            <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                        </div>
                        @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 5MB)' }}</span> @enderror
                        <div wire:loading wire:target="image" class="text-sm text-blue-500 mt-1">
                            Subiendo imagen...
                        </div>
                    </div>
                    
                    @if($content['image'])
                        <div class="col-span-12">
                            <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen actual:</p>
                                <div class="flex items-center">
                                    <img src="{{ $content['image'] }}" alt="Vista previa" class="h-16 w-auto object-contain mr-2">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Gestor de archivos -->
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
                    
                    <!-- Archivos de imágenes -->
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

            <!-- Configuración de colores -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Colores</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-6">
                        <flux:field>
                            <flux:label>Color del texto</flux:label>
                            <div class="flex items-center space-x-2">
                                <input type="color" wire:model.live="textColor" class="w-full h-10 rounded border border-gray-300">
                                <flux:input wire:model.live="textColor" placeholder="#374151" class="w-24" />
                            </div>
                        </flux:field>
                    </div>
                </div>
            </div>

            <!-- Configuración del layout -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Layout</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-6">
                        <flux:input wire:model.live="colspan" label="Ancho (1-12)" type="number" min="1" max="12" />
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Define cuántas columnas ocupa el componente
                        </flux:text>
                    </div>
                    
                    <div class="col-span-6">
                        <flux:button wire:click="updateColspan" variant="ghost" size="sm" class="mt-6">
                            Actualizar ancho
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Vista previa en vivo -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Vista previa</flux:heading>
                
                <div class="mt-4 p-4 bg-white dark:bg-zinc-900 rounded-lg">
                    <div class="flex items-start space-x-3">
                        <!-- Imagen -->
                        <div class="flex-shrink-0">
                            @if($image)
                                <img src="{{ $image }}" 
                                     alt="Imagen" 
                                     class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <div class="w-16 h-16 bg-gray-200 dark:bg-zinc-700 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Contenido -->
                        <div class="flex-1 min-w-0">
                            <!-- Descripción -->
                            <p class="text-xs" style="color: {{ $textColor }}">
                                {{ $description ?: 'Descripción del componente...' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Acciones -->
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
</x-dashboard.editor.card-elements> 