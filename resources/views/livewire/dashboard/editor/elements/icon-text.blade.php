<x-dashboard.editor.card-elements :content="$content" :icon="'image'">
    <!-- Vista previa del componente -->
    <div class="p-6 bg-white dark:bg-zinc-800">
        <div class="flex items-center space-x-4">
            <!-- Imagen/Icono a la izquierda -->
            <div class="flex-shrink-0">
                @if($content['useZajunaIcon'] && $content['zajunaIcon'])
                    <div class="w-16 h-16 rounded-lg flex items-center justify-center" style="background-color: {{ $content['iconBackgroundColor'] ?? '#3B82F6' }}">
                        <i class="{{ $content['zajunaIcon'] }} text-2xl text-white" 
                           style="font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal;"></i>
                    </div>
                @elseif($content['image'])
                    <img src="{{ $content['image'] }}" 
                         alt="{{ $content['alt'] ?? 'Imagen' }}" 
                         class="w-16 h-16 object-cover rounded-lg">
                @else
                    <div class="w-16 h-16 bg-gray-200 dark:bg-zinc-700 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 00-2-2H6a2 2 0 00-2-2z" />
                        </svg>
                    </div>
                @endif
            </div>
            
            <!-- Contenido a la derecha -->
            <div class="flex-1 min-w-0">
                @if($content['description'])
                    <p class="text-sm leading-relaxed" style="color: {{ $content['textColor'] ?? '#374151' }}">
                        {{ $content['description'] }}
                    </p>
                @else
                    <p class="text-sm text-gray-400 italic">
                        Sin descripción
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] max-h-[90vh] overflow-y-auto">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Editar Imagen con Texto</flux:heading>
                <flux:text class="mt-2">Configura la imagen y contenido del componente.</flux:text>
            </div>
            
            <!-- Descripción -->
            <div class="space-y-4">
                <div class="flex items-start gap-2 p-4">
                    <flux:field class="flex-1">
                        <flux:label>Descripción</flux:label>
                        <flux:textarea 
                            wire:model.live="description" 
                            placeholder="Descripción del componente..." 
                            rows="3" />
                    </flux:field>
                    <x-help.tooltip content="{{ config('help.icon_text.description') }}" />
                </div>
                @error('description') 
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Selector de tipo: Imagen o Icono -->
            <div class="space-y-4">
                <flux:field>
                    <div class="flex items-center gap-2">
                        <flux:label>Tipo de elemento visual</flux:label>
                        <x-help.tooltip content="{{ config('help.icon_text.visual_type') }}" />
                    </div>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" wire:model.live="useZajunaIcon" value="false" class="mr-2">
                            <span class="text-sm">Imagen</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" wire:model.live="useZajunaIcon" value="true" class="mr-2">
                            <span class="text-sm">Icono Zajuna</span>
                        </label>
                    </div>
                </flux:field>
            </div>

            <!-- Sección de Imagen -->
            <div class="space-y-4" x-show="!$wire.useZajunaIcon">
                <div class="flex space-x-2">
                    <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                        Seleccionar del gestor
                    </flux:button>
                    
                    <div class="text-center">ó</div>
                    
                    <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                </div>
                @error('image') 
                    <span class="text-red-500 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 5MB)' }}</span> 
                @enderror
                
                <div wire:loading wire:target="image" class="text-sm text-blue-500">
                    Subiendo imagen...
                </div>
                
                @if($content['image'])
                    <div class="border rounded-lg p-2 bg-gray-50 dark:bg-zinc-900">
                        <p class="text-xs text-gray-500 mb-1">Imagen actual:</p>
                        <img src="{{ $content['image'] }}" alt="Vista previa" class="h-16 w-auto object-contain">
                    </div>
                @endif
                
                <!-- Texto Alternativo (Accesibilidad) -->
                <div class="mt-4">
                    <div class="flex items-center gap-2">
                        <flux:field class="flex-1">
                            <flux:label>Texto alternativo (accesibilidad)</flux:label>
                            <flux:textarea wire:model.live="alt" rows="3" placeholder="Describe la imagen para usuarios con discapacidades visuales y lectores de pantalla..." />
                            <div class="flex justify-between items-center mt-1">
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                    Describe el contenido de la imagen para accesibilidad
                                </flux:text>
                                <span class="text-xs {{ strlen($alt ?? '') > 450 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-500 dark:text-gray-400' }}">
                                    {{ strlen($alt ?? '') }}/500 caracteres
                                </span>
                            </div>
                        </flux:field>
                        <x-help.tooltip content="Texto alternativo para accesibilidad. Describe detalladamente la imagen para usuarios con discapacidades visuales y lectores de pantalla." />
                    </div>
                </div>
            </div>

            <!-- Sección de Iconos Zajuna -->
            <div class="space-y-4" x-show="$wire.useZajunaIcon">
                <flux:button wire:click="$toggle('showZajunaIcons')" variant="ghost" class="w-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    {{ $selectedZajunaIcon ? 'Cambiar icono' : 'Seleccionar icono Zajuna' }}
                </flux:button>
                
                @if($selectedZajunaIcon)
                    <div class="border rounded-lg p-4 bg-gray-50 dark:bg-zinc-900 text-center">
                        <p class="text-xs text-gray-500 mb-2">Icono seleccionado:</p>
                        <div class="w-16 h-16 mx-auto rounded-lg flex items-center justify-center mb-2" style="background-color: {{ $iconBackgroundColor }}">
                            <i class="{{ $selectedZajunaIcon }} text-2xl text-white" 
                               style="font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal;"></i>
                        </div>
                        <p class="text-xs text-gray-600">{{ str_replace(['zicon-', '-'], ['', ' '], $selectedZajunaIcon) }}</p>
                    </div>
                @endif
                
                <!-- Color de fondo del icono -->
                <div class="space-y-4">
                    <flux:field>
                        <div class="flex items-center gap-2">
                            <flux:label>Color de fondo del icono</flux:label>
                            <x-help.tooltip content="Selecciona el color de fondo para el icono Zajuna" />
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="color" wire:model.live="iconBackgroundColor" class="w-full h-10 rounded border">
                            <flux:input wire:model.live="iconBackgroundColor" placeholder="#3B82F6" class="w-24" />
                        </div>
                    </flux:field>
                </div>
            </div>

            <!-- Color del texto -->
            <div class="space-y-4">
                <flux:field>
                    <div class="flex items-center gap-2">
                        <flux:label>Color del texto</flux:label>
                        <x-help.tooltip content="{{ config('help.icon_text.text_color') }}" />
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="color" wire:model.live="textColor" class="w-full h-10 rounded border">
                        <flux:input wire:model.live="textColor" placeholder="#374151" class="w-24" />
                    </div>
                </flux:field>
            </div>

            <!-- Ancho -->
            <div class="space-y-4">
                <flux:input 
                    wire:model.live="colspan" 
                    label="Ancho (1-12)" 
                    type="number" 
                    min="1" 
                    max="12" />
                @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                <flux:text class="text-xs text-gray-500">
                    Define cuántas columnas ocupa el componente (1 = estrecho, 12 = ancho completo)
                </flux:text>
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
                        <div class="max-h-80 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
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
                                    class="flex flex-col items-center p-3 rounded-lg border-2 transition-all duration-200 cursor-pointer min-h-[80px] @if($selectedZajunaIcon === $icon) border-blue-500 bg-blue-50 dark:bg-blue-900/30 shadow-md @else border-gray-200 dark:border-gray-700 hover:border-blue-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:shadow-sm @endif"
                                    title="{{ $icon }}"
                                >
                                    <i class="{{ $icon }} @if($selectedZajunaIcon === $icon) text-blue-600 dark:text-blue-400 @else text-gray-600 dark:text-gray-400 @endif mb-2" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                    <span class="text-xs text-center leading-tight @if($selectedZajunaIcon === $icon) text-blue-800 dark:text-blue-200 font-medium @else text-gray-600 dark:text-gray-400 @endif">
                                        {{ $translatedName }}
                                    </span>
                                </button>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Vista previa -->
            <div class="border rounded-lg p-4 bg-gray-50 dark:bg-zinc-900">
                <flux:heading size="sm" class="mb-3">Vista previa</flux:heading>
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        @if($useZajunaIcon && $selectedZajunaIcon)
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background-color: {{ $iconBackgroundColor }}">
                                <i class="{{ $selectedZajunaIcon }} text-xl text-white" 
                                   style="font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal;"></i>
                            </div>
                        @elseif($image)
                            <img src="{{ is_string($image) ? $image : $content['image'] }}" 
                                 alt="Imagen" 
                                 class="w-12 h-12 object-cover rounded-lg">
                        @else
                            <div class="w-12 h-12 bg-gray-200 dark:bg-zinc-700 rounded-lg flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 00-2-2H6a2 2 0 00-2-2z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-xs" style="color: {{ $textColor }}">
                            {{ $description ?: 'Descripción del componente...' }}
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Acciones -->
            <div class="flex justify-between items-center">
                <div>
                    @if($hasChanges)
                        <span class="text-amber-500 text-sm flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Cambios sin guardar
                        </span>
                    @endif
                </div>
                <div class="flex space-x-3">
                    <flux:button 
                        @click="$flux.modal('edit-element-{{ $content['id'] }}').close()" 
                        variant="ghost">
                        Cancelar
                    </flux:button>
                    
                    <flux:button 
                        wire:click="saveChanges" 
                        variant="primary" 
>
                        <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                        <div wire:loading wire:target="saveChanges">Guardando...</div>
                    </flux:button>
                </div>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>