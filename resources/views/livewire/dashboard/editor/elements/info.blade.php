<div class="col-span-{{ $this->getValidColspan() }}">
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'info'">
    @if (count($content['items'] ?? []) > 0)
        <div class="space-y-4">
            @foreach ($content['items'] as $item)
                <div class="rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="bg-[#04324d] p-4">
                        <h3 class="text-xl font-semibold text-white text-center">{{ $item['title'] }}</h3>
                    </div>
                    <div class="bg-white p-5">
                        <!-- Lista vertical de elementos -->
                        <div class="space-y-4">
                            @if(isset($item['elements']) && count($item['elements']) > 0)
                                @foreach($item['elements'] as $element)
                                    <div class="flex items-center gap-4">
                            <div class="flex-shrink-0">
                                            @if(isset($element['zajunaIcon']) && !empty($element['zajunaIcon']))
                                                <!-- Icono Zajuna -->
                                                <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                                                    <i class="{{ $element['zajunaIcon'] }}" style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                                </div>
                                            @elseif(isset($element['imageUrl']) && !empty($element['imageUrl']))
                                                <div class="w-16 h-16 rounded-full overflow-hidden bg-[#39a900] p-1">
                                                    <img src="{{ $element['imageUrl'] }}" alt="Imagen" class="w-full h-full object-cover rounded-full">
                                                </div>
                                    @else
                                                <!-- Icono por defecto -->
                                                <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                                                    <div class="flex flex-col items-center justify-center text-lg font-bold">
                                            <span>HI</span>
                                            <div class="flex -mt-1">
                                                            <span class="block w-2 h-0.5 bg-white rounded-full"></span>
                                                            <span class="block w-2 h-0.5 bg-white rounded-full ml-1"></span>
                                                        </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                        <div class="flex-1">
                                            @php
                                                $text = $element['text'] ?? 'Información descriptiva del elemento.';
                                                $lines = explode("\n", $text);
                                            @endphp
                                            
                                            @if(count($lines) > 1)
                                                <!-- Texto multilínea -->
                                                <div class="space-y-2">
                                                    @foreach($lines as $line)
                                                        @if(trim($line))
                                                            <p class="text-zinc-800 text-base leading-relaxed">
                                                                <span class="font-bold">
                                                                    @if(str_starts_with(trim($line), '•'))
                                                                        {{ trim($line) }}
                                                                    @else
                                                                        • {{ trim($line) }}
                                                                    @endif
                                                                </span>
                                                            </p>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @else
                                                <!-- Texto de una sola línea -->
                                                <p class="text-zinc-800 text-base leading-relaxed">
                                                    <span class="font-bold">
                                                        @if(str_starts_with(trim($text), '•'))
                                                            {{ trim($text) }}
                                                        @else
                                                            • {{ trim($text) }}
                                                        @endif
                                                    </span>
                                                </p>
                                    @endif
                                </div>
                            </div>
                                @endforeach
                            @else
                                <p class="text-gray-500 text-center">No hay elementos configurados para este bloque</p>
                            @endif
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
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="info-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Información</flux:heading>
                    <flux:text class="mt-2">Gestiona los bloques de información. Cada elemento tiene su imagen y texto asociado.</flux:text>
                </div>

                <!-- Añadir nuevo bloque -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nuevo bloque</flux:heading>
                    
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-12">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Título del bloque</flux:label>
                                    <flux:input wire:model="title" placeholder="Ej: ¿Cuáles son las ventajas?" />
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.info.title') }}" />
                            </div>
                            @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addItem">Crear bloque</div>
                                <div wire:loading wire:target="addItem">Creando...</div>
                            </flux:button>
                        </div>
                    </div>
                </div>

                <!-- Lista de bloques -->
                @if(count($content['items'] ?? []) > 0)
                    @foreach($content['items'] as $itemIndex => $item)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <flux:heading size="sm">{{ $item['title'] }}</flux:heading>
                                </div>
                                <div class="flex space-x-2">
                                    <flux:button wire:click="editItem({{ $itemIndex }})" variant="ghost" size="sm">
                                        Editar título
                                    </flux:button>
                                    <flux:button wire:click="removeItem({{ $itemIndex }})" variant="ghost" size="sm" class="text-red-600">
                                        Eliminar bloque
                            </flux:button>
                    </div>
                </div>

                            <!-- Añadir elemento imagen-texto -->
                            <div class="mb-4 p-3 bg-white dark:bg-zinc-900 rounded border">
                                <flux:heading size="xs">Añadir elemento imagen + texto</flux:heading>
                        
                                <div class="grid grid-cols-1 gap-3 mt-3 p-4" >
                            <div class="col-span-12">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Texto del elemento</flux:label>
                                                <x-help.tooltip content="{{ config('help.info.element_text') }}" />
                                            </div>
                                            <flux:textarea wire:model="newElementText" placeholder="• Escriba aquí el texto que acompañará a la imagen..." rows="2" />
                                        </flux:field>
                                        @error('newElementText') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-6">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Imagen (opcional)</flux:label>
                                                <x-help.tooltip content="{{ config('help.info.element_image') }}" />
                                            </div>
                                            <flux:input type="file" wire:model="newElementImage" accept="image/*" />
                                        </flux:field>
                                        @error('newElementImage') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </div>
                                
                                    <div class="col-span-3 flex items-end">
                                        <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="w-full">
                                            Gestor de archivos
                                        </flux:button>
                                    </div>
                                    
                                    <div class="col-span-3 flex items-end">
                                        <flux:button wire:click="$toggle('showZajunaIcons')" variant="ghost" class="w-full">
                                            Iconos Zajuna
                                        </flux:button>
                                    </div>
                                    
                                    @if($selectedImageFromManager && $editingElementIndex === null)
                                        <div class="col-span-12">
                                            <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada del gestor:</p>
                                                <div class="flex items-center justify-between">
                                                    <img src="{{ $selectedImageFromManager }}" alt="Imagen seleccionada" class="h-16 w-auto object-contain">
                                                    <flux:button wire:click="$set('selectedImageFromManager', '')" variant="ghost" size="xs" class="text-red-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </flux:button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($selectedZajunaIcon && $editingElementIndex === null)
                                        <div class="col-span-12">
                                            <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Icono Zajuna seleccionado:</p>
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center gap-3 pr-[17px]">
                                                        <i class="{{ $selectedZajunaIcon }} text-gray-700 dark:text-gray-300" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $selectedZajunaIcon }}</span>
                                                    </div>
                                                    <flux:button wire:click="clearZajunaIcon" variant="ghost" size="xs" class="text-red-500">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </flux:button>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="col-span-12">
                                        <flux:button wire:click="addElement({{ $itemIndex }})" variant="primary" class="w-full">
                                            <div wire:loading.remove wire:target="addElement">Añadir elemento</div>
                                            <div wire:loading wire:target="addElement">Añadiendo...</div>
                                        </flux:button>
                                    </div>
                                </div>
                            </div>

                            <!-- Lista de elementos imagen-texto -->
                            @if(isset($item['elements']) && count($item['elements']) > 0)
                                <div class="space-y-3">
                                    <flux:heading size="xs">Elementos ({{ count($item['elements']) }})</flux:heading>
                                    
                                    @foreach($item['elements'] as $elementIndex => $element)
                                        <div class="flex items-center gap-3 pr-[17px] p-3 bg-white dark:bg-zinc-900 rounded border">
                                            <!-- Imagen o Icono -->
                                            <div class="w-12 h-12 flex-shrink-0">
                                                @if(isset($element['zajunaIcon']) && !empty($element['zajunaIcon']))
                                                    <div class="w-full h-full rounded-full bg-[#39a900] flex items-center justify-center">
                                                        <i class="{{ $element['zajunaIcon'] }} text-white" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                                    </div>
                                                @elseif(isset($element['imageUrl']) && !empty($element['imageUrl']))
                                                    <img src="{{ $element['imageUrl'] }}" alt="Imagen" class="w-full h-full object-cover rounded-full">
                                                @else
                                                    <div class="w-full h-full rounded-full bg-[#39a900] flex items-center justify-center text-white text-xs font-bold">
                                                        HI
                                    </div>
                                @endif
                            </div>
                            
                                            <!-- Texto -->
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm text-zinc-900 dark:text-white break-words">
                                                    <span class="font-bold">•</span> {{ \Illuminate\Support\Str::limit($element['text'] ?? 'Sin texto', 80) }}
                                                </p>
                                            </div>
                                            
                                            <!-- Acciones -->
                                            <div class="flex flex-col space-y-1">
                                                <button wire:click="moveElementUp({{ $itemIndex }}, {{ $elementIndex }})" 
                                                        class="text-zinc-500 hover:text-zinc-700 p-1" 
                                                        @if($elementIndex === 0) disabled @endif>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                    </svg>
                                                </button>
                                                
                                                <button wire:click="moveElementDown({{ $itemIndex }}, {{ $elementIndex }})" 
                                                        class="text-zinc-500 hover:text-zinc-700 p-1" 
                                                        @if($elementIndex === count($item['elements']) - 1) disabled @endif>
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <div class="flex space-x-1">
                                                <button wire:click="editElement({{ $itemIndex }}, {{ $elementIndex }})" class="text-blue-600 hover:text-blue-800 p-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                
                                                <button wire:click="removeElement({{ $itemIndex }}, {{ $elementIndex }})" class="text-red-600 hover:text-red-800 p-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 text-center py-3">No hay elementos. Añade el primer elemento imagen + texto arriba.</p>
                            @endif
                        </div>
                    @endforeach
                @endif

                <!-- Edición de elemento -->
                @if($editingElementIndex !== null)
                    <div class="border rounded-lg p-4 bg-amber-50 dark:bg-amber-900/20 dark:border-amber-700">
                        <flux:heading size="sm">Editando elemento</flux:heading>
                        
                        <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                            <div class="col-span-12">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Texto del elemento</flux:label>
                                        <x-help.tooltip content="{{ config('help.info.element_text') }}" />
                                    </div>
                                    <flux:textarea wire:model="editElementText" rows="3" />
                                </flux:field>
                                @error('editElementText') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-span-6">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Nueva imagen (opcional)</flux:label>
                                        <x-help.tooltip content="{{ config('help.info.element_image') }}" />
                                    </div>
                                    <flux:input type="file" wire:model="editElementImage" accept="image/*" />
                                </flux:field>
                                @error('editElementImage') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-span-3 flex items-end">
                                <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="w-full">
                                    Gestor de archivos
                                </flux:button>
                            </div>
                            
                            <div class="col-span-3 flex items-end">
                                <flux:button wire:click="$toggle('showZajunaIcons')" variant="ghost" class="w-full">
                                    Iconos Zajuna
                                </flux:button>
                            </div>
                            
                            @if($editingSelectedZajunaIcon)
                                <div class="col-span-12">
                                    <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Icono Zajuna seleccionado:</p>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-3 pr-[17px]">
                                                <i class="{{ $editingSelectedZajunaIcon }} text-gray-700 dark:text-gray-300" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $editingSelectedZajunaIcon }}</span>
                                            </div>
                                            <flux:button wire:click="clearZajunaIcon" variant="ghost" size="xs" class="text-red-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </flux:button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="col-span-12 flex space-x-2">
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

                <!-- Edición de bloque -->
                @if($editingIndex !== null && $editingElementIndex === null)
                    <div class="border rounded-lg p-4 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-700">
                        <flux:heading size="sm">Editando bloque</flux:heading>
                        
                        <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                            <div class="col-span-12">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Título del bloque</flux:label>
                                        <x-help.tooltip content="{{ config('help.info.title') }}" />
                                    </div>
                                    <flux:input wire:model="title" />
                                </flux:field>
                                @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateItem" variant="primary">
                                    <div wire:loading.remove wire:target="updateItem">Guardar cambios</div>
                                    <div wire:loading wire:target="updateItem">Guardando...</div>
                                </flux:button>
                                <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                    Cancelar
                                </flux:button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Colspan configuración -->
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700"                 x-data="{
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
                <flux:heading size="sm">Configuración del layout</flux:heading>
                    <div class="mt-4">
                                            <flux:input 
                        x-model="currentColspan" 
                        @change="validateColspan()"
                        label="Ancho (1-12)" 
                        type="number" 
                        min="1" 
                        x-bind:max="parentColumns" />
                    @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Define cuántas columnas ocupa el componente. 
                        <span x-show="parentColumns < 12">
                            Máximo: <span x-text="parentColumns"></span> columnas (según la sección padre).
                        </span>
                        <span x-show="parentColumns >= 12">
                            Máximo: 12 columnas.
                        </span>
                    </flux:text>
                        <div class="mt-2">
                            <flux:button wire:click="updateColspan" variant="ghost" size="sm">
                                Actualizar ancho
                            </flux:button>
                        </div>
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
                        
                        <!-- Archivos de imagen -->
                        <div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Imágenes:</p>
                            @if(count($files) > 0)
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach($files as $file)
                                        <div wire:click="selectImageFromManager('{{ $file['url'] }}')" 
                                             class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                            <div class="w-full aspect-square bg-gray-100 dark:bg-zinc-800 mb-1 rounded overflow-hidden">
                                                <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="w-full h-full object-cover">
                                            </div>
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
                
                <!-- Selector de iconos Zajuna -->
                @if($showZajunaIcons)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <div class="flex justify-between items-center mb-3">
                            <flux:heading size="sm">Seleccionar icono Zajuna</flux:heading>
                            <flux:button wire:click="$toggle('showZajunaIcons')" variant="ghost" size="sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </flux:button>
                        </div>
                        
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mb-3">
                            Selecciona uno de los {{ count($availableZajunaIcons) }} iconos personalizados de Zajuna:
                        </div>
                        
                        <!-- Grid de iconos -->
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg">
                            <div class="max-h-80 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800" style="overflow-y: auto !important;">
                                <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3 p-3">
                                @foreach($availableZajunaIcons as $icon)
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
                                        $iconName = str_replace('zicon-', '', $icon);
                                        $translatedName = $iconTranslations[$iconName] ?? ucwords(str_replace('-', ' ', $iconName));
                                    @endphp
                                    <button 
                                        wire:click="selectZajunaIcon('{{ $icon }}')" 
                                        type="button"
                                        class="flex flex-col items-center p-3 rounded-lg border-2 transition-all duration-200 cursor-pointer min-h-[80px] 
                                               @if(($editingElementIndex !== null && $editingSelectedZajunaIcon === $icon) || ($editingElementIndex === null && $selectedZajunaIcon === $icon)) 
                                                   border-blue-500 bg-blue-50 dark:bg-blue-900/30 shadow-md 
                                               @else 
                                                   border-gray-200 dark:border-gray-700 hover:border-blue-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:shadow-sm 
                                               @endif"
                                        title="{{ $icon }}"
                                    >
                                        <i class="{{ $icon }} 
                                                  @if(($editingElementIndex !== null && $editingSelectedZajunaIcon === $icon) || ($editingElementIndex === null && $selectedZajunaIcon === $icon)) 
                                                      text-blue-600 dark:text-blue-400 
                                                  @else 
                                                      text-gray-600 dark:text-gray-400 
                                                  @endif mb-2" 
                                           style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        <span class="text-xs text-center leading-tight 
                                                    @if(($editingElementIndex !== null && $editingSelectedZajunaIcon === $icon) || ($editingElementIndex === null && $selectedZajunaIcon === $icon)) 
                                                        text-blue-800 dark:text-blue-200 font-medium 
                                                    @else 
                                                        text-gray-600 dark:text-gray-400 
                                                    @endif">
                                            {{ $translatedName }}
                                        </span>
                                    </button>
                                @endforeach
                                </div>
                            </div>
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
                        <flux:button wire:click="saveChanges" variant="primary" >
                            <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                            <div wire:loading wire:target="saveChanges">Guardando...</div>
                        </flux:button>
                    </div>
                </div>
            </div>
        </flux:modal>
    </div>
</x-dashboard.editor.card-elements>
</div> 