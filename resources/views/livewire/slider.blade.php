<div>
    @if($previewMode)
        <div class="relative max-w-6xl mx-auto">
            <!-- Botón para volver -->
            <button 
                wire:click="togglePreview" 
                class="mb-8 inline-flex items-center text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver al gestor
            </button>

            <div 
                x-data="{ 
                    activeSlide: @entangle('currentSlide'),
                    init() {
                        this.startAutoplay();
                    },
                    startAutoplay() {
                        setInterval(() => {
                            $wire.nextSlide();
                        }, 5000);
                    }
                }"
                class="relative"
            >
                <div class="relative overflow-hidden rounded-lg shadow-lg">
                    <div 
                        class="flex transition-transform duration-1000 ease-in-out" 
                        style="transform: translateX(-{{ $currentSlide * 100 }}%)"
                    >
                        @foreach ($slides as $index => $slide)
                            <div class="w-full flex-shrink-0 relative">
                                @if($slide['image_link'])
                                    <a 
                                        href="{{ $slide['image_link'] }}" 
                                        target="_blank"
                                        class="block w-full h-full cursor-pointer"
                                    >
                                        <img 
                                            src="{{ asset($slide['image_path']) }}" 
                                            alt="Slide {{ $index + 1 }}" 
                                            class="w-full object-cover object-center"
                                            style="aspect-ratio: 16 / 9;"
                                        >
                                    </a>
                                @else
                                    <img 
                                        src="{{ asset($slide['image_path']) }}" 
                                        alt="Slide {{ $index + 1 }}" 
                                        class="w-full object-cover object-center"
                                        style="aspect-ratio: 16 / 9;"
                                    >
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Indicadores de diapositiva -->
                @if(count($slides) > 1)
                    <div class="flex justify-center space-x-2 mt-4">
                        @foreach ($slides as $index => $slide)
                            <button 
                                wire:click="goToSlide({{ $index }})"
                                class="w-3 h-3 rounded-full transition-all duration-300 {{ $currentSlide === $index ? 'bg-blue-500 scale-110' : 'bg-gray-300 hover:bg-gray-400' }}"
                                aria-label="Ir a diapositiva {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="p-4">
            <h2 class="text-xl font-bold mb-4">Gestor de Slider</h2>

            <div class="flex space-x-4 mb-4">
                <button 
                    type="button"
                    wire:click="togglePreview"
                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-700 transition"
                >
                    Ver Previsualización
                </button>
            </div>

            <!-- Mensaje de éxito -->
            @if(session()->has('message'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p>{{ session('message') }}</p>
                </div>
            @endif

            <!-- Formulario para subir imágenes -->
            <form wire:submit.prevent="addSlide" class="mt-6 bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm">
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Subir Imagen:</label>
                    <div class="text-sm text-gray-500 mb-2">
                        Tamaño recomendado: 662 x 350 píxeles o proporcional
                        <br>
                        Tamaño máximo del archivo: 2 MB (2048 KB)
                    </div>
                    <input 
                        type="file" 
                        wire:model="image"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        accept="image/*"
                    >
                    @error('image') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Vista previa de la imagen seleccionada -->
                @if ($preview)
                    <div class="mb-4">
                        <p class="text-gray-700 dark:text-gray-300 font-medium mb-2">Previsualización:</p>
                        <div class="max-w-xl rounded-lg overflow-hidden">
                            <img 
                                src="{{ $preview }}" 
                                class="w-full object-cover object-center"
                                style="aspect-ratio: 16 / 9;"
                            >
                        </div>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Enlace (opcional):</label>
                    <input 
                        type="text" 
                        wire:model="imageLink"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="https://ejemplo.com"
                    >
                    @error('imageLink') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <button 
                    type="submit"
                    class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Agregar Imagen
                </button>
            </form>

            <!-- Lista de imágenes guardadas -->
            <div class="mt-6">
                <h2 class="text-lg font-semibold mb-4">Imágenes en el Slider</h2>
                <div 
                    id="sortable-slides" 
                    class="grid gap-4 md:grid-cols-2 lg:grid-cols-3"
                    x-data="{
                        sortableInstance: null,
                        init() {
                            // Check if SortableJS is already loaded
                            if (typeof Sortable !== 'undefined') {
                                this.initSortable();
                            } else {
                                // Load SortableJS dynamically
                                const script = document.createElement('script');
                                script.src = 'https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js';
                                script.onload = () => this.initSortable();
                                document.head.appendChild(script);
                            }
                        },
                        initSortable() {
                            this.sortableInstance = new Sortable(this.$el, {
                                animation: 150,
                                ghostClass: 'bg-blue-100',
                                onEnd: function(evt) {
                                    // Actualizar el orden de los slides en Livewire
                                    @this.updateSlidesOrder(
                                        Array.from(evt.to.children).map(item => item.getAttribute('data-id'))
                                    );
                                }
                            });
                        }
                    }"
                >
                    @foreach ($slides as $index => $slide)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden cursor-move" data-id="{{ $slide['id'] ?? 'temp-'.$index }}">
                            <div class="p-2 flex items-center bg-gray-100 dark:bg-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                                </svg>
                                <span class="text-sm text-gray-600 dark:text-gray-300">Arrastrar para reordenar</span>
                            </div>
                            <img 
                                src="{{ asset($slide['image_path']) }}" 
                                alt="Slide {{ $index + 1 }}"
                                class="w-full object-cover object-center"
                                style="aspect-ratio: 16 / 9;"
                            >
                            <div class="p-4">
                                <div class="flex items-center justify-between">
                                    <a 
                                        href="{{ $slide['image_link'] }}" 
                                        target="_blank"
                                        class="text-blue-500 hover:text-blue-700 truncate flex-1"
                                    >
                                        {{ $slide['image_link'] ?: 'Sin enlace' }}
                                    </a>
                                    <div class="flex ml-2">
                                        <button 
                                            wire:click="removeSlide({{ $index }})"
                                            class="ml-1 bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 transition"
                                        >
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Botón para guardar el orden -->
                @if(count($slides) > 1)
                    <div class="mt-6 flex justify-end">
                        <button 
                            wire:click="saveOrder"
                            id="save-order-button"
                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700 transition"
                        >
                            Guardar Orden
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
