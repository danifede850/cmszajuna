<div class="col-span-{{ $this->getValidColspan() }}">
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'photo'">
    @if (($content['src']) != '')
        @php
            $style = '';
            if (isset($content['useCustomSize']) && $content['useCustomSize']) {
                $styles = [];
                if (!empty($content['width'])) {
                    $styles[] = 'width: ' . $content['width'] . ($content['widthUnit'] ?? 'px');
                }
                if (!empty($content['height'])) {
                    $styles[] = 'height: ' . $content['height'] . ($content['heightUnit'] ?? 'px');
                }
                $style = implode('; ', $styles);
            }
        @endphp
        @php
            $previewClasses = (!isset($content['useCustomSize']) || !$content['useCustomSize']) ? 'w-full h-full object-cover' : 'object-cover';
            $previewStyle = $style;
            
            // Agregar animación a la vista previa si está activada
            if (isset($content['hasAnimation']) && $content['hasAnimation']) {
                $animationType = $content['animationType'] ?? 'margin';
                $duration = $content['animationDuration'] ?? '150ms';
                
                $transition = match($animationType) {
                    'margin' => "transition: margin {$duration} ease-in-out, opacity {$duration} ease-in-out;",
                    'transform' => "transition: transform {$duration} ease-in-out, opacity {$duration} ease-in-out;",
                    'opacity' => "transition: opacity {$duration} ease-in-out, transform {$duration} ease-in-out;",
                    'scale' => "transition: transform {$duration} ease-in-out;",
                    default => "transition: margin {$duration} ease-in-out, opacity {$duration} ease-in-out;"
                };
                
                if ($previewStyle) {
                    $previewStyle .= ' ' . $transition;
                } else {
                    $previewStyle = $transition;
                }
                
                $previewClasses .= match($animationType) {
                    'margin' => ' hover:mx-1 hover:opacity-95',
                    'transform' => ' hover:-translate-y-1 hover:opacity-98',
                    'opacity' => ' hover:opacity-90 hover:scale-102',
                    'scale' => ' hover:scale-105',
                    default => ' hover:mx-1 hover:opacity-95'
                };
            }
        @endphp
        <div 
            x-data="{
                scheduleEnabled: {{ isset($content['scheduleEnabled']) && $content['scheduleEnabled'] ? 'true' : 'false' }},
                startAt: '{{ $content['startAt'] ?? '' }}',
                endAt: '{{ $content['endAt'] ?? '' }}',
                isVisible: true,
                parseDate(dateStr) {
                    if (!dateStr) return null;
                    
                    // Intentar formato ISO primero
                    let date = new Date(dateStr);
                    if (!isNaN(date.getTime())) return date;
                    
                    // Intentar formato español DD/MM/YYYY, HH:MM
                    const match = dateStr.match(/(\d{2})\/(\d{2})\/(\d{4}),?\s*(\d{1,2}):(\d{2})\s*(a\.m\.|p\.m\.)?/i);
                    if (match) {
                        let [, day, month, year, hour, minute, period] = match;
                        hour = parseInt(hour);
                        minute = parseInt(minute);
                        
                        // Convertir AM/PM a 24h
                        if (period && period.toLowerCase().includes('p') && hour !== 12) {
                            hour += 12;
                        } else if (period && period.toLowerCase().includes('a') && hour === 12) {
                            hour = 0;
                        }
                        
                        return new Date(year, month - 1, day, hour, minute);
                    }
                    
                    return null;
                },
                computeVisibility() {
                    console.log('Schedule enabled:', this.scheduleEnabled);
                    console.log('Start at:', this.startAt);
                    console.log('End at:', this.endAt);
                    
                    if (!this.scheduleEnabled) { 
                        this.isVisible = true; 
                        console.log('Schedule disabled, visible');
                        return; 
                    }
                    
                    const now = new Date();
                    console.log('Current time:', now.toISOString());
                    
                    let startOk = true;
                    let endOk = true;
                    
                    if (this.startAt) {
                        const startDate = this.parseDate(this.startAt);
                        console.log('Parsed start:', startDate ? startDate.toISOString() : 'null');
                        if (startDate) {
                            startOk = now >= startDate;
                            console.log('Start OK:', startOk);
                        }
                    }
                    
                    if (this.endAt) {
                        const endDate = this.parseDate(this.endAt);
                        console.log('Parsed end:', endDate ? endDate.toISOString() : 'null');
                        if (endDate) {
                            endOk = now <= endDate;
                            console.log('End OK:', endOk);
                        }
                    }
                    
                    this.isVisible = startOk && endOk;
                    console.log('Final visibility:', this.isVisible);
                }
            }"
            x-init="computeVisibility(); setInterval(() => computeVisibility(), 5000);"
        >
            <template x-if="isVisible">
                @php
                    // Configuración del fondo y título para la vista previa
                    $previewBackgroundColor = $content['backgroundColor'] ?? '#000000';
                    $previewShowTitle = $content['showTitle'] ?? false;
                    $previewShowDescription = $content['showDescription'] ?? false;
                    $previewTitlePosition = $content['titlePosition'] ?? 'top';
                @endphp
                
                <div class="w-full rounded-2xl overflow-hidden shadow-lg" style="background-color: {{ $previewBackgroundColor }};">
                    <!-- Título encima de la imagen -->
                    @if(isset($content['showTitle']) && $content['showTitle'] && !empty($content['imageTitle']) && isset($content['titlePosition']) && $content['titlePosition'] === 'top')
                        <div class="px-6 py-4 text-center">
                            <h3 class="text-xl font-bold text-white drop-shadow-lg">{{ $content['imageTitle'] }}</h3>
                        </div>
                    @endif
                    
                    <div class="relative">
                        <img 
                            src="{{ $content['src'] }}" 
                            alt="{{ $content['alt'] }}" 
                            class="{{ $previewClasses }}"
                            @if($previewStyle) style="{{ $previewStyle }}" @endif
                        >
                        
                        <!-- Descripción superpuesta sobre la imagen -->
                        @if(isset($content['showDescription']) && $content['showDescription'] && !empty($content['imageDescription']))
                            <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-75 text-white p-4">
                                <p class="text-sm">{{ $content['imageDescription'] }}</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Título debajo de la imagen -->
                    @if(isset($content['showTitle']) && $content['showTitle'] && !empty($content['imageTitle']) && isset($content['titlePosition']) && $content['titlePosition'] === 'bottom')
                        <div class="px-6 py-4 text-center">
                            <h3 class="text-xl font-bold text-white drop-shadow-lg">{{ $content['imageTitle'] }}</h3>
                        </div>
                    @endif
                </div>
            </template>
            <template x-if="!isVisible">
                <div class="w-full h-full flex items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded">
                    <flux:text class="text-xs text-zinc-500">Programado: no visible ahora</flux:text>
                </div>
            </template>
        </div>
    @else
        <div
            class="w-full aspect-video flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="photo" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay imagen seleccionada</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para
                seleccionar una imagen</flux:text>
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
            <div class="space-y-6" wire:key="image-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar imagen</flux:heading>
                    <flux:text class="mt-2">Gestiona la imagen.</flux:text>
                </div>
                
                <!-- Seleccionar imagen -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Seleccionar imagen</flux:heading>
                    
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-12">
                            <div class="space-y-3">
                                <div class="flex space-x-2">
                                    <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                        Seleccionar del gestor
                                    </flux:button>
                                    
                                    <div class="text-center flex items-center">ó</div>
                                    
                                    <flux:input type="file" wire:model="src" accept="image/*,.svg" class="flex-grow" />
                                </div>
                                
                                @if(!$content['src'])
                                    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg p-3">
                                        <div class="flex items-start">
                                            <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                            <div>
                                                <p class="text-amber-800 dark:text-amber-200 text-xs font-medium">¡Imagen requerida!</p>
                                                <p class="text-amber-700 dark:text-amber-300 text-xs mt-1">Selecciona una imagen del gestor o sube una nueva para continuar.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @error('src') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 5MB)' }}</span> @enderror
                            @if(session('message'))
                                <div class="text-green-600 dark:text-green-400 text-xs mt-1">
                                    {{ session('message') }}
                                </div>
                            @endif
                            <div wire:loading wire:target="src" class="text-sm text-blue-500 mt-1">
                                <div class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Subiendo imagen...
                                </div>
                            </div>
                        </div>
                        
                        <!-- Configuración del título de la imagen (MOVIDO AL PRINCIPIO) -->
                        <div class="col-span-12">
                            <div class="flex items-center gap-2 mb-2">
                                <flux:checkbox wire:model.live="showTitle" wire:change="updateTitle" label="Mostrar título de la imagen" />
                                <x-help.tooltip content="{{ config('help.images.show_title') }}" />
                            </div>
                            
                            @if($showTitle)
                                <div class="space-y-4">
                                    <div class="flex items-center gap-2">
                                        <flux:input wire:model.live="imageTitle" wire:change="updateTitle" label="Título de la imagen" placeholder="Descripción o título de la imagen" class="flex-1" />
                                        <x-help.tooltip content="{{ config('help.images.image_title') }}" />
                                    </div>
                                    @error('imageTitle') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                    
                                    <!-- Posición del título -->
                                    <div class="flex items-center gap-2">
                                        <flux:field class="flex-1">
                                            <flux:label>Posición del título</flux:label>
                                            <flux:select wire:model.live="titlePosition" wire:change="updateTitle">
                                                <option value="top">Encima de la imagen</option>
                                                <option value="bottom">Debajo de la imagen</option>
                                            </flux:select>
                                        </flux:field>
                                        <x-help.tooltip content="Selecciona si el título aparece encima o debajo de la imagen" />
                                    </div>
                                    
                                    <!-- Estilos del título -->
                                    <div class="border-t pt-4">
                                        <flux:heading size="sm" class="mb-3">Estilos del título</flux:heading>
                                        
                                        <div class="grid grid-cols-2 gap-4">
                                            <!-- Tamaño de fuente -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Tamaño de fuente</flux:label>
                                                        <flux:select wire:model.live="titleFontSize" wire:change="updateTitleStyles">
                                                            <option value="text-xs">Muy pequeño</option>
                                                            <option value="text-sm">Pequeño</option>
                                                            <option value="text-base">Normal</option>
                                                            <option value="text-lg">Grande</option>
                                                            <option value="text-xl">Muy grande</option>
                                                            <option value="text-2xl">Extra grande</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_font_size') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Peso de fuente -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Peso de fuente</flux:label>
                                                        <flux:select wire:model.live="titleFontWeight" wire:change="updateTitleStyles">
                                                            <option value="font-normal">Normal</option>
                                                            <option value="font-medium">Medio</option>
                                                            <option value="font-semibold">Semi-negrita</option>
                                                            <option value="font-bold">Negrita</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_font_weight') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Alineación de texto -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Alineación</flux:label>
                                                        <flux:select wire:model.live="titleTextAlign" wire:change="updateTitleStyles">
                                                            <option value="text-left">Izquierda</option>
                                                            <option value="text-center">Centro</option>
                                                            <option value="text-right">Derecha</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_text_align') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Color de texto -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Color de texto</flux:label>
                                                        <flux:input wire:model.live="titleColor" wire:change="updateTitleStyles" type="color" class="w-full h-10" />
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_color') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Color de fondo -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Color de fondo</flux:label>
                                                        <flux:input wire:model.live="titleBackgroundColor" wire:change="updateTitleStyles" type="color" class="w-full h-10" />
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_background_color') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Padding -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Espaciado interno</flux:label>
                                                        <flux:select wire:model.live="titlePadding" wire:change="updateTitleStyles">
                                                            <option value="p-1">Mínimo</option>
                                                            <option value="p-2">Pequeño</option>
                                                            <option value="p-3">Medio</option>
                                                            <option value="p-4">Grande</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_padding') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Bordes redondeados -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Bordes redondeados</flux:label>
                                                        <flux:select wire:model.live="titleBorderRadius" wire:change="updateTitleStyles">
                                                            <option value="rounded-none">Sin bordes</option>
                                                            <option value="rounded">Suave</option>
                                                            <option value="rounded-lg">Medio</option>
                                                            <option value="rounded-xl">Grande</option>
                                                            <option value="rounded-full">Completo</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="{{ config('help.images.title_border_radius') }}" />
                                                </div>
                                            </div>
                                            
                                            <!-- Sombra -->
                                            <div class="col-span-2">
                                                <div class="flex items-center gap-2">
                                                    <flux:checkbox wire:model.live="titleShadow" wire:change="updateTitleStyles" label="Agregar sombra al texto" />
                                                    <x-help.tooltip content="{{ config('help.images.title_shadow') }}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Campo de descripción de imagen -->
                        <div class="col-span-12">
                            <div class="flex items-center gap-2 mb-2">
                                <flux:checkbox wire:model.live="showDescription" wire:change="updateDescription" label="Mostrar descripción de la imagen" />
                                <x-help.tooltip content="La descripción aparecerá debajo del título como texto visible para todos los usuarios." />
                            </div>
                            
                            @if($showDescription)
                                <div class="space-y-4">
                                    <div class="flex items-start gap-2 p-4">
                                        <flux:field class="flex-1">
                                            <flux:label>Descripción de la imagen</flux:label>
                                            <flux:textarea 
                                                wire:model.live="imageDescription" 
                                                wire:change="updateDescription"
                                                placeholder="Escribe una descripción visible de la imagen para todos los usuarios" 
                                                rows="3"
                                                class="w-full"
                                                maxlength="1000"
                                            ></flux:textarea>
                                            <div class="flex justify-between items-center mt-1">
                                                <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                                    Esta descripción será visible para todos los usuarios debajo del título de la imagen.
                                                </flux:text>
                                                <flux:text class="text-xs text-gray-400 dark:text-gray-500">
                                                    {{ strlen($imageDescription) }}/1000 caracteres
                                                </flux:text>
                                            </div>
                                        </flux:field>
                                        <x-help.tooltip content="Descripción visible que aparecerá debajo del título de la imagen para todos los usuarios." />
                                    </div>
                                    @error('imageDescription') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror

                                    <!-- Estilos de la descripción -->
                                    <div class="border-t pt-4">
                                        <flux:heading size="sm" class="mb-3">Estilos de la descripción</flux:heading>
                                        <div class="grid grid-cols-2 gap-4">
                                            <!-- Tamaño de fuente -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Tamaño de fuente</flux:label>
                                                        <flux:select wire:model.live="descriptionFontSize" wire:change="updateDescriptionStyles">
                                                            <option value="text-xs">Muy pequeño</option>
                                                            <option value="text-sm">Pequeño</option>
                                                            <option value="text-base">Normal</option>
                                                            <option value="text-lg">Grande</option>
                                                            <option value="text-xl">Muy grande</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="Tamaño del texto de la descripción" />
                                                </div>
                                            </div>

                                            <!-- Peso de fuente -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Peso de fuente</flux:label>
                                                        <flux:select wire:model.live="descriptionFontWeight" wire:change="updateDescriptionStyles">
                                                            <option value="font-light">Ligero</option>
                                                            <option value="font-normal">Normal</option>
                                                            <option value="font-medium">Medio</option>
                                                            <option value="font-semibold">Semi-negrita</option>
                                                            <option value="font-bold">Negrita</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="Grosor del texto de la descripción" />
                                                </div>
                                            </div>

                                            <!-- Alineación de texto -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Alineación</flux:label>
                                                        <flux:select wire:model.live="descriptionTextAlign" wire:change="updateDescriptionStyles">
                                                            <option value="text-left">Izquierda</option>
                                                            <option value="text-center">Centro</option>
                                                            <option value="text-right">Derecha</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="Alineación del texto de la descripción" />
                                                </div>
                                            </div>

                                            <!-- Color de texto -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Color de texto</flux:label>
                                                        <flux:input wire:model.live="descriptionColor" wire:change="updateDescriptionStyles" type="color" class="w-full h-10" />
                                                    </flux:field>
                                                    <x-help.tooltip content="Color del texto de la descripción" />
                                                </div>
                                            </div>

                                            <!-- Color de fondo -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Color de fondo</flux:label>
                                                        <flux:input wire:model.live="descriptionBackgroundColor" wire:change="updateDescriptionStyles" type="color" class="w-full h-10" />
                                                    </flux:field>
                                                    <x-help.tooltip content="Color de fondo de la descripción" />
                                                </div>
                                            </div>

                                            <!-- Padding -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Espaciado interno</flux:label>
                                                        <flux:select wire:model.live="descriptionPadding" wire:change="updateDescriptionStyles">
                                                            <option value="p-1">Mínimo</option>
                                                            <option value="p-2">Pequeño</option>
                                                            <option value="p-3">Medio</option>
                                                            <option value="p-4">Grande</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="Espaciado interno de la descripción" />
                                                </div>
                                            </div>

        									<!-- Bordes redondeados -->
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <flux:field class="flex-1">
                                                        <flux:label>Bordes redondeados</flux:label>
                                                        <flux:select wire:model.live="descriptionBorderRadius" wire:change="updateDescriptionStyles">
                                                            <option value="rounded-none">Sin bordes</option>
                                                            <option value="rounded">Suave</option>
                                                            <option value="rounded-lg">Medio</option>
                                                            <option value="rounded-xl">Grande</option>
                                                        </flux:select>
                                                    </flux:field>
                                                    <x-help.tooltip content="Bordes redondeados de la descripción" />
                                                </div>
                                            </div>

                                            <!-- Sombra -->
                                            <div class="col-span-2">
                                                <div class="flex items-center gap-2">
                                                    <flux:checkbox wire:model.live="descriptionShadow" wire:change="updateDescriptionStyles" label="Agregar sombra al texto" />
                                                    <x-help.tooltip content="Agregar sombra sutil a la descripción" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Configuración del fondo -->
                        <div class="col-span-12">
                            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                                <flux:heading size="sm" class="mb-3">Configuración del fondo</flux:heading>
                                
                                <div class="flex items-center gap-2">
                                    <flux:field class="flex-1">
                                        <flux:label>Color de fondo</flux:label>
                                        <flux:input 
                                            type="color" 
                                            wire:model.live="backgroundColor" 
                                            wire:change="updateBackground"
                                            class="w-full"
                                        />
                                    </flux:field>
                                    <x-help.tooltip content="Color de fondo que aparecerá detrás de la imagen" />
                                </div>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Este color aparecerá como fondo del contenedor de la imagen
                                </flux:text>
                            </div>
                        </div>
                        
                        @if($content['src'])
                            <div class="col-span-12">
                                <div class="border rounded-lg p-3 bg-white dark:bg-zinc-900">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Imagen actual:</p>
                                    <div class="flex items-start gap-3">
                                        <img src="{{ $content['src'] }}" alt="{{ $content['alt'] }}" class="h-16 w-auto object-contain">
                                        @if(!empty($content['alt']))
                                            <div class="flex-1">
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Texto alternativo actual:</p>
                                                <p class="text-xs text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-zinc-800 p-2 rounded border">
                                                    {{ $content['alt'] }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-span-12">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Alt (texto alternativo) - OBLIGATORIO</flux:label>
                                    <flux:textarea 
                                        wire:model="alt" 
                                        placeholder="Descripción breve para accesibilidad (no visible al usuario)"
                                        type="text"
                                        class="w-full"
                                        maxlength="500"
                                    />
                                    <div class="flex justify-between items-center mt-1">
                                        <flux:text class="text-xs text-gray-500 dark:text-gray-400">
                                            Solo para lectores de pantalla. No se mostrará como texto visible.
                                        </flux:text>
                                        <flux:text class="text-xs text-gray-400 dark:text-gray-500">
                                            {{ strlen($alt) }}/500 caracteres
                                        </flux:text>
                                    </div>
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.images.alt') }}" />
                            </div>
                            @error('alt') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12">
                            <div class="flex items-center gap-2">
                                <flux:input wire:model="redirect" label="URL de redirección (opcional)" placeholder="https://ejemplo.com" class="flex-1" />
                                <x-help.tooltip content="{{ config('help.images.redirect') }}" />
                            </div>
                            @error('redirect') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Configuración del tamaño de la imagen -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Tamaño de la imagen</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        <!-- Control para activar tamaño personalizado -->
                        <div>
                            <div class="flex items-center gap-2">
                                <flux:checkbox wire:model.live="useCustomSize" wire:change="updateSize" label="Usar tamaño personalizado" />
                                <x-help.tooltip content="{{ config('help.images.use_custom_size') }}" />
                            </div>
                        </div>
                        
                        @if($useCustomSize)
                            <!-- Configuración del ancho -->
                            <div class="grid grid-cols-12 gap-2">
                                <div class="col-span-8">
                                    <flux:input 
                                        wire:model.live="width" 
                                        wire:change="updateSize"
                                        label="Ancho" 
                                        type="number" 
                                        min="0" 
                                        step="0.1"
                                        placeholder="Ej: 300"
                                    />
                                </div>
                                <div class="col-span-4">
                                    <flux:field>
                                        <flux:label>Unidad</flux:label>
                                        <flux:select wire:model.live="widthUnit" wire:change="updateSize">
                                            <option value="px">px</option>
                                            <option value="%">%</option>
                                            <option value="rem">rem</option>
                                            <option value="em">em</option>
                                            <option value="vw">vw</option>
                                            <option value="vh">vh</option>
                                        </flux:select>
                                    </flux:field>
                                </div>
                            </div>
                            
                            <!-- Configuración del alto -->
                            <div class="grid grid-cols-12 gap-2">
                                <div class="col-span-8">
                                    <flux:input 
                                        wire:model.live="height" 
                                        wire:change="updateSize"
                                        label="Alto" 
                                        type="number" 
                                        min="0" 
                                        step="0.1"
                                        placeholder="Ej: 200"
                                    />
                                </div>
                                <div class="col-span-4">
                                    <flux:field>
                                        <flux:label>Unidad</flux:label>
                                        <flux:select wire:model.live="heightUnit" wire:change="updateSize">
                                            <option value="px">px</option>
                                            <option value="%">%</option>
                                            <option value="rem">rem</option>
                                            <option value="em">em</option>
                                            <option value="vw">vw</option>
                                            <option value="vh">vh</option>
                                        </flux:select>
                                    </flux:field>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-blue-700 dark:text-blue-300 text-xs font-medium">Unidades disponibles:</p>
                                        <ul class="text-blue-600 dark:text-blue-400 text-xs mt-1 space-y-1">
                                            <li><strong>px:</strong> Píxeles (fijo)</li>
                                            <li><strong>%:</strong> Porcentaje del contenedor padre</li>
                                            <li><strong>rem:</strong> Relativo al tamaño de fuente raíz</li>
                                            <li><strong>em:</strong> Relativo al tamaño de fuente del elemento</li>
                                            <li><strong>vw:</strong> Porcentaje del ancho de la ventana</li>
                                            <li><strong>vh:</strong> Porcentaje del alto de la ventana</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Programación de visibilidad -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Programar visibilidad</flux:heading>
                    <div class="mt-4 grid grid-cols-12 gap-3">
                        <div class="col-span-12">
                            <div class="flex items-center gap-2">
                                <flux:checkbox wire:model.live="scheduleEnabled" wire:change="updateSchedule" label="Activar programación de visibilidad" />
                                <x-help.tooltip content="Permite mostrar la imagen sólo entre una fecha/hora de inicio y fin." />
                            </div>
                        </div>
                        @if($scheduleEnabled)
                            <div class="col-span-6">
                                <flux:field>
                                    <flux:label>Inicio</flux:label>
                                    <flux:input type="datetime-local" wire:model.live="startAt" wire:change="updateSchedule" />
                                </flux:field>
                            </div>
                            <div class="col-span-6">
                                <flux:field>
                                    <flux:label>Fin</flux:label>
                                    <flux:input type="datetime-local" wire:model.live="endAt" wire:change="updateSchedule" />
                                </flux:field>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Configuración de animación -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Animación</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        <!-- Control para activar animación -->
                        <div>
                            <flux:checkbox wire:model.live="hasAnimation" wire:change="updateAnimation" label="Activar animación" />
                            <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Aplica una transición suave a la imagen
                            </flux:text>
                        </div>
                        
                        @if($hasAnimation)
                            <!-- Tipo de animación -->
                            <div>
                                <flux:field>
                                    <flux:label>Tipo de animación</flux:label>
                                    <flux:select wire:model.live="animationType" wire:change="updateAnimation">
                                        <option value="margin">Margin (espaciado)</option>
                                        <option value="transform">Transform (posición)</option>
                                        <option value="opacity">Opacity (transparencia)</option>
                                        <option value="scale">Scale (tamaño)</option>
                                    </flux:select>
                                </flux:field>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Selecciona qué propiedad CSS animar
                                </flux:text>
                            </div>
                            
                            <!-- Duración de la animación -->
                            <div>
                                <flux:field>
                                    <flux:label>Duración</flux:label>
                                    <flux:select wire:model.live="animationDuration" wire:change="updateAnimation">
                                        <option value="200ms">200ms (normal)</option>
                                        <option value="300ms">300ms (suave)</option>
                                        <option value="400ms">400ms (muy suave)</option>
                                        <option value="500ms">500ms (extra suave)</option>
                                        <option value="700ms">700ms (ultra suave)</option>
                                        <option value="1000ms">1000ms (sedosa)</option>
                                        <option value="1500ms">1500ms (cremosa)</option>
                                    </flux:select>
                                </flux:field>
                                <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Tiempo que toma la transición
                                </flux:text>
                            </div>
                            
                            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-3">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-green-700 dark:text-green-300 text-xs font-medium">Tipos de animación:</p>
                                        <ul class="text-green-600 dark:text-green-400 text-xs mt-1 space-y-1">
                                            <li><strong>Margin:</strong> Anima el espaciado alrededor de la imagen</li>
                                            <li><strong>Transform:</strong> Anima movimientos y rotaciones</li>
                                            <li><strong>Opacity:</strong> Anima la transparencia de la imagen</li>
                                            <li><strong>Scale:</strong> Anima el cambio de tamaño</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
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
                        
                        <div class="mt-2">
                            <flux:button wire:click="updateColspan" variant="primary" size="sm">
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
                        
                        <flux:button wire:click="saveChanges" variant="primary" @class([' cursor-not-allowed' => !$hasChanges])>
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