<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'photo'">
    <div class="relative w-full overflow-hidden {{ $height ?? 'h-64' }} {{ $height === 'aspect-video' ? 'aspect-video' : '' }} {{ $height === 'aspect-8-3' ? 'aspect-8-3' : '' }}" 
         @if($height === 'aspect-8-3')
         style="inline-size: 100%; block-size: auto; aspect-ratio: 8 / 3; border-radius: 12px;"
         @endif
         x-data="{
        activeSlide: 0,
        totalSlides: {{ count($content['slides']) }},
        autoplay: null,
        
        init() {
            if (this.totalSlides > 1) {
                this.startAutoplay();
            }
        },
        
        startAutoplay() {
            this.autoplay = setInterval(() => {
                this.nextSlide();
            }, 5000);
        },
        
        stopAutoplay() {
            clearInterval(this.autoplay);
        },
        
        nextSlide() {
            this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
        },
        
        prevSlide() {
            this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
        },
        
        goToSlide(index) {
            this.activeSlide = index;
        }
    }" 
    @mouseenter="stopAutoplay()" 
    @mouseleave="startAutoplay()">
        <!-- Slides Container -->
        <div class="flex transition-transform duration-500 ease-in-out" :style="{ transform: `translateX(-${activeSlide * 100}%)` }">
            @forelse ($content['slides'] as $index => $slide)
                        <div class="w-full flex-shrink-0 {{ $height === 'aspect-video' ? 'aspect-video' : ($height === 'aspect-8-3' ? 'aspect-8-3' : ($height ?? 'h-64')) }}"
                             @if($height === 'aspect-8-3')
                             style="inline-size: 100%; block-size: auto; aspect-ratio: 8 / 3;"
                             @endif>
                    @if(isset($slide['redirect']) && $slide['redirect'])
                        <a href="{{ $slide['redirect'] }}" target="_blank" class="block h-full">
                            <img 
                                src="{{ $slide['image'] }}" 
                                alt="{{ $slide['alt'] ?? 'Slide ' . ($index + 1) }}" 
                                class="w-full h-full object-cover"
                            />
                        </a>
                    @else
                        <img 
                            src="{{ $slide['image'] }}" 
                            alt="{{ $slide['alt'] ?? 'Slide ' . ($index + 1) }}" 
                            class="w-full h-full object-cover"
                        />
                    @endif
                </div>
            @empty
                <div class="w-full flex-shrink-0 {{ $height === 'aspect-video' ? 'aspect-video' : ($height === 'aspect-8-3' ? 'aspect-8-3' : ($height ?? 'h-64')) }} bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center"
                     @if($height === 'aspect-8-3')
                     style="inline-size: 100%; block-size: auto; aspect-ratio: 8 / 3;"
                     @endif>
                    <p class="text-zinc-500 dark:text-zinc-400">No hay imágenes en el slider</p>
                </div>
            @endforelse
        </div>

        <!-- Navigation Arrows -->
        @if(count($content['slides']) > 1)
            <div class="absolute inset-y-0 left-0 flex items-center">
                <button 
                    @click="prevSlide" 
                    class="bg-black/30 text-white p-2 rounded-r-lg hover:bg-black/50 focus:outline-none"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
            </div>
            
            <div class="absolute inset-y-0 right-0 flex items-center">
                <button 
                    @click="nextSlide" 
                    class="bg-black/30 text-white p-2 rounded-l-lg hover:bg-black/50 focus:outline-none"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
            
            <!-- Indicators -->
            <div class="absolute bottom-2 left-0 right-0 flex justify-center gap-2">
                @foreach($content['slides'] as $index => $slide)
                    <button 
                        @click="goToSlide({{ $index }})" 
                        class="w-3 h-3 rounded-full focus:outline-none transition-colors"
                        :class="{ 'bg-white': activeSlide === {{ $index }}, 'bg-white/50 hover:bg-white/80': activeSlide !== {{ $index }} }"
                    ></button>
                @endforeach
            </div>
        @endif
    </div>

    <div
        x-data="{
            closeModal(name) {
                $flux.modal(name).close();
            }
        }"
        @close-modal.window="closeModal($event.detail.name)"
    >
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[800px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="slider-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Slider</flux:heading>
                    <flux:text class="mt-2">Gestiona las imágenes del slider.</flux:text>
                </div>

                <!-- Añadir nueva imagen -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nueva imagen</flux:heading>
                    
                    <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                        <div class="col-span-12">
                            <div class="flex space-x-2">
                                <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                    Seleccionar del gestor
                                </flux:button>
                                
                                <div class="text-center">o</div>
                                
                                <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                            </div>
                            @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 5MB)' }}</span> @enderror
                            @error('selectedImageFromManager') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            <div wire:loading wire:target="image" class="text-sm text-blue-500 mt-1">
                                Subiendo imagen...
                            </div>
                        </div>
                        
                        @if($selectedImageFromManager)
                            <div class="col-span-12">
                                <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada:</p>
                                    <div class="flex items-center">
                                        <img src="{{ $selectedImageFromManager }}" alt="Imagen seleccionada" class="h-16 w-auto object-contain mr-2">
                                        <div class="truncate text-sm">{{ basename($selectedImageFromManager) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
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
                            @error('alt') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12 md:col-span-6">
                            <div class="flex items-center gap-2">
                                <flux:input wire:model="redirect" label="URL de redirección" placeholder="https://ejemplo.com" class="flex-1" />
                                <x-help.tooltip content="{{ config('help.images.redirect') }}" />
                            </div>
                            @error('redirect') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-12">
                            <flux:button wire:click="addSlide" variant="primary" class="w-full">
                                <div wire:loading.remove wire:target="addSlide,image">Añadir imagen</div>
                                <div wire:loading wire:target="addSlide,image">Procesando...</div>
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
                    <flux:heading size="sm">Configuración del slider</flux:heading>
                    <div class="mt-4">
                        <div class="flex items-start gap-2 p-4">
                            <flux:field class="flex-1">
                                <flux:label>Ancho (1-12)</flux:label>
                                <flux:input 
                                    x-model="currentColspan" 
                                    @change="validateColspan()"
                                    type="number" 
                                    min="1" 
                                    x-bind:max="parentColumns" />
                                @error('colspan') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </flux:field>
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
                        
                        <div class="mt-4">
                            <div class="flex items-start gap-2 p-4">
                                <flux:field class="flex-1">
                                    <flux:label>Altura del slider</flux:label>
                                    <flux:select wire:model="height">
                                        <option value="h-32">Pequeño (128px)</option>
                                        <option value="h-48">Mediano (192px)</option>
                                        <option value="h-64">Grande (256px)</option>
                                        <option value="h-80">Extra Grande (320px)</option>
                                        <option value="h-96">Muy Grande (384px)</option>
                                        <option value="aspect-video">16:9 (720px)</option>
                                        <option value="aspect-8-3">8:3 (Personalizado)</option>
                                    </flux:select>
                                </flux:field>
                                <x-help.tooltip content="Selecciona la altura fija del slider. Esto evita que el slider cambie de altura cuando las imágenes tienen diferentes dimensiones." />
                            </div>
                        </div>
                        
                        <div class="mt-2">
                            <flux:button wire:click="updateColspan" variant="primary" size="sm">
                                Actualizar configuración
                            </flux:button>
                        </div>
                    </div>
                </div>

                <!-- Edición de imagen -->
                @if($editingIndex !== null)
                    <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                        <flux:heading size="sm">Editando imagen #{{ $editingIndex + 1 }}</flux:heading>
                            
                        @if(isset($content['slides'][$editingIndex]['image']) && !empty($content['slides'][$editingIndex]['image']))
                            <div class="mt-2 mb-4">
                                <p class="text-sm text-zinc-500 mb-1">Imagen actual:</p>
                                <img src="{{ $content['slides'][$editingIndex]['image'] }}" alt="{{ $content['slides'][$editingIndex]['alt'] }}" class="w-full h-auto rounded">
                            </div>
                        @endif
                            
                        <div class="grid grid-cols-1 gap-4 mt-4 p-4">
                            <div class="col-span-12">
                                <div class="flex space-x-2">
                                    <flux:button wire:click="$toggle('showFileManager')" variant="ghost" class="flex-grow">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                        Cambiar imagen
                                    </flux:button>
                                    
                                    <div class="text-center">o</div>
                                    
                                    <flux:input type="file" wire:model="image" accept="image/*,.svg" class="flex-grow" />
                                </div>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Deja vacío para mantener la imagen actual.</p>
                                @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message ?? 'El archivo debe ser una imagen (máx 2MB)' }}</span> @enderror
                                <div wire:loading wire:target="image" class="text-sm text-blue-500 mt-1">
                                    Subiendo imagen...
                                </div>
                            </div>
                            
                            @if($selectedImageFromManager)
                                <div class="col-span-12">
                                    <div class="border rounded-lg p-2 bg-white dark:bg-zinc-900">
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Imagen seleccionada:</p>
                                        <div class="flex items-center">
                                            <img src="{{ $selectedImageFromManager }}" alt="Imagen seleccionada" class="h-16 w-auto object-contain mr-2">
                                            <div class="truncate text-sm">{{ basename($selectedImageFromManager) }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                                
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
                                @error('alt') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                            </div>
                                
                            <div class="col-span-12 md:col-span-6">
                                <div class="flex items-center gap-2">
                                    <flux:input wire:model="redirect" label="URL de redirección" class="flex-1" />
                                    <x-help.tooltip content="{{ config('help.images.redirect') }}" />
                                </div>
                            </div>

                            <div class="col-span-12 flex space-x-2">
                                <flux:button wire:click="updateSlide" variant="primary">
                                    <div wire:loading.remove wire:target="updateSlide,image">Guardar cambios</div>
                                    <div wire:loading wire:target="updateSlide,image">Procesando...</div>
                                </flux:button>
                                <flux:button wire:click="$set('editingIndex', null)" variant="ghost">
                                    Cancelar
                                </flux:button>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Lista de imágenes -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Imágenes del slider ({{ count($content['slides']) }})</flux:heading>
                    
                    <div class="mt-4 space-y-4">
                        @forelse($content['slides'] as $index => $slide)
                            <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                <div class="w-24 h-16 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                    @if(isset($slide['image']) && !empty($slide['image']))
                                        <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <span>Sin img</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="ml-4 flex-grow min-w-0">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white truncate">{{ $slide['alt'] ?? 'Sin título' }}</p>
                                    @if(!empty($slide['redirect']))
                                        <p class="text-xs text-blue-600 dark:text-blue-400 truncate" title="{{ $slide['redirect'] }}">{{ $slide['redirect'] }}</p>
                                    @else
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Sin URL de redirección</p>
                                    @endif
                                </div>
                                
                                <div class="flex flex-col space-y-1 flex-shrink-0">
                                    <button wire:click="moveSlideUp({{ $index }})" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 p-1" @if($index === 0) disabled @endif>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                        </svg>
                                    </button>
                                    
                                    <button wire:click="moveSlideDown({{ $index }})" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 p-1" @if($index === count($content['slides']) - 1) disabled @endif>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>
                                
                                <div class="ml-2 flex space-x-1 flex-shrink-0">
                                    <button wire:click="editSlide({{ $index }})" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    
                                    <button wire:click="removeSlide({{ $index }})" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-zinc-500 dark:text-zinc-400">
                                No hay imágenes en el slider
                            </div>
                        @endforelse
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