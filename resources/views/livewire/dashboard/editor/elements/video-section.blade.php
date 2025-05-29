<div>
    <x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'play'">
        <!-- Vista previa del VideoSection -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            @if($videoPosition === 'right')
                <!-- Layout: Texto izquierda, Video derecha -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                    <!-- Contenido de texto -->
                    <div class="space-y-4">
                        <!-- Botón informativo -->
                        <button class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium shadow-sm"
                                style="background-color: {{ $buttonColor }}; color: {{ $buttonTextColor }};">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $buttonText }}
                        </button>

                        <!-- Párrafos de contenido -->
                        <div class="space-y-3">
                            @foreach($paragraphs as $paragraph)
                                <p class="text-gray-700 text-sm leading-relaxed">{{ $paragraph }}</p>
                            @endforeach
                            
                            @if(!empty($additionalText))
                                <p class="text-gray-600 text-xs leading-relaxed">{{ $additionalText }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Video embebido o placeholder -->
                    <div class="relative">
                        @if(!empty($videoUrl))
                            <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg bg-gray-100">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 mx-auto text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.01M15 10h1.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-gray-600 text-sm font-medium">{{ $videoTitle }}</p>
                                        <p class="text-gray-500 text-xs mt-1">Video configurado</p>
                                    </div>
                                </div>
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
                            <div class="relative w-full h-0 pb-[56.25%] rounded-lg overflow-hidden shadow-lg bg-gray-100">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 mx-auto text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.01M15 10h1.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-gray-600 text-sm font-medium">{{ $videoTitle }}</p>
                                        <p class="text-gray-500 text-xs mt-1">Video configurado</p>
                                    </div>
                                </div>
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
                        <button class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium shadow-sm"
                                style="background-color: {{ $buttonColor }}; color: {{ $buttonTextColor }};">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $buttonText }}
                        </button>

                        <!-- Párrafos de contenido -->
                        <div class="space-y-3">
                            @foreach($paragraphs as $paragraph)
                                <p class="text-gray-700 text-sm leading-relaxed">{{ $paragraph }}</p>
                            @endforeach
                            
                            @if(!empty($additionalText))
                                <p class="text-gray-600 text-xs leading-relaxed">{{ $additionalText }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </x-dashboard.editor.card-elements>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[900px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="video-section-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar Sección de Video</flux:heading>
                <flux:text class="mt-2">Configura el contenido, video y diseño de la sección.</flux:text>
            </div>

            <!-- Configuración del botón -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del botón</flux:heading>
                
                <div class="grid grid-cols-12 gap-4 mt-4">
                    <div class="col-span-12">
                        <flux:input wire:model.live="buttonText" label="Texto del botón" placeholder="¿Qué es esto?" />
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
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Este texto aparecerá en letra más pequeña debajo de los párrafos principales</flux:text>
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