<x-landing.elements :content="$content">
    @if (isset($content['tabs']) && count($content['tabs']) > 0)

        
        <div class="flex justify-center">
            <div class="w-full">
                <!-- Pestañas -->
                <div class="flex w-full text-center">
                    @foreach ($content['tabs'] as $index => $tab)
                        <div 
                            class="flex items-center justify-center w-1/4 max-w-[11.25rem] min-w-[6.25rem] h-12 text-white font-bold cursor-pointer rounded-t-xl transition-opacity duration-200 {{ $activeTab === $index ? 'bg-green-600 opacity-100' : 'bg-gray-500 opacity-50' }}"
                            wire:click="setActiveTab({{ $index }})"
                        >
                            {{ $tab['label'] ?? 'Manual ' . ($index + 1) }}
                        </div>
                    @endforeach
                </div>

                <!-- Contenido de la pestaña activa -->
                <div class="rounded-xl">
                    @if (isset($content['tabs']) && count($content['tabs']) > 0 && isset($content['tabs'][$activeTab]))
                        <div class="relative flex transition-opacity duration-200 opacity-100">
                            @if (isset($content['tabs'][$activeTab]['pdf']) && $content['tabs'][$activeTab]['pdf'])
                                <a 
                                    href="{{ $content['tabs'][$activeTab]['pdf'] }}" 
                                    target="_blank" 
                                    class="absolute top-4 right-4 font-bold text-blue-600 hover:text-blue-800 bg-white px-3 py-1 rounded shadow-md z-10"
                                >
                                    Ver PDF
                                </a>
                            @endif
                            
                            @if (isset($content['tabs'][$activeTab]['img']) && $content['tabs'][$activeTab]['img'])
                                <img 
                                    src="{{ $content['tabs'][$activeTab]['img'] }}" 
                                    alt="{{ $content['tabs'][$activeTab]['label'] ?? 'Manual' }}" 
                                    class="w-full rounded-b-xl shadow"
                                />
                            @else
                                <div class="w-full h-64 bg-gray-200 dark:bg-gray-700 rounded-b-xl shadow flex items-center justify-center">
                                    <div class="text-center text-gray-500 dark:text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-2 opacity-50 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <p>Sin imagen</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Script para asegurar la sincronización con PlaylistVideos -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Emitir eventos después de que el DOM esté listo
                setTimeout(function() {
                    @this.call('triggerTabSync');
                }, 200);
            });
            
            // También emitir cuando Livewire esté completamente cargado
            document.addEventListener('livewire:navigated', function() {
                setTimeout(function() {
                    @this.call('triggerTabSync');
                }, 200);
            });
            
            // Emitir cuando el componente Livewire se monte
            window.addEventListener('livewire:init', function() {
                setTimeout(function() {
                    @this.call('triggerTabSync');
                }, 300);
            });
        </script>
    @else
        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
            <div class="flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <p>No hay manuales configurados</p>
            </div>
        </div>
    @endif
</x-landing.elements> 