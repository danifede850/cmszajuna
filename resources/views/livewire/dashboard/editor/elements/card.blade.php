<div class="col-span-{{ $this->getValidColspan() }}">
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'identification'">
    <!-- Vista previa del Card -->
    <div class="rounded-xl shadow-lg overflow-hidden border border-zinc-200 border-b-zinc-300/80 dark:border-zinc-600"
         style="background-color: {{ $content['backgroundColor'] ?? '#ffffff' }}; 
                padding: {{ ($content['padding'] ?? 'medium') === 'custom' ? ($content['customPadding'] ?? '16px') : match($content['padding'] ?? 'medium') {
                    'small' => '8px',
                    'medium' => '16px', 
                    'large' => '24px',
                    default => '16px'
                } }};">
        @if($content['image'])
            <div class="w-full overflow-hidden">
                @php
                    $heightClass = match($content['imageHeight'] ?? 'auto') {
                        'small' => 'h-32',
                        'medium' => 'h-48',
                        'large' => 'h-64',
                        'full' => 'h-96',
                        default => 'h-auto'
                    };
                    
                    $objectFit = $content['imageObjectFit'] ?? 'contain';
                    $objectFitClass = match($objectFit) {
                        'cover' => 'object-cover',
                        'fill' => 'object-fill',
                        default => 'object-contain'
                    };
                @endphp
                
                @if(isset($content['imageUrl']) && !empty($content['imageUrl']))
                    <a href="{{ $content['imageUrl'] }}" target="_blank" rel="noopener noreferrer">
                        <img 
                            src="{{ $content['image'] }}" 
                            alt="{{ $content['alt'] ?? 'Imagen del card' }}" 
                            class="w-full {{ $heightClass }} {{ $objectFitClass }}"
                            @if($content['imageHeight'] === 'auto')
                                style="max-height: 400px;"
                            @endif
                        >
                    </a>
                @else
                    <img 
                        src="{{ $content['image'] }}" 
                        alt="{{ $content['alt'] ?? 'Imagen del card' }}" 
                        class="w-full {{ $heightClass }} {{ $objectFitClass }}"
                        @if($content['imageHeight'] === 'auto')
                            style="max-height: 400px;"
                        @endif
                    >
                @endif
            </div>
        @else
            <div class="w-full h-48 flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-700 border-b border-zinc-200 dark:border-zinc-600">
                <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                    <flux:icon name="photo" class="w-12 h-12" />
                </div>
                <flux:text class="text-zinc-500 dark:text-zinc-400">Sin imagen</flux:text>
            </div>
        @endif
        
        <div style="background-color: {{ $content['textBackgroundColor'] ?? '#ffffff' }}; padding: 8px; border-radius: 0px 0px 8px 8px;">
            @if($content['description'])
                @php
                    $textSizeClass = match($content['textSize'] ?? 'base') {
                        'xs' => 'text-xs',
                        'sm' => 'text-sm',
                        'base' => 'text-base',
                        'lg' => 'text-lg',
                        'xl' => 'text-xl',
                        '2xl' => 'text-2xl',
                        '3xl' => 'text-3xl',
                        default => 'text-lg'
                    };
                    
                    $textAlignClass = match($content['textAlign'] ?? 'center') {
                        'left' => 'text-left',
                        'center' => 'text-center',
                        'right' => 'text-right',
                        'justify' => 'text-justify',
                        default => 'text-center'
                    };
                    
                    $textWeightClass = match($content['textWeight'] ?? 'normal') {
                        'normal' => 'font-normal',
                        'medium' => 'font-medium',
                        'semibold' => 'font-semibold',
                        'bold' => 'font-bold',
                        default => 'font-normal'
                    };
                    
                    $textStyleClass = ($content['textStyle'] ?? 'normal') === 'italic' ? 'italic' : 'not-italic';
                    $textColor = $content['textColor'] ?? '#374151';
                @endphp
                
                <p class="leading-relaxed {{ $textSizeClass }} {{ $textAlignClass }} {{ $textWeightClass }} {{ $textStyleClass }}" 
                   style="color: {{ $textColor }};">
                    {{ $content['description'] }}
                </p>
            @else
                <p class="text-zinc-400 dark:text-zinc-500 text-sm italic text-center">
                    Sin descripción
                </p>
            @endif
        </div>
    </div>

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="card-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar Card</flux:heading>
                <flux:text class="mt-2">Configura el contenido del card.</flux:text>
            </div>
            
            <!-- Configuración básica -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Contenido</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <div class="col-span-12">
                        <div class="flex items-start gap-2 p-4">
                            <flux:field class="flex-1">
                                <flux:label>Descripción</flux:label>
                                <flux:textarea wire:model="description" placeholder="Descripción del contenido..." rows="3" />
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.description') }}" />
                        </div>
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Configuración de texto -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Formato de texto</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <!-- Tamaño de texto -->
                    <div class="col-span-6">
                        <div class="flex items-start gap-2 p-4">
                            <flux:field class="flex-1">
                                <flux:label>Tamaño de texto</flux:label>
                                <flux:select wire:model="textSize">
                                    <option value="xs">Extra pequeño (12px)</option>
                                    <option value="sm">Pequeño (14px)</option>
                                    <option value="base">Normal (16px)</option>
                                    <option value="lg">Grande (18px)</option>
                                    <option value="xl">Muy grande (20px)</option>
                                    <option value="2xl">Extra grande (24px)</option>
                                    <option value="3xl">Súper grande (30px)</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.text_size') }}" />
                        </div>
                    </div>
                    
                    <!-- Alineación de texto -->
                    <div class="col-span-6">
                        <div class="flex items-start gap-2 p-4">
                            <flux:field class="flex-1">
                                <flux:label>Alineación</flux:label>
                                <flux:select wire:model="textAlign">
                                    <option value="left">Izquierda</option>
                                    <option value="center">Centrado</option>
                                    <option value="right">Derecha</option>
                                    <option value="justify">Justificado</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.text_align') }}" />
                        </div>
                    </div>
                    
                    <!-- Peso del texto -->
                    <div class="col-span-6">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Peso del texto</flux:label>
                                <flux:select wire:model="textWeight">
                                <option value="normal">Normal</option>
                                <option value="medium">Medio</option>
                                <option value="semibold">Semi-negrilla</option>
                                <option value="bold">Negrilla</option>
                            </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.text_weight') }}" />
                        </div>
                    </div>
                    
                    <!-- Estilo del texto -->
                    <div class="col-span-6">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Estilo</flux:label>
                                <flux:select wire:model="textStyle">
                                    <option value="normal">Normal</option>
                                    <option value="italic">Cursiva</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.text_style') }}" />
                        </div>
                    </div>
                    
                    <!-- Color del texto -->
                    <div class="col-span-12">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Color del texto</flux:label>
                                <div class="flex items-center space-x-3">
                                    <flux:input type="color" wire:model="textColor" class="w-16 h-10" />
                                    <flux:input wire:model="textColor" placeholder="#374151" class="flex-grow" />
                                </div>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Selecciona un color o introduce un código hexadecimal</flux:text>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.text_color') }}" />
                        </div>
                    </div>
                </div>
                
                <!-- Vista previa del texto -->
                <div class="mt-4 p-3 border rounded-lg bg-white dark:bg-zinc-900 border-gray-200 dark:border-zinc-700">
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mb-2">Vista previa del formato:</flux:text>
                    <div class="min-h-[40px] flex items-center">
                        @php
                            $textSizeClass = match($textSize) {
                                'xs' => 'text-xs',
                                'sm' => 'text-sm',
                                'base' => 'text-base',
                                'lg' => 'text-lg',
                                'xl' => 'text-xl',
                                '2xl' => 'text-2xl',
                                '3xl' => 'text-3xl',
                                default => 'text-base'
                            };
                            
                            $textAlignClass = match($textAlign) {
                                'left' => 'text-left',
                                'center' => 'text-center',
                                'right' => 'text-right',
                                'justify' => 'text-justify',
                                default => 'text-center'
                            };
                            
                            $textWeightClass = match($textWeight) {
                                'normal' => 'font-normal',
                                'medium' => 'font-medium',
                                'semibold' => 'font-semibold',
                                'bold' => 'font-bold',
                                default => 'font-normal'
                            };
                            
                            $textStyleClass = $textStyle === 'italic' ? 'italic' : 'not-italic';
                        @endphp
                        
                        <p class="w-full leading-relaxed {{ $textSizeClass }} {{ $textAlignClass }} {{ $textWeightClass }} {{ $textStyleClass }}" 
                           style="color: {{ $textColor }};">
                            {{ $description ?: 'Vista previa del texto del card...' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Seleccionar imagen -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Imagen</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <div class="col-span-12">
                        <flux:input wire:model.live="image" label="URL de imagen o ruta" placeholder="https://ejemplo.com/imagen.jpg" />
                        @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pega aquí la URL de una imagen externa</flux:text>
                    </div>
                    
                    <div class="col-span-12">
                        <div class="flex space-x-3 mt-4">
                            <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                </svg>
                                Seleccionar del gestor
                            </flux:button>
                            
                            <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                        </div>
                        <div wire:loading wire:target="image" class="text-sm text-blue-500 mt-1">
                            Subiendo imagen...
                        </div>
                    </div>
                    
                    @if($content['image'])
                        <div class="col-span-12">
                            <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen actual:</p>
                                <div class="flex items-center">
                                    <img src="{{ $content['image'] }}" alt="Imagen del card" class="h-16 w-auto object-contain mr-2">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Configuración de imagen -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Configuración de imagen</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <div class="col-span-6">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Altura de imagen</flux:label>
                                <flux:select wire:model="imageHeight">
                                    <option value="auto">Automática</option>
                                    <option value="small">Pequeña (8rem)</option>
                                    <option value="medium">Mediana (12rem)</option>
                                    <option value="large">Grande (16rem)</option>
                                    <option value="full">Extra grande (24rem)</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.image_height') }}" />
                        </div>
                    </div>
                    
                    <div class="col-span-6">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Ajuste de imagen</flux:label>
                                <flux:select wire:model="imageObjectFit">
                                    <option value="contain">Contener (mantener proporción)</option>
                                    <option value="cover">Cubrir (llenar espacio)</option>
                                    <option value="fill">Rellenar (estirar)</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.cards.image_object_fit') }}" />
                        </div>
                    </div>
                    
                    <!-- Texto Alternativo (Accesibilidad) -->
                    <div class="col-span-12">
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
                            <x-help.tooltip content="Texto alternativo para accesibilidad. Describe detalladamente la imagen para usuarios con discapacidades visuales y lectores de pantalla. Sé específico sobre el contenido, colores, personas, acciones y contexto de la imagen." />
                        </div>
                    </div>
                    
                    <div class="col-span-12">
                        <flux:input wire:model="imageUrl" label="URL de enlace" placeholder="https://ejemplo.com" />
                        @error('imageUrl') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Si agregas una URL aquí, la imagen será clickeable y redirigirá a esta dirección (opcional)</flux:text>                    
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
                
                <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <flux:text class="text-xs text-blue-700 dark:text-blue-300">
                        💡 <strong>Consejo:</strong> 
                        - Puedes pegar una URL de imagen, subir un archivo, o seleccionar del gestor
                        - El "URL de enlace" hace que la imagen sea clickeable
                        - Usa "Automática" para que la imagen mantenga su tamaño natural
                        - "Contener" mantiene las proporciones sin distorsión
                        - "Cubrir" llena todo el espacio pero puede recortar la imagen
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

            <!-- Configuración de diseño -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Diseño del card</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <!-- Color de fondo -->
                    <div class="col-span-12">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Color de fondo</flux:label>
                                <div class="flex items-center space-x-3">
                                    <flux:input type="color" wire:model="backgroundColor" class="w-16 h-10" />
                                    <flux:input wire:model="backgroundColor" placeholder="#ffffff" class="flex-grow" />
                                </div>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Selecciona un color o introduce un código hexadecimal</flux:text>
                            </flux:field>
                            <x-help.tooltip content="Color de fondo del card. Puedes usar colores hexadecimales, nombres de colores o valores RGB." />
                        </div>
                    </div>
                    
                    <!-- Padding -->
                    <div class="col-span-6">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Padding</flux:label>
                                <flux:select wire:model="padding">
                                    <option value="small">Pequeño (8px)</option>
                                    <option value="medium">Mediano (16px)</option>
                                    <option value="large">Grande (24px)</option>
                                    <option value="custom">Personalizado</option>
                                </flux:select>
                            </flux:field>
                            <x-help.tooltip content="Espaciado interno del card. El padding personalizado te permite definir un valor específico." />
                        </div>
                    </div>
                    
                    <!-- Padding personalizado -->
                    @if($padding === 'custom')
                        <div class="col-span-6">
                            <div class="flex items-center gap-2">
                                <flux:field class="flex-1">
                                    <flux:label>Padding personalizado</flux:label>
                                    <flux:input wire:model="customPadding" placeholder="16px" />
                                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Ejemplo: 16px, 1rem, 20px 10px</flux:text>
                                </flux:field>
                                <x-help.tooltip content="Define el padding personalizado. Puedes usar px, rem, em o valores con múltiples lados como '20px 10px'." />
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Fondo del área de descripción -->
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <div class="col-span-12">
                        <div class="flex items-center gap-2">
                            <flux:field class="flex-1">
                                <flux:label>Color de fondo del área de descripción</flux:label>
                                <div class="flex items-center space-x-3">
                                    <flux:input type="color" wire:model="textBackgroundColor" class="w-16 h-10" />
                                    <flux:input wire:model="textBackgroundColor" placeholder="#ffffff" class="flex-grow" />
                                </div>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">Color de fondo para el área donde aparece la descripción</flux:text>
                            </flux:field>
                            <x-help.tooltip content="Color de fondo que se aplicará al área de descripción del card." />
                        </div>
                    </div>
                </div>
                
                <!-- Vista previa del diseño -->
                <div class="mt-4 p-4 bg-white dark:bg-zinc-900 border rounded-lg">
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mb-2">Vista previa del diseño:</flux:text>
                    <div class="min-h-[60px] flex items-center justify-center rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600"
                         style="background-color: {{ $backgroundColor }}; 
                                padding: {{ $padding === 'custom' ? $customPadding : match($padding) {
                                    'small' => '8px',
                                    'medium' => '16px', 
                                    'large' => '24px',
                                    default => '16px'
                                } }};">
                        <div class="text-center">
                            <div class="w-8 h-8 bg-gray-400 dark:bg-gray-600 rounded mb-2 mx-auto"></div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">Vista previa del card</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Configuración del layout -->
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
                            @if($currentPath && trim($currentPath) !== '')
                                @php
                                    $pathParts = array_filter(explode('/', $currentPath), function($part) {
                                        return trim($part) !== '';
                                    });
                                @endphp
                                @foreach($pathParts as $index => $folder)
                                    <span class="mx-1">/</span>
                                    @php
                                        $pathToHere = implode('/', array_slice($pathParts, 0, $index + 1));
                                    @endphp
                                    <span 
                                        wire:click="navigateTo('{{ $pathToHere }}')"
                                        class="cursor-pointer hover:underline"
                                    >
                                        {{ $folder }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    
                    <!-- Directorios -->
                    @if(isset($directories) && is_array($directories) && count($directories) > 0)
                        <div class="mb-3">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Carpetas:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($directories as $directory)
                                    @if(is_array($directory) && isset($directory['path']) && isset($directory['name']))
                                        <div wire:click="navigateTo('{{ $directory['path'] }}')" 
                                             class="flex items-center p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            <span class="text-sm truncate">{{ $directory['name'] }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Archivos de imágenes -->
                    <div>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">Imágenes:</p>
                        @if(isset($files) && is_array($files) && count($files) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                @foreach($files as $file)
                                    @if(is_array($file) && isset($file['url']) && isset($file['name']))
                                        <div wire:click="selectImageFromManager('{{ $file['url'] }}')" 
                                             class="p-2 bg-white dark:bg-zinc-900 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-zinc-700">
                                            <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" class="w-full aspect-square object-cover mb-1 rounded">
                                            <p class="text-xs truncate">{{ $file['name'] }}</p>
                                        </div>
                                    @endif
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
            
            <!-- Acciones -->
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
</x-dashboard.editor.card-elements>
</div> 