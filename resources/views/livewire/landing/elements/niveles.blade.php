@if(isset($content['items']) && count($content['items']) > 0)
    <div class="flex flex-col gap-4">
        @foreach($content['items'] as $item)
        <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
            <div class="flex items-center justify-between bg-green-600 p-2">
                <span class="text-white font-semibold">English does work - level 1</span>
                <span class="bg-white text-green-600 font-bold rounded-full px-3 py-1 ml-2">Inglés 1</span>
            </div>
            <div class="p-4 text-center">
                <p class="text-gray-700 text-sm">
                    {{ $item['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}
                </p>
            </div>
            <div class="flex">
                <a href="{{ !empty($item['pdf_url']) ? $item['pdf_url'] : '#' }}" target="_blank" class="w-1/2" style="background:#04324d; color:white; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s;{{ empty($item['pdf_url']) ? ' opacity-50 pointer-events-none' : '' }}">Ver PDF</a>
                <a href="{{ !empty($item['inscripcion_url']) ? $item['inscripcion_url'] : '#' }}" class="w-1/2" style="background:#FFA900; color:#222; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s;{{ empty($item['inscripcion_url']) ? ' opacity-50 pointer-events-none' : '' }}">Inscríbete</a>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- Compatibilidad con el formato anterior -->
    <div class="bg-white rounded-lg overflow-hidden shadow-sm border border-gray-100">
        <div class="flex items-center justify-between bg-green-600 p-2">
            <span class="text-white font-semibold">English does work - level 1</span>
            <span class="bg-white text-green-600 font-bold rounded-full px-3 py-1 ml-2">Inglés 1</span>
        </div>
        <div class="p-4 text-center">
            <p class="text-gray-700 text-sm">
                {{ $content['description'] ?? 'Afianzamiento de herramientas básicas para la comunicación en inglés.' }}
            </p>
        </div>
        <div class="flex">
            <a href="#" class="w-1/2" style="background:#04324d; color:white; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s; opacity:0.5; pointer-events:none;">Ver PDF</a>
            <a href="#" class="w-1/2" style="background:#FFA900; color:#222; font-weight:bold; padding:0.5rem; text-align:center; transition:background 0.2s; opacity:0.5; pointer-events:none;">Inscríbete</a>
        </div>
    </div>
@endif 