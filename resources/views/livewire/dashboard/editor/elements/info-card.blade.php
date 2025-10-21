<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'information-circle'">
    <!-- Vista previa del InfoCard -->
    @if (count($content['items'] ?? []) > 0)
        <div class="space-y-4" style="padding: {{ $content['padding'] ?? '20px' }};">
            @foreach ($content['items'] as $item)
                <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200 relative" 
                     style="background-color: {{ $item['backgroundColor'] ?? '#f3f4f6' }};">
                    
                    <!-- Círculo con número -->
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-full font-bold text-lg shadow-lg flex items-center justify-center border-4"
                             style="background-color: {{ $item['bgColor'] ?? '#22c55e' }}; color: {{ $item['textColor'] ?? '#ffffff' }}; z-index: 10; position: absolute; left:-21px; top:29px;">
                            @if(!empty($item['number']))
                                {{ $item['number'] }}
                            @elseif(!empty($item['selectedZajunaIcon']))
                                <i class="{{ $item['selectedZajunaIcon'] }}" 
                                   style="font-size: 24px; color: {{ $item['textColor'] ?? '#ffffff' }}; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @else
                                1
                            @endif
                        </div>
                    </div>
                    
                    <!-- Contenido de texto con formato aplicado -->
                    <div class="flex-1 min-w-0">
                        <p class="mb-1"
                           style="font-size: {{ ($item['titleSize'] ?? 'lg') === 'xs' ? '0.75rem' : (($item['titleSize'] ?? 'lg') === 'sm' ? '0.875rem' : (($item['titleSize'] ?? 'lg') === 'base' ? '1rem' : (($item['titleSize'] ?? 'lg') === 'lg' ? '1.125rem' : (($item['titleSize'] ?? 'lg') === 'xl' ? '1.25rem' : (($item['titleSize'] ?? 'lg') === '2xl' ? '1.5rem' : '1.875rem'))))) }}; 
                                  font-weight: {{ ($item['titleWeight'] ?? 'bold') === 'normal' ? '400' : (($item['titleWeight'] ?? 'bold') === 'medium' ? '500' : (($item['titleWeight'] ?? 'bold') === 'semibold' ? '600' : (($item['titleWeight'] ?? 'bold') === 'bold' ? '700' : '800'))) }}; 
                                  text-align: {{ $item['titleAlign'] ?? 'left' }}; 
                                  font-style: {{ $item['titleStyle'] ?? 'normal' }}; 
                                  color: {{ $item['titleColor'] ?? '#04324d' }}; 
                                  text-decoration: {{ $item['titleDecoration'] ?? 'none' }};">
                            <span>{{ $item['title'] ?? 'Material de apoyo' }}:</span>
                        </p>
                        <p style="font-size: {{ ($item['descriptionSize'] ?? 'sm') === 'xs' ? '0.75rem' : (($item['descriptionSize'] ?? 'sm') === 'sm' ? '0.875rem' : (($item['descriptionSize'] ?? 'sm') === 'base' ? '1rem' : (($item['descriptionSize'] ?? 'sm') === 'lg' ? '1.125rem' : '1.25rem'))) }}; 
                                  font-weight: {{ ($item['descriptionWeight'] ?? 'normal') === 'normal' ? '400' : (($item['descriptionWeight'] ?? 'normal') === 'medium' ? '500' : (($item['descriptionWeight'] ?? 'normal') === 'semibold' ? '600' : '700')) }}; 
                                  text-align: {{ $item['descriptionAlign'] ?? 'left' }}; 
                                  font-style: {{ $item['descriptionStyle'] ?? 'normal' }}; 
                                  color: {{ $item['descriptionColor'] ?? '#374151' }}; 
                                  line-height: {{ ($item['descriptionLineHeight'] ?? 'relaxed') === 'tight' ? '1.25' : (($item['descriptionLineHeight'] ?? 'relaxed') === 'snug' ? '1.375' : (($item['descriptionLineHeight'] ?? 'relaxed') === 'normal' ? '1.5' : (($item['descriptionLineHeight'] ?? 'relaxed') === 'relaxed' ? '1.625' : '1.75'))) }};">
                            {{ $item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido técnico para fortalecer las competencias de cada programa de formación.' }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-4 text-center text-gray-500 dark:text-gray-400">
            <p>No hay elementos InfoCard configurados.</p>
            <p class="text-xs mt-1">Haz clic en el botón de editar para añadir elementos.</p>
        </div>
    @endif

    <!-- Modal de edición -->
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
        <div class="space-y-6" wire:key="info-card-edit-{{ $content['id'] }}">
            <div>
                <flux:heading size="lg">Editar InfoCards</flux:heading>
                <flux:text class="mt-2">Gestiona los elementos InfoCard.</flux:text>
            </div>

            <!-- Añadir nuevo elemento -->
            <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                <flux:heading size="sm">Añadir nuevo elemento</flux:heading>
                
                <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                    <!-- Selector: Número o Icono -->
                    <div class="col-span-12">
                        <flux:field>
                            <flux:label>Contenido del círculo</flux:label>
                            <div class="flex gap-4 mt-2">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" :checked="!$wire.selectedZajunaIcon" 
                                           @click="$wire.set('selectedZajunaIcon', null)" 
                                           name="circle-type" class="mr-2 text-blue-600">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">📊 Usar número</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" :checked="$wire.selectedZajunaIcon" 
                                           @click="if(!$wire.selectedZajunaIcon) { $wire.set('showZajunaIcons', true) }"
                                           name="circle-type" class="mr-2 text-blue-600">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">🎨 Usar ícono</span>
                                </label>
                            </div>
                        </flux:field>
                    </div>
                    
                    <!-- Campo de número (solo se muestra si se selecciona número) -->
                    <div class="col-span-3" x-show="!$wire.selectedZajunaIcon" x-transition>
                        <div class="flex items-start gap-2 p-4">
                            <flux:field class="flex-1">
                                <flux:label>Número</flux:label>
                                <flux:input wire:model="number" placeholder="1" maxlength="3" />
                            </flux:field>
                            <x-help.tooltip content="{{ config('help.info_cards.number') }}" />
                        </div>
                        @error('number') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Selector de íconos Zajuna (solo se muestra si se selecciona ícono y ya hay uno) -->
                    <div class="col-span-12" x-show="$wire.selectedZajunaIcon" x-transition>
                        <div class="border rounded-lg p-4 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-700">
                            <flux:heading size="sm" class="text-blue-800 dark:text-blue-200">🎨 Ícono seleccionado</flux:heading>
                            
                            <!-- Vista previa del ícono seleccionado -->
                            @if($selectedZajunaIcon)
                                <div class="flex items-center gap-3 pr-[17px] mt-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                                            <i class="{{ $selectedZajunaIcon }} text-white" 
                                               style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-blue-800 dark:text-blue-200">{{ $selectedZajunaIcon }}</p>
                                        <p class="text-xs text-blue-600 dark:text-blue-300">Ícono Zajuna</p>
                                    </div>
                                    <flux:button wire:click="clearZajunaIcon" variant="ghost" size="xs" class="text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">
                                        <flux:icon name="x" class="w-4 h-4" />
                                    </flux:button>
                                </div>
                            @endif
                            
                            <!-- Botón para cambiar ícono -->
                            <div class="mt-3">
                                <flux:button wire:click="$toggle('showZajunaIcons')" variant="outline" size="sm" class="w-full justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    {{ $selectedZajunaIcon ? 'Cambiar ícono' : 'Seleccionar ícono' }}
                                </flux:button>
                            </div>
                        </div>
                    </div>
                    

                    
                    <div class="col-span-12">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Título</flux:label>
                                <x-help.tooltip content="{{ config('help.info_cards.title') }}" />
                            </div>
                            <flux:input wire:model="title" placeholder="Material de apoyo" />
                        </flux:field>
                        @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="col-span-12">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Descripción</flux:label>
                                <x-help.tooltip content="{{ config('help.info_cards.description') }}" />
                            </div>
                            <flux:textarea wire:model="description" placeholder="Descripción del elemento..." rows="3" />
                        </flux:field>
                        @error('description') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                    </div>

                        <!-- Opciones de formato de texto (colapsable) -->
                        <div class="col-span-12" x-data="{ showTextFormat: false }">
                            <button @click="showTextFormat = !showTextFormat" 
                                    type="button"
                                    class="flex items-center justify-between w-full p-3 text-sm font-medium text-left text-gray-700 dark:text-gray-300 bg-gray-50 dark:bg-zinc-700 rounded-lg hover:bg-gray-100 dark:hover:bg-zinc-600 transition-colors">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                    </svg>
                                    Opciones de formato de texto
                                </span>
                                <svg class="w-4 h-4 transition-transform" :class="showTextFormat ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div x-show="showTextFormat" x-transition class="mt-4 space-y-4 border rounded-lg p-4 bg-white dark:bg-zinc-800">
                                <!-- Formato del título -->
                                <div class="border-b pb-4">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">📝 Formato del título</h4>
                                    
                                    <div class="grid grid-cols-6 gap-3">
                                        <!-- Tamaño del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Tamaño</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_size') }}" />
                                                </div>
                                                <flux:select wire:model.live="titleSize">
                                                    <option value="xs">Extra pequeño</option>
                                                    <option value="sm">Pequeño</option>
                                                    <option value="base">Normal</option>
                                                    <option value="lg">Grande</option>
                                                    <option value="xl">Extra grande</option>
                                                    <option value="2xl">2X grande</option>
                                                    <option value="3xl">3X grande</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Peso del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Peso</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_weight') }}" />
                                                </div>
                                                <flux:select wire:model.live="titleWeight">
                                                    <option value="normal">Normal</option>
                                                    <option value="medium">Medio</option>
                                                    <option value="semibold">Semi-negrita</option>
                                                    <option value="bold">Negrita</option>
                                                    <option value="extrabold">Extra-negrita</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Alineación del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Alineación</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_align') }}" />
                                                </div>
                                                <flux:select wire:model.live="titleAlign">
                                                    <option value="left">Izquierda</option>
                                                    <option value="center">Centro</option>
                                                    <option value="right">Derecha</option>
                                                    <option value="justify">Justificado</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Estilo del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Estilo</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_style') }}" />
                                                </div>
                                                <flux:select wire:model.live="titleStyle">
                                                    <option value="normal">Normal</option>
                                                    <option value="italic">Cursiva</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Decoración del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Decoración</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_decoration') }}" />
                                                </div>
                                                <flux:select wire:model.live="titleDecoration">
                                                    <option value="none">Ninguna</option>
                                                    <option value="underline">Subrayado</option>
                                                    <option value="overline">Línea superior</option>
                                                    <option value="line-through">Tachado</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Color del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Color del título</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_color') }}" />
                                                </div>
                                                <div class="flex gap-2 items-center">
                                                    <input type="color" wire:model.live="titleColor" class="w-10 h-8 border rounded cursor-pointer">
                                                    <flux:input wire:model.live="titleColor" placeholder="#04324d" class="flex-1 text-xs" />
                                                </div>
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hipervínculo del título -->
                                <div class="border-b pb-4">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">🔗 Hipervínculo del título</h4>
                                    
                                    <div class="grid grid-cols-6 gap-3">
                                        <!-- URL del título -->
                                        <div class="col-span-4">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>URL (opcional)</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_url') }}" />
                                                </div>
                                                <flux:input wire:model.live="titleLink" 
                                                           placeholder="https://ejemplo.com o /ruta/interna" 
                                                           class="text-sm" />
                                                @error('titleLink') 
                                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                                @enderror
                                            </flux:field>
                                        </div>

                                        <!-- Target del título -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Abrir en</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.title_target') }}" />
                                                </div>
                                                <flux:select wire:model.live="titleLinkTarget">
                                                    <option value="_self">Misma ventana</option>
                                                    <option value="_blank">Nueva ventana</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>

                                <!-- Formato de la descripción -->
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">📄 Formato de la descripción</h4>
                                    
                                    <div class="grid grid-cols-6 gap-3">
                                        <!-- Tamaño de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Tamaño</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_size') }}" />
                                                </div>
                                                <flux:select wire:model.live="descriptionSize">
                                                    <option value="xs">Extra pequeño</option>
                                                    <option value="sm">Pequeño</option>
                                                    <option value="base">Normal</option>
                                                    <option value="lg">Grande</option>
                                                    <option value="xl">Extra grande</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Peso de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Peso</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_weight') }}" />
                                                </div>
                                                <flux:select wire:model.live="descriptionWeight">
                                                    <option value="normal">Normal</option>
                                                    <option value="medium">Medio</option>
                                                    <option value="semibold">Semi-negrita</option>
                                                    <option value="bold">Negrita</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Alineación de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Alineación</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_align') }}" />
                                                </div>
                                                <flux:select wire:model.live="descriptionAlign">
                                                    <option value="left">Izquierda</option>
                                                    <option value="center">Centro</option>
                                                    <option value="right">Derecha</option>
                                                    <option value="justify">Justificado</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Estilo de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Estilo</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_style') }}" />
                                                </div>
                                                <flux:select wire:model.live="descriptionStyle">
                                                    <option value="normal">Normal</option>
                                                    <option value="italic">Cursiva</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Altura de línea de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Altura de línea</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_line_height') }}" />
                                                </div>
                                                <flux:select wire:model.live="descriptionLineHeight">
                                                    <option value="tight">Compacta</option>
                                                    <option value="snug">Ajustada</option>
                                                    <option value="normal">Normal</option>
                                                    <option value="relaxed">Relajada</option>
                                                    <option value="loose">Espaciada</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Color de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Color de la descripción</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_color') }}" />
                                                </div>
                                                <div class="flex gap-2 items-center">
                                                    <input type="color" wire:model.live="descriptionColor" class="w-10 h-8 border rounded cursor-pointer">
                                                    <flux:input wire:model.live="descriptionColor" placeholder="#374151" class="flex-1 text-xs" />
                                                </div>
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hipervínculo de la descripción -->
                                <div class="border-b pb-4">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">🔗 Hipervínculo de la descripción</h4>
                                    
                                    <div class="grid grid-cols-6 gap-3">
                                        <!-- URL de la descripción -->
                                        <div class="col-span-4">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>URL (opcional)</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_url') }}" />
                                                </div>
                                                <flux:input wire:model.live="descriptionLink" 
                                                           placeholder="https://ejemplo.com o /ruta/interna" 
                                                           class="text-sm" />
                                                @error('descriptionLink') 
                                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                                @enderror
                                            </flux:field>
                                        </div>

                                        <!-- Target de la descripción -->
                                        <div class="col-span-2">
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Abrir en</flux:label>
                                                    <x-help.tooltip content="{{ config('help.info_cards.description_target') }}" />
                                                </div>
                                                <flux:select wire:model.live="descriptionLinkTarget">
                                                    <option value="_self">Misma ventana</option>
                                                    <option value="_blank">Nueva ventana</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vista previa del formato -->
                                <div class="border-t pt-4">
                                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">👁️ Vista previa del formato</h4>
                                    <div class="border rounded-lg p-4 bg-gray-50 dark:bg-zinc-700">
                                        <div class="flex items-start gap-4">
                                            <!-- Círculo con número o ícono -->
                                            <div class="flex-shrink-0">
                                                <div class="w-8 h-8 rounded-full font-bold text-sm"
                                                     style="background-color: {{ $bgColor }}; color: {{ $textColor }}; display: flex; justify-content: center; align-items: center;">
                                                    @if(!empty($number))
                                                        {{ $number }}
                                                    @elseif($selectedZajunaIcon)
                                                        <i class="{{ $selectedZajunaIcon }}" 
                                                           style="font-size: 16px; color: {{ $textColor }}; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                                    @else
                                                        1
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <!-- Contenido de texto con formato aplicado -->
                                            <div class="flex-1 min-w-0">
                                                <p class="mb-1"
                                                   style="font-size: {{ $titleSize === 'xs' ? '0.75rem' : ($titleSize === 'sm' ? '0.875rem' : ($titleSize === 'base' ? '1rem' : ($titleSize === 'lg' ? '1.125rem' : ($titleSize === 'xl' ? '1.25rem' : ($titleSize === '2xl' ? '1.5rem' : '1.875rem'))))) }}; 
                                                          font-weight: {{ $titleWeight === 'normal' ? '400' : ($titleWeight === 'medium' ? '500' : ($titleWeight === 'semibold' ? '600' : ($titleWeight === 'bold' ? '700' : '800'))) }}; 
                                                          text-align: {{ $titleAlign }}; 
                                                          font-style: {{ $titleStyle }}; 
                                                          color: {{ $titleColor }}; 
                                                          text-decoration: {{ $titleDecoration }};">
                                                    @if($titleLink)
                                                        <a href="{{ $titleLink }}" target="{{ $titleLinkTarget }}" 
                                                           class="hover:opacity-75 transition-all duration-200 hover:underline flex items-center gap-1 cursor-pointer"
                                                           style="color: {{ $titleColor }};">
                                                            <span>{{ $title ?: 'Material de apoyo' }}:</span>
                                                            <svg class="w-3 h-3 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                            </svg>
                                                        </a>
                                                    @else
                                                        <span>{{ $title ?: 'Material de apoyo' }}:</span>
                                                    @endif
                                                </p>
                                                <p style="font-size: {{ $descriptionSize === 'xs' ? '0.75rem' : ($descriptionSize === 'sm' ? '0.875rem' : ($descriptionSize === 'base' ? '1rem' : ($descriptionSize === 'lg' ? '1.125rem' : '1.25rem'))) }}; 
                                                          font-weight: {{ $descriptionWeight === 'normal' ? '400' : ($descriptionWeight === 'medium' ? '500' : ($descriptionWeight === 'semibold' ? '600' : '700')) }}; 
                                                          text-align: Captura de pantalla de 2025-10-20 11-41-45{{ $descriptionAlign }}; 
                                                          font-style: {{ $descriptionStyle }}; 
                                                          color: {{ $descriptionColor }}; 
                                                          line-height: {{ $descriptionLineHeight === 'tight' ? '1.25' : ($descriptionLineHeight === 'snug' ? '1.375' : ($descriptionLineHeight === 'normal' ? '1.5' : ($descriptionLineHeight === 'relaxed' ? '1.625' : '1.75'))) }};">
                                                    @if($descriptionLink)
                                                        <a href="{{ $descriptionLink }}" target="{{ $descriptionLinkTarget }}" 
                                                           class="hover:opacity-75 transition-all duration-200 hover:underline flex items-start gap-1 cursor-pointer"
                                                           style="color: {{ $descriptionColor }};">
                                                            <span>{{ $description ?: 'son las cartillas digitales e impresas en las que se encuentra el contenido técnico para fortalecer las competencias de cada programa de formación.' }}</span>
                                                            <svg class="w-3 h-3 flex-shrink-0 mt-0.5 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                            </svg>
                                                        </a>
                                                    @else
                                                        {{ $description ?: 'son las cartillas digitales e impresas en las que se encuentra el contenido técnico para fortalecer las competencias de cada programa de formación.' }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>

                    <!-- Configuración de colores -->
                    <div class="col-span-12">
                        <div class="border rounded-lg p-4 bg-gray-50 dark:bg-zinc-700">
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">🎨 Configuración de colores</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-4">
                                <!-- Color del círculo -->
                                <div class="flex flex-col items-center text-center space-y-3">
                                    <div class="flex items-center gap-2">
                                        <flux:label class="text-sm font-medium text-gray-700 dark:text-gray-300 min-h-[20px] flex items-center">
                                            Color del círculo
                                        </flux:label>
                                        <x-help.tooltip content="{{ config('help.info_cards.bg_color') }}" />
                                    </div>
                                    <div class="w-full max-w-[140px]">
                                        <div class="flex flex-col items-center space-y-2">
                                            <input type="color" wire:model.live="bgColor" 
                                                   class="w-12 h-12 border-2 border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer shadow-sm hover:shadow-md transition-shadow">
                                            <flux:input wire:model.live="bgColor" placeholder="#22c55e" 
                                                       class="w-full text-xs text-center font-mono" />
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Color del texto -->
                                <div class="flex flex-col items-center text-center space-y-3">
                                    <div class="flex items-center gap-2">
                                        <flux:label class="text-sm font-medium text-gray-700 dark:text-gray-300 min-h-[20px] flex items-center">
                                            Color del texto
                                        </flux:label>
                                        <x-help.tooltip content="{{ config('help.info_cards.text_color') }}" />
                                    </div>
                                    <div class="w-full max-w-[140px]">
                                        <div class="flex flex-col items-center space-y-2">
                                            <input type="color" wire:model.live="textColor" 
                                                   class="w-12 h-12 border-2 border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer shadow-sm hover:shadow-md transition-shadow">
                                            <flux:input wire:model.live="textColor" placeholder="#ffffff" 
                                                       class="w-full text-xs text-center font-mono" />
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Color de fondo -->
                                <div class="flex flex-col items-center text-center space-y-3">
                                    <div class="flex items-center gap-2">
                                        <flux:label class="text-sm font-medium text-gray-700 dark:text-gray-300 min-h-[20px] flex items-center">
                                            Color de fondo
                                        </flux:label>
                                        <x-help.tooltip content="{{ config('help.info_cards.background_color') }}" />
                                    </div>
                                    <div class="w-full max-w-[140px]">
                                        <div class="flex flex-col items-center space-y-2">
                                            <input type="color" wire:model.live="backgroundColor" 
                                                   class="w-12 h-12 border-2 border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer shadow-sm hover:shadow-md transition-shadow">
                                            <flux:input wire:model.live="backgroundColor" placeholder="#f3f4f6" 
                                                       class="w-full text-xs text-center font-mono" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12">
                        @if($editingIndex !== null)
                            <flux:button wire:click="updateItem" variant="primary" class="w-full">
                                Actualizar elemento
                            </flux:button>
                        @else
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                Añadir elemento
                            </flux:button>
                        @endif
                    </div>
                </div>

                <!-- Presets de colores populares -->
                <div class="mt-4">
                    <flux:text class="text-sm text-gray-600 dark:text-gray-400 mb-2">Presets populares:</flux:text>
                    <div class="flex gap-2 flex-wrap">
                        <button type="button" wire:click="applyColorPreset('green')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #22c55e;" title="Verde - Aplica colores coordinados"></button>
                        <button type="button" wire:click="applyColorPreset('blue')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #3b82f6;" title="Azul - Aplica colores coordinados"></button>
                        <button type="button" wire:click="applyColorPreset('red')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #ef4444;" title="Rojo - Aplica colores coordinados"></button>
                        <button type="button" wire:click="applyColorPreset('orange')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #f59e0b;" title="Naranja - Aplica colores coordinados"></button>
                        <button type="button" wire:click="applyColorPreset('purple')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #8b5cf6;" title="Púrpura - Aplica colores coordinados"></button>
                        <button type="button" wire:click="applyColorPreset('cyan')" class="w-8 h-8 rounded-full border-2 border-gray-300" style="background-color: #06b6d4;" title="Cian - Aplica colores coordinados"></button>
                    </div>
                    <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Los presets aplican colores coordinados a todos los campos: círculo, texto y fondo.
                    </flux:text>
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
                                                x-bind:max="parentColumns" />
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
                    <div class="mt-4">
                        <flux:field>
                            <div class="flex items-center gap-2">
                                <flux:label>Padding del contenedor</flux:label>
                                <x-help.tooltip content="Define el espaciado interno del contenedor de la vista previa" />
                            </div>
                            <flux:input 
                                wire:model.live="content.padding" 
                                placeholder="10px" 
                                class="text-sm" />
                        </flux:field>
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Define el espaciado interno del contenedor. Ejemplos: 10px, 1rem, 2em
                        </flux:text>
                    </div>
                    <div class="mt-2">
                        <flux:button wire:click="updateColspan" variant="ghost" size="sm">
                            Actualizar ancho
                        </flux:button>
                    </div>
                </div>
            </div>

            <!-- Lista de elementos InfoCard -->
            @if(count($content['items'] ?? []) > 0)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Elementos InfoCard ({{ count($content['items']) }})</flux:heading>
                    
                    <div class="mt-4 space-y-3">
                        @foreach($content['items'] as $index => $item)
                            <div class="border rounded-lg p-4 bg-white dark:bg-zinc-900 dark:border-zinc-700 shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                    <!-- Círculo con número/ícono -->
                                    <div class="flex-shrink-0 self-start sm:self-center">
                                        <div class="w-12 h-12 rounded-full font-bold text-sm shadow-md"
                                             style="background-color: {{ $item['bgColor'] ?? '#22c55e' }}; color: {{ $item['textColor'] ?? '#ffffff' }}; display: flex; justify-content: center; align-items: center;">
                                            @if(!empty($item['number']))
                                                {{ $item['number'] }}
                                            @elseif(!empty($item['selectedZajunaIcon']))
                                                <i class="{{ $item['selectedZajunaIcon'] }}" 
                                                   style="font-size: 16px; color: {{ $item['textColor'] ?? '#ffffff' }}; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                            @else
                                                1
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Contenido del texto -->
                                    <div class="flex-grow min-w-0">
                                        <h4 class="text-sm font-semibold text-zinc-900 dark:text-white mb-1 break-words">
                                            {{ $item['title'] ?? 'Sin título' }}
                                        </h4>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400 break-words leading-relaxed">
                                            {{ \Illuminate\Support\Str::limit($item['description'] ?? 'Sin descripción', 80) }}
                                        </p>
                                    </div>
                                    
                                    <!-- Botones de acción -->
                                    <div class="flex-shrink-0">
                                        <div class="flex flex-row sm:flex-col lg:flex-row gap-1">
                                            @if($index > 0)
                                                <flux:button wire:click="moveItemUp({{ $index }})" variant="ghost" size="xs" title="Mover arriba">
                                                    <flux:icon name="chevron-up" class="w-3 h-3" />
                                                </flux:button>
                                            @endif
                                            
                                            @if($index < count($content['items']) - 1)
                                                <flux:button wire:click="moveItemDown({{ $index }})" variant="ghost" size="xs" title="Mover abajo">
                                                    <flux:icon name="chevron-down" class="w-3 h-3" />
                                                </flux:button>
                                            @endif
                                            
                                            <flux:button wire:click="editItem({{ $index }})" variant="ghost" size="xs" title="Editar">
                                                <flux:icon name="pencil" class="w-3 h-3" />
                                            </flux:button>
                                            
                                            <flux:button wire:click="removeItem({{ $index }})" variant="ghost" size="xs" title="Eliminar">
                                                <flux:icon name="trash" class="w-3 h-3 text-red-500" />
                                            </flux:button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Acciones -->
            <div class="flex justify-between">
                <flux:button wire:click="resetToDefaults" variant="ghost" size="sm">
                    Restaurar valores por defecto
                </flux:button>
                
                <div class="flex gap-2 items-center">
                    <div class="text-sm flex items-center {{ $hasChanges ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-400 dark:text-zinc-500' }}">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ $hasChanges ? 'Hay cambios pendientes' : 'Sin cambios' }}</span>
                    </div>
                    <flux:button wire:click="saveChanges" variant="primary" size="sm" :disabled="!$hasChanges">
                        Guardar cambios
                    </flux:button>
                </div>
            </div>
            
            <!-- Selector de íconos Zajuna -->
            @if($showZajunaIcons)
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <div class="flex justify-between items-center mb-3">
                        <flux:heading size="sm">Seleccionar ícono Zajuna ({{ count($availableZajunaIcons) }} disponibles)</flux:heading>
                        <flux:button wire:click="$toggle('showZajunaIcons')" variant="ghost" size="sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </flux:button>
                    </div>
                    
                    <div class="max-h-80 overflow-y-auto">
                        <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-4">
                            @foreach($availableZajunaIcons as $iconClass)
                                <button type="button"
                                        wire:click="selectZajunaIcon('{{ $iconClass }}')" 
                                        class="group w-full min-h-[100px] p-3 rounded-lg border-2 transition-all duration-200 
                                               hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:scale-105
                                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                               @if($selectedZajunaIcon === $iconClass) border-blue-500 bg-blue-100 dark:bg-blue-900/40 scale-105 @else border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 @endif">
                                    <div class="flex flex-col items-center justify-center gap-2 h-full">
                                        <div class="flex-shrink-0">
                                            <i class="{{ $iconClass }} transition-colors duration-200
                                                       text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 
                                                       @if($selectedZajunaIcon === $iconClass) text-blue-600 dark:text-blue-400 @endif" 
                                               style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        </div>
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
                                        <span class="text-xs text-center font-medium transition-colors duration-200 leading-tight break-words w-full
                                                     text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 
                                                     @if($selectedZajunaIcon === $iconClass) text-blue-600 dark:text-blue-400 @endif"
                                              style="word-break: break-word; hyphens: auto; line-height: 1.2;">
                                            {{ $translatedName }}
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                        Estos íconos se cargan desde la fuente personalizada de Zajuna. Haz clic en cualquier parte del recuadro para seleccionar el ícono.
                    </div>
                </div>
            @endif
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements> 