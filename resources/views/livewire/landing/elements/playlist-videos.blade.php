<x-landing.elements :content="$content">
    <div class="w-full bg-[#e6e6e6]">
        <!-- Título principal -->
        <div class="bg-[#04324d] text-white text-center py-4 mb-6 rounded-t-lg">
            <h2 class="text-2xl font-bold">{{ $content['title'] ?? 'Lista de Reproducción' }}</h2>
        </div>



        <!-- Filtros de categorías y buscador -->
        @if(count($availableUserTypes) > 0)
            <div class="mb-6 px-4">

                
                
                <!-- Buscador -->
                <div class="flex justify-end">
                    <div class="relative max-w-md">
                        <input 
                            type="text" 
                            wire:model.live="searchTerm" 
                            placeholder="Buscar video..." 
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#04324d] focus:border-transparent"
                        >
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Buscador solo (sin categorías) -->
            <div class="mb-6 flex justify-end px-4">
                <div class="relative max-w-md">
                    <input 
                        type="text" 
                        wire:model.live="searchTerm" 
                        placeholder="Buscar video..." 
                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#04324d] focus:border-transparent"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        @if (count($paginatedVideos) > 0)
            <!-- Grid de videos (3 por fila) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 p-4">
                @foreach ($paginatedVideos as $video)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden" x-data="{ 
                        playing: false,
                        videoId: '{{ $this->getYoutubeId($video['url'] ?? '') }}',
                        playVideo() {
                            this.playing = true;
                        },
                        stopVideo() {
                            this.playing = false;
                        }
                    }">
                        <!-- Título superior con background #04324d -->
                        <div class="bg-[#04324d] text-white text-center py-3">
                            <h3 class="font-bold text-lg">
                                {{ $video['title'] ?? 'Sin título' }}
                            </h3>
                        </div>

                        <!-- Contenedor del video -->
                        <div class="relative">
                            <!-- Miniatura del video (mostrar cuando no está reproduciendo) -->
                            <div x-show="!playing" class="relative aspect-video bg-gray-200">
                                @php
                                    $thumbnail = $this->getThumbnail($video['url'] ?? '');
                                    $youtubeId = $this->getYoutubeId($video['url'] ?? '');
                                @endphp
                                
                                @if($thumbnail)
                                    <img 
                                        src="{{ $thumbnail }}" 
                                        alt="{{ $video['title'] ?? 'Video' }}" 
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                @endif

                                <!-- Botón de play superpuesto -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <button 
                                        @click="playVideo()"
                                        class="bg-red-600 hover:bg-red-700 text-white rounded-full p-4 transition-colors duration-200 shadow-lg hover:scale-110 transform"
                                    >
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Iframe del video (mostrar cuando está reproduciendo) -->
                            <div x-show="playing" class="relative aspect-video bg-black">
                                <iframe 
                                    :src="'https://www.youtube.com/embed/' + videoId + '?rel=0'"
                                    class="w-full h-full"
                                    frameborder="0" 
                                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen
                                ></iframe>
                                
                                <!-- Botón para cerrar video -->
                                <button 
                                    @click="stopVideo()"
                                    class="absolute top-2 right-2 bg-black bg-opacity-50 hover:bg-opacity-75 text-white rounded-full p-2 transition-all duration-200"
                                    title="Cerrar video"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Descripción -->
                        @if(!empty($video['description']))
                            <div class="px-4 py-3 bg-gray-50">
                                <p class="text-gray-700 text-lg font-bold text-center leading-relaxed">
                                    {{ $video['description'] }}
                                </p>
                            </div>
                        @endif

                        <!-- Badge de categoría (opcional) -->
                        @if(!empty($video['userType']))
                            <div class="px-4 pb-3 bg-gray-50">
                                <span class="inline-block bg-[#04324d] text-white text-xs px-2 py-1 rounded-full">
                                    {{ $video['userType'] }}
                                </span>
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>

            <!-- Paginación -->
            @if($totalPages > 1)
                <div class="flex justify-center items-center space-x-2 mt-8">
                    <!-- Botón anterior -->
                    <button 
                        wire:click="previousPage" 
                        @if($currentPage <= 1) disabled @endif
                        class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>

                    <!-- Números de página -->
                    @for($page = 1; $page <= $totalPages; $page++)
                        <button 
                            wire:click="goToPage({{ $page }})"
                            class="px-4 py-2 text-sm font-medium {{ $currentPage == $page ? 'text-white bg-[#04324d] border-[#04324d]' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50' }} border"
                        >
                            {{ $page }}
                        </button>
                    @endfor

                    <!-- Botón siguiente -->
                    <button 
                        wire:click="nextPage" 
                        @if($currentPage >= $totalPages) disabled @endif
                        class="px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>

                <!-- Información de paginación -->
                <div class="text-center mt-4 text-sm text-gray-500">
                    Página {{ $currentPage }} de {{ $totalPages }} 
                    ({{ count($filteredVideos) }} videos total)
                </div>
            @endif

        @else
            <!-- Estado vacío -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    
                    @if(!empty($searchTerm))
                        <h3 class="text-lg font-medium text-gray-900 mb-2">
                            No se encontraron videos
                        </h3>
                        <p class="text-gray-500 mb-4">
                            No hay videos que coincidan con "{{ $searchTerm }}"
                            @if(!empty($currentUserType))
                                en la categoría "{{ ucfirst($currentUserType) }}"
                            @endif
                        </p>
                        <div class="flex gap-2 justify-center">
                            <button 
                                wire:click="$set('searchTerm', '')" 
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#04324d] hover:bg-[#032a3d]"
                            >
                                Limpiar búsqueda
                            </button>
                            @if(!empty($currentUserType))
                                <button 
                                    wire:click="selectCategory('all')" 
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                                >
                                    Ver todas las categorías
                                </button>
                            @endif
                        </div>
                    @elseif(!empty($currentUserType))
                        <h3 class="text-lg font-medium text-gray-900 mb-2">
                            No hay videos en "{{ ucfirst($currentUserType) }}"
                        </h3>
                        <p class="text-gray-500 mb-4">
                            Aún no se han agregado videos a esta categoría
                        </p>
                        <button 
                            wire:click="selectCategory('all')" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#04324d] hover:bg-[#032a3d]"
                        >
                            Ver todos los videos
                        </button>
                    @elseif($currentUserType === '')
                        <h3 class="text-lg font-medium text-gray-900 mb-2">
                            No hay videos sin categoría
                        </h3>
                        <p class="text-gray-500 mb-4">
                            Todos los videos tienen una categoría asignada
                        </p>
                        <button 
                            wire:click="selectCategory('all')" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#04324d] hover:bg-[#032a3d]"
                        >
                            Ver todos los videos
                        </button>
                    @else
                        <h3 class="text-lg font-medium text-gray-900 mb-2">
                            No hay videos disponibles
                        </h3>
                        <p class="text-gray-500">
                            La lista de reproducción está vacía
                        </p>
                    @endif
                </div>
            </div>
        @endif
</div> 
</x-landing.elements> 