<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'chevron-down'">
    @if (count($content['items'] ?? []) > 0)
        <div class="space-y-2">
            @foreach ($content['items'] as $item)
                <div class="p-4" x-data="{ open: false }">
                    <div class="flex items-center justify-between cursor-pointer p-3 rounded-xl border transition-all duration-300"
                        :class="open ? 'bg-[#39a900] text-white' : 'bg-white text-[#04324d] border-[#39a900] hover:bg-[#39a900] hover:text-white'"
                        @click="open = !open">
                        <h3 class="font-medium">{{ $item['title'] ?? 'Título del desplegable' }}</h3>
                        <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white border border-[#39a900]"
                            :class="{'bg-white': open, 'text-[#39a900]': open, 'rotate-180': open}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="transition-transform duration-300">
                                <polyline points="18 15 12 9 6 15"></polyline>
                            </svg>
                        </div>
                    </div>

                    <!-- Banner SNIES visible solo cuando está abierto y es tecnólogo -->
                    <div x-show="open">
                        @if(!empty($item['tipoFormacion']) && $item['tipoFormacion'] === 'tecnólogo')
                            <div class="mt-2 p-1 bg-[#f0f9eb] border border-[#39a900] rounded-xl">
                                <p class="text-[#39a900] font-medium text-center">Código SNIES: {{ $item['sniesCode'] ?? '110731' }}</p>
                            </div>
                        @endif
                    </div>

                    <div x-show="open" x-transition style="display: none;" class="bg-white 
                    border border-[#39a900] rounded-lg mt-3 p-6">
                        <div class="space-y-4">
                            <!-- Enlaces en la parte inferior -->
                            <div class="space-y-3 mt-2">
                                @if(!empty($item['pdfUrl']))
                                <div class="flex items-center gap-3">
                                    <a href="{{ $item['pdfUrl'] }}" target="_blank"
                                        class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                                        Ver PDF
                                        <flux:icon name="scroll-text" class="w-5 h-5" />
                                    </a>
                                </div>
                                @endif

                                @if(!empty($item['videoUrl']))
                                <div class="flex items-center gap-3">
                                    <a href="{{ $item['videoUrl'] }}" target="_blank"
                                        class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                                        Ver Video
                                        <flux:icon name="youtube" class="w-5 h-5" />
                                    </a>
                                </div>
                                @endif

                                @if(isset($item['showOfferButton']) && $item['showOfferButton'])
                                <div class="flex items-center gap-3">
                                    <a href="{{ $item['offerUrl'] ?? '#' }}" target="_blank"
                                        class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                                        {{ $item['offerText'] ?? 'Ver oferta' }}
                                        <div class="flex items-center justify-center w-5 h-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                                fill="none" stroke="#39a900" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                                <line x1="9" y1="9" x2="9.01" y2="9" />
                                                <line x1="15" y1="9" x2="15.01" y2="9" />
                                            </svg>
                                        </div>
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="chevron-down" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay desplegables</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para agregar desplegables</flux:text>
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
            <div class="space-y-6" wire:key="desplegable-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Desplegables</flux:heading>
                    <flux:text class="mt-2">Gestiona los desplegables.</flux:text>
                </div>

                <!-- Añadir nuevo desplegable -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nuevo desplegable</flux:heading>
                    
                    <div class="grid grid-cols-12 gap-4 mt-4">
                        <div class="col-span-12">
                            <flux:input wire:model="title" label="Título" placeholder="Título del desplegable" />
                            @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                        </div>

                        <div class="col-span-12">
                            <flux:field>
                                <flux:label>Tipo de Formación</flux:label>
                                <flux:select wire:model.live="tipoFormacion">
                                    <option value="">Seleccionar tipo</option>
                                    <option value="tecnólogo">Tecnólogo</option>
                                    <option value="técnico">Técnico</option>
                                </flux:select>
                            </flux:field>
                        </div>

                        @if($tipoFormacion === 'tecnólogo')
                            <div class="col-span-12">
                                <flux:field>
                                    <flux:label>Código SNIES</flux:label>
                                    <flux:input label="Código SNIES" placeholder="Ej: 110731" wire:model="sniesCode" />
                                </flux:field>
                            </div>
                        @endif

                        <div class="col-span-12">
                            <flux:input wire:model="pdfUrl" label="URL del PDF" placeholder="URL o ruta al archivo PDF" />
                            <flux:text class="text-xs text-gray-500">Introduce la URL o ruta al archivo PDF desde el gestor de archivos</flux:text>
                        </div>

                        <div class="col-span-12">
                            <flux:input wire:model="videoUrl" label="URL del Video" placeholder="URL al video" />
                        </div>

                        <div class="col-span-12 border-t pt-4">
                            <flux:field>
                                <flux:label>Botón de oferta</flux:label>
                                <flux:checkbox label="Mostrar botón de oferta" wire:model="showOfferButton" />
                            </flux:field>

                            <div class="space-y-4 mt-4" x-show="$wire.showOfferButton">
                                <flux:input wire:model="offerText" label="Texto del botón" placeholder="Por ejemplo: Ver oferta" />
                                <flux:input wire:model="offerUrl" label="URL del enlace" placeholder="URL de destino al hacer clic" />
                            </div>
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addItem">Añadir desplegable</div>
                                <div wire:loading wire:target="addItem">Procesando...</div>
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

                <!-- Edición de desplegable -->
                @if($editingIndex !== null)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Editando desplegable #{{ $editingIndex + 1 }}</flux:heading>
                        
                        <div class="grid grid-cols-12 gap-4 mt-4">
                            <div class="col-span-12">
                                <flux:input wire:model="title" label="Título" placeholder="Título del desplegable" />
                                @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                            </div>

                            <div class="col-span-12">
                                <flux:field>
                                    <flux:label>Tipo de Formación</flux:label>
                                    <flux:select wire:model.live="tipoFormacion">
                                        <option value="">Seleccionar tipo</option>
                                        <option value="tecnólogo">Tecnólogo</option>
                                        <option value="técnico">Técnico</option>
                                    </flux:select>
                                </flux:field>
                            </div>

                            @if($tipoFormacion === 'tecnólogo')
                                <div class="col-span-12">
                                    <flux:field>
                                        <flux:label>Código SNIES</flux:label>
                                        <flux:input label="Código SNIES" placeholder="Ej: 110731" wire:model="sniesCode" />
                                    </flux:field>
                                </div>
                            @endif

                            <div class="col-span-12">
                                <flux:input wire:model="pdfUrl" label="URL del PDF" placeholder="URL o ruta al archivo PDF" />
                                <flux:text class="text-xs text-gray-500">Introduce la URL o ruta al archivo PDF desde el gestor de archivos</flux:text>
                            </div>

                            <div class="col-span-12">
                                <flux:input wire:model="videoUrl" label="URL del Video" placeholder="URL al video" />
                            </div>

                            <div class="col-span-12 border-t pt-4">
                                <flux:field>
                                    <flux:label>Botón de oferta</flux:label>
                                    <flux:checkbox label="Mostrar botón de oferta" wire:model="showOfferButton" />
                                </flux:field>

                                <div class="space-y-4 mt-4" x-show="$wire.showOfferButton">
                                    <flux:input wire:model="offerText" label="Texto del botón" placeholder="Por ejemplo: Ver oferta" />
                                    <flux:input wire:model="offerUrl" label="URL del enlace" placeholder="URL de destino al hacer clic" />
                                </div>
                            </div>

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateItem" variant="primary">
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

                <!-- Lista de desplegables -->
                @if(count($content['items'] ?? []) > 0)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Desplegables ({{ count($content['items']) }})</flux:heading>
                        
                        <div class="mt-4 space-y-4">
                            @foreach($content['items'] as $index => $item)
                                <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                    <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-[#39a900] text-white">
                                        <flux:icon name="chevron-down" class="w-4 h-4" />
                                    </div>
                                    
                                    <div class="ml-4 flex-grow">
                                        <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $item['title'] }}</p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                            @if(!empty($item['tipoFormacion']))
                                                <span class="mr-2">{{ ucfirst($item['tipoFormacion']) }}</span>
                                            @endif
                                            @if(!empty($item['pdfUrl']))
                                                <span class="mr-2">PDF</span>
                                            @endif
                                            @if(!empty($item['videoUrl']))
                                                <span class="mr-2">Video</span>
                                            @endif
                                        </p>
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