<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'chevron-down'">
        <!-- Vista previa de los desplegables con título general -->
        <div class="space-y-6">
            <!-- Título general -->
            @if($generalTitle)
                <div class="text-center">
                    <div class="inline-block text-white px-6 py-3 rounded-full font-medium text-lg shadow-lg" 
                         style="background-color: {{ $titleBackgroundColor }};">
                        {{ $generalTitle }}
                    </div>
                </div>
            @endif
            
            @if(count($desplegables) > 0)
                @foreach($desplegables as $desplegableIndex => $desplegable)
                    <div class="relative overflow-hidden p-[10px] pt-[29px]" x-data="{ open: false }">
                        <!-- Contenedor principal del botón -->
                        <div @click="open = !open" class="relative flex items-center cursor-pointer">
                            <!-- Elemento azul con estilos específicos -->
                            <div class="relative h-16 rounded-l-[8rem] rounded-r-[3rem] text-start flex items-center pl-4 shadow-lg z-0 max-w-full" 
                                 style="width: min(95%, calc(100% - 2rem)); background-color: {{ $iconBackgroundColor }};">
                                @if(!empty($desplegable['zajunaIcon']))
                                    <i class="{{ $desplegable['zajunaIcon'] }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                @endif
                            </div>
                            
                            <!-- Barra principal verde con estilos específicos -->
                            <div class="absolute h-12 rounded-xl text-center text-white font-medium flex items-center justify-between px-4 bottom-6 shadow-lg z-10" 
                                 style="left: min(3.5rem, 10%); width: min(calc(100% - 4rem), calc(100% - 56px)); max-width: calc(100% - 4rem); background-color: {{ $barBackgroundColor }};">
                                <span>{{ $desplegable['title'] ?? 'Desplegable' }}</span>
                                <!-- Indicador de expansión integrado -->
                                <flux:icon 
                                    name="chevron-down" 
                                    class="w-5 h-5 text-white transition-transform duration-200"
                                    x-bind:class="open ? 'rotate-180' : ''"
                                />
                            </div>
                        </div>
                        
                        <!-- Contenido desplegable -->
                        <div 
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform -translate-y-2"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform -translate-y-2"
                            class="mt-4 bg-white p-6 rounded-lg border border-gray-200"
                        >
                            @if(count($desplegable['elements']) > 0)
                                <div class="space-y-4">
                                    @foreach($desplegable['elements'] as $element)
                                        <div class="bg-gray-50 p-4 rounded-lg border">
                                            <h4 class="font-medium text-gray-900 mb-3">{{ $element['name'] }}</h4>
                                            <div class="flex flex-wrap gap-2">
                                                @if(!empty($element['infoPrograma']))
                                                    <a href="{{ $element['infoPrograma'] }}" class="bg-[#04324d] text-white px-3 py-1 rounded text-sm hover:bg-opacity-90">
                                                        Info. Programa
                                                    </a>
                                                @endif
                                                @if(!empty($element['verVideo']))
                                                    <a href="{{ $element['verVideo'] }}" class="bg-[#04324d] text-white px-3 py-1 rounded text-sm hover:bg-opacity-90">
                                                        Ver Video
                                                    </a>
                                                @endif
                                                @if(!empty($element['descargarApp']))
                                                    <a href="{{ $element['descargarApp'] }}" class="bg-[#04324d] text-white px-3 py-1 rounded text-sm hover:bg-opacity-90">
                                                        Descargar APP
                                                    </a>
                                                @endif
                                                @if(!empty($element['cartilla']))
                                                    <a href="{{ $element['cartilla'] }}" class="bg-[#04324d] text-white px-3 py-1 rounded text-sm hover:bg-opacity-90">
                                                        Cartilla
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 text-center">No hay elementos configurados</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                    <p class="text-gray-500">No hay desplegables configurados</p>
                    <p class="text-sm text-gray-400 mt-1">Haz clic en "Editar" para agregar desplegables</p>
                </div>
            @endif
        </div>

        <!-- Modal de edición -->
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px]">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">Editar Desplegables Campesena</flux:heading>
                    <flux:text class="mt-2">Gestiona el título general, múltiples desplegables y sus contenidos.</flux:text>
                </div>

                <!-- Formulario de edición -->
                <div class="space-y-6">
                    <!-- Título General y Colores -->
                    <div class="border rounded-lg p-4 bg-purple-50 dark:bg-purple-900/20 dark:border-purple-700">
                        <flux:heading size="sm">Configuración General</flux:heading>
                        <div class="mt-4 space-y-4">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Título principal del componente</flux:label>
                                    <flux:input 
                                        wire:model="generalTitle" 
                                        placeholder="Ej: Catálogo 2024"
                                    />
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.campesena_desplegable.general_title') }}" />
                            </div>
                            @error('generalTitle') 
                                <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                            @enderror
                            <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Este título aparecerá arriba de todos los desplegables
                            </flux:text>
                            
                            <!-- Personalización de colores -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Color del título
                                        </label>
                                        <x-help.tooltip content="{{ config('help.campesena_desplegable.title_background_color') }}" />
                                    </div>
                                    <input 
                                        type="color" 
                                        wire:model.live="titleBackgroundColor"
                                        wire:change="updateTitleBackgroundColor"
                                        class="w-full h-10 rounded border border-gray-300"
                                    />
                                    @error('titleBackgroundColor') 
                                        <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                    @enderror
                                </div>
                                
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Color de fondo
                                        </label>
                                        <x-help.tooltip content="{{ config('help.campesena_desplegable.icon_background_color') }}" />
                                    </div>
                                    <input 
                                        type="color" 
                                        wire:model.live="iconBackgroundColor"
                                        wire:change="updateIconBackgroundColor"
                                        class="w-full h-10 rounded border border-gray-300"
                                    />
                                    @error('iconBackgroundColor') 
                                        <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                    @enderror
                                </div>
                                
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Color de la barra
                                        </label>
                                        <x-help.tooltip content="{{ config('help.campesena_desplegable.bar_background_color') }}" />
                                    </div>
                                    <input 
                                        type="color" 
                                        wire:model.live="barBackgroundColor"
                                        wire:change="updateBarBackgroundColor"
                                        class="w-full h-10 rounded border border-gray-300"
                                    />
                                    @error('barBackgroundColor') 
                                        <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gestión de desplegables -->
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        
                        <!-- Añadir nuevo desplegable -->
                        <div class="mt-4 space-y-3">
                            
                            <div class="grid grid-cols-1 gap-3 p-4">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Título del desplegable</flux:label>
                                        <x-help.tooltip content="{{ config('help.campesena_desplegable.desplegable_title') }}" />
                                    </div>
                                    <flux:input 
                                        wire:model="newDesplegableTitle" 
                                        placeholder="Ej: Ambiental"
                                    />
                                </flux:field>
                                @error('newDesplegableTitle') 
                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                @enderror
                                
                                <!-- Vista previa del icono seleccionado -->
                                @if($newDesplegableZajunaIcon)
                                    <div class="mb-3">
                                        <div class="flex items-center gap-3 pr-[17px] p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                            <i class="{{ $newDesplegableZajunaIcon }} text-gray-700 dark:text-gray-300" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $newDesplegableZajunaIcon }}</p>
                                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Icono Zajuna</p>
                                            </div>
                                            <flux:button wire:click="clearZajunaIconForNew" variant="ghost" size="xs" class="text-red-500">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </flux:button>
                                        </div>
                                    </div>
                                @endif

                                <!-- Selector de iconos Zajuna -->
                                <flux:button wire:click="$toggle('showZajunaIcons')" variant="primary" class="w-full justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                    </svg>
                                    Seleccionar icono ({{ count($availableZajunaIcons) }} disponibles)
                                </flux:button>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    El ícono es opcional. Si no se selecciona, no se mostrará ningún ícono.
                                </flux:text>
                                
                                <flux:button wire:click="addDesplegable" variant="primary" class="w-full">
                                    <div wire:loading.remove wire:target="addDesplegable">Añadir desplegable</div>
                                    <div wire:loading wire:target="addDesplegable">Añadiendo...</div>
                                </flux:button>
                            </div>
                        </div>

                        <!-- Lista de desplegables existentes -->
                        @if(count($desplegables) > 0)
                            <div class="mt-6 space-y-3">
                                <flux:heading size="xs">Desplegables ({{ count($desplegables) }})</flux:heading>
                                
                                @foreach($desplegables as $desplegableIndex => $desplegable)
                                    <div class="flex items-start gap-3 p-3 bg-white dark:bg-zinc-900 rounded border">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-2">
                                                @if(!empty($desplegable['zajunaIcon']))
                                                    <i class="{{ $desplegable['zajunaIcon'] }} text-gray-600" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                                @endif
                                                <p class="font-medium text-sm text-zinc-900 dark:text-white">
                                                    {{ $desplegable['title'] }}
                                                </p>
                                            </div>
                                            <p class="text-xs text-gray-500">
                                                {{ count($desplegable['elements']) }} elementos
                                            </p>
                                        </div>
                                        
                                        <!-- Acciones -->
                                        <div class="flex flex-col space-y-1">
                                            <button wire:click="moveDesplegableUp({{ $desplegableIndex }})" 
                                                    class="text-zinc-500 hover:text-zinc-700 p-1" 
                                                    title="Mover arriba"
                                                    @if($desplegableIndex === 0) disabled @endif>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                </svg>
                                            </button>
                                            
                                            <button wire:click="moveDesplegableDown({{ $desplegableIndex }})" 
                                                    class="text-zinc-500 hover:text-zinc-700 p-1" 
                                                    title="Mover abajo"
                                                    @if($desplegableIndex === count($desplegables) - 1) disabled @endif>
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <div class="flex flex-col space-y-1">
                                            <button wire:click="selectDesplegableForElements({{ $desplegableIndex }})" 
                                                    class="text-green-600 hover:text-green-800 p-1 @if($selectedDesplegableIndex === $desplegableIndex) bg-green-100 rounded @endif"
                                                    title="Gestionar elementos">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
                                                </svg>
                                            </button>
                                            
                                            <button wire:click="editDesplegable({{ $desplegableIndex }})" 
                                                    class="text-blue-600 hover:text-blue-800 p-1"
                                                    title="Editar desplegable">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            
                                            <button wire:click="removeDesplegable({{ $desplegableIndex }})" 
                                                    class="text-red-600 hover:text-red-800 p-1"
                                                    title="Eliminar desplegable">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Edición de desplegable -->
                    @if($editingDesplegableIndex !== null)
                        <div class="border rounded-lg p-4 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-700">
                            <flux:heading size="sm">Editando desplegable</flux:heading>
                            
                            <div class="grid grid-cols-1 gap-3 mt-4">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Título del desplegable</flux:label>
                                        <x-help.tooltip content="{{ config('help.campesena_desplegable.desplegable_title') }}" />
                                    </div>
                                    <flux:input 
                                        wire:model="editDesplegableTitle"
                                    />
                                </flux:field>
                                @error('editDesplegableTitle') 
                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                @enderror
                                
                                <!-- Vista previa del icono seleccionado -->
                                @if($editDesplegableZajunaIcon)
                                    <div class="mb-3">
                                        <div class="flex items-center gap-3 pr-[17px] p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                            <i class="{{ $editDesplegableZajunaIcon }} text-gray-700 dark:text-gray-300" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                            <div class="flex-1">
                                                <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $editDesplegableZajunaIcon }}</p>
                                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Icono Zajuna</p>
                                            </div>
                                            <flux:button wire:click="clearZajunaIconForEdit" variant="ghost" size="xs" class="text-red-500">
                                                <flux:icon name="trash" class="w-4 h-4" />
                                            </flux:button>
                                        </div>
                                    </div>
                                @endif

                                <!-- Selector de iconos Zajuna -->
                                <flux:button wire:click="$toggle('showZajunaIcons')" variant="primary" class="w-full justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 718.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                    </svg>
                                    Seleccionar icono ({{ count($availableZajunaIcons) }} disponibles)
                                </flux:button>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    El ícono es opcional. Si no se selecciona, no se mostrará ningún ícono.
                                </flux:text>
                                
                                <div class="flex space-x-2">
                                    <flux:button wire:click="updateDesplegable" variant="primary">
                                        <div wire:loading.remove wire:target="updateDesplegable">Guardar cambios</div>
                                        <div wire:loading wire:target="updateDesplegable">Guardando...</div>
                                    </flux:button>
                                    <flux:button wire:click="$set('editingDesplegableIndex', null)" variant="ghost">
                                        Cancelar
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Gestión de elementos del desplegable seleccionado -->
                    @if($selectedDesplegableIndex !== null && isset($desplegables[$selectedDesplegableIndex]))
                        <div class="border rounded-lg p-4 bg-green-50 dark:bg-green-900/20 dark:border-green-700">
                            <flux:heading size="sm">
                                Elementos del desplegable: {{ $desplegables[$selectedDesplegableIndex]['title'] }}
                            </flux:heading>
                            
                            <!-- Añadir nuevo elemento -->
                            <div class="mt-4 space-y-3">
                                <flux:heading size="xs">Añadir nuevo elemento</flux:heading>
                                
                                <div class="grid grid-cols-1 gap-3 p-4">
                                    <flux:field>
                                        <div class="flex items-center gap-2">
                                            <flux:label>Nombre del elemento</flux:label>
                                            <x-help.tooltip content="{{ config('help.campesena_desplegable.element_name') }}" />
                                        </div>
                                        <flux:input 
                                            wire:model="newElementName" 
                                            placeholder="Ej: Medición de la huella hídrica"
                                        />
                                    </flux:field>
                                    @error('newElementName') 
                                        <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                    @enderror
                                    
                                    <div class="grid grid-cols-2 gap-2 p-4">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Info. Programa (URL)</flux:label>
                                                <x-help.tooltip content="{{ config('help.campesena_desplegable.info_programa_url') }}" />
                                            </div>
                                            <flux:input 
                                                wire:model="newElementInfoPrograma" 
                                                placeholder="https://..."
                                            />
                                        </flux:field>
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Ver Video (URL)</flux:label>
                                                <x-help.tooltip content="{{ config('help.campesena_desplegable.ver_video_url') }}" />
                                            </div>
                                            <flux:input 
                                                wire:model="newElementVerVideo" 
                                                placeholder="https://..."
                                            />
                                        </flux:field>
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Descargar APP (URL)</flux:label>
                                                <x-help.tooltip content="{{ config('help.campesena_desplegable.descargar_app_url') }}" />
                                            </div>
                                            <flux:input 
                                                wire:model="newElementDescargarApp" 
                                                placeholder="https://..."
                                            />
                                        </flux:field>
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Cartilla (URL)</flux:label>
                                                <x-help.tooltip content="{{ config('help.campesena_desplegable.cartilla_url') }}" />
                                            </div>
                                            <flux:input 
                                                wire:model="newElementCartilla" 
                                                placeholder="https://..."
                                            />
                                        </flux:field>
                                    </div>
                                    
                                    <flux:button wire:click="addElement" variant="primary" class="w-full">
                                        <div wire:loading.remove wire:target="addElement">Añadir elemento</div>
                                        <div wire:loading wire:target="addElement">Añadiendo...</div>
                                    </flux:button>
                                </div>
                            </div>

                            <!-- Lista de elementos existentes -->
                            @if(isset($desplegables[$selectedDesplegableIndex]['elements']) && count($desplegables[$selectedDesplegableIndex]['elements']) > 0)
                                <div class="mt-6 space-y-3">
                                    <flux:heading size="xs">Elementos ({{ count($desplegables[$selectedDesplegableIndex]['elements']) }})</flux:heading>
                                    
                                    @foreach($desplegables[$selectedDesplegableIndex]['elements'] as $elementIndex => $element)
                                        <div class="flex items-start gap-3 p-3 bg-white dark:bg-zinc-900 rounded border">
                                            <div class="flex-1 min-w-0">
                                                <p class="font-medium text-sm text-zinc-900 dark:text-white">
                                                    {{ $element['name'] }}
                                                </p>
                                                <div class="flex flex-wrap gap-1 mt-1">
                                                    @if(!empty($element['infoPrograma']))
                                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Info</span>
                                                    @endif
                                                    @if(!empty($element['verVideo']))
                                                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Video</span>
                                                    @endif
                                                    @if(!empty($element['descargarApp']))
                                                        <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded">APP</span>
                                                    @endif
                                                    @if(!empty($element['cartilla']))
                                                        <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded">Cartilla</span>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Acciones -->
                                            <div class="flex flex-col space-y-1">
                                                <button wire:click="moveElementUp({{ $elementIndex }})" 
                                                        class="text-zinc-500 hover:text-zinc-700 p-1" 
                                                        title="Mover arriba"
                                                        @if($elementIndex === 0) disabled @endif>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                    </svg>
                                                </button>
                                                
                                                <button wire:click="moveElementDown({{ $elementIndex }})" 
                                                        class="text-zinc-500 hover:text-zinc-700 p-1" 
                                                        title="Mover abajo"
                                                        @if($elementIndex === count($desplegables[$selectedDesplegableIndex]['elements']) - 1) disabled @endif>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <div class="flex space-x-1">
                                                <button wire:click="editElement({{ $elementIndex }})" 
                                                        class="text-blue-600 hover:text-blue-800 p-1"
                                                        title="Editar elemento">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                
                                                <button wire:click="removeElement({{ $elementIndex }})" 
                                                        class="text-red-600 hover:text-red-800 p-1"
                                                        title="Eliminar elemento">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Edición de elemento -->
                            @if($editingElementIndex !== null)
                                <div class="mt-6 border rounded-lg p-4 bg-amber-50 dark:bg-amber-900/20 dark:border-amber-700">
                                    <flux:heading size="sm">Editando elemento</flux:heading>
                                    
                                    <div class="grid grid-cols-1 gap-3 mt-4">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Nombre del elemento</flux:label>
                                                <x-help.tooltip content="{{ config('help.campesena_desplegable.element_name') }}" />
                                            </div>
                                            <flux:input 
                                                wire:model="editElementName"
                                            />
                                        </flux:field>
                                        @error('editElementName') 
                                            <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                        @enderror
                                        
                                        <div class="grid grid-cols-2 gap-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Info. Programa (URL)</flux:label>
                                                    <x-help.tooltip content="{{ config('help.campesena_desplegable.info_programa_url') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model="editElementInfoPrograma"
                                                />
                                            </flux:field>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Ver Video (URL)</flux:label>
                                                    <x-help.tooltip content="{{ config('help.campesena_desplegable.ver_video_url') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model="editElementVerVideo"
                                                />
                                            </flux:field>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Descargar APP (URL)</flux:label>
                                                    <x-help.tooltip content="{{ config('help.campesena_desplegable.descargar_app_url') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model="editElementDescargarApp"
                                                />
                                            </flux:field>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Cartilla (URL)</flux:label>
                                                    <x-help.tooltip content="{{ config('help.campesena_desplegable.cartilla_url') }}" />
                                                </div>
                                                <flux:input 
                                                    wire:model="editElementCartilla"
                                                />
                                            </flux:field>
                                        </div>
                                        
                                        <div class="flex space-x-2">
                                            <flux:button wire:click="updateElement" variant="primary">
                                                <div wire:loading.remove wire:target="updateElement">Guardar cambios</div>
                                                <div wire:loading wire:target="updateElement">Guardando...</div>
                                            </flux:button>
                                            <flux:button wire:click="$set('editingElementIndex', null)" variant="ghost">
                                                Cancelar
                                            </flux:button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Colspan -->
                    <div x-data="{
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
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Ancho (1-12)</flux:label>
                                <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
                            </div>
                            <flux:input 
                                x-model="currentColspan" 
                                @change="validateColspan()"
                                type="number" 
                                min="1" 
                                x-bind:max="parentColumns" 
                            />
                            @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </flux:field>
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
                        
                        <div class="mt-2">
                            <flux:button wire:click="updateColspan" variant="ghost" size="sm">
                                Actualizar ancho
                            </flux:button>
                        </div>
                    </div>
                </div>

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
                            <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-3">
                                @foreach($availableZajunaIcons as $iconClass)
                                    @if($editingDesplegableIndex !== null)
                                        <div wire:click="selectZajunaIconForEdit('{{ $iconClass }}')" class="group cursor-pointer p-3 rounded-lg border-2 transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 min-h-[80px]" style="pointer-events: auto;">
                                            <div class="flex flex-col items-center gap-2 h-full justify-center" style="pointer-events: none;">
                                                <i class="{{ $iconClass }} text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 flex-shrink-0" 
                                                   style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; pointer-events: none;"></i>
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
                                                <span class="text-xs text-center text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 w-full px-1 leading-tight break-words" style="pointer-events: none;">
                                                    {{ $translatedName }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div wire:click="selectZajunaIconForNew('{{ $iconClass }}')" class="group cursor-pointer p-3 rounded-lg border-2 transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 min-h-[80px]" style="pointer-events: auto;">
                                            <div class="flex flex-col items-center gap-2 h-full justify-center" style="pointer-events: none;">
                                                <i class="{{ $iconClass }} text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 flex-shrink-0" 
                                                   style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; pointer-events: none;"></i>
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
                                                <span class="text-xs text-center text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 w-full px-1 leading-tight break-words" style="pointer-events: none;">
                                                    {{ $translatedName }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            💡 Haz clic en cualquier recuadro para seleccionar el ícono.
                        </div>
                    </div>
                @endif

                <!-- Botones de acción -->
                <div class="flex justify-between">
                    <flux:modal.trigger name="delete-element-{{ $content['id'] }}">
                        <flux:button variant="danger" size="sm">
                            Eliminar
                        </flux:button>
                    </flux:modal.trigger>
                    
                    <div class="flex gap-2">
                        <flux:button 
                            @click="$flux.modal('edit-element-{{ $content['id'] }}').close()" 
                            variant="ghost"
                        >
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
</x-dashboard.editor.card-elements> 