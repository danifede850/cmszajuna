<div class="col-span-{{ $content['colspan'] ?? 1 }}">
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'table-rows-split'" :noColspan="true">
    <!-- Vista previa del Separador -->
    <div class="w-full p-4 bg-[#04324d] rounded-lg 
                @if($textAlign === 'center') flex justify-center items-center gap-2
                @elseif($textAlign === 'right') flex justify-end items-center gap-2
                @else flex items-center gap-2 @endif">
            @if($showIcon)
                @if(!empty($selectedZajunaIcon))
                    <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #39a900;">
                        <i class="{{ $selectedZajunaIcon }} text-white" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                    </div>
                @elseif(!empty($separatorIcon))
                    <img class="size-6 w-6 h-6 object-contain" src="{{ $separatorIcon }}" alt="Icono">
                @else
                    <img class="size-6 w-6 h-6" src="https://zajuna.sena.edu.co/img/icons/pulgar-icon.svg" alt="SENA">
                @endif
            @endif
        <flux:text class="text-white font-bold text-lg">{{ $text }}</flux:text>
    </div>
</x-dashboard.editor.card-elements>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] max-h-[90vh]">
        <div class="space-y-6 pr-4" style="overflow-y: auto;" wire:key="separator-edit-{{ $content['id'] }}">
            <div class="flex items-center justify-between">
            <div>
                <flux:heading size="lg">Editar Separador</flux:heading>
                    <flux:text class="mt-2">Configura el texto e icono del separador.</flux:text>
                </div>
                
                <!-- Botón de guardar prominente -->
                <div class="flex items-center gap-3 pr-[17px]">
                    @if($hasChanges)
                        <div class="text-sm text-blue-600 dark:text-blue-400 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Cambios pendientes
                        </div>
                    @endif
                    
                </div>
            </div>

            <!-- Configuración del texto -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del texto</flux:heading>
                
                <div class="mt-4 space-y-4 p-4">
                    <div class="flex items-center gap-2">
                        <flux:input wire:model.live="text" label="Texto del separador" placeholder="Separador" class="flex-1" />
                        <x-help.tooltip content="{{ config('help.separators.text') }}" />
                    </div>
                    @error('text') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    
                    <div>
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Alineación del texto</flux:label>
                                <x-help.tooltip content="{{ config('help.separators.text_align') }}" />
                            </div>
                            <flux:select wire:model.live="textAlign" placeholder="Selecciona la alineación">
                                <option value="left">Izquierda</option>
                                <option value="center">Centro</option>
                                <option value="right">Derecha</option>
                            </flux:select>
                        </flux:field>
                        @error('textAlign') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Configuración del icono -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración del icono</flux:heading>
                
                <!-- Control para mostrar/ocultar icono -->
                <div class="mt-4 mb-4">
                    <div class="flex items-center gap-2">
                        <flux:checkbox wire:model.live="showIcon" label="Mostrar icono en el separador" />
                        <x-help.tooltip content="{{ config('help.separators.show_icon') }}" />
                    </div>
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Desactiva esta opción si quieres un separador solo con texto
                    </flux:text>
                </div>
                
                @if($showIcon)
                <div class="mt-4">
                    @if(!empty($selectedZajunaIcon))
                        <div class="mt-2 mb-3">
                            <div class="flex items-center gap-3 pr-[17px] p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: #39a900;">
                                    <i class="{{ $selectedZajunaIcon }} text-white" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">Icono Zajuna: {{ $selectedZajunaIcon }}</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Icono de fuente personalizada</p>
                                </div>
                                <flux:button wire:click="removeIcon" variant="ghost" size="xs" class="text-red-500">
                                    <flux:icon name="trash" class="w-4 h-4" />
                                </flux:button>
                            </div>
                        </div>
                    @elseif(!empty($separatorIcon))
                        <div class="mt-2 mb-3">
                            <div class="flex items-center gap-3 pr-[17px] p-3 bg-white dark:bg-zinc-900 border rounded-lg">
                                <div class="w-10 h-10 bg-[#04324d] rounded-full flex items-center justify-center">
                                    <img src="{{ $separatorIcon }}" alt="Icono actual" class="w-6 h-6 object-contain">
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">Icono personalizado</p>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Archivo subido</p>
                                </div>
                                <flux:button wire:click="removeIcon" variant="ghost" size="xs" class="text-red-500">
                                    <flux:icon name="trash" class="w-4 h-4" />
                                </flux:button>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Diseño mejorado responsive -->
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
                        
                        <!-- Botón del gestor -->
                        <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="w-full justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                        
                        <!-- Input de archivo -->
                        <div>
                            <input type="file" wire:model="iconFile" accept="image/*" 
                                   class="w-full text-sm border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-zinc-800 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>
                    
                    @error('iconFile') 
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span> 
                    @enderror
                    
                    <!-- Indicador de carga -->
                    <div wire:loading wire:target="iconFile" class="mt-2">
                        <div class="flex items-center gap-2 text-blue-600 dark:text-blue-400">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm">Subiendo icono...</span>
                        </div>
                    </div>
                    
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Formatos permitidos: PNG, JPG, SVG (máx. 1MB). Si no seleccionas ninguna, se usará el icono por defecto.
                    </flux:text>
                </div>
                @endif
            </div>

            <!-- Configuración del layout -->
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
                <flux:heading size="sm">Configuración del layout</flux:heading>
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
                </div>
            </div>

            <!-- Gestor de archivos (cuando está activado) -->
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
                    <div class="mb-3">
                        <div class="flex items-center text-sm text-zinc-500 dark:text-zinc-400 mb-2">
                            <span>Ruta: /{{ $currentPath ?: 'raíz' }}</span>
                        </div>
                        
                        @if(!empty($currentPath))
                            <flux:button wire:click="navigateUp" variant="ghost" size="sm" class="mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                                </svg>
                                Volver arriba
                            </flux:button>
                        @endif
                        
                        @if(count($directories) > 0)
                            <div class="mb-3">
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Carpetas:</p>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach($directories as $directory)
                                        <div wire:click="navigateToDirectory('{{ $directory['path'] }}')" 
                                             class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-5l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            <p class="text-xs truncate">{{ $directory['name'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Lista de imágenes -->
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

            <!-- Selector de iconos Zajuna (cuando está activado) -->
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
                                <button 
                                    wire:click="selectZajunaIcon('{{ $icon }}')" 
                                    type="button"
                                    class="flex flex-col items-center p-3 rounded-lg border-2 transition-all duration-200 cursor-pointer min-h-[80px] @if($selectedZajunaIcon === $icon) border-blue-500 bg-blue-50 dark:bg-blue-900/30 shadow-md @else border-gray-200 dark:border-gray-700 hover:border-blue-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:shadow-sm @endif"
                                    title="{{ $icon }}"
                                >
                                    <i class="{{ $icon }} @if($selectedZajunaIcon === $icon) text-blue-600 dark:text-blue-400 @else text-gray-600 dark:text-gray-400 @endif mb-2" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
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
                                    <span class="text-xs text-center leading-tight @if($selectedZajunaIcon === $icon) text-blue-800 dark:text-blue-200 font-medium @else text-gray-600 dark:text-gray-400 @endif">
                                        {{ $translatedName }}
                                    </span>
                                </button>
                            @endforeach
                            </div>
                        </div>
                        
                        <!-- Indicador de scroll -->
                        <div class="text-center p-2 text-xs text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700">
                            <span class="flex items-center justify-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m0-4v18"></path>
                                </svg>
                                Desliza para ver más iconos
                            </span>
                        </div>
                    </div>
                    
                    @if($selectedZajunaIcon)
                        <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                            <div class="flex items-center gap-3 pr-[17px]">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: #39a900;">
                                    <i class="{{ $selectedZajunaIcon }} text-white" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-blue-800 dark:text-blue-200">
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
                                            $iconName = str_replace('zicon-', '', $selectedZajunaIcon);
                                            $translatedName = $iconTranslations[$iconName] ?? ucwords(str_replace('-', ' ', $iconName));
                                        @endphp
                                        {{ $translatedName }}
                                    </p>
                                    <p class="text-xs text-blue-600 dark:text-blue-400">{{ $selectedZajunaIcon }}</p>
                                </div>
                                <flux:button wire:click="clearZajunaIcon" variant="ghost" size="xs" class="text-red-500 hover:text-red-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </flux:button>
                            </div>
                        </div>
                    @endif
                    
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                        Estos iconos se cargan desde la fuente personalizada de Zajuna. Hacé clic en cualquier icono para seleccionarlo.
                    </flux:text>
                </div>
            @endif

            <!-- Acciones del footer -->
            <div class="flex justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                <flux:button wire:click="$refresh" variant="ghost" size="sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Restaurar valores
                </flux:button>
                
                <div class="flex items-center gap-3 pr-[17px]">
                    @if($hasChanges)
                        <span class="text-sm text-amber-600 dark:text-amber-400">
                            ⚠️ Tienes cambios sin guardar
                        </span>
                    @endif
                    <flux:button wire:click="saveChanges" variant="primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        Guardar Cambios
                    </flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</div>
