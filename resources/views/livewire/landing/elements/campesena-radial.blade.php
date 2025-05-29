<x-landing.elements :content="$content">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 p-6 text-white">
            <h2 class="text-2xl font-bold">{{ $content['title'] ?? '¿Qué es Campesena Radial?' }}</h2>
        </div>

        <!-- Contenido -->
        <div class="lg:flex lg:space-x-8 p-6">
            
            <!-- Texto -->
            <div class="lg:w-1/2 mb-6 lg:mb-0">
                <p class="text-gray-700 text-lg leading-relaxed">
                    {{ $content['text'] ?? 'Es una iniciativa transformadora para nuestros campesinos y campesinas.' }}
                </p>
            </div>

            <!-- Video -->
            <div class="lg:w-1/2">
                <div class="bg-gray-100 rounded-lg overflow-hidden">
                    <div class="aspect-video bg-black">
                        @if(isset($content['videoUrl']) && !empty($content['videoUrl']))
                            <iframe 
                                src="{{ $content['videoUrl'] }}"
                                class="w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-white">
                                <div class="text-center">
                                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                                    </svg>
                                    <p class="opacity-75">Video no disponible</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-landing.elements> 