<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    <div class="relative w-full overflow-hidden" x-data="{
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
                <div class="w-full flex-shrink-0">
                    @if(isset($slide['redirect']) && $slide['redirect'])
                        <a href="{{ $slide['redirect'] }}" target="_blank" class="block">
                            <img 
                                src="{{ $slide['image'] }}" 
                                alt="{{ $slide['alt'] ?? 'Slide ' . ($index + 1) }}" 
                                class="w-full object-contain max-h-full"
                            />
                        </a>
                    @else
                        <img 
                            src="{{ $slide['image'] }}" 
                            alt="{{ $slide['alt'] ?? 'Slide ' . ($index + 1) }}" 
                            class="w-full object-contain max-h-full"
                        />
                    @endif
                </div>
            @empty
                <div class="w-full flex-shrink-0 bg-zinc-100 dark:bg-zinc-800 aspect-video flex items-center justify-center">
                    <p class="text-zinc-500 dark:text-zinc-400">No hay imágenes en el slider</p>
                </div>
            @endforelse
        </div>

        <!-- Navigation Arrows -->
        @if(count($content['slides']) > 1)
            <button 
                @click.prevent="prevSlide()" 
                class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/20 dark:bg-white/20 text-white dark:text-zinc-800 p-2 rounded-full hover:bg-black/40 dark:hover:bg-white/40 focus:outline-none"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            
            <button 
                @click.prevent="nextSlide()" 
                class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/20 dark:bg-white/20 text-white dark:text-zinc-800 p-2 rounded-full hover:bg-black/40 dark:hover:bg-white/40 focus:outline-none"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif

        <!-- Slide Indicators -->
        @if(count($content['slides']) > 1)
            <div class="absolute bottom-2 left-0 right-0">
                <div class="flex justify-center space-x-2">
                    @foreach($content['slides'] as $index => $slide)
                        <button 
                            @click="goToSlide({{ $index }})" 
                            class="w-2 h-2 rounded-full transition-all duration-300" 
                            :class="activeSlide === {{ $index }} ? 'bg-white dark:bg-zinc-200 scale-125' : 'bg-white/50 dark:bg-zinc-400/50'"
                        ></button>
                    @endforeach
                </div>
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
        <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-[600px] overflow-y-auto max-h-[90vh]">
            <div class="space-y-6" wire:key="slider-edit-{{ $content['id'] }}">
                <div>
                    <flux:heading size="lg">Editar Slider</flux:heading>
                    <flux:text class="mt-2">Gestiona las imágenes del slider.</flux:text>
                </div>

                <!-- Añadir nueva imagen -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Añadir nueva imagen</flux:heading>
                    
                    <div class="grid grid-cols-12 gap-4 mt-4">
                        <div class="col-span-12">
                            <flux:input type="file" wire:model="image" label="Imagen" accept="image/*" />
                            @error('image') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12 md:col-span-6">
                            <flux:input wire:model="alt" label="Texto alternativo" placeholder="Descripción de la imagen" />
                            @error('alt') <span class="text-red-500 dark:text-red-400 text-xs">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="col-span-12 md:col-span-6">
                            <flux:input wire:model="redirect" label="URL de redirección" placeholder="https://ejemplo.com" />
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
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Configuración del slider</flux:heading>
                    <div class="mt-4">
                        <flux:input wire:model="colspan" label="Ancho (1-12)" type="number" min="1" max="12" />
                        <div class="mt-2">
                            <flux:button wire:click="updateColspan" variant="primary" size="sm">
                                Actualizar ancho
                            </flux:button>
                        </div>
                    </div>
                </div>

                <!-- Lista de imágenes -->
                <div class="border rounded-lg p-4 bg-zinc-50 dark:bg-zinc-800 dark:border-zinc-700">
                    <flux:heading size="sm">Imágenes del slider ({{ count($content['slides']) }})</flux:heading>
                    
                    @if($editingIndex !== null)
                        <div class="mt-4 p-3 border rounded-lg bg-white dark:bg-zinc-900 dark:border-zinc-700">
                            <flux:heading size="xs">Editando imagen #{{ $editingIndex + 1 }}</flux:heading>
                            
                            <div class="grid grid-cols-12 gap-4 mt-2">
                                <div class="col-span-12">
                                    <flux:input type="file" wire:model="image" label="Imagen (opcional)" accept="image/*" />
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Deja vacío para mantener la imagen actual</p>
                                </div>
                                
                                <div class="col-span-12 md:col-span-6">
                                    <flux:input wire:model="alt" label="Texto alternativo" />
                                </div>
                                
                                <div class="col-span-12 md:col-span-6">
                                    <flux:input wire:model="redirect" label="URL de redirección" />
                                </div>

                                <div class="col-span-12 flex space-x-2">
                                    <flux:button wire:click="updateSlide" variant="primary">
                                        <div wire:loading.remove wire:target="updateSlide,image">Guardar cambios</div>
                                        <div wire:loading wire:target="updateSlide,image">Procesando...</div>
                                    </flux:button>
                                    <flux:button wire:click="$set('editingIndex', null)" variant="primary">
                                        Cancelar
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="mt-4 space-y-4">
                        @forelse ($content['slides'] as $index => $slide)
                            <div class="flex items-center border rounded-lg p-3 bg-white dark:bg-zinc-900 dark:border-zinc-700">
                                <div class="w-20 h-20 flex-shrink-0">
                                    <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] ?? '' }}" class="w-full h-full object-cover rounded-md">
                                </div>
                                
                                <div class="ml-4 flex-grow">
                                    <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $slide['alt'] ?? 'Sin texto alternativo' }}</p>
                                    @if($slide['redirect'])
                                        <p class="text-xs text-blue-600 dark:text-blue-400 truncate">{{ $slide['redirect'] }}</p>
                                    @else
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400">Sin URL de redirección</p>
                                    @endif
                                </div>
                                
                                <div class="flex flex-col space-y-1">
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
                                
                                <div class="ml-4 flex space-x-1">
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
                        <flux:button wire:click="saveChanges" variant="primary" @class(['opacity-50 cursor-not-allowed' => !$hasChanges])>
                            <div wire:loading.remove wire:target="saveChanges">Guardar cambios</div>
                            <div wire:loading wire:target="saveChanges">Guardando...</div>
                        </flux:button>
                    </div>
                </div>
            </div>
        </flux:modal>
    </div>
</x-dashboard.editor.card-elements>