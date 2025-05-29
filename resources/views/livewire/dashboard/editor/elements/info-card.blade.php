<div>
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'information-circle'">
        <!-- Vista previa del InfoCard -->
        <div class="space-y-4 p-4">
            <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200" 
                 style="background-color: {{ $content['backgroundColor'] ?? '#f3f4f6' }};">
                
                <!-- Círculo con número (con posicionamiento específico) -->
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 rounded-full font-bold text-lg shadow-md"
                         style="background-color: {{ $content['bgColor'] ?? '#22c55e' }}; color: {{ $content['textColor'] ?? '#ffffff' }}; position: relative; right: 40px; display: flex; justify-content: center; align-items: center;">
                        {{ $content['number'] ?? '1' }}
                    </div>
                </div>
                
                <!-- Contenido de texto -->
                <div class="flex-1 min-w-0">
                    <p class="text-gray-700 text-sm leading-relaxed">
                        <span class="font-bold" style="color: #04324d;">{{ $content['title'] ?? 'Material de apoyo' }}:</span>
                        {{ $content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido técnico para fortalecer las competencias de cada programa de formación.' }}
                    </p>
                </div>
            </div>
        </div>
    </x-dashboard.editor.card-elements>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[700px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="info-card-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar InfoCard</flux:heading>
                <flux:text class="mt-2">Configura los contenidos del InfoCard.</flux:text>
            </div>

            <!-- Vista previa en tiempo real -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Vista previa</flux:heading>
                
                <div class="mt-4 flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200" 
                     style="background-color: {{ $backgroundColor }};">
                    
                    <!-- Círculo con número (con posicionamiento específico) -->
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-full font-bold text-lg shadow-md"
                             style="background-color: {{ $bgColor }}; color: {{ $textColor }}; position: relative; right: 40px; display: flex; justify-content: center; align-items: center;">
                            {{ $number }}
                        </div>
                    </div>
                    
                    <!-- Contenido de texto -->
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-700 text-sm leading-relaxed">
                            <span class="font-bold" style="color: #04324d;">{{ $title }}:</span>
                            {{ $description }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Configuración del contenido -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del contenido</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-6">
                        <flux:input wire:model.live="number" label="Número" placeholder="1" maxlength="3" />
                        @error('number') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-span-6">
                        <flux:input wire:model.live="title" label="Título" placeholder="Material de apoyo" />
                        @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-span-12">
                        <flux:textarea wire:model.live="description" label="Descripción" placeholder="Descripción del elemento..." rows="3" />
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Configuración de colores -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración de colores</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Color del círculo</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model.live="bgColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model.live="bgColor" placeholder="#22c55e" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>
                    
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Color del texto del número</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model.live="textColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model.live="textColor" placeholder="#ffffff" class="flex-1" />
                            </div>
                        </flux:field>
                    </div>
                    
                    <div class="col-span-4">
                        <flux:field>
                            <flux:label>Color de fondo del card</flux:label>
                            <div class="flex gap-2 items-center">
                                <input type="color" wire:model.live="backgroundColor" class="w-12 h-10 border rounded cursor-pointer">
                                <flux:input wire:model.live="backgroundColor" placeholder="#f3f4f6" class="flex-1" />
                            </div>
                        </flux:field>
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
                        <flux:button wire:click="updateColspan" variant="primary" size="sm">
                            Actualizar ancho
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Acciones -->
            <div class="flex justify-between">
                <flux:button wire:click="resetToDefaults" variant="ghost" size="sm">
                    Restaurar valores por defecto
                </flux:button>
                
                @if($hasChanges)
                    <div class="text-sm text-blue-600 dark:text-blue-400 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Cambios guardados automáticamente
                    </div>
                @endif
            </div>
        </div>
    </flux:modal>
</div> 