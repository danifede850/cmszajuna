<div class="rounded-lg overflow-hidden border border-red-900">
    <div class="bg-[#04324d] p-4 rounded-b-lg">
        <h3 class="text-xl font-semibold text-white text-center">{{ $content['title'] ?? '¿Qué es English Does Work?' }}</h3>
    </div>
    <div class="bg-white p-5">
        <div class="flex items-center justify-between">
            <div class="flex-shrink-0">
                <div class="flex items-center justify-center w-24 h-24 rounded-full {{ isset($content['imageUrl']) ? '' : 'bg-[#39a900] text-white' }}">
                    @if(isset($content['imageUrl']) && !empty($content['imageUrl']))
                        <img src="{{ $content['imageUrl'] }}" alt="{{ $content['title'] ?? 'Imagen informativa' }}" class="w-full h-full object-cover rounded-full">
                    @else
                        <div class="flex flex-col items-center justify-center text-3xl font-bold">
                            <span>HI</span>
                            <div class="flex -mt-1">
                                <span class="block w-4 h-1 bg-white rounded-full"></span>
                                <span class="block w-4 h-1 bg-white rounded-full ml-1"></span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <p class="text-zinc-800 text-base text-justify">{{ $content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.' }}</p>
        </div>
    </div>
</div> 