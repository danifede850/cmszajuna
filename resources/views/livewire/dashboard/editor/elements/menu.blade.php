<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'bars-3'">
    <style>
        /* Estilo simple para el hover */
        .menu-hover:hover .menu-icon {
            background-color: {{ $content['hoverColor'] ?? '#39a900' }} !important;
            transition: background-color 0.2s ease;
        }
        .menu-hover:hover .menu-text {
            background-color: {{ $content['hoverColor'] ?? '#39a900' }} !important;
            transition: background-color 0.2s ease;
        }
        
        /* Prevenir superposición y mejorar espaciado */
        .menu-item-container {
            margin-bottom: 0.5rem;
            position: relative;
        }
        
        .menu-item-container:last-child {
            margin-bottom: 0;
        }
        
        .menu-circle {
            position: relative;
            z-index: 10;
            flex-shrink: 0;
        }
        
        .menu-text-bar {
            position: relative;
            z-index: 1;
            margin-left: 0.5rem;
        }
        
        /* Estilos para URLs largas */
        .url-display {
            word-break: break-all;
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
            line-height: 1.3;
            max-width: 100%;
        }
        
        .url-container {
            min-width: 0;
            flex: 1;
        }
        
        .menu-item-card {
            min-height: 80px;
            align-items: flex-start;
        }
        
        .menu-item-content {
            min-width: 0;
            flex: 1;
        }
        
        .menu-item-actions {
            flex-shrink: 0;
            align-self: flex-start;
        }
    </style>

    @if (count($content['items']) > 0)
        <div class="space-y-2">
            @foreach ($content['items'] as $index => $item)
                <div class="flex items-center gap-2">
                    <a href="{{ $item['redirect'] ?? '#' }}" class="menu-hover flex items-center gap-2 w-full {{ !empty($item['redirect']) ? '' : 'pointer-events-none' }}">
                        <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10"
                             style="background-color: {{ $content['circleColor'] ?? '#34a900' }};">
                            @if(!empty($item['zajunaIcon']))
                                <i class="{{ $item['zajunaIcon'] }} text-white" style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($item['icon']))
                                <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}"
                                    class="menu-icon size-10 object-cover rounded-full">
                            @else
                                <!-- Círculo vacío cuando no hay icono -->
                                <div class="w-6 h-6  rounded-full"></div>
                            @endif
                        </div>
                        <p class="menu-text w-full text-white py-2 pl-6 pr-1  -translate-x-3 z-0 font-bold"
                           style="background-color: {{ $content['barColor'] ?? '#04324d' }}; border-radius: 10px; 10px 10px 10px ">
                            {{ $item['title'] }}
                        </p>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="menu" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay elementos en el menú</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para agregar elementos</flux:text>
        </div>
    @endif

    <div
        x-data="{
            closeModal(name) {
                $flux.modal(name).close();
            },
            lastPagesUpdate: localStorage.getItem('pages-last-updated') || '0',
            
            checkForPageUpdates() {
                const currentUpdate = localStorage.getItem('pages-last-updated') || '0';
                if (currentUpdate !== this.lastPagesUpdate) {
                    this.lastPagesUpdate = currentUpdate;
                    $wire.call('refreshPages', true);
                }
            }
        }"
        @close-modal.window="closeModal($event.detail.name)"
        x-init="setInterval(() => checkForPageUpdates(), 2000)"
    >
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="menu-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Menú</flux:heading>
                    <flux:text class="mt-2">Gestiona los elementos del menú.</flux:text>
                </div>

                <!-- Vista previa del estilo del menú -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Vista previa del estilo</flux:heading>
                    
                    <div class="flex justify-center mt-4">
                        <div class="w-full max-w-md">
                            <!-- Color actual seleccionado -->
                            <div class="flex items-center gap-2 border rounded-lg p-2">
                                <div class="w-12 h-12 rounded-full translate-x-3 z-10" 
                                     style="background-color: {{ $circleColor }};">
                                </div>
                                <div class="w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold" 
                                     style="background-color: {{ $barColor }};">
                                    Color seleccionado
                                </div>
                            </div>
                            
                            <!-- Elemento con hover (con icono) -->
                            <div class="mt-3 border rounded-lg p-2">
                                <div class="flex items-center gap-2">
                                    <a href="#" class="menu-hover flex items-center gap-2 w-full">
                                        <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10"
                                             style="background-color: {{ $circleColor }};">
                                            <div class="w-6 h-6 rounded-full"></div>
                                        </div>
                                        <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold"
                                           style="background-color: {{ $barColor }};">
                                            Con icono
                                        </p>
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Elemento sin icono -->
                            <div class="mt-2 border rounded-lg p-2">
                                <div class="flex items-center gap-2">
                                    <a href="#" class="menu-hover flex items-center gap-2 w-full">
                                        <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10"
                                             style="background-color: {{ $circleColor }};">
                                            <div class="w-6 h-6  rounded-full"></div>
                                        </div>
                                        <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold"
                                           style="background-color: {{ $barColor }};">
                                            Sin icono
                                        </p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Añadir nuevo elemento -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nuevo elemento</flux:heading>
                    
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-12">
                            <!-- Vista previa del icono seleccionado -->
                            @if($selectedZajunaIcon)
                                <div class="mb-3">
                                    <div class="flex items-center gap-3 pr-[17px] p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                        <i class="{{ $selectedZajunaIcon }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-zinc-900 dark:text-white">Icono Zajuna: {{ $selectedZajunaIcon }}</p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Icono de fuente personalizada</p>
                                        </div>
                                        <flux:button wire:click="clearZajunaIcon" variant="ghost" size="xs" class="text-red-500">
                                            <flux:icon name="trash" class="w-4 h-4" />
                                        </flux:button>
                                    </div>
                                </div>
                            @endif
                        
                            <div class="space-y-3">
                                <!-- Selector de iconos Zajuna -->
                                <flux:button wire:click="$toggle('showZajunaIcons')" variant="primary" class="w-full justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                    </svg>
                                    Iconos Zajuna ({{ count($availableZajunaIcons) }} disponibles)
                                </flux:button>
                                
                                <!-- Separador con "o" -->
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-2 bg-zinc-50 dark:bg-zinc-800 text-gray-500 dark:text-gray-400">o</span>
                                    </div>
                                </div>
                                
                                <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="w-full justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                    Seleccionar del gestor
                                </flux:button>
                                
                                <!-- Separador con "o" -->
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-2 bg-zinc-50 dark:bg-zinc-800 text-gray-500 dark:text-gray-400">o</span>
                                    </div>
                                </div>
                                
                                <flux:input type="file" wire:model="icon" accept="image/*,.svg,.webp" class="w-full" />
                                
                                <!-- Botón para quitar icono -->
                                <flux:button wire:click="clearAllIcons" variant="ghost" class="w-full text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 mt-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Quitar icono (mostrar círculo vacío)
                                </flux:button>
                            </div>
                            
                            @error('icon') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen, SVG o WebP (máx 2MB)' }}</span> @enderror
                            <div wire:loading wire:target="icon" class="text-sm text-blue-500 mt-1">
                                Subiendo imagen...
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2">
                                💡 El icono es opcional. Si no seleccionas ninguno, se mostrará el círculo verde vacío.
                            </p>
                        </div>
                        
                        @if($selectedImageFromManager)
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada:</p>
                                    <div class="flex items-center">
                                        <img src="{{ $selectedImageFromManager }}" alt="Icono seleccionado" class="h-16 w-auto object-contain mr-2">
                                        <div class="truncate text-sm">{{ basename($selectedImageFromManager) }}</div>
                                    </div>
                                </div>
                            </div>
                        @elseif($selectedZajunaIcon)
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Icono Zajuna seleccionado:</p>
                                    <div class="flex items-center">
                                        <i class="{{ $selectedZajunaIcon }}" style="font-size: 32px; font-family: 'zajunaicons' !important; color: {{ $circleColor }};"></i>
                                        <div class="ml-2 text-sm">{{ $selectedZajunaIcon }}</div>
                                    </div>
                                </div>
                            </div>
                        @elseif($selectedImageFromManager === '' && $selectedZajunaIcon === '')
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800">
                                    <p class="text-xs text-red-600 dark:text-red-400 mb-1">Estado del icono:</p>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <span class="text-sm text-red-600 dark:text-red-400">Icono removido - se mostrará círculo vacío</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-span-12">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Título</flux:label>
                                    <flux:input wire:model="title" placeholder="Título del elemento" />
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.menus.item_text') }}" />
                            </div>
                            @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12">
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Tipo de enlace</label>
                            <div class="grid grid-cols-2 gap-2 mb-4 p-4">
                                <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer {{ $redirectType === 'url' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600' }}">
                                    <input type="radio" wire:model.live="redirectType" wire:change="updateRedirectType" value="url" class="text-blue-600">
                                    <span class="text-sm">URL Externa</span>
                                </label>
                                <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer {{ $redirectType === 'page' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600' }}">
                                    <input type="radio" wire:model.live="redirectType" wire:change="updateRedirectType" value="page" class="text-blue-600">
                                    <span class="text-sm">Página Interna</span>
                                </label>
                            </div>
                            
                            @if($redirectType === 'url')
                                <div class="flex items-center gap-2">
                                    <flux:input wire:model="redirect" label="URL de redirección" placeholder="https://ejemplo.com" class="flex-1" />
                                    <x-help.tooltip content="{{ config('help.menus.item_url') }}" />
                                </div>
                                @error('redirect') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'La URL no es válida' }}</span> @enderror
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                    💡 Ingresa una URL completa (ej: https://google.com) o relativa (ej: /contacto)
                                </p>
                            @else
                                <div class="flex justify-between items-center mb-1">
                                    <label for="page-selector" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Seleccionar página</label>
                                    <button wire:click="refreshPagesManual" type="button" class="text-xs text-blue-600 dark:text-blue-400 hover:underline flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        Sync. Navegación
                                    </button>
                                </div>
                                <select wire:model="selectedPageId" id="page-selector" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600">
                                    <option value="">Seleccione una página...</option>
                                    @foreach($availablePages as $page)
                                        <option value="{{ $page['id'] }}">
                                            {{ $page['name'] }} 
                                            @if($page['is_homepage'])
                                                (Inicio)
                                            @else
                                                ({{ $page['url'] }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @if(count($availablePages) === 0)
                                    <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">
                                        ⚠️ No hay páginas disponibles. Crea páginas desde el <a href="{{ route('dashboard.navbar') }}" target="_blank" class="underline">Gestor de Navegación</a>.
                                    </p>
                                @else
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                        💡 Selecciona una página existente del sistema ({{ count($availablePages) }} páginas disponibles)
                                    </p>
                                @endif
                            @endif
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addItem,icon">Añadir elemento</div>
                                <div wire:loading wire:target="addItem,icon">Procesando...</div>
                            </flux:button>
                        </div>
                    </div>
                </div>

                <!-- Colspan configuración -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700" 
                     x-data="{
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
                    <flux:heading size="sm">Configuración del menú</flux:heading>
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-4">
                            <flux:input 
                                x-model="currentColspan" 
                                @change="validateColspan()"
                                label="Ancho (1-12)" 
                                type="number" 
                                min="1" 
                                x-bind:max="parentColumns" />
                            @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            <div class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                                <span x-show="parentColumns < 12">
                                    Máximo: <span x-text="parentColumns"></span> columnas (según la sección padre).
                                </span>
                                <span x-show="parentColumns >= 12">
                                    Máximo: 12 columnas.
                                </span>
                            </div>
                            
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
                        </div>
                        
                        <div class="col-span-4">
                            <div class="flex items-center gap-2 mb-1">
                                <label for="hover-color" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Color al pasar el cursor</label>
                                <x-help.tooltip content="{{ config('help.menus.hover_color') }}" />
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="color" id="hover-color" wire:model.live="hoverColor" wire:change="updateHoverColor" class="h-10 w-full rounded border-zinc-300 dark:border-zinc-600 dark:bg-zinc-700 shadow-sm cursor-pointer" />
                                <div class="text-xs text-zinc-600 dark:text-zinc-400 font-mono">{{ $hoverColor }}</div>
                            </div>
                            <div class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                                Los cambios se aplican automáticamente
                            </div>
                        </div>
                        
                        <div class="col-span-4">
                            <div class="flex items-center gap-2 mb-1">
                                <label for="bar-color" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Color de la barra</label>
                                <x-help.tooltip content="{{ config('help.menus.bar_color') }}" />
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="color" id="bar-color" wire:model.live="barColor" wire:change="updateBarColor" class="h-10 w-full rounded border-zinc-300 dark:border-zinc-600 dark:bg-zinc-700 shadow-sm cursor-pointer" />
                                <div class="text-xs text-zinc-600 dark:text-zinc-400 font-mono">{{ $barColor }}</div>
                            </div>
                            <div class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                                Los cambios se aplican automáticamente
                            </div>
                        </div>
                        
                        <div class="col-span-4">
                            <div class="flex items-center gap-2 mb-1">
                                <label for="circle-color" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Color del círculo</label>
                                <x-help.tooltip content="{{ config('help.menus.circle_color') }}" />
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="color" id="circle-color" wire:model.live="circleColor" wire:change="updateCircleColor" class="h-10 w-full rounded border-zinc-300 dark:border-zinc-600 dark:bg-zinc-700 shadow-sm cursor-pointer" />
                                <div class="text-xs text-zinc-600 dark:text-zinc-400 font-mono">{{ $circleColor }}</div>
                            </div>
                            <div class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                                Los cambios se aplican automáticamente
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edición de elemento -->
                @if($editingIndex !== null)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Editando elemento #{{ $editingIndex + 1 }}</flux:heading>
                        
                        <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                            <div class="col-span-12">
                                <div class="flex space-x-2">
                                    <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                        Cambiar icono
                                    </flux:button>
                                    
                                    <div class="text-center">ó</div>
                                    
                                    <flux:input type="file" wire:model="icon" accept="image/*,.svg,.webp" class="flex-grow" />
                                </div>
                                
                                <!-- Botón para quitar icono -->
                                <div class="mt-2">
                                    <flux:button wire:click="clearAllIcons" variant="ghost" class="w-full text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Quitar icono (mostrar círculo vacío)
                                    </flux:button>
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Deja vacío para mantener el icono actual. Formatos: JPG, PNG, GIF, SVG, WebP</p>
                                @error('icon') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen, SVG o WebP (máx 2MB)' }}</span> @enderror
                                <div wire:loading wire:target="icon" class="text-sm text-blue-500 mt-1">
                                    Subiendo imagen...
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                    💡 El icono es opcional. Puedes quitar el icono actual dejando todos los campos vacíos (se mostrará el círculo verde vacío).
                                </p>
                            </div>
                            
                            @if($selectedImageFromManager)
                                <div class="col-span-12">
                                    <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada:</p>
                                        <div class="flex items-center">
                                            <img src="{{ $selectedImageFromManager }}" alt="Icono seleccionado" class="h-16 w-auto object-contain mr-2">
                                            <div class="truncate text-sm">{{ basename($selectedImageFromManager) }}</div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($selectedZajunaIcon)
                                <div class="col-span-12">
                                    <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Icono Zajuna seleccionado:</p>
                                        <div class="flex items-center">
                                            <i class="{{ $selectedZajunaIcon }}" style="font-size: 32px; font-family: 'zajunaicons' !important; color: {{ $circleColor }};"></i>
                                            <div class="ml-2 text-sm">{{ $selectedZajunaIcon }}</div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($selectedImageFromManager === '' && $selectedZajunaIcon === '')
                                <div class="col-span-12">
                                    <div class="border rounded-lg p-2 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800">
                                        <p class="text-xs text-red-600 dark:text-red-400 mb-1">Estado del icono:</p>
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                            <span class="text-sm text-red-600 dark:text-red-400">Icono removido - se mostrará círculo vacío</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="col-span-12">
                                <div class="flex items-center gap-2">
                                    <flux:input wire:model="title" label="Título" class="flex-1" />
                                    <x-help.tooltip content="{{ config('help.menus.item_text') }}" />
                                </div>
                                @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                            </div>
                            
                            <div class="col-span-12">
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Tipo de enlace</label>
                                <div class="grid grid-cols-2 gap-2 mb-4">
                                    <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer {{ $redirectType === 'url' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600' }}">
                                        <input type="radio" wire:model.live="redirectType" wire:change="updateRedirectType" value="url" class="text-blue-600">
                                        <span class="text-sm">URL Externa</span>
                                    </label>
                                    <label class="flex items-center space-x-2 p-3 border rounded-lg cursor-pointer {{ $redirectType === 'page' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600' }}">
                                        <input type="radio" wire:model.live="redirectType" wire:change="updateRedirectType" value="page" class="text-blue-600">
                                        <span class="text-sm">Página Interna</span>
                                    </label>
                                </div>
                                
                                @if($redirectType === 'url')
                                    <div class="flex items-center gap-2">
                                        <flux:input wire:model="redirect" label="URL de redirección" class="flex-1" />
                                        <x-help.tooltip content="{{ config('help.menus.item_url') }}" />
                                    </div>
                                    @error('redirect') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'La URL no es válida' }}</span> @enderror
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                        💡 Ingresa una URL completa (ej: https://google.com) o relativa (ej: /contacto)
                                    </p>
                                @else
                                    <div class="flex justify-between items-center mb-1">
                                        <label for="edit-page-selector" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Seleccionar página</label>
                                        <button wire:click="refreshPagesManual" type="button" class="text-xs text-blue-600 dark:text-blue-400 hover:underline flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            Sync. Navegación
                                        </button>
                                    </div>
                                    <select wire:model="selectedPageId" id="edit-page-selector" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600">
                                        <option value="">Seleccione una página...</option>
                                        @foreach($availablePages as $page)
                                            <option value="{{ $page['id'] }}">
                                                {{ $page['name'] }} 
                                                @if($page['is_homepage'])
                                                    (Inicio)
                                                @else
                                                    ({{ $page['url'] }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                        💡 Selecciona una página existente del sistema ({{ count($availablePages) }} páginas disponibles)
                                    </p>
                                @endif
                            </div>

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateItem" variant="primary">
                                    <div wire:loading.remove wire:target="updateItem,icon">Guardar cambios</div>
                                    <div wire:loading wire:target="updateItem,icon">Procesando...</div>
                                </flux:button>
                                <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                    Cancelar
                                </flux:button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Lista de elementos -->
                @if(count($content['items']) > 0)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Elementos del menú ({{ count($content['items']) }})</flux:heading>
                        
                        <div class="mt-4 space-y-4">
                            @foreach($content['items'] as $index => $item)
                                <div class="flex items-start border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700 menu-item-card">
                                    <div class="w-14 h-14 flex-shrink-0 flex items-center justify-center mt-1">
                                        @if(!empty($item['zajunaIcon']))
                                            <i class="{{ $item['zajunaIcon'] }}" style="font-size: 32px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; color: {{ $content['barColor'] ?? '#04324d' }};"></i>
                                        @elseif(!empty($item['icon']))
                                            <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover rounded-full">
                                        @else
                                            <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background-color: {{ $circleColor }};">
                                                <div class="w-6 h-6  rounded-full"></div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="ml-4 flex-grow min-w-0 menu-item-content">
                                        <p class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ $item['title'] }}</p>
                                        @if(!empty($item['redirect']))
                                            <div class="flex items-start gap-2 p-4 mt-1">
                                                @if(isset($item['redirectType']) && $item['redirectType'] === 'page')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 flex-shrink-0">
                                                        📄 Página
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 flex-shrink-0">
                                                        🔗 URL
                                                    </span>
                                                @endif
                                                <div class="url-container">
                                                    <p class="text-xs text-blue-600 dark:text-blue-400 url-display" title="{{ $item['redirect'] }}">
                                                        {{ $item['redirect'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        @else
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400">Sin enlace de redirección</p>
                                        @endif
                                    </div>
                                    
                                    <div class="flex flex-col space-y-1 mt-1 menu-item-actions">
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
                                    
                                    <div class="ml-4 flex space-x-1 mt-1 menu-item-actions">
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
                            <div class="grid grid-cols-4 sm:grid-cols-10 md:grid-cols-12 gap-3">
                                @foreach($availableZajunaIcons as $iconClass)
                                    <div wire:click="selectZajunaIcon('{{ $iconClass }}')" 
                                         class="group cursor-pointer p-3 rounded-lg border-2 transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20
                                                @if($selectedZajunaIcon === $iconClass) border-blue-500 bg-blue-100 dark:bg-blue-900/40 @else border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 @endif"
                                         style="pointer-events: auto;">
                                        <div class="flex flex-col items-center gap-2" style="pointer-events: none;">
                                            <i class="{{ $iconClass }} text-gray-700 dark:text-gray-300" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; pointer-events: none;"></i>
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
                                            <span class="text-xs text-center text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 
                                                         @if($selectedZajunaIcon === $iconClass) text-blue-600 dark:text-blue-400 font-medium @endif"
                                                  style="pointer-events: none;">
                                                {{ $translatedName }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                                                 <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                             💡 Haz clic en cualquier icono para seleccionarlo.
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