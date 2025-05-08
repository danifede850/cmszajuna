<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'info'">
    @if (count($content['items'] ?? []) > 0)
        <div class="space-y-4">
            @foreach ($content['items'] as $item)
                <div class="rounded-lg overflow-hidden border border-red-900">
                    <div class="bg-[#04324d] p-4 rounded-b-lg">
                        <h3 class="text-xl font-semibold text-white text-center">{{ $item['title'] }}</h3>
                    </div>
                    <div class="bg-white p-5">
                        <div class="flex items-center justify-between">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-24 h-24 rounded-full {{ isset($item['imageUrl']) && !empty($item['imageUrl']) ? '' : 'bg-[#39a900] text-white' }}">
                                    @if(isset($item['imageUrl']) && !empty($item['imageUrl']))
                                        <img src="{{ $item['imageUrl'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover rounded-full">
                                    @else
                                        <div class="flex flex-col items-center justify-center text-3xl font-bold">
                                            <span>HI</span>
                                            <div class="flex -mt-1">
                                                <span class="block w-4 h-1 bg-white rounded-full"></span>
                                                <span class="block w-4 h-1 bg-white rounded-full ml-1"></span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <p class="text-zinc-800 text-base text-justify">{{ $item['description'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="info" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay elementos de información</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para agregar elementos</flux:text>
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
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[600px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="info-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Información</flux:heading>
                    <flux:text class="mt-2">Gestiona los bloques de información.</flux:text>
                </div>

                <!-- Añadir nuevo elemento -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nuevo elemento</flux:heading>
                    
                    <div class="grid grid-cols-12 gap-4 mt-4">
                        <div class="col-span-12">
                            <flux:input type="file" wire:model="image" label="Imagen (opcional)" accept="image/*" />
                            @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 2MB)' }}</span> @enderror
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Formatos permitidos: JPG, PNG, GIF</p>
                        </div>
                        
                        <div class="col-span-12">
                            <flux:input wire:model="title" label="Título" placeholder="Título del bloque de información" />
                            @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12">
                            <flux:textarea wire:model="description" label="Descripción" placeholder="Descripción del bloque de información" />
                            @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'La descripción es obligatoria' }}</span> @enderror
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addItem,image">Añadir elemento</div>
                                <div wire:loading wire:target="addItem,image">Procesando...</div>
                            </flux:button>
                        </div>
                    </div>
                </div>

                <!-- Colspan configuración -->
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

                <!-- Edición de elemento -->
                @if($editingIndex !== null)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Editando elemento #{{ $editingIndex + 1 }}</flux:heading>
                        
                        <div class="grid grid-cols-12 gap-4 mt-4">
                            <div class="col-span-12">
                                <flux:input type="file" wire:model="image" label="Imagen (opcional)" accept="image/*" />
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Deja vacío para mantener la imagen actual.</p>
                                @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 2MB)' }}</span> @enderror
                            </div>
                            
                            <div class="col-span-12">
                                <flux:input wire:model="title" label="Título" />
                                @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                            </div>
                            
                            <div class="col-span-12">
                                <flux:textarea wire:model="description" label="Descripción" />
                                @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'La descripción es obligatoria' }}</span> @enderror
                            </div>

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateItem" variant="primary">
                                    <div wire:loading.remove wire:target="updateItem,image">Guardar cambios</div>
                                    <div wire:loading wire:target="updateItem,image">Procesando...</div>
                                </flux:button>
                                <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                    Cancelar
                                </flux:button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Lista de elementos -->
                @if(count($content['items'] ?? []) > 0)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Bloques de información ({{ count($content['items']) }})</flux:heading>
                        
                        <div class="mt-4 space-y-4">
                            @foreach($content['items'] as $index => $item)
                                <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                    <div class="w-14 h-14 flex-shrink-0">
                                        @if(isset($item['imageUrl']) && !empty($item['imageUrl']))
                                            <img src="{{ $item['imageUrl'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover rounded-full">
                                        @else
                                            <div class="w-full h-full rounded-full bg-[#39a900] flex items-center justify-center text-white font-bold">
                                                <span>HI</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="ml-4 flex-grow">
                                        <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $item['title'] }}</p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ \Illuminate\Support\Str::limit($item['description'], 60) }}</p>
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
</x-dashboard.editor.card-elements> 