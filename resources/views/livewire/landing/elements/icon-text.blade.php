<x-landing.elements :content="$content">
    <div class="p-6 bg-white rounded-lg shadow-sm">
        <div class="flex items-center space-x-4">
            <!-- Imagen a la izquierda -->
            <div class="flex-shrink-0">
                @if($content['image'])
                    <img src="{{ $content['image'] }}" 
                         alt="Imagen" 
                         class="w-20 h-20 object-cover rounded-lg">
                @else
                    <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
            </div>
            
            <!-- Contenido a la derecha -->
            <div class="flex-1 min-w-0">
                <!-- Descripción -->
                @if($content['description'])
                    <p class="text-sm leading-relaxed" style="color: {{ $content['textColor'] }}">
                        {{ $content['description'] }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-landing.elements> 