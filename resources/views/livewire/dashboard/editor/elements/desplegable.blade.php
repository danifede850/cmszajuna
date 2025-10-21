<div class="col-span-{{ $content['colspan'] ?? 1 }}">
<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'chevron-down'" :noColspan="true">
    @if (count($content['items'] ?? []) > 0)
        <div class="space-y-2">
            @foreach ($content['items'] as $item)
                @if(($item['visible'] ?? true))
                <div class="p-4" x-data="{ open: false }">
                    <div class="flex items-center justify-between cursor-pointer p-3 rounded-xl border transition-all duration-300"
                        style="
                            background-color: white;
                            color: #04324d;
                            border-color: #39a900;
                        "
                        :style="open ? `
                            background-color: {{ $content['hoverBackgroundColor'] ?? '#39a900' }};
                            color: {{ $content['hoverTextColor'] ?? '#ffffff' }};
                            border-color: {{ $content['hoverBorderColor'] ?? '#39a900' }};
                        ` : ''"
                        @click="open = !open">
                        <h3 class="font-medium">{{ $item['title'] ?? 'Título del desplegable' }}</h3>
                        <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white border border-[#39a900]"
                            :class="{'bg-white': open, 'text-[#39a900]': open, 'rotate-180': open}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="transition-transform duration-300">
                                <polyline points="18 15 12 9 6 15"></polyline>
                            </svg>
                        </div>
                    </div>

                    <!-- Banner SNIES visible solo cuando está abierto y es tecnólogo -->
                    <div x-show="open">
                        @if(!empty($item['tipoFormacion']) && $item['tipoFormacion'] === 'tecnólogo' && !empty($item['sniesCode']))
                            <div class="mb-4 mt-4 p-2 border-t border-b border-[#39a900] bg-gray-100">
                                <p class="text-[#04324d] font-bold text-center">Código SNIES: {{ $item['sniesCode'] }}</p>
                                <p class="text-[#04324d] text-xs text-center mt-1">Sistema Nacional de Información de la Educación Superior</p>
                            </div>
                        @endif
                    </div>

                    <div x-show="open" x-transition style="display: none;" class="bg-white 
                    border border-[#39a900] rounded-lg mt-3 p-6">
                        <div class="space-y-4">
                            <!-- Enlaces en la parte inferior -->
                            <div class="space-y-3 mt-2">
                                @if(!empty($item['pdfUrl']))
                                <div class="flex items-center gap-3 pr-[17px]">
                                    <a href="{{ $item['pdfUrl'] }}" target="_blank"
                                        class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3 pr-[17px]">
                                        Ver PDF
                                        @if(!empty($item['pdfImage']))
                                            <img src="{{ $item['pdfImage'] }}" alt="Icono PDF" class="w-5 h-5 object-cover rounded">
                                        @elseif(!empty($item['pdfIcon']))
                                            <i class="{{ $item['pdfIcon'] }} text-[#04324d]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        @else
                                            <flux:icon name="scroll-text" class="w-5 h-5" />
                                        @endif
                                    </a>
                                </div>
                                @endif

                                @if(!empty($item['videoUrl']))
                                <div class="flex items-center gap-3 pr-[17px]">
                                    <a href="{{ $item['videoUrl'] }}" target="_blank"
                                        class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3 pr-[17px]">
                                        Ver Video
                                        @if(!empty($item['videoImage']))
                                            <img src="{{ $item['videoImage'] }}" alt="Icono Video" class="w-5 h-5 object-cover rounded">
                                        @elseif(!empty($item['videoIcon']))
                                            <i class="{{ $item['videoIcon'] }} text-[#04324d]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        @else
                                            <flux:icon name="youtube" class="w-5 h-5" />
                                        @endif
                                    </a>
                                </div>
                                @endif

                                @if(isset($item['showOfferButton']) && $item['showOfferButton'])
                                <div class="flex items-center gap-3 pr-[17px]">
                                    <a href="{{ $item['offerUrl'] ?? '#' }}" target="_blank"
                                        class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3 pr-[17px]">
                                        {{ $item['offerText'] ?? 'Ver oferta' }}
                                        @if(!empty($item['offerImage']))
                                            <img src="{{ $item['offerImage'] }}" alt="Icono Oferta" class="w-5 h-5 object-cover rounded">
                                        @elseif(!empty($item['offerIcon']))
                                            <i class="{{ $item['offerIcon'] }} text-[#39a900]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        @else
                                            <div class="flex items-center justify-center w-5 h-5">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                                    fill="none" stroke="#39a900" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10" />
                                                    <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                                    <line x1="9" y1="9" x2="9.01" y2="9" />
                                                    <line x1="15" y1="9" x2="15.01" y2="9" />
                                                </svg>
                                            </div>
                                        @endif
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="w-full min-h-[200px] flex flex-col items-center justify-center bg-zinc-100 dark:bg-zinc-800 rounded-lg border-2 border-dashed border-zinc-300 dark:border-zinc-600">
            <div class="text-zinc-400 dark:text-zinc-500 mb-2">
                <flux:icon name="chevron-down" class="w-12 h-12" />
            </div>
            <flux:text class="text-zinc-500 dark:text-zinc-400">No hay desplegables</flux:text>
            <flux:text class="text-xs text-zinc-400 dark:text-zinc-500 mt-1">Haga clic en el icono de editar para agregar desplegables</flux:text>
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
            <div class="space-y-6" wire:key="desplegable-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Desplegables</flux:heading>
                    <flux:text class="mt-2">Gestiona los desplegables.</flux:text>
                </div>

                <!-- Añadir nuevo desplegable -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nuevo desplegable</flux:heading>
                    
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-12">
                            <div class="flex items-start gap-2 ">
                                <flux:field class="flex-1">
                                    <flux:label>Título</flux:label>
                                    <flux:input wire:model="title" placeholder="Título del desplegable" />
                                    @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                </flux:field>
                                <x-help.tooltip content="{{ config('help.desplegables.item_title') }}" />
                            </div>
                        </div>

                        <div class="col-span-12">
                            <flux:field>
                                <div class="flex items-center gap-2">
                                    <flux:label>Tipo de Formación</flux:label>
                                    <x-help.tooltip content="{{ config('help.desplegables.tipo_formacion') }}" />
                                </div>
                                <flux:select wire:model.live="tipoFormacion">
                                    <option value="">Seleccionar tipo</option>
                                    <option value="tecnólogo">Tecnólogo</option>
                                    <option value="técnico">Técnico</option>
                                </flux:select>
                                @error('tipoFormacion') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </flux:field>
                        </div>

                            <div class="col-span-12">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Especialización Personalizada (Opcional)</flux:label>
                                        <x-help.tooltip content="{{ config('help.desplegables.especializacion') }}" />
                                    </div>
                                    <flux:input wire:model.live="especializacionPersonalizada" placeholder="Ej: Especialización en Marketing Digital, Diplomado en Gestión, etc." />
                                    <flux:text class="text-xs text-gray-500 mt-1">
                                        Si necesitas un tipo de formación diferente, escríbelo aquí. Se mostrará en lugar del tipo seleccionado arriba.
                                    </flux:text>
                                </flux:field>
                            </div>

                        <!-- Campos adicionales para especializaciones personalizadas -->
                        @if(!empty($especializacionPersonalizada))
                            <div class="col-span-12 border-t pt-4 mt-4">
                                <flux:heading size="sm" class="text-blue-600 dark:text-blue-400 mb-4">
                                    📚 Configuración adicional para "{{ $especializacionPersonalizada }}"
                                </flux:heading>
                                
                                <div class="grid grid-cols-4 gap-4 p-4">
                                    <!-- Duración del programa -->
                                    <div class="col-span-6">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Duración del programa</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.duracion') }}" />
                                            </div>
                                            <flux:input wire:model.live="duracionPrograma" placeholder="Ej: 6 meses, 1 año, 2 semestres" />
                                            <flux:text class="text-xs text-gray-500 mt-1">
                                                Duración total del programa de formación
                                            </flux:text>
                                        </flux:field>
                                    </div>

                                    <!-- Modalidad -->
                                    <div class="col-span-6">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Modalidad</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.modalidad') }}" />
                                            </div>
                                            <flux:select wire:model.live="modalidad">
                                                <option value="">Seleccionar modalidad</option>
                                                <option value="presencial">Presencial</option>
                                                <option value="virtual">Virtual</option>
                                                <option value="distancia">A Distancia</option>
                                            </flux:select>
                                        </flux:field>
                                    </div>

                                    <!-- Nivel académico -->
                                    <div class="col-span-6">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Nivel académico</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.nivel_academico') }}" />
                                            </div>
                                            <flux:select wire:model.live="nivelAcademico">
                                                <option value="">Seleccionar nivel</option>
                                                <option value="pregrado">Complementaria Virtual</option>
                                                <option value="posgrado">Operario</option>
                                                <option value="especializacion">Profundización Técnica</option>
                                                <option value="maestria">Auxiliar</option>
                                            </flux:select>
                                        </flux:field>
                                    </div>

                                    <!-- Código del programa -->
                                    <div class="col-span-6">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Código del programa</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.codigo_programa') }}" />
                                            </div>
                                            <flux:input wire:model.live="codigoPrograma" placeholder="Ej: ESP-MKT-001, DIP-GES-2024" />
                                            <flux:text class="text-xs text-gray-500 mt-1">
                                                Código interno del programa (opcional)
                                            </flux:text>
                                        </flux:field>
                                    </div>

                                    <!-- Requisitos de ingreso -->
                                    <div class="col-span-12">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Requisitos de ingreso</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.requisitos') }}" />
                                            </div>
                                            <flux:textarea wire:model.live="requisitosIngreso" placeholder="Ej: Título de pregrado, experiencia laboral mínima, etc." rows="3" />
                                            <flux:text class="text-xs text-gray-500 mt-1">
                                                Describe los requisitos necesarios para ingresar al programa
                                            </flux:text>
                                        </flux:field>
                                    </div>

                                    <!-- Objetivos del programa -->
                                    <div class="col-span-12">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>Objetivos del programa</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.objetivos') }}" />
                                            </div>
                                            <flux:textarea wire:model.live="objetivosPrograma" placeholder="Ej: Formar profesionales capaces de..." rows="3" />
                                            <flux:text class="text-xs text-gray-500 mt-1">
                                                Describe los objetivos principales del programa
                                            </flux:text>
                                        </flux:field>
                                    </div>

                                    <!-- Campo adicional para URL de información -->
                                    <div class="col-span-12">
                                        <flux:field>
                                            <div class="flex items-center gap-2">
                                                <flux:label>URL de información adicional</flux:label>
                                                <x-help.tooltip content="{{ config('help.desplegables.info_url') }}" />
                                            </div>
                                            <flux:input wire:model.live="urlInformacionAdicional" placeholder="https://ejemplo.com/informacion-programa" />
                                            <flux:text class="text-xs text-gray-500 mt-1">
                                                Enlace a página con información detallada del programa
                                            </flux:text>
                                        </flux:field>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($tipoFormacion === 'tecnólogo')
                            <div class="col-span-12">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Código SNIES (Sistema Nacional de Información de la Educación Superior)</flux:label>
                                        <x-help.tooltip content="{{ config('help.desplegables.codigo_programa') }}" />
                                    </div>
                                    <flux:input placeholder="Ej: 110731" wire:model="sniesCode" />
                                    <flux:text class="text-xs text-gray-500 mt-1">
                                        Código único que identifica el programa en el sistema nacional de educación superior
                                    </flux:text>
                                </flux:field>
                            </div>
                        @endif

                        <div class="col-span-12">
                            <flux:field>
                                <div class="flex items-center gap-2">
                                    <flux:label>URL del PDF</flux:label>
                                    <x-help.tooltip content="URL o ruta del archivo PDF con información del programa" />
                                </div>
                                <flux:input wire:model="pdfUrl" placeholder="URL o ruta al archivo PDF" />
                                @error('pdfUrl') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                <flux:text class="text-xs text-gray-500">Introduce la URL o ruta al archivo PDF desde el gestor de archivos</flux:text>
                            </flux:field>
                        </div>

                        <div class="col-span-12">
                            <flux:field>
                                <div class="flex items-center gap-2">
                                    <flux:label>URL del Video</flux:label>
                                    <x-help.tooltip content="URL del video informativo sobre el programa" />
                                </div>
                                <flux:input wire:model="videoUrl" placeholder="URL al video" />
                                @error('videoUrl') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </flux:field>
                        </div>

                        <!-- Selección de iconos personalizados -->
                        <div class="col-span-12 border-t pt-4">
                            <flux:heading size="xs">Iconos personalizados</flux:heading>
                            <flux:text class="text-xs text-gray-500 mt-1">Selecciona iconos Zajuna para cada tipo de enlace</flux:text>
                            
                            <div class="grid grid-cols-3 gap-4 mt-4">
                                <!-- Icono PDF -->
                                <div class="space-y-2">
                                    <flux:text class="text-xs font-medium">Icono PDF</flux:text>
                                    @if($pdfIcon)
                                        <div class="flex items-center gap-2 p-2 bg-blue-50 border rounded">
                                            <i class="{{ $pdfIcon }}" style="font-size: 16px; font-family: 'zajunaicons' !important;"></i>
                                            <flux:button wire:click="clearPdfIcon" variant="ghost" size="xs">×</flux:button>
                                        </div>
                                    @elseif($pdfImage)
                                        <div class="flex items-center gap-2 p-2 bg-green-50 border rounded">
                                            <img src="{{ $pdfImage }}" alt="Icono PDF" class="w-4 h-4 object-cover rounded">
                                            <flux:text class="text-xs text-green-700">Del gestor</flux:text>
                                            <flux:button wire:click="clearPdfIcon" variant="ghost" size="xs">×</flux:button>
                                        </div>
                                    @endif
                                    <div class="space-y-1">
                                        <flux:button wire:click="$set('showIconSelector', 'pdf')" variant="ghost" size="sm" class="w-full text-xs">
                                            {{ $pdfIcon ? 'Cambiar Zajuna' : 'Icono Zajuna' }}
                                        </flux:button>
                                        <flux:button wire:click="openFileManager('pdf')" variant="outline" size="sm" class="w-full text-xs">
                                            {{ $pdfImage ? 'Cambiar del gestor' : 'Elegir del gestor' }}
                                        </flux:button>
                                        <div class="space-y-1">
                                            <input type="file" wire:model="uploadingPdfIcon" accept="image/*" class="hidden" id="upload-pdf-{{ $content['id'] }}">
                                            <flux:button @click="document.getElementById('upload-pdf-{{ $content['id'] }}').click()" variant="primary" size="sm" class="w-full text-xs">
                                                <flux:icon name="upload" class="w-3 h-3 mr-1" />
                                                Subir archivo
                                            </flux:button>
                                            @if($uploadingPdfIcon)
                                                <flux:button wire:click="uploadPdfIcon" variant="primary" size="sm" class="w-full text-xs bg-green-600 hover:bg-green-700">
                                                    <div wire:loading.remove wire:target="uploadPdfIcon">Confirmar subida</div>
                                                    <div wire:loading wire:target="uploadPdfIcon">Subiendo...</div>
                                                </flux:button>
                                            @endif
                                            @error('uploadingPdfIcon') 
                                                <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Icono Video -->
                                <div class="space-y-2">
                                    <flux:text class="text-xs font-medium">Icono Video</flux:text>
                                    @if($videoIcon)
                                        <div class="flex items-center gap-2 p-2 bg-blue-50 border rounded">
                                            <i class="{{ $videoIcon }}" style="font-size: 16px; font-family: 'zajunaicons' !important;"></i>
                                            <flux:button wire:click="clearVideoIcon" variant="ghost" size="xs">×</flux:button>
                                        </div>
                                    @elseif($videoImage)
                                        <div class="flex items-center gap-2 p-2 bg-green-50 border rounded">
                                            <img src="{{ $videoImage }}" alt="Icono Video" class="w-4 h-4 object-cover rounded">
                                            <flux:text class="text-xs text-green-700">Del gestor</flux:text>
                                            <flux:button wire:click="clearVideoIcon" variant="ghost" size="xs">×</flux:button>
                                        </div>
                                    @endif
                                    <div class="space-y-1">
                                        <flux:button wire:click="$set('showIconSelector', 'video')" variant="ghost" size="sm" class="w-full text-xs">
                                            {{ $videoIcon ? 'Cambiar Zajuna' : 'Icono Zajuna' }}
                                        </flux:button>
                                        <flux:button wire:click="openFileManager('video')" variant="outline" size="sm" class="w-full text-xs">
                                            {{ $videoImage ? 'Cambiar del gestor' : 'Elegir del gestor' }}
                                        </flux:button>
                                        <div class="space-y-1">
                                            <input type="file" wire:model="uploadingVideoIcon" accept="image/*" class="hidden" id="upload-video-{{ $content['id'] }}">
                                            <flux:button @click="document.getElementById('upload-video-{{ $content['id'] }}').click()" variant="primary" size="sm" class="w-full text-xs">
                                                <flux:icon name="upload" class="w-3 h-3 mr-1" />
                                                Subir archivo
                                            </flux:button>
                                            @if($uploadingVideoIcon)
                                                <flux:button wire:click="uploadVideoIcon" variant="primary" size="sm" class="w-full text-xs bg-green-600 hover:bg-green-700">
                                                    <div wire:loading.remove wire:target="uploadVideoIcon">Confirmar subida</div>
                                                    <div wire:loading wire:target="uploadVideoIcon">Subiendo...</div>
                                                </flux:button>
                                            @endif
                                            @error('uploadingVideoIcon') 
                                                <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Icono Oferta -->
                                <div class="space-y-2">
                                    <flux:text class="text-xs font-medium">Icono Oferta</flux:text>
                                    @if($offerIcon)
                                        <div class="flex items-center gap-2 p-2 bg-blue-50 border rounded">
                                            <i class="{{ $offerIcon }}" style="font-size: 16px; font-family: 'zajunaicons' !important;"></i>
                                            <flux:button wire:click="clearOfferIcon" variant="ghost" size="xs">×</flux:button>
                                        </div>
                                    @elseif($offerImage)
                                        <div class="flex items-center gap-2 p-2 bg-green-50 border rounded">
                                            <img src="{{ $offerImage }}" alt="Icono Oferta" class="w-4 h-4 object-cover rounded">
                                            <flux:text class="text-xs text-green-700">Del gestor</flux:text>
                                            <flux:button wire:click="clearOfferIcon" variant="ghost" size="xs">×</flux:button>
                                        </div>
                                    @endif
                                    <div class="space-y-1">
                                        <flux:button wire:click="$set('showIconSelector', 'offer')" variant="ghost" size="sm" class="w-full text-xs">
                                            {{ $offerIcon ? 'Cambiar Zajuna' : 'Icono Zajuna' }}
                                        </flux:button>
                                        <flux:button wire:click="openFileManager('offer')" variant="outline" size="sm" class="w-full text-xs">
                                            {{ $offerImage ? 'Cambiar del gestor' : 'Elegir del gestor' }}
                                        </flux:button>
                                        <div class="space-y-1">
                                            <input type="file" wire:model="uploadingOfferIcon" accept="image/*" class="hidden" id="upload-offer-{{ $content['id'] }}">
                                            <flux:button @click="document.getElementById('upload-offer-{{ $content['id'] }}').click()" variant="primary" size="sm" class="w-full text-xs">
                                                <flux:icon name="upload" class="w-3 h-3 mr-1" />
                                                Subir archivo
                                            </flux:button>
                                            @if($uploadingOfferIcon)
                                                <flux:button wire:click="uploadOfferIcon" variant="primary" size="sm" class="w-full text-xs bg-green-600 hover:bg-green-700">
                                                    <div wire:loading.remove wire:target="uploadOfferIcon">Confirmar subida</div>
                                                    <div wire:loading wire:target="uploadOfferIcon">Subiendo...</div>
                                                </flux:button>
                                            @endif
                                            @error('uploadingOfferIcon') 
                                                <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Personalización del hover -->
                        <div class="col-span-12 border-t pt-4">
                            <flux:heading size="xs">Colores del Hover</flux:heading>
                            <flux:text class="text-xs text-gray-500 mt-1">Personaliza los colores del hover de los botones desplegables</flux:text>
                            
                            <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                                <!-- Colores -->
                                <div class="col-span-4">
                                    <flux:field>
                                        <div class="flex items-center gap-2">
                                            <flux:label>Color de fondo (hover)</flux:label>
                                            <x-help.tooltip content="{{ config('help.desplegables.hover_bg_color') }}" />
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="color" wire:model.live="hoverBackgroundColor" class="w-8 h-8 rounded border cursor-pointer">
                                            <flux:input wire:model="hoverBackgroundColor" placeholder="#39a900" class="flex-1" />
                                        </div>
                                        @error('hoverBackgroundColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                    </flux:field>
                                </div>

                                <div class="col-span-4">
                                    <flux:field>
                                        <div class="flex items-center gap-2">
                                            <flux:label>Color de texto (hover)</flux:label>
                                            <x-help.tooltip content="{{ config('help.desplegables.hover_text_color') }}" />
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="color" wire:model.live="hoverTextColor" class="w-8 h-8 rounded border cursor-pointer">
                                            <flux:input wire:model="hoverTextColor" placeholder="#ffffff" class="flex-1" />
                                        </div>
                                        @error('hoverTextColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                    </flux:field>
                                </div>

                                <div class="col-span-4">
                                    <flux:field>
                                        <div class="flex items-center gap-2">
                                            <flux:label>Color de borde (hover)</flux:label>
                                            <x-help.tooltip content="{{ config('help.desplegables.hover_border_color') }}" />
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="color" wire:model.live="hoverBorderColor" class="w-8 h-8 rounded border cursor-pointer">
                                            <flux:input wire:model="hoverBorderColor" placeholder="#39a900" class="flex-1" />
                                        </div>
                                        @error('hoverBorderColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                    </flux:field>
                                </div>

                                <!-- Botones de acción -->
                                <div class="col-span-6 flex items-end gap-2">
                                    <flux:button wire:click="updateHoverSettings" variant="primary" size="sm" class="flex-1">
                                        <div wire:loading.remove wire:target="updateHoverSettings">Aplicar cambios</div>
                                        <div wire:loading wire:target="updateHoverSettings">Aplicando...</div>
                                    </flux:button>
                                    <flux:button wire:click="resetHoverSettings" variant="outline" size="sm">
                                        Reset
                                    </flux:button>
                                </div>

                                <!-- Vista previa del hover -->
                                <div class="col-span-12">
                                    <flux:heading size="xs">Vista previa</flux:heading>
                                    <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                                        <div class="flex items-center justify-between cursor-pointer p-3 rounded-xl border transition-all duration-300"
                                             style="
                                                background-color: white;
                                                color: #04324d;
                                                border-color: #39a900;
                                             "
                                             x-data="{ previewHover: false }"
                                             @mouseenter="previewHover = true"
                                             @mouseleave="previewHover = false"
                                             :style="previewHover ? `
                                                background-color: {{ $hoverBackgroundColor }};
                                                color: {{ $hoverTextColor }};
                                                border-color: {{ $hoverBorderColor }};
                                             ` : ''">
                                            <h3 class="font-medium">Vista previa del hover</h3>
                                            <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white border border-current">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="transition-transform duration-300">
                                                    <polyline points="18 15 12 9 6 15"></polyline>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Personalización de Especialización Personalizada -->
                        <div class="col-span-12 border-t pt-4">
                            <flux:heading size="xs">Personalización de Especialización</flux:heading>
                            <flux:text class="text-xs text-gray-500 mt-1">Personaliza los colores y títulos del banner de especialización personalizada</flux:text>
                            
                            <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                                <!-- Colores de especialización -->
                                <div class="col-span-12">
                                    <flux:heading size="xs">Colores del Banner</flux:heading>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                                        <div>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Color de borde</flux:label>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <input type="color" wire:model.live="especializacionBorderColor" class="w-8 h-8 rounded border cursor-pointer">
                                                    <flux:input wire:model="especializacionBorderColor" placeholder="#3b82f6" class="flex-1" />
                                                </div>
                                                @error('especializacionBorderColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Color de fondo</flux:label>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <input type="color" wire:model.live="especializacionBackgroundColor" class="w-8 h-8 rounded border cursor-pointer">
                                                    <flux:input wire:model="especializacionBackgroundColor" placeholder="#eff6ff" class="flex-1" />
                                                </div>
                                                @error('especializacionBackgroundColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Color de texto</flux:label>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <input type="color" wire:model.live="especializacionTextColor" class="w-8 h-8 rounded border cursor-pointer">
                                                    <flux:input wire:model="especializacionTextColor" placeholder="#1e40af" class="flex-1" />
                                                </div>
                                                @error('especializacionTextColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <div class="flex items-center gap-2">
                                                    <flux:label>Color de iconos</flux:label>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <input type="color" wire:model.live="especializacionIconColor" class="w-8 h-8 rounded border cursor-pointer">
                                                    <flux:input wire:model="especializacionIconColor" placeholder="#2563eb" class="flex-1" />
                                                </div>
                                                @error('especializacionIconColor') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>

                                <!-- Títulos personalizables -->
                                <div class="col-span-12">
                                    <flux:heading size="xs">Títulos de Campos</flux:heading>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                        <div>
                                            <flux:field>
                                                <flux:label>Título "Duración"</flux:label>
                                                <flux:input wire:model="tituloDuracion" placeholder="Duración" />
                                                @error('tituloDuracion') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <flux:label>Título "Modalidad"</flux:label>
                                                <flux:input wire:model="tituloModalidad" placeholder="Modalidad" />
                                                @error('tituloModalidad') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <flux:label>Título "Nivel"</flux:label>
                                                <flux:input wire:model="tituloNivel" placeholder="Nivel" />
                                                @error('tituloNivel') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <flux:label>Título "Código"</flux:label>
                                                <flux:input wire:model="tituloCodigo" placeholder="Código" />
                                                @error('tituloCodigo') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <flux:label>Título "Requisitos de ingreso"</flux:label>
                                                <flux:input wire:model="tituloRequisitos" placeholder="Requisitos de ingreso" />
                                                @error('tituloRequisitos') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div>
                                            <flux:field>
                                                <flux:label>Título "Objetivos del programa"</flux:label>
                                                <flux:input wire:model="tituloObjetivos" placeholder="Objetivos del programa" />
                                                @error('tituloObjetivos') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>

                                        <div class="md:col-span-2">
                                            <flux:field>
                                                <flux:label>Título "Más información"</flux:label>
                                                <flux:input wire:model="tituloMasInformacion" placeholder="Más información" />
                                                @error('tituloMasInformacion') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>

                                <!-- Botones de acción -->
                                <div class="col-span-6 flex items-end gap-2">
                                    <flux:button wire:click="updateEspecializacionSettings" variant="primary" size="sm" class="flex-1">
                                        <div wire:loading.remove wire:target="updateEspecializacionSettings">Aplicar cambios</div>
                                        <div wire:loading wire:target="updateEspecializacionSettings">Aplicando...</div>
                                    </flux:button>
                                    <flux:button wire:click="resetEspecializacionSettings" variant="outline" size="sm">
                                        Reset
                                    </flux:button>
                                </div>

                                <!-- Vista previa de especialización -->
                                <div class="col-span-12">
                                    <flux:heading size="xs">Vista previa del banner</flux:heading>
                                    <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                                        <div class="p-3 border rounded-lg" 
                                             style="
                                                background-color: {{ $especializacionBackgroundColor }};
                                                border-color: {{ $especializacionBorderColor }};
                                             ">
                                            <p class="font-medium text-center text-lg" style="color: {{ $especializacionTextColor }};">Especialización Personalizada</p>
                                            
                                            <div class="mt-3 space-y-2">
                                                <div class="flex items-center justify-center text-sm">
                                                    <svg class="w-4 h-4 mr-2" style="color: {{ $especializacionIconColor }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <span class="font-medium" style="color: {{ $especializacionTextColor }};">{{ $tituloDuracion }}: 6 meses</span>
                                                </div>
                                                
                                                <div class="flex items-center justify-center text-sm">
                                                    <svg class="w-4 h-4 mr-2" style="color: {{ $especializacionIconColor }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                    </svg>
                                                    <span class="font-medium" style="color: {{ $especializacionTextColor }};">{{ $tituloModalidad }}: Virtual</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-span-12 border-t pt-4">
                            <flux:field>
                                <div class="flex items-center gap-2">
                                    <flux:label>Botón de oferta</flux:label>
                                    <x-help.tooltip content="{{ config('help.desplegables.show_offer_button') }}" />
                                </div>
                                <flux:checkbox label="Mostrar botón de oferta" wire:model="showOfferButton" />
                            </flux:field>

                            <div class="space-y-4 mt-4" x-show="$wire.showOfferButton">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Texto del botón</flux:label>
                                        <x-help.tooltip content="Texto que aparecerá en el botón de oferta" />
                                    </div>
                                    <flux:input wire:model="offerText" placeholder="Por ejemplo: Ver oferta" />
                                </flux:field>
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>URL del enlace</flux:label>
                                        <x-help.tooltip content="{{ config('help.desplegables.info_url') }}" />
                                    </div>
                                    <flux:input wire:model="offerUrl" placeholder="URL de destino al hacer clic" />
                                </flux:field>
                            </div>
                        </div>

                        <div class="col-span-12 border-t pt-4">
                            <flux:field>
                                <div class="flex items-center gap-2">
                                    <flux:label>Visibilidad</flux:label>
                                    <x-help.tooltip content="{{ config('help.desplegables.visibility') }}" />
                                </div>
                                <flux:checkbox label="Mostrar este elemento al público" wire:model="visible" />
                                <flux:text class="text-xs text-gray-500 mt-1">Si está desactivado, el elemento estará oculto pero se mantendrá guardado para reactivarlo más tarde</flux:text>
                            </flux:field>
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addItem" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addItem">Añadir desplegable</div>
                                <div wire:loading wire:target="addItem">Procesando...</div>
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



                <!-- Edición de desplegable -->
                @if($editingIndex !== null)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Editando desplegable #{{ $editingIndex + 1 }}</flux:heading>
                        
                        <div class="">
                            <div class="col-span-12">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Título</flux:label>
                                        <x-help.tooltip content="{{ config('help.desplegables.item_title') }}" />
                                    </div>
                                    <flux:input wire:model="title" placeholder="Título del desplegable" />
                                </flux:field>
                                @error('title') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El título es obligatorio' }}</span> @enderror
                            </div>

                            <div class="col-span-12">
                                <flux:field>
                                    <div class="flex items-center gap-2">
                                        <flux:label>Tipo de Formación</flux:label>
                                        <x-help.tooltip content="{{ config('help.desplegables.tipo_formacion') }}" />
                                    </div>
                                    <flux:select wire:model.live="tipoFormacion">
                                        <option value="">Seleccionar tipo</option>
                                        <option value="tecnólogo">Tecnólogo</option>
                                        <option value="técnico">Técnico</option>
                                    </flux:select>
                                </flux:field>
                            </div>

                                <div class="col-span-12">
                                    <flux:field>
                                    <flux:label>Especialización Personalizada (Opcional)</flux:label>
                                    <flux:input wire:model.live="especializacionPersonalizada" placeholder="Ej: Especialización en Marketing Digital, Diplomado en Gestión, etc." />
                                    <flux:text class="text-xs text-gray-500 mt-1">
                                        Si necesitas un tipo de formación diferente, escríbelo aquí. Se mostrará en lugar del tipo seleccionado arriba.
                                    </flux:text>
                                </flux:field>
                            </div>

                            <!-- Campos adicionales para especializaciones personalizadas en edición -->
                            @if(!empty($especializacionPersonalizada))
                                <div class=" border-t pt-4 mt-4">
                                    <flux:heading size="sm" class="text-blue-600 dark:text-blue-400 mb-4">
                                        📚 Configuración adicional para "{{ $especializacionPersonalizada }}"
                                    </flux:heading>
                                    
                                    <div class="grid grid-cols-1 gap-4 p-4">
                                        <!-- Duración del programa -->
                                        <div class="col-span-6">
                                            <flux:field>
                                                <flux:label>Duración del programa</flux:label>
                                                <flux:input wire:model.live="duracionPrograma" placeholder="Ej: 6 meses, 1 año, 2 semestres" />
                                                <flux:text class="text-xs text-gray-500 mt-1">
                                                    Duración total del programa de formación
                                                </flux:text>
                                            </flux:field>
                                        </div>

                                        <!-- Modalidad -->
                                        <div class="col-span-6">
                                            <flux:field>
                                                <flux:label>Modalidad</flux:label>
                                                <flux:select wire:model.live="modalidad">
                                                    <option value="">Seleccionar modalidad</option>
                                                    <option value="presencial">Presencial</option>
                                                    <option value="virtual">Virtual</option>
                                                    <option value="distancia">A Distancia</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Nivel académico -->
                                        <div class="col-span-6">
                                            <flux:field>
                                                <flux:label>Nivel académico</flux:label>
                                                <flux:select wire:model.live="nivelAcademico">
                                                    <option value="">Seleccionar nivel</option>
                                                    <option value="pregrado">Complementaria Virtual</option>
                                                    <option value="posgrado">Operario</option>
                                                    <option value="especializacion">Profundización Técnica</option>
                                                    <option value="maestria">Auxiliar</option>
                                                </flux:select>
                                            </flux:field>
                                        </div>

                                        <!-- Código del programa -->
                                        <div class="col-span-6">
                                            <flux:field>
                                                <flux:label>Código del programa</flux:label>
                                                <flux:input wire:model.live="codigoPrograma" placeholder="Ej: ESP-MKT-001, DIP-GES-2024" />
                                                <flux:text class="text-xs text-gray-500 mt-1">
                                                    Código interno del programa (opcional)
                                                </flux:text>
                                            </flux:field>
                                        </div>

                                        <!-- Requisitos de ingreso -->
                                        <div class="col-span-12">
                                            <flux:field>
                                                <flux:label>Requisitos de ingreso</flux:label>
                                                <flux:textarea wire:model.live="requisitosIngreso" placeholder="Ej: Título de pregrado, experiencia laboral mínima, etc." rows="3" />
                                                <flux:text class="text-xs text-gray-500 mt-1">
                                                    Describe los requisitos necesarios para ingresar al programa
                                                </flux:text>
                                            </flux:field>
                                        </div>

                                        <!-- Objetivos del programa -->
                                        <div class="col-span-12">
                                            <flux:field>
                                                <flux:label>Objetivos del programa</flux:label>
                                                <flux:textarea wire:model.live="objetivosPrograma" placeholder="Ej: Formar profesionales capaces de..." rows="3" />
                                                <flux:text class="text-xs text-gray-500 mt-1">
                                                    Describe los objetivos principales del programa
                                                </flux:text>
                                            </flux:field>
                                        </div>

                                        <!-- Campo adicional para URL de información -->
                                        <div class="col-span-12">
                                            <flux:field>
                                                <flux:label>URL de información adicional</flux:label>
                                                <flux:input wire:model.live="urlInformacionAdicional" placeholder="https://ejemplo.com/informacion-programa" />
                                                <flux:text class="text-xs text-gray-500 mt-1">
                                                    Enlace a página con información detallada del programa
                                                </flux:text>
                                            </flux:field>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($tipoFormacion === 'tecnólogo')
                                <div class="col-span-12">
                                    <flux:field>
                                        <flux:input label="Código SNIES (Sistema Nacional de Información de la Educación Superior)" placeholder="Ej: 110731" wire:model="sniesCode" />
                                        <flux:text class="text-xs text-gray-500 mt-1">
                                            Código único que identifica el programa en el sistema nacional de educación superior
                                        </flux:text>
                                    </flux:field>
                                </div>
                            @endif

                            <div class="col-span-12">
                                <flux:input wire:model="pdfUrl" label="URL del PDF" placeholder="URL o ruta al archivo PDF" />
                                <flux:text class="text-xs text-gray-500">Introduce la URL o ruta al archivo PDF desde el gestor de archivos</flux:text>
                            </div>

                            <div class="col-span-12">
                                <flux:input wire:model="videoUrl" label="URL del Video" placeholder="URL al video" />
                            </div>

                            <!-- Selección de iconos personalizados en edición -->
                            <div class="col-span-12 border-t pt-4">
                                <flux:heading size="xs">Iconos personalizados</flux:heading>
                                <flux:text class="text-xs text-gray-500 mt-1">Selecciona iconos Zajuna para cada tipo de enlace</flux:text>
                                
                                <div class="grid grid-cols-3 gap-4 mt-4">
                                    <!-- Icono PDF -->
                                    <div class="space-y-2">
                                        <flux:text class="text-xs font-medium">Icono PDF</flux:text>
                                        @if($pdfIcon)
                                            <div class="flex items-center gap-2 p-2 bg-blue-50 border rounded">
                                                <i class="{{ $pdfIcon }}" style="font-size: 16px; font-family: 'zajunaicons' !important;"></i>
                                                <flux:button wire:click="clearPdfIcon" variant="ghost" size="xs">×</flux:button>
                                            </div>
                                        @elseif($pdfImage)
                                            <div class="flex items-center gap-2 p-2 bg-green-50 border rounded">
                                                <img src="{{ $pdfImage }}" alt="Icono PDF" class="w-4 h-4 object-cover rounded">
                                                <flux:text class="text-xs text-green-700">Del gestor</flux:text>
                                                <flux:button wire:click="clearPdfIcon" variant="ghost" size="xs">×</flux:button>
                                            </div>
                                        @endif
                                        <div class="space-y-1">
                                            <flux:button wire:click="$set('showIconSelector', 'pdf')" variant="ghost" size="sm" class="w-full text-xs">
                                                {{ $pdfIcon ? 'Cambiar Zajuna' : 'Icono Zajuna' }}
                                            </flux:button>
                                            <flux:button wire:click="openFileManager('pdf')" variant="outline" size="sm" class="w-full text-xs">
                                                {{ $pdfImage ? 'Cambiar del gestor' : 'Elegir del gestor' }}
                                            </flux:button>
                                            <div class="space-y-1">
                                                <input type="file" wire:model="uploadingPdfIcon" accept="image/*" class="hidden" id="upload-pdf-edit-{{ $content['id'] }}">
                                                <flux:button @click="document.getElementById('upload-pdf-edit-{{ $content['id'] }}').click()" variant="primary" size="sm" class="w-full text-xs">
                                                    <flux:icon name="upload" class="w-3 h-3 mr-1" />
                                                    Subir archivo
                                                </flux:button>
                                                @if($uploadingPdfIcon)
                                                    <flux:button wire:click="uploadPdfIcon" variant="primary" size="sm" class="w-full text-xs bg-green-600 hover:bg-green-700">
                                                        <div wire:loading.remove wire:target="uploadPdfIcon">Confirmar subida</div>
                                                        <div wire:loading wire:target="uploadPdfIcon">Subiendo...</div>
                                                    </flux:button>
                                                @endif
                                                @error('uploadingPdfIcon') 
                                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Icono Video -->
                                    <div class="space-y-2">
                                        <flux:text class="text-xs font-medium">Icono Video</flux:text>
                                        @if($videoIcon)
                                            <div class="flex items-center gap-2 p-2 bg-blue-50 border rounded">
                                                <i class="{{ $videoIcon }}" style="font-size: 16px; font-family: 'zajunaicons' !important;"></i>
                                                <flux:button wire:click="clearVideoIcon" variant="ghost" size="xs">×</flux:button>
                                            </div>
                                        @elseif($videoImage)
                                            <div class="flex items-center gap-2 p-2 bg-green-50 border rounded">
                                                <img src="{{ $videoImage }}" alt="Icono Video" class="w-4 h-4 object-cover rounded">
                                                <flux:text class="text-xs text-green-700">Del gestor</flux:text>
                                                <flux:button wire:click="clearVideoIcon" variant="ghost" size="xs">×</flux:button>
                                            </div>
                                        @endif
                                        <div class="space-y-1">
                                            <flux:button wire:click="$set('showIconSelector', 'video')" variant="ghost" size="sm" class="w-full text-xs">
                                                {{ $videoIcon ? 'Cambiar Zajuna' : 'Icono Zajuna' }}
                                            </flux:button>
                                            <flux:button wire:click="openFileManager('video')" variant="outline" size="sm" class="w-full text-xs">
                                                {{ $videoImage ? 'Cambiar del gestor' : 'Elegir del gestor' }}
                                            </flux:button>
                                            <div class="space-y-1">
                                                <input type="file" wire:model="uploadingVideoIcon" accept="image/*" class="hidden" id="upload-video-edit-{{ $content['id'] }}">
                                                <flux:button @click="document.getElementById('upload-video-edit-{{ $content['id'] }}').click()" variant="primary" size="sm" class="w-full text-xs">
                                                    <flux:icon name="upload" class="w-3 h-3 mr-1" />
                                                    Subir archivo
                                                </flux:button>
                                                @if($uploadingVideoIcon)
                                                    <flux:button wire:click="uploadVideoIcon" variant="primary" size="sm" class="w-full text-xs bg-green-600 hover:bg-green-700">
                                                        <div wire:loading.remove wire:target="uploadVideoIcon">Confirmar subida</div>
                                                        <div wire:loading wire:target="uploadVideoIcon">Subiendo...</div>
                                                    </flux:button>
                                                @endif
                                                @error('uploadingVideoIcon') 
                                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Icono Oferta -->
                                    <div class="space-y-2">
                                        <flux:text class="text-xs font-medium">Icono Oferta</flux:text>
                                        @if($offerIcon)
                                            <div class="flex items-center gap-2 p-2 bg-blue-50 border rounded">
                                                <i class="{{ $offerIcon }}" style="font-size: 16px; font-family: 'zajunaicons' !important;"></i>
                                                <flux:button wire:click="clearOfferIcon" variant="ghost" size="xs">×</flux:button>
                                            </div>
                                        @elseif($offerImage)
                                            <div class="flex items-center gap-2 p-2 bg-green-50 border rounded">
                                                <img src="{{ $offerImage }}" alt="Icono Oferta" class="w-4 h-4 object-cover rounded">
                                                <flux:text class="text-xs text-green-700">Del gestor</flux:text>
                                                <flux:button wire:click="clearOfferIcon" variant="ghost" size="xs">×</flux:button>
                                            </div>
                                        @endif
                                        <div class="space-y-1">
                                            <flux:button wire:click="$set('showIconSelector', 'offer')" variant="ghost" size="sm" class="w-full text-xs">
                                                {{ $offerIcon ? 'Cambiar Zajuna' : 'Icono Zajuna' }}
                                            </flux:button>
                                            <flux:button wire:click="openFileManager('offer')" variant="outline" size="sm" class="w-full text-xs">
                                                {{ $offerImage ? 'Cambiar del gestor' : 'Elegir del gestor' }}
                                            </flux:button>
                                            <div class="space-y-1">
                                                <input type="file" wire:model="uploadingOfferIcon" accept="image/*" class="hidden" id="upload-offer-edit-{{ $content['id'] }}">
                                                <flux:button @click="document.getElementById('upload-offer-edit-{{ $content['id'] }}').click()" variant="primary" size="sm" class="w-full text-xs">
                                                    <flux:icon name="upload" class="w-3 h-3 mr-1" />
                                                    Subir archivo
                                                </flux:button>
                                                @if($uploadingOfferIcon)
                                                    <flux:button wire:click="uploadOfferIcon" variant="primary" size="sm" class="w-full text-xs bg-green-600 hover:bg-green-700">
                                                        <div wire:loading.remove wire:target="uploadOfferIcon">Confirmar subida</div>
                                                        <div wire:loading wire:target="uploadOfferIcon">Subiendo...</div>
                                                    </flux:button>
                                                @endif
                                                @error('uploadingOfferIcon') 
                                                    <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> 
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-12 border-t pt-4">
                                <flux:field>
                                    <flux:label>Botón de oferta</flux:label>
                                    <flux:checkbox label="Mostrar botón de oferta" wire:model="showOfferButton" />
                                </flux:field>

                                <div class="space-y-4 mt-4" x-show="$wire.showOfferButton">
                                    <flux:input wire:model="offerText" label="Texto del botón" placeholder="Por ejemplo: Ver oferta" />
                                    <flux:input wire:model="offerUrl" label="URL del enlace" placeholder="URL de destino al hacer clic" />
                                </div>
                            </div>

                            <div class="col-span-12 border-t pt-4">
                                <flux:field>
                                    <flux:label>Visibilidad</flux:label>
                                    <flux:checkbox label="Mostrar este elemento al público" wire:model="visible" />
                                    <flux:text class="text-xs text-gray-500 mt-1">Si está desactivado, el elemento estará oculto pero se mantendrá guardado para reactivarlo más tarde</flux:text>
                                </flux:field>
                            </div>

                            <!-- Personalización de colores y títulos para especialización -->
                            @if(!empty($especializacionPersonalizada))
                                <div class="col-span-12 border-t pt-4 mt-4">
                                    <flux:heading size="sm" class="text-purple-600 dark:text-purple-400 mb-4">
                                        🎨 Personalización de colores y títulos
                                    </flux:heading>
                                    
                                    <div class="grid grid-cols-1 gap-4 p-4 bg-gray-50 rounded-lg">
                                        <!-- Colores de especialización -->
                                        <div class="col-span-12">
                                            <flux:heading size="xs">Colores del Banner</flux:heading>
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                                                <div>
                                                    <flux:field>
                                                        <div class="flex items-center gap-2">
                                                            <flux:label>Color de borde</flux:label>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" wire:model.live="especializacionBorderColor" class="w-8 h-8 rounded border cursor-pointer">
                                                            <flux:input wire:model.live="especializacionBorderColor" placeholder="#3b82f6" class="flex-1" />
                                                        </div>
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <div class="flex items-center gap-2">
                                                            <flux:label>Color de fondo</flux:label>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" wire:model.live="especializacionBackgroundColor" class="w-8 h-8 rounded border cursor-pointer">
                                                            <flux:input wire:model.live="especializacionBackgroundColor" placeholder="#eff6ff" class="flex-1" />
                                                        </div>
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <div class="flex items-center gap-2">
                                                            <flux:label>Color de texto</flux:label>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" wire:model.live="especializacionTextColor" class="w-8 h-8 rounded border cursor-pointer">
                                                            <flux:input wire:model.live="especializacionTextColor" placeholder="#1e40af" class="flex-1" />
                                                        </div>
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <div class="flex items-center gap-2">
                                                            <flux:label>Color de iconos</flux:label>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            <input type="color" wire:model.live="especializacionIconColor" class="w-8 h-8 rounded border cursor-pointer">
                                                            <flux:input wire:model.live="especializacionIconColor" placeholder="#2563eb" class="flex-1" />
                                                        </div>
                                                    </flux:field>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Títulos personalizables -->
                                        <div class="col-span-12">
                                            <flux:heading size="xs">Títulos de Campos</flux:heading>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                                <div>
                                                    <flux:field>
                                                        <flux:label>Título "Duración"</flux:label>
                                                        <flux:input wire:model.live="tituloDuracion" placeholder="Duración" />
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <flux:label>Título "Modalidad"</flux:label>
                                                        <flux:input wire:model.live="tituloModalidad" placeholder="Modalidad" />
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <flux:label>Título "Nivel"</flux:label>
                                                        <flux:input wire:model.live="tituloNivel" placeholder="Nivel" />
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <flux:label>Título "Código"</flux:label>
                                                        <flux:input wire:model.live="tituloCodigo" placeholder="Código" />
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <flux:label>Título "Requisitos de ingreso"</flux:label>
                                                        <flux:input wire:model.live="tituloRequisitos" placeholder="Requisitos de ingreso" />
                                                    </flux:field>
                                                </div>

                                                <div>
                                                    <flux:field>
                                                        <flux:label>Título "Objetivos del programa"</flux:label>
                                                        <flux:input wire:model.live="tituloObjetivos" placeholder="Objetivos del programa" />
                                                    </flux:field>
                                                </div>

                                                <div class="md:col-span-2">
                                                    <flux:field>
                                                        <flux:label>Título "Más información"</flux:label>
                                                        <flux:input wire:model.live="tituloMasInformacion" placeholder="Más información" />
                                                    </flux:field>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Vista previa de especialización -->
                                        <div class="col-span-12">
                                            <flux:heading size="xs">Vista previa del banner</flux:heading>
                                            <div class="mt-2 p-4 bg-white rounded-lg border">
                                                <div class="p-3 border rounded-lg" 
                                                     style="
                                                        background-color: {{ $especializacionBackgroundColor }};
                                                        border-color: {{ $especializacionBorderColor }};
                                                     ">
                                                    <p class="font-medium text-center text-lg" style="color: {{ $especializacionTextColor }};">{{ $especializacionPersonalizada }}</p>
                                                    
                                                    <div class="mt-3 space-y-2">
                                                        <div class="flex items-center justify-center text-sm">
                                                            <svg class="w-4 h-4 mr-2" style="color: {{ $especializacionIconColor }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            <span class="font-medium" style="color: {{ $especializacionTextColor }};">{{ $tituloDuracion }}: 6 meses</span>
                                                        </div>
                                                        
                                                        <div class="flex items-center justify-center text-sm">
                                                            <svg class="w-4 h-4 mr-2" style="color: {{ $especializacionIconColor }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                            </svg>
                                                            <span class="font-medium" style="color: {{ $especializacionTextColor }};">{{ $tituloModalidad }}: Virtual</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateItem" variant="primary">
                                    <div wire:loading.remove wire:target="updateItem">Guardar cambios</div>
                                    <div wire:loading wire:target="updateItem">Procesando...</div>
                                </flux:button>
                                <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                    Cancelar
                                </flux:button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Lista de desplegables -->
                @if(count($content['items'] ?? []) > 0)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <div class="flex justify-between items-center mb-4">
                            <flux:heading size="sm">Desplegables ({{ count($content['items']) }})</flux:heading>
                            <div class="flex items-center gap-2 text-xs">
                                <div class="flex items-center gap-1">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <span class="text-zinc-600 dark:text-zinc-400">Visible</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                    <span class="text-zinc-600 dark:text-zinc-400">Oculto</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 space-y-4">
                            @foreach($content['items'] as $index => $item)
                                <div class="flex items-center border rounded-lg p-3 @if($item['visible'] ?? true) bg-white dark:bg-zinc-900 @else bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 @endif dark:border-zinc-700">
                                    <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full @if($item['visible'] ?? true) bg-[#39a900] text-white @else bg-red-500 text-white @endif">
                                        @if($item['visible'] ?? true)
                                            <flux:icon name="chevron-down" class="w-4 h-4" />
                                        @else
                                            <flux:icon name="eye-slash" class="w-4 h-4" />
                                        @endif
                                    </div>
                                    
                                    <div class="ml-4 flex-grow">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm font-medium @if($item['visible'] ?? true) text-zinc-900 dark:text-white @else text-red-700 dark:text-red-300 @endif">
                                                {{ $item['title'] }}
                                            </p>
                                            @if(!($item['visible'] ?? true))
                                                <span class="text-xs bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 px-2 py-1 rounded-full">Oculto</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                            @if(!empty($item['pdfUrl']))
                                                <span class="mr-2">PDF</span>
                                            @endif
                                            @if(!empty($item['videoUrl']))
                                                <span class="mr-2">Video</span>
                                            @endif
                                        </p>
                                    </div>
                                    
                                    <div class="flex flex-col space-y-1">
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
                                    
                                    <div class="ml-4 flex space-x-1">
                                        <!-- Botón mostrar/ocultar -->
                                        <button wire:click="toggleItemVisibility({{ $index }})" 
                                            class="@if($item['visible'] ?? true) text-orange-600 dark:text-orange-400 hover:text-orange-800 dark:hover:text-orange-300 @else text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 @endif p-1"
                                            title="@if($item['visible'] ?? true) Ocultar elemento @else Mostrar elemento @endif">
                                            @if($item['visible'] ?? true)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            @endif
                                        </button>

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



                <!-- Selector de iconos específicos para elementos -->
                @if($showIconSelector)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <div class="flex justify-between items-center mb-3">
                            <flux:heading size="sm">
                                Seleccionar icono para 
                                @if($showIconSelector === 'pdf') PDF
                                @elseif($showIconSelector === 'video') Video  
                                @elseif($showIconSelector === 'offer') Oferta
                                @endif
                            </flux:heading>
                            <flux:button wire:click="$set('showIconSelector', null)" variant="ghost" size="sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </flux:button>
                        </div>
                        
                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mb-3">
                            Selecciona un icono Zajuna para {{ $showIconSelector === 'pdf' ? 'enlaces PDF' : ($showIconSelector === 'video' ? 'enlaces de video' : 'botones de oferta') }}:
                        </div>
                        
                        <!-- Grid de iconos -->
                        <div class="icon-grid grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-3 max-h-96 overflow-y-auto p-3" 
                             style="scrollbar-width: thin; scrollbar-color: #9ca3af #e5e7eb;">
                            <style>
                                .icon-grid::-webkit-scrollbar {
                                    width: 8px;
                                }
                                .icon-grid::-webkit-scrollbar-track {
                                    background: #e5e7eb;
                                    border-radius: 4px;
                                }
                                .icon-grid::-webkit-scrollbar-thumb {
                                    background: #9ca3af;
                                    border-radius: 4px;
                                }
                                .icon-grid::-webkit-scrollbar-thumb:hover {
                                    background: #6b7280;
                                }
                                .dark .icon-grid::-webkit-scrollbar-track {
                                    background: #374151;
                                }
                                .dark .icon-grid::-webkit-scrollbar-thumb {
                                    background: #6b7280;
                                }
                                .dark .icon-grid::-webkit-scrollbar-thumb:hover {
                                    background: #9ca3af;
                                }
                                .icon-item {
                                    min-height: 90px;
                                    display: flex;
                                    flex-direction: column;
                                    align-items: center;
                                    justify-content: center;
                                    padding: 8px;
                                    position: relative;
                                }
                                .icon-item .icon-name {
                                    position: absolute;
                                    bottom: 4px;
                                    left: 2px;
                                    right: 2px;
                                    text-align: center;
                                    font-size: 10px;
                                    line-height: 1.2;
                                    word-break: break-word;
                                    overflow: hidden;
                                    display: -webkit-box;
                                    -webkit-line-clamp: 2;
                                    -webkit-box-orient: vertical;
                                }
                                /* Forzar la carga de iconos Zajuna */
                                .icon-item i[class*="zicon-"] {
                                    font-family: 'zajunaicons' !important;
                                    font-style: normal !important;
                                    font-weight: normal !important;
                                    font-variant: normal !important;
                                    text-transform: none !important;
                                    line-height: 1 !important;
                                    display: inline-block !important;
                                    -webkit-font-smoothing: antialiased !important;
                                    -moz-osx-font-smoothing: grayscale !important;
                                }
                            </style>
                            @foreach($availableZajunaIcons as $iconClass)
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
                                <div class="group cursor-pointer rounded-lg border-2 transition-all duration-200 hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 hover:shadow-md icon-item" 
                                     @if($showIconSelector === 'pdf')
                                         wire:click="selectPdfIcon('{{ $iconClass }}'); $set('showIconSelector', null);"
                                     @elseif($showIconSelector === 'video')
                                         wire:click="selectVideoIcon('{{ $iconClass }}'); $set('showIconSelector', null);"
                                     @elseif($showIconSelector === 'offer')
                                         wire:click="selectOfferIcon('{{ $iconClass }}'); $set('showIconSelector', null);"
                                     @endif
                                     style="pointer-events: auto;">
                                    <i class="{{ $iconClass }} text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-200 mb-2" 
                                       style="font-size: 28px; pointer-events: none;"
                                       title="{{ $iconClass }}"></i>
                                    <span class="icon-name text-gray-600 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-200">
                                        {{ $translatedName }}
                                        </span>
                                </div>
                            @endforeach
                        </div>
                        
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-3">
                            Haz clic en cualquier icono para seleccionarlo para {{ $showIconSelector === 'pdf' ? 'PDF' : ($showIconSelector === 'video' ? 'Video' : 'Oferta') }}.
                        </flux:text>
                    </div>
                @endif
                
                <!-- Modal del gestor de archivos -->
                @if($showFileManager)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <div class="flex justify-between items-center mb-4">
                            <flux:heading size="sm">
                                Gestor de archivos - Seleccionar imagen para 
                                @if($currentIconType === 'pdf') PDF
                                @elseif($currentIconType === 'video') Video  
                                @elseif($currentIconType === 'offer') Oferta
                                @endif
                            </flux:heading>
                            <flux:button wire:click="$set('showFileManager', false)" variant="ghost" size="sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </flux:button>
                        </div>
                        
                        <!-- Navegación de rutas -->
                        <div class="flex items-center space-x-2 mb-4 text-sm">
                            <flux:button wire:click="navigateTo('')" variant="ghost" size="sm" class="text-xs">
                                <flux:icon name="home" class="w-4 h-4" />
                            </flux:button>
                            
                            @if($currentPath)
                                <span class="text-zinc-400">/</span>
                                @if($currentPath !== '')
                                    <flux:button wire:click="navigateUp" variant="ghost" size="sm" class="text-xs">
                                        <flux:icon name="arrow-left" class="w-4 h-4" />
                                        Volver
                                    </flux:button>
                                    <span class="text-zinc-400">/</span>
                                @endif
                                <span class="text-zinc-600 dark:text-zinc-300">{{ basename($currentPath) }}</span>
                            @endif
                        </div>
                        
                        <!-- Lista de directorios y archivos -->
                        <div class="max-h-96 overflow-y-auto">
                            @if(count($directories) > 0 || count($files) > 0)
                                <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-3">
                                    <!-- Directorios -->
                                    @foreach($directories as $directory)
                                        <div wire:click="navigateTo('{{ $directory['path'] }}')" 
                                            class="cursor-pointer p-3 rounded-lg border-2 border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all duration-200">
                                            <div class="flex flex-col items-center gap-2">
                                                <flux:icon name="folder" class="w-8 h-8 text-blue-500" />
                                                <span class="text-xs text-center text-gray-600 dark:text-gray-400 truncate w-full">
                                                    {{ $directory['name'] }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    <!-- Archivos de imagen -->
                                    @foreach($files as $file)
                                        <div wire:click="selectImageFromManager('{{ $file['url'] }}')" 
                                            class="cursor-pointer p-2 rounded-lg border-2 border-gray-200 dark:border-zinc-600 bg-white dark:bg-zinc-900 hover:border-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 transition-all duration-200">
                                            <div class="flex flex-col items-center gap-2">
                                                <div class="w-16 h-16 rounded overflow-hidden bg-gray-100 dark:bg-zinc-800">
                                                    <img src="{{ $file['url'] }}" alt="{{ $file['name'] }}" 
                                                        class="w-full h-full object-cover">
                                                </div>
                                                <span class="text-xs text-center text-gray-600 dark:text-gray-400 truncate w-full">
                                                    {{ $file['name'] }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <flux:icon name="folder-open" class="w-12 h-12 text-zinc-400 mx-auto mb-2" />
                                    <flux:text class="text-zinc-500 dark:text-zinc-400">No hay archivos en esta carpeta</flux:text>
                                </div>
                            @endif
                        </div>
                        
                        <flux:text class="text-xs text-gray-500 dark:text-gray-400 mt-3">
                            Haz clic en una imagen para seleccionarla como icono para {{ $currentIconType === 'pdf' ? 'PDF' : ($currentIconType === 'video' ? 'Video' : 'Oferta') }}.
                        </flux:text>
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
                        <flux:button wire:click="saveChanges" variant="primary">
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