<div class="bg-white dark:bg-gray-900 rounded-xl overflow-hidden shadow-xl">
    @if($previewMode)
        <div class="max-w-7xl mx-auto">
            <!-- Barra superior con título y botón para volver -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-4 flex justify-between items-center text-white">
                <h2 class="text-xl font-bold">Vista previa del Slider</h2>
                <button 
                    wire:click="togglePreview" 
                    class="flex items-center gap-2 bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition duration-300"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Volver al gestor
                </button>
            </div>

            <div 
                x-data="{ 
                    activeSlide: @entangle('currentSlide'),
                    totalSlides: {{ count($slides) }},
                    autoplayEnabled: true,
                    autoplayInterval: null,
                    init() {
                        this.startAutoplay();
                        
                        this.$el.addEventListener('mouseenter', () => {
                            this.pauseAutoplay();
                        });
                        
                        this.$el.addEventListener('mouseleave', () => {
                            if (this.autoplayEnabled) {
                                this.startAutoplay();
                            }
                        });
                    },
                    startAutoplay() {
                        this.autoplayInterval = setInterval(() => {
                            $wire.nextSlide();
                        }, 5000);
                    },
                    pauseAutoplay() {
                        clearInterval(this.autoplayInterval);
                    },
                    goToSlide(index) {
                        $wire.goToSlide(index);
                    },
                    nextSlide() {
                        $wire.nextSlide();
                    },
                    prevSlide() {
                        $wire.prevSlide();
                    }
                }"
                class="relative my-8"
            >
                <div class="relative overflow-hidden rounded-xl shadow-2xl">
                    <div 
                        class="flex transition-transform duration-700 ease-in-out" 
                        style="transform: translateX(-{{ $currentSlide * 100 }}%)"
                    >
                        @foreach ($slides as $index => $slide)
                            <div class="w-full flex-shrink-0 relative group">
                                @if($slide['image_link'])
                                    <a 
                                        href="{{ $slide['image_link'] }}" 
                                        target="_blank"
                                        class="block w-full h-full cursor-pointer relative"
                                    >
                                        <img 
                                            src="{{ asset($slide['image_path']) }}" 
                                            alt="Slide {{ $index + 1 }}" 
                                            class="w-full object-contain max-h-[500px] min-h-[300px] bg-gray-100 dark:bg-gray-800"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                                            <div class="p-6 text-white">
                                                <div class="flex items-center gap-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                    </svg>
                                                    <span class="font-medium">Visitar enlace</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <img 
                                        src="{{ asset($slide['image_path']) }}" 
                                        alt="Slide {{ $index + 1 }}" 
                                        class="w-full object-contain max-h-[500px] min-h-[300px] bg-gray-100 dark:bg-gray-800"
                                    >
                                @endif
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Controles de navegación -->
                    @if(count($slides) > 1)
                        <button 
                            @click="prevSlide()" 
                            class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/20 backdrop-blur-lg text-white p-3 rounded-full shadow-lg hover:bg-white/30 transition duration-300 focus:outline-none focus:ring-2 focus:ring-white/50"
                            aria-label="Slide anterior"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        
                        <button 
                            @click="nextSlide()" 
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/20 backdrop-blur-lg text-white p-3 rounded-full shadow-lg hover:bg-white/30 transition duration-300 focus:outline-none focus:ring-2 focus:ring-white/50"
                            aria-label="Siguiente slide"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif
                </div>

                <!-- Indicadores de diapositiva -->
                @if(count($slides) > 1)
                    <div class="flex justify-center items-center gap-3 mt-6">
                        @foreach ($slides as $index => $slide)
                            <button 
                                @click="goToSlide({{ $index }})"
                                class="w-2.5 h-2.5 rounded-full transition-all duration-300 ring-2 ring-offset-2 ring-offset-white dark:ring-offset-gray-900 {{ $currentSlide === $index ? 'bg-blue-600 scale-125 ring-blue-400' : 'bg-gray-300 hover:bg-gray-400 ring-transparent' }}"
                                aria-label="Ir a diapositiva {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="p-6">
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Gestor de Slider</h2>
                <button 
                    type="button"
                    wire:click="togglePreview"
                    class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-700 text-white px-4 py-2 rounded-lg hover:from-blue-700 hover:to-indigo-800 transition shadow-md"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Ver Previsualización
                </button>
            </div>

            <!-- Mensaje de éxito -->
            @if(session()->has('message'))
                <div class="mt-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-md shadow-sm" role="alert">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <p>{{ session('message') }}</p>
                    </div>
                </div>
            @endif

            <!-- Formulario para subir imágenes -->
            <form wire:submit.prevent="addSlide" class="mt-6 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Agregar nueva imagen</h3>
                
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Subir Imagen:</label>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Tamaño recomendado: 1200 x 600 píxeles o proporcional
                        <br>
                        Tamaño máximo del archivo: 2 MB (2048 KB)
                    </div>
                    <div class="relative border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <input 
                            type="file" 
                            wire:model="image"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            accept="image/*"
                        >
                        <div class="text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Haz clic o arrastra una imagen aquí</p>
                        </div>
                    </div>
                    @error('image') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Vista previa de la imagen seleccionada -->
                @if ($preview)
                    <div class="mb-6">
                        <p class="text-gray-700 dark:text-gray-300 font-medium mb-2">Previsualización:</p>
                        <div class="rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 p-1">
                            <img 
                                src="{{ $preview }}" 
                                class="w-full object-contain max-h-[400px] min-h-[200px] mx-auto rounded"
                            >
                        </div>
                    </div>
                @endif

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Enlace (opcional):</label>
                    <div class="flex items-center rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600 focus-within:ring-2 focus-within:ring-blue-500">
                        <span class="bg-gray-100 dark:bg-gray-700 p-3 text-gray-500 dark:text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                        </span>
                        <input 
                            type="text" 
                            wire:model="imageLink"
                            class="w-full px-4 py-3 bg-transparent border-none focus:ring-0 dark:text-white"
                            placeholder="https://ejemplo.com"
                        >
                    </div>
                    @error('imageLink') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 flex items-center justify-center gap-2"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Agregar Imagen
                </button>
            </form>

            <!-- Lista de imágenes guardadas -->
            <div class="mt-10">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Imágenes en el Slider</h2>
                    
                    <!-- Botón para guardar el orden (solo visible si hay más de 1 slide) -->
                    @if(count($slides) > 1)
                        <button 
                            wire:click="saveOrder"
                            id="save-order-button"
                            class="flex items-center gap-2 bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition shadow-sm"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Guardar Orden
                        </button>
                    @endif
                </div>
                
                @if(count($slides) > 0)
                    <div 
                        wire:ignore
                        id="sortable-slides" 
                        class="flex flex-wrap gap-4"
                    >
                        @foreach ($slides as $index => $slide)
                            <div class="group bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden cursor-move transform transition duration-300 hover:shadow-lg hover:-translate-y-1 w-full md:w-[calc(50%-0.5rem)] lg:w-[calc(33.333%-1rem)]" data-id="{{ $slide['id'] ?? 'temp-'.$index }}">
                                <div class="relative">
                                    <img 
                                        src="{{ asset($slide['image_path']) }}" 
                                        alt="Slide {{ $index + 1 }}"
                                        class="w-full h-[200px] object-cover object-center"
                                    >
                                    <div class="absolute top-2 right-2">
                                        <button 
                                            wire:click="removeSlide({{ $index }})"
                                            class="bg-red-600/90 hover:bg-red-700 text-white p-2 rounded-full transition shadow-md"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                            </svg>
                                            <span class="text-sm">Arrastrar para reordenar</span>
                                        </div>
                                        <span class="text-xs font-bold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 py-1 rounded">
                                            #{{ $index + 1 }}
                                        </span>
                                    </div>
                                    @if($slide['image_link'])
                                        <a 
                                            href="{{ $slide['image_link'] }}" 
                                            target="_blank"
                                            class="mt-2 inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium overflow-hidden"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                            <span class="truncate">{{ $slide['image_link'] }}</span>
                                        </a>
                                    @else
                                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 italic">Sin enlace</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            initSortableSlider();
                        });
                        
                        document.addEventListener('livewire:load', function() {
                            Livewire.hook('message.processed', (message, component) => {
                                if (component.fingerprint.name === 'slider') {
                                    initSortableSlider();
                                }
                            });
                        });
                        
                        function initSortableSlider() {
                            const sortableEl = document.getElementById('sortable-slides');
                            if (!sortableEl) return;
                            
                            // Destruir instancia anterior si existe
                            if (sortableEl._sortable) {
                                sortableEl._sortable.destroy();
                            }
                            
                            // Cargar SortableJS si no está disponible
                            if (typeof Sortable === 'undefined') {
                                loadScript('https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js', function() {
                                    createSortable(sortableEl);
                                });
                            } else {
                                createSortable(sortableEl);
                            }
                        }
                        
                        function loadScript(src, callback) {
                            const script = document.createElement('script');
                            script.src = src;
                            script.onload = callback;
                            document.head.appendChild(script);
                        }
                        
                        function createSortable(el) {
                            const sortableInstance = Sortable.create(el, {
                                animation: 150,
                                forceFallback: true,
                                fallbackClass: 'sortable-ghost',
                                ghostClass: 'bg-blue-100 dark:bg-blue-900/30',
                                handle: '.cursor-move',
                                onSort: function(evt) {
                                    const slideIds = Array.from(el.children).map(
                                        item => item.getAttribute('data-id')
                                    );
                                    Livewire.find(el.closest('[wire\\:id]').getAttribute('wire:id'))
                                        .call('updateSlidesOrder', slideIds);
                                }
                            });
                            
                            // Guardar referencia a la instancia en el elemento
                            el._sortable = sortableInstance;
                        }
                    </script>
                @else
                    <div class="text-center py-16 bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-dashed border-gray-300 dark:border-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">No hay imágenes en el slider todavía.</p>
                        <p class="text-gray-500 dark:text-gray-500">Agrega algunas usando el formulario de arriba.</p>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
