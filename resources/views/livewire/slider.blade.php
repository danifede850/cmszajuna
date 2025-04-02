<div class="bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800 min-h-screen">
    @if($previewMode)
        <div class="max-w-6xl mx-auto">
            <!-- Barra superior elegante -->
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-lg border-b border-gray-200/50 dark:border-gray-800/50 p-6 flex justify-between items-center sticky top-0 z-10">
                <h2 class="text-xl font-light text-gray-800 dark:text-white tracking-wide">Vista previa del Slider</h2>
                <button 
                    wire:click="togglePreview" 
                    class="group flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-all duration-300"
                >
                    <span class="text-sm font-light opacity-0 group-hover:opacity-100 transition-opacity duration-300">Volver al editor</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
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
                        this.$el.addEventListener('mouseenter', () => this.pauseAutoplay());
                        this.$el.addEventListener('mouseleave', () => {
                            if (this.autoplayEnabled) this.startAutoplay();
                        });
                    },
                    startAutoplay() {
                        this.autoplayInterval = setInterval(() => $wire.nextSlide(), 5000);
                    },
                    pauseAutoplay() {
                        clearInterval(this.autoplayInterval);
                    },
                    goToSlide(index) { $wire.goToSlide(index); },
                    nextSlide() { $wire.nextSlide(); },
                    prevSlide() { $wire.prevSlide(); }
                }"
                class="relative my-12"
            >
                <div class="relative overflow-hidden rounded-2xl shadow-2xl">
                    <div 
                        class="flex transition-transform duration-700 ease-out" 
                        style="transform: translateX(-{{ $currentSlide * 100 }}%)"
                    >
                        @foreach ($slides as $index => $slide)
                            <div class="w-full flex-shrink-0 relative group">
                                @if($slide['image_link'])
                                    <a href="{{ $slide['image_link'] }}" target="_blank" class="block w-full h-full">
                                        <img 
                                            src="{{ asset($slide['image_path']) }}" 
                                            alt="Slide {{ $index + 1 }}" 
                                            class="w-full object-contain max-h-[600px] min-h-[400px] bg-gray-50 dark:bg-gray-900 transform group-hover:scale-[1.02] transition-transform duration-700"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                            <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                                                <div class="flex items-center gap-2 text-sm font-light">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                    </svg>
                                                    <span>Visitar enlace</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <img 
                                        src="{{ asset($slide['image_path']) }}" 
                                        alt="Slide {{ $index + 1 }}" 
                                        class="w-full object-contain max-h-[600px] min-h-[400px] bg-gray-50 dark:bg-gray-900"
                                    >
                                @endif
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Controles de navegación elegantes -->
                    @if(count($slides) > 1)
                        <button 
                            @click="prevSlide()" 
                            class="absolute left-6 top-1/2 transform -translate-y-1/2 bg-white/10 backdrop-blur-sm text-white p-3 rounded-full shadow-lg hover:bg-white/20 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white/30"
                            aria-label="Slide anterior"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        
                        <button 
                            @click="nextSlide()" 
                            class="absolute right-6 top-1/2 transform -translate-y-1/2 bg-white/10 backdrop-blur-sm text-white p-3 rounded-full shadow-lg hover:bg-white/20 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-white/30"
                            aria-label="Siguiente slide"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif
                </div>

                <!-- Indicadores elegantes -->
                @if(count($slides) > 1)
                    <div class="flex justify-center items-center gap-3 mt-8">
                        @foreach ($slides as $index => $slide)
                            <button 
                                @click="goToSlide({{ $index }})"
                                class="group relative w-2 h-2 rounded-full transition-all duration-300 {{ $currentSlide === $index ? 'bg-gray-900 dark:bg-white scale-125' : 'bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600' }}"
                                aria-label="Ir a diapositiva {{ $index + 1 }}"
                            >
                                <span class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-900 dark:bg-white text-white dark:text-gray-900 text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap">
                                    Diapositiva {{ $index + 1 }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="p-8 max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-2xl font-light text-gray-800 dark:text-white tracking-wide">Gestor de Slider</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Administra las imágenes de tu slider</p>
                </div>
                <button 
                    type="button"
                    wire:click="togglePreview"
                    class="group flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-all duration-300"
                >
                    <span class="text-sm font-light opacity-0 group-hover:opacity-100 transition-opacity duration-300">Ver previsualización</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>

            @if(session()->has('message'))
                <div class="mb-8 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800/50 rounded-lg text-green-700 dark:text-green-400 text-sm" role="alert">
                    {{ session('message') }}
                </div>
            @endif

            <!-- Formulario elegante -->
            <form wire:submit.prevent="addSlide" class="mb-12 bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8">
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Imagen</label>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-3">
                        Tamaño recomendado: 1200 x 600 píxeles
                    </div>
                    <div class="relative border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-xl p-8 hover:border-gray-400 dark:hover:border-gray-600 transition-colors duration-300">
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
                            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Haz clic o arrastra una imagen aquí</p>
                        </div>
                    </div>
                    @error('image') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                @if ($preview)
                    <div class="mb-6">
                        <img 
                            src="{{ $preview }}" 
                            class="w-full object-contain max-h-[400px] min-h-[200px] mx-auto rounded-lg shadow-md"
                        >
                    </div>
                @endif

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Enlace (opcional)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 dark:text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                        </span>
                        <input 
                            type="text" 
                            wire:model="imageLink"
                            class="w-full pl-10 pr-4 py-3 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-transparent transition-colors duration-200"
                            placeholder="https://ejemplo.com"
                        >
                    </div>
                    @error('imageLink') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <button 
                    type="submit"
                    class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 flex items-center justify-center gap-2 text-sm font-medium"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Agregar Imagen
                </button>
            </form>

            <!-- Lista de imágenes -->
            <div>
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-xl font-light text-gray-800 dark:text-white tracking-wide">Imágenes</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Arrastra para reordenar</p>
                    </div>
                    @if(count($slides) > 1)
                        <button 
                            wire:click="saveOrder"
                            id="save-order-button"
                            class="group flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-all duration-300"
                        >
                            <span class="text-sm font-light opacity-0 group-hover:opacity-100 transition-opacity duration-300">Guardar orden</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    @endif
                </div>
                
                @if(count($slides) > 0)
                    <div 
                        wire:ignore
                        id="sortable-slides" 
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
                    >
                        @foreach ($slides as $index => $slide)
                            <div class="group bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden cursor-move transform transition-all duration-300 hover:shadow-lg hover:-translate-y-1" data-id="{{ $slide['id'] ?? 'temp-'.$index }}">
                                <div class="relative">
                                    <img 
                                        src="{{ asset($slide['image_path']) }}" 
                                        alt="Slide {{ $index + 1 }}"
                                        class="w-full h-[250px] object-cover transform group-hover:scale-105 transition-transform duration-500"
                                    >
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <button 
                                            wire:click="removeSlide({{ $index }})"
                                            class="absolute top-4 right-4 text-white bg-red-500/90 hover:bg-red-600 p-2 rounded-full transition-colors duration-200"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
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
                                        <span class="text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 py-1 rounded-full">
                                            #{{ $index + 1 }}
                                        </span>
                                    </div>
                                    @if($slide['image_link'])
                                        <a 
                                            href="{{ $slide['image_link'] }}" 
                                            target="_blank"
                                            class="mt-3 inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium group/link"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover/link:translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                            <span class="truncate">{{ $slide['image_link'] }}</span>
                                        </a>
                                    @else
                                        <p class="mt-3 text-sm text-gray-500 dark:text-gray-400 italic">Sin enlace</p>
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
                    <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl shadow-lg border-2 border-dashed border-gray-300 dark:border-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">No hay imágenes en el slider</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">Agrega algunas usando el formulario de arriba</p>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
