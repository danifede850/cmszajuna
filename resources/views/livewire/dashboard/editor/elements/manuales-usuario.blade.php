<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'book-open'">
    <div class="p-6">
        @if (count($content['tabs'] ?? []) > 0)
            <div class="flex justify-center">
                <div class="w-full">
                    <!-- Pestañas -->
                    <div class="flex w-full">
                        @foreach ($content['tabs'] as $index => $tab)
                            <div 
                                class="flex items-center justify-center w-1/4 max-w-[11.25rem] min-w-[6.25rem] h-12 text-white font-bold cursor-pointer rounded-t-xl transition-opacity duration-200 {{ $activeTab === $index ? 'bg-green-600 opacity-100' : 'bg-gray-500 opacity-50' }}"
                                wire:click="setActiveTab({{ $index }})"
                            >
                                {{ $tab['label'] ?? 'Manual ' . ($index + 1) }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Contenido de la pestaña activa -->
                    <div class="rounded-xl">
                        @if (isset($content['tabs']) && count($content['tabs']) > 0 && isset($content['tabs'][$activeTab]))
                            <div class="relative flex transition-opacity duration-200 opacity-100">
                                @if (isset($content['tabs'][$activeTab]['pdf']) && $content['tabs'][$activeTab]['pdf'])
                                    <a 
                                        href="{{ $content['tabs'][$activeTab]['pdf'] }}" 
                                        target="_blank" 
                                        class="absolute top-4 right-4 font-bold text-blue-600 hover:text-blue-800 bg-white px-3 py-1 rounded shadow-md z-10"
                                    >
                                        Ver PDF
                                    </a>
                                @endif
                                
                                @if (isset($content['tabs'][$activeTab]['img']) && $content['tabs'][$activeTab]['img'])
                                    <img 
                                        src="{{ $content['tabs'][$activeTab]['img'] }}" 
                                        alt="{{ $content['tabs'][$activeTab]['label'] ?? 'Manual' }}" 
                                        class="w-full rounded-b-xl shadow"
                                    />
                                @else
                                    <div class="w-full h-64 bg-gray-200 dark:bg-gray-700 rounded-b-xl shadow flex items-center justify-center">
                                        <div class="text-center text-gray-500 dark:text-gray-400">
                                            <flux:icon name="image" class="w-12 h-12 mb-2 opacity-50 mx-auto" />
                                            <p>Sin imagen</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="text-zinc-500 dark:text-zinc-400 py-8">
                <div class="flex flex-col items-center">
                    <flux:icon name="book-open" class="w-12 h-12 mb-2 opacity-50" />
                    <p>No hay manuales configurados</p>
                    <p class="text-sm">Haz clic en editar para agregar manuales</p>
                </div>
            </div>
        @endif
    </div>

    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Editar Manuales de Usuario</flux:heading>
                <flux:text class="mt-2">Gestiona las pestañas de manuales disponibles para los usuarios.</flux:text>
            </div>
            
            <!-- Configuración del bloque -->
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
                <flux:heading size="sm">Configuración del bloque</flux:heading>
                <div class="mt-4">
                    <div class="flex items-center gap-2">
                        <flux:input 
                            x-model="currentColspan" 
                            @change="validateColspan()"
                            label="Ancho (1-12)" 
                            type="number" 
                            min="1" 
                            x-bind:max="parentColumns" 
                            class="flex-1" />
                        @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        <x-help.tooltip content="{{ config('help.sections.colspan') }}" />
                    </div>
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
                </div>
            </div>

            <!-- Lista de pestañas existentes -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Pestañas de Manuales</flux:heading>
                
                @if (count($content['tabs'] ?? []) > 0)
                    <div class="mt-4 space-y-3">
                        @foreach ($content['tabs'] as $index => $tab)
                            <div class="flex items-center justify-between p-3 bg-white dark:bg-zinc-700 rounded-lg border">
                                <div class="flex items-center gap-3 pr-[17px]">
                                    @if (isset($tab['img']) && $tab['img'])
                                        <img src="{{ $tab['img'] }}" alt="{{ $tab['label'] ?? 'Manual' }}" class="w-12 h-12 object-cover rounded">
                                    @else
                                        <div class="w-12 h-12 bg-gray-200 dark:bg-gray-600 rounded flex items-center justify-center">
                                            <flux:icon name="image" class="w-6 h-6 text-gray-400" />
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-medium text-zinc-800 dark:text-zinc-200">{{ $tab['label'] ?? 'Manual' }}</h4>
                                        <p class="text-sm text-zinc-600 dark:text-zinc-400">
                                            @if (isset($tab['pdf']) && $tab['pdf'])
                                                <span class="text-green-600">PDF configurado</span>
                                            @else
                                                <span class="text-orange-600">Sin PDF</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil" variant="ghost" wire:click="editTab({{ $index }})">
                                        Editar
                                    </flux:button>
                                    <flux:button size="sm" icon="trash" variant="ghost" class="text-red-600 hover:text-red-800" wire:click="removeTab({{ $index }})">
                                        Eliminar
                                    </flux:button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-4 text-center text-zinc-500 dark:text-zinc-400 py-4">
                        No hay pestañas configuradas
                    </div>
                @endif
            </div>

            <!-- Formulario para agregar/editar pestaña -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">
                    {{ $editingIndex !== null ? 'Editar Pestaña' : 'Agregar Nueva Pestaña' }}
                </flux:heading>
                
                <div class="mt-4 space-y-4">
                    <div class="flex items-start gap-2 p-4">
                        <flux:field class="flex-1">
                            <flux:label>Nombre de la pestaña</flux:label>
                            <flux:input wire:model="label" placeholder="Ej: Manual Instructor" />
                            @error('label') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </flux:field>
                        <x-help.tooltip content="{{ config('help.manuales_usuario.tab_title') }}" />
                    </div>
                    
                    <div class="flex flex-col gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Imagen del manual</label>
                                <x-help.tooltip content="{{ config('help.manuales_usuario.tab_image') }}" />
                            </div>
                            <div class="flex space-x-2">
                                <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                    Seleccionar imagen
                                </flux:button>
                                
                                <div class="text-center">ó</div>
                                
                                <flux:input type="file" wire:model="image" accept="image/*" class="flex-grow" />
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Selecciona del gestor o sube una nueva imagen</p>
                            @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            
                            @if ($selectedImageFromManager)
                                <div class="mt-2 border rounded-lg p-2 bg-white dark:bg-zinc-900" wire:key="selected-image-{{ $selectedImageFromManager }}">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada:</p>
                                    <div class="flex items-center">
                                        <img src="{{ $selectedImageFromManager }}" alt="Preview" class="w-16 h-16 object-cover rounded mr-2" loading="lazy">
                                        <div class="truncate text-sm">{{ basename($selectedImageFromManager) }}</div>
                                    </div>
                                </div>
                            @endif
                            
                            <div wire:loading wire:target="selectImageFromManager" class="mt-2 text-sm text-blue-500">
                                Cargando imagen...
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Archivo PDF</label>
                                <x-help.tooltip content="{{ config('help.manuales_usuario.tab_pdf') }}" />
                            </div>
                            <div class="flex space-x-2">
                                <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Seleccionar PDF
                                </flux:button>
                                
                                <div class="text-center">ó</div>
                                
                                <flux:input type="file" wire:model="pdfFile" accept=".pdf" class="flex-grow" />
                            </div>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Selecciona del gestor o sube un nuevo PDF</p>
                            @error('pdfFile') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            
                            @if ($selectedPdfFromManager)
                                <div class="mt-2 border rounded-lg p-2 bg-white dark:bg-zinc-900" wire:key="selected-pdf-{{ $selectedPdfFromManager }}">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">PDF seleccionado:</p>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-600 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <div class="truncate text-sm">
                                            <a href="{{ $selectedPdfFromManager }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                                {{ basename($selectedPdfFromManager) }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <div wire:loading wire:target="selectPdfFromManager" class="mt-2 text-sm text-blue-500">
                                Cargando PDF...
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex gap-2 pt-2">
                        @if ($editingIndex !== null)
                            <flux:button wire:click="updateTab" variant="primary">
                                Actualizar Pestaña
                            </flux:button>
                            <flux:button wire:click="cancelEdit" variant="ghost">
                                Cancelar
                            </flux:button>
                        @else
                            <flux:button wire:click="addTab" variant="primary">
                                Agregar Pestaña
                            </flux:button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Gestor de archivos -->
            @if($showFileManager)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex justify-between items-center mb-3">
                        <flux:heading size="sm">Seleccionar archivo existente</flux:heading>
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
                    
                    <!-- Archivos -->
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Archivos:</p>
                        @if(count($files) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($files as $file)
                                    @php
                                        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                                        $isPdf = $extension === 'pdf';
                                    @endphp
                                    
                                    <div class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                        @if($isImage)
                                            <div wire:click="selectImageFromManager('{{ $file['url'] }}')">
                                                <!-- DEBUG: {{ $file['url'] }} -->
                                                <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="w-full aspect-square object-cover mb-1 rounded">
                                                <p class="text-xs truncate">{{ $file['name'] }}</p>
                                            </div>
                                        @elseif($isPdf)
                                            <div wire:click="selectPdfFromManager('{{ $file['url'] }}')">
                                                <div class="w-full aspect-square bg-red-100 dark:bg-red-900/20 rounded mb-1 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </div>
                                                <p class="text-xs truncate">{{ $file['name'] }}</p>
                                            </div>
                                        @else
                                            <div class="w-full aspect-square bg-gray-100 dark:bg-gray-700 rounded mb-1 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-xs truncate">{{ $file['name'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-white dark:bg-zinc-900 rounded-lg text-center">
                                <p class="text-zinc-500 dark:text-zinc-400">No hay archivos en esta carpeta</p>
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
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancelar</flux:button>
                    </flux:modal.close>
                    <flux:button wire:click="saveChanges" variant="primary" >
                        <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                        <div wire:loading wire:target="saveChanges">Guardando...</div>
                    </flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
    
    <!-- Script para responder a solicitudes de sincronización de PlaylistVideos -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Escuchar cuando PlaylistVideos solicite sincronización
            window.addEventListener('request-manual-tabs', function(event) {
                console.log('📚 ManualesUsuario: Recibiendo solicitud de sincronización de:', event.detail.source);
                
                // Emitir nuestras pestañas inmediatamente
                @this.call('triggerTabsSync');
            });
            
            console.log('📚 ManualesUsuario: Listener de request-manual-tabs registrado');
        });
    </script>
</x-dashboard.editor.card-elements> 