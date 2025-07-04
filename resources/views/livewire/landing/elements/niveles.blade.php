<x-landing.elements :content="$content">
@if(isset($content['items']) && count($content['items']) > 0)
    <div class="flex flex-col gap-4">
        @foreach($content['items'] as $index => $item)
        <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                @if(!empty($item['image']))
                    <img src="{{ $item['image'] }}" alt="Imagen del nivel" class=" object-cover rounded" />
                @else
                    <div class="w-full h-20 flex items-center justify-center text-white bg-green-700 rounded">
                        <span class="font-semibold">{{ $item['name'] ?? 'Sin nombre' }}</span>
                    </div>
                @endif
            </div>
            <div class="p-4 text-center">
                <h4 class="font-semibold text-gray-900 mb-2">{{ $item['name'] ?? 'Sin nombre' }}</h4>
                <p class="text-gray-700 text-sm">
                    {{ $item['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}
                </p>
            </div>
            <div class="flex">
                <a href="{{ !empty($item['pdf_url']) ? $item['pdf_url'] : '#' }}" target="_blank" class="w-1/2" style="background:{{ $content['pdf_button_color'] ?? '#04324d' }}; color:{{ $content['pdf_text_color'] ?? '#ffffff' }}; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s;{{ empty($item['pdf_url']) ? ' opacity-50 pointer-events-none' : '' }}">Ver PDF</a>
                <a href="{{ !empty($item['inscripcion_url']) ? $item['inscripcion_url'] : '#' }}" target="_blank" class="w-1/2" style="background:{{ $content['inscripcion_button_color'] ?? '#FFA900' }}; color:{{ $content['inscripcion_text_color'] ?? '#222222' }}; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s;{{ empty($item['inscripcion_url']) ? ' opacity-50 pointer-events-none' : '' }}">Inscríbete</a>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- Compatibilidad con el formato anterior -->
    <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            @if(!empty($content['image']))
                <img src="{{ $content['image'] }}" alt="Imagen del nivel" class="w-full h-20 object-cover rounded" />
            @else
                <div class="w-full h-20 flex items-center justify-center text-white bg-green-700 rounded">
                    <span class="font-semibold">{{ $content['name'] ?? 'Sin nombre' }}</span>
                </div>
            @endif
        </div>
        <div class="p-4 text-center">
            <h4 class="font-semibold text-gray-900 mb-2">{{ $content['name'] ?? 'Sin nombre' }}</h4>
            <p class="text-gray-700 text-sm">
                {{ $content['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}
            </p>
        </div>
        <div class="flex">
            <a href="#" class="w-1/2" style="background:{{ $content['pdf_button_color'] ?? '#04324d' }}; color:{{ $content['pdf_text_color'] ?? '#ffffff' }}; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s; opacity:0.5; pointer-events:none;">Ver PDF</a>
            <a href="#" class="w-1/2" style="background:{{ $content['inscripcion_button_color'] ?? '#FFA900' }}; color:{{ $content['inscripcion_text_color'] ?? '#222222' }}; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s; opacity:0.5; pointer-events:none;">Inscríbete</a>
        </div>
    </div>
@endif
</x-landing.elements> 