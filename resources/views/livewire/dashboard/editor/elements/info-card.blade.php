<div>
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'information-circle'">
        <!-- Vista previa del InfoCard -->
        @if (count($content['items'] ?? []) > 0)
            <div class="space-y-4 p-4">
                @foreach ($content['items'] as $item)
                    <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200" 
                         style="background-color: {{ $item['backgroundColor'] ?? '#f3f4f6' }};">
                        
                        <!-- Círculo con número -->
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full font-bold text-lg shadow-md"
                                 style="background-color: {{ $item['bgColor'] ?? '#22c55e' }}; color: {{ $item['textColor'] ?? '#ffffff' }}; position: relative; right: 40px; display: flex; justify-content: center; align-items: center;">
                                {{ $item['number'] ?? '1' }}
                            </div>
                        </div>
                        
                        <!-- Contenido de texto -->
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-700 text-sm leading-relaxed">
                                <span class="font-bold" style="color: #04324d;">{{ $item['title'] ?? 'Material de apoyo' }}:</span>
                                {{ $item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido técnico para fortalecer las competencias de cada programa de formación.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                <p>No hay elementos InfoCard configurados.</p>
                <p class="text-xs mt-1">Haz clic en el botón de editar para añadir elementos.</p>
            </div>
        @endif
    </x-dashboard.editor.card-elements>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="info-card-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar InfoCards</flux:heading>
                <flux:text class="mt-2">Gestiona los elementos InfoCard.</flux:text>
            </div>

            <!-- Añadir nuevo elemento -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Añadir nuevo elemento</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-3">
                        <flux:input wire:model="number" label="Número" placeholder="1" maxlength="3" />
                        @error('number') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-span-9">
                        <flux:input wire:model="title" label="Título" placeholder="Material de apoyo" />
                        @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-span-12">
                        <flux:textarea wire:model="description" label="Descripción" placeholder="Descripción del elemento..." rows="3" />
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Configuración de colores -->
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Color del círculo</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model="bgColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model="bgColor" placeholder="#22c55e" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>
                    
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Color del texto del número</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model="textColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model="textColor" placeholder="#ffffff" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>
                    
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Color de fondo del card</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model="backgroundColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model="backgroundColor" placeholder="#f3f4f6" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>

                    <div class="col-span-12">
                        @if($editingIndex !== null)
                            <flux:button wire:click="updateItem" variant="primary" class="w-full">
                                Actualizar elemento
                            </flux:button>
                        @else
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                Añadir elemento
                            </flux:button>
                        @endif
                    </div>
                </div>

                <!-- Presets de colores populares -->
                <div class="mt-4">
                    <flux:text class="text-sm text-gray-600 dark:text-gray-400 mb-2">Presets populares:</flux:text>
                    <div class="flex gap-2 flex-wrap">
                        <button type="button" wire:click="$set('bgColor', '#22c55e')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #22c55e;" title="Verde"></button>
                        <button type="button" wire:click="$set('bgColor', '#3b82f6')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #3b82f6;" title="Azul"></button>
                        <button type="button" wire:click="$set('bgColor', '#ef4444')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #ef4444;" title="Rojo"></button>
                        <button type="button" wire:click="$set('bgColor', '#f59e0b')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #f59e0b;" title="Naranja"></button>
                        <button type="button" wire:click="$set('bgColor', '#8b5cf6')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #8b5cf6;" title="Púrpura"></button>
                        <button type="button" wire:click="$set('bgColor', '#06b6d4')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #06b6d4;" title="Cian"></button>
                    </div>
                </div>
            </div>

            <!-- Configuración del layout -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del layout</flux:heading>
                <div class="mt-4">
                    <flux:input wire:model="colspan" label="Ancho (1-12)" type="number" min="1" max="12" />
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Define cuántas columnas ocupa el componente (1 = estrecho, 12 = ancho completo)</flux:text>
                    <div class="mt-2">
                        <flux:button wire:click="updateColspan" variant="ghost" size="sm">
                            Actualizar ancho
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Lista de elementos InfoCard -->
            @if(count($content['items'] ?? []) > 0)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Elementos InfoCard ({{ count($content['items']) }})</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        @foreach($content['items'] as $index => $item)
                            <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                <div class="w-10 h-10 flex-shrink-0">
                                    <div class="w-full h-full rounded-full font-bold text-sm"
                                         style="background-color: {{ $item['bgColor'] ?? '#22c55e' }}; color: {{ $item['textColor'] ?? '#ffffff' }}; display: flex; justify-content: center; align-items: center;">
                                        {{ $item['number'] ?? '1' }}
                                    </div>
                                </div>
                                
                                <div class="ml-4 flex-grow">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $item['title'] }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ \Illuminate\Support\Str::limit($item['description'] ?? 'Sin descripción', 60) }}</p>
                                </div>
                                
                                <div class="flex gap-1 ml-4">
                                    @if($index > 0)
                                        <flux:button wire:click="moveItemUp({{ $index }})" variant="ghost" size="xs" title="Mover arriba">
                                            <flux:icon name="chevron-up" class="w-3 h-3" />
                                        </flux:button>
                                    @endif
                                    
                                    @if($index < count($content['items']) - 1)
                                        <flux:button wire:click="moveItemDown({{ $index }})" variant="ghost" size="xs" title="Mover abajo">
                                            <flux:icon name="chevron-down" class="w-3 h-3" />
                                        </flux:button>
                                    @endif
                                    
                                    <flux:button wire:click="editItem({{ $index }})" variant="ghost" size="xs" title="Editar">
                                        <flux:icon name="pencil" class="w-3 h-3" />
                                    </flux:button>
                                    
                                    <flux:button wire:click="removeItem({{ $index }})" variant="ghost" size="xs" title="Eliminar">
                                        <flux:icon name="trash" class="w-3 h-3 text-red-500" />
                                    </flux:button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Acciones -->
            <div class="flex justify-between">
                <flux:button wire:click="resetToDefaults" variant="ghost" size="sm">
                    Restaurar valores por defecto
                </flux:button>
                
                @if($hasChanges)
                    <div class="flex gap-2 items-center">
                        <div class="text-sm text-blue-600 dark:text-blue-400 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Hay cambios pendientes
                        </div>
                        <flux:button wire:click="saveChanges" variant="primary" size="sm">
                            Guardar cambios
                        </flux:button>
                    </div>
                @endif
            </div>
        </div>
    </flux:modal>
</div> 