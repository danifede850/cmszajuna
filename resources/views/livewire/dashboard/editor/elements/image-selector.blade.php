<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'photo'">
    @if (count($content['images']) > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($content['images'] as $index => $image)
                <div class="relative group">
                    @if (!empty($image['link']))
                        <a href="{{ $image['link'] }}" target="_blank" class="block">
                    @endif
                    <img src="{{ $image['src'] }}" alt="{{ $image['alt'] ?? '' }}" 
                         class="w-full aspect-[4/3] object-cover rounded-lg shadow-sm transition duration-300 group-hover:opacity-90">
                    @if (!empty($image['link']))
                        </a>
                    @endif
                    
                    @if (!empty($image['alt']))
                        <div class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                            {{ $image['alt'] }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="image" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay imágenes</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para agregar imágenes</flux:text>
        </div>
    @endif

    <div
        x-data="{
            closeModal(name) {
                $flux.modal(name).close();
            },
            showFileManager: false
        }"
        @close-modal.window="closeModal($event.detail.name)"
    >
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="image-selector-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Gestor de Imágenes</flux:heading>
                    <flux:text class="mt-2">Gestiona las imágenes del componente.</flux:text>
                </div>

                <!-- Añadir nueva imagen -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nueva imagen</flux:heading>
                    
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-12">
                            <div class="flex space-x-2">
                                <flux:button wire:click="$toggle('showFileManager')" variant="secondary" class="flex-grow">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                    Seleccionar del gestor
                                </flux:button>
                                
                                <div class="text-center">ó</div>
                                
                                <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                            </div>
                            @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen o SVG (máx 2MB)' }}</span> @enderror
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Formatos permitidos: JPG, PNG, GIF, WEBP, SVG</p>
                        </div>
                        
                        @if($selectedImageFromManager)
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada:</p>
                                    <div class="flex items-center">
                                        <img src="{{ $selectedImageFromManager }}" alt="Imagen seleccionada" class="h-16 w-auto object-contain mr-2">
                                        <div class="truncate text-sm">{{ basename($selectedImageFromManager) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-span-12">
                            <div class="flex items-center gap-2">
                                <flux:field class="flex-1">
                                    <flux:label>Texto alternativo (accesibilidad)</flux:label>
                                    <flux:textarea wire:model.live="imageAlt" rows="3" placeholder="Describe la imagen para usuarios con discapacidades visuales..." />
                                    <div class="flex justify-between items-center mt-1">
                                        <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                            Describe el contenido de la imagen para accesibilidad
                                        </flux:text>
                                        <span class="text-xs {{ strlen($imageAlt ?? '') > 450 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                                            {{ strlen($imageAlt ?? '') }}/500 caracteres
                                        </span>
                                    </div>
                                </flux:field>
                                <x-help.tooltip content="Texto alternativo para accesibilidad. Describe detalladamente la imagen para usuarios con discapacidades visuales y lectores de pantalla." />
                            </div>
                            @error('imageAlt') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12">
                            <flux:input wire:model="imageLink" label="URL de enlace (opcional)" placeholder="https://ejemplo.com" />
                            @error('imageLink') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addImage" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addImage,image">Añadir imagen</div>
                                <div wire:loading wire:target="addImage,image">Procesando...</div>
                            </flux:button>
                        </div>
                    </div>
                </div>

                <!-- Edición de imagen -->
                @if($editingIndex !== null)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Editando imagen #{{ $editingIndex + 1 }}</flux:heading>
                        
                        <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900 mb-2">
                                    <img src="{{ $content['images'][$editingIndex]['src'] }}" alt="Imagen actual" class="h-32 w-auto object-contain mx-auto">
                                </div>
                                
                                <div class="flex space-x-2">
                                    <flux:button wire:click="$toggle('showFileManager')" variant="secondary" class="flex-grow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                        Cambiar imagen
                                    </flux:button>
                                    
                                    <div class="text-center">ó</div>
                                    
                                    <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Deja vacío para mantener la imagen actual.</p>
                                @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-span-12">
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Texto alternativo (accesibilidad)</flux:label>
                                        <flux:textarea wire:model.live="imageAlt" rows="3" placeholder="Describe la imagen para usuarios con discapacidades visuales..." />
                                        <div class="flex justify-between items-center mt-1">
                                            <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                                Describe el contenido de la imagen para accesibilidad
                                            </flux:text>
                                            <span class="text-xs {{ strlen($imageAlt ?? '') > 450 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                                                {{ strlen($imageAlt ?? '') }}/500 caracteres
                                            </span>
                                        </div>
                                    </flux:field>
                                    <x-help.tooltip content="Texto alternativo para accesibilidad. Describe detalladamente la imagen para usuarios con discapacidades visuales y lectores de pantalla." />
                                </div>
                                @error('imageAlt') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-span-12">
                                <flux:input wire:model="imageLink" label="URL de enlace (opcional)" />
                                @error('imageLink') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateImage" variant="primary">
                                    <div wire:loading.remove wire:target="updateImage,image">Guardar cambios</div>
                                    <div wire:loading wire:target="updateImage,image">Procesando...</div>
                                </flux:button>
                                <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                    Cancelar
                                </flux:button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Lista de imágenes -->
                @if(count($content['images']) > 0)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Imágenes ({{ count($content['images']) }})</flux:heading>
                        
                        <div class="mt-4 space-y-4">
                            @foreach($content['images'] as $index => $image)
                                <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                    <div class="w-20 h-16 flex-shrink-0">
                                        <img src="{{ $image['src'] }}" alt="{{ $image['alt'] ?? '' }}" class="w-full h-full object-cover rounded">
                                    </div>
                                    
                                    <div class="ml-4 flex-grow">
                                        @if(!empty($image['alt']))
                                            <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $image['alt'] }}</p>
                                        @else
                                            <p class="text-sm text-zinc-500 dark:text-zinc-400 italic">Sin descripción</p>
                                        @endif
                                        
                                        @if(!empty($image['link']))
                                            <p class="text-xs text-blue-600 dark:text-blue-400 truncate">{{ $image['link'] }}</p>
                                        @else
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Sin enlace</p>
                                        @endif
                                    </div>
                                    
                                    <div class="flex flex-col space-y-1">
                                        <button wire:click="moveImageUp({{ $index }})" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 p-1" @if($index === 0) disabled @endif>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                            </svg>
                                        </button>
                                        
                                        <button wire:click="moveImageDown({{ $index }})" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 p-1" @if($index === count($content['images']) - 1) disabled @endif>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <div class="ml-4 flex space-x-1">
                                        <button wire:click="editImage({{ $index }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 p-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        
                                        <button wire:click="removeImage({{ $index }})" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 p-1">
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
                        <flux:button @click="closeModal('edit-element-{{ $content['id'] }}')" variant="ghost">
                            Cancelar
                        </flux:button>
                        
                        <flux:button wire:click="saveChanges" variant="primary">
                            <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                            <div wire:loading wire:target="saveChanges">Guardando...</div>
                        </flux:button>
                    </div>
                </div>
            </div>
        </flux:modal>
    </div>
</x-dashboard.editor.card-elements> 