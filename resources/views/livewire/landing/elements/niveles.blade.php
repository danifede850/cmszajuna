@if(isset($content['items']) && count($content['items']) > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($content['items'] as $item)
        <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
            @if(isset($item['image']) && !empty($item['image']))
                <div class="relative">
                    <img src="{{ $item['image'] }}" alt="{{ $item['alt'] ?? 'Nivel' }}" class="w-full h-auto object-contain">
                </div>
            @else
                <div class="bg-gray-100 w-full aspect-[3/1] flex items-center justify-center">
                    <span class="text-gray-400">Sin imagen</span>
                </div>
            @endif
            
            <div class="p-4">
                <p class="text-gray-700 text-center">{{ $item['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}</p>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- Compatibilidad con el formato anterior -->
    <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
        @if(isset($content['image']) && !empty($content['image']))
            <div class="relative">
                <img src="{{ $content['image'] }}" alt="{{ $content['alt'] ?? 'Nivel' }}" class="w-full h-auto object-contain">
                <!-- Debug info (eliminar después) -->
                <div class="hidden">Imagen URL: {{ $content['image'] }}</div>
            </div>
        @else
            <div class="bg-gray-100 w-full aspect-[3/1] flex items-center justify-center">
                <span class="text-gray-400">Sin imagen</span>
            </div>
        @endif
        
        <div class="p-4">
            <p class="text-gray-700 text-center">{{ $content['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}</p>
        </div>
    </div>
@endif 