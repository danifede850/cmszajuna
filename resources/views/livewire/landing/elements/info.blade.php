<x-landing.elements :content="$content">
@if(isset($content['items']) && count($content['items']) > 0)
    <div class="space-y-4">
        @foreach($content['items'] as $item)
        <div class="rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
            <div class="bg-[#04324d] p-4">
                <h3 class="text-xl font-semibold text-white text-center">{{ $item['title'] ?? '¿Qué es English Does Work?' }}</h3>
            </div>
            <div class="bg-white p-5">
                <!-- Lista vertical de elementos -->
                <div class="space-y-4">
                    @if(isset($item['elements']) && count($item['elements']) > 0)
                        @foreach($item['elements'] as $element)
                            <div class="flex items-center gap-4">
                                <div class="flex-shrink-0">
                                    @if(isset($element['zajunaIcon']) && !empty($element['zajunaIcon']))
                                        <!-- Icono Zajuna -->
                                        <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                                            <i class="{{ $element['zajunaIcon'] }}" style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        </div>
                                    @elseif(isset($element['imageUrl']) && !empty($element['imageUrl']))
                                        <div class="w-16 h-16 rounded-full overflow-hidden bg-[#39a900] p-1">
                                            <img src="{{ $element['imageUrl'] }}" alt="{{ $element['text'] ?? 'Imagen informativa' }}" class="w-full h-full object-cover rounded-full">
                                        </div>
                                    @else
                                        <!-- Icono por defecto -->
                                        <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                                            <div class="flex flex-col items-center justify-center text-lg font-bold">
                                                <span>HI</span>
                                                <div class="flex -mt-1">
                                                    <span class="block w-2 h-0.5 bg-white rounded-full"></span>
                                                    <span class="block w-2 h-0.5 bg-white rounded-full ml-1"></span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    @php
                                        $text = $element['text'] ?? 'Información descriptiva del elemento.';
                                        $lines = explode("\n", $text);
                                    @endphp
                                    
                                    @if(count($lines) > 1)
                                        <!-- Texto multilínea -->
                                        <div class="space-y-2">
                                            @foreach($lines as $line)
                                                @if(trim($line))
                                                    <p class="text-zinc-800 text-base leading-relaxed">
                                                        <span class="font-bold">
                                                            @if(str_starts_with(trim($line), '•'))
                                                                {{ trim($line) }}
                                                            @else
                                                                • {{ trim($line) }}
                                                            @endif
                                                        </span>
                                                    </p>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        <!-- Texto de una sola línea -->
                                        <p class="text-zinc-800 text-base leading-relaxed">
                                            <span class="font-bold">
                                                @if(str_starts_with(trim($text), '•'))
                                                    {{ trim($text) }}
                                                @else
                                                    • {{ trim($text) }}
                                                @endif
                                            </span>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Compatibilidad con formato anterior -->
                        <div class="flex items-center gap-4">
                    <div class="flex-shrink-0">
                            @if(isset($item['zajunaIcon']) && !empty($item['zajunaIcon']))
                                <!-- Icono Zajuna -->
                                <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                                    <i class="{{ $item['zajunaIcon'] }}" style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                </div>
                            @elseif(isset($item['imageUrl']) && !empty($item['imageUrl']))
                                    <div class="w-16 h-16 rounded-full overflow-hidden bg-[#39a900] p-1">
                                <img src="{{ $item['imageUrl'] }}" alt="{{ $item['title'] ?? 'Imagen informativa' }}" class="w-full h-full object-cover rounded-full">
                                    </div>
                            @else
                                    <!-- Icono por defecto -->
                                    <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                                        <div class="flex flex-col items-center justify-center text-lg font-bold">
                                    <span>HI</span>
                                    <div class="flex -mt-1">
                                                <span class="block w-2 h-0.5 bg-white rounded-full"></span>
                                                <span class="block w-2 h-0.5 bg-white rounded-full ml-1"></span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                @php
                                    $text = $content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.';
                                    $lines = explode("\n", $text);
                                @endphp
                                
                                @if(count($lines) > 1)
                                    <!-- Texto multilínea -->
                                    <div class="space-y-2">
                                        @foreach($lines as $line)
                                            @if(trim($line))
                                                <p class="text-zinc-800 text-base leading-relaxed">
                                                    <span class="font-bold">
                                                        @if(str_starts_with(trim($line), '•'))
                                                            {{ trim($line) }}
                                                        @else
                                                            • {{ trim($line) }}
                                                        @endif
                                                    </span>
                                                </p>
                                            @endif
                                        @endforeach
                                </div>
                                @else
                                    <!-- Texto de una sola línea -->
                                    <p class="text-zinc-800 text-base leading-relaxed">
                                        <span class="font-bold">
                                            @if(str_starts_with(trim($text), '•'))
                                                {{ trim($text) }}
                                            @else
                                                • {{ trim($text) }}
                                            @endif
                                        </span>
                                    </p>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- Backward compatibility for old format -->
    <div class="rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
        <div class="bg-[#04324d] p-4">
            <h3 class="text-xl font-semibold text-white text-center">{{ $content['title'] ?? '¿Qué es English Does Work?' }}</h3>
        </div>
        <div class="bg-white p-5">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0">
                        @if(isset($content['zajunaIcon']) && !empty($content['zajunaIcon']))
                        <!-- Icono Zajuna -->
                        <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                            <i class="{{ $content['zajunaIcon'] }}" style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                        </div>
                        @elseif(isset($content['imageUrl']) && !empty($content['imageUrl']))
                        <div class="w-16 h-16 rounded-full overflow-hidden bg-[#39a900] p-1">
                            <img src="{{ $content['imageUrl'] }}" alt="{{ $content['title'] ?? 'Imagen informativa' }}" class="w-full h-full object-cover rounded-full">
                        </div>
                        @else
                        <div class="w-16 h-16 rounded-full bg-[#39a900] text-white flex items-center justify-center">
                            <div class="flex flex-col items-center justify-center text-lg font-bold">
                                <span>HI</span>
                                <div class="flex -mt-1">
                                    <span class="block w-2 h-0.5 bg-white rounded-full"></span>
                                    <span class="block w-2 h-0.5 bg-white rounded-full ml-1"></span>
                                </div>
                                </div>
                            </div>
                        @endif
                    </div>
                <div class="flex-1">
                    @php
                        $text = $content['description'] ?? 'Es el programa de formación de inglés virtual que ofrece el SENA, una alternativa en línea cuyo, objetivo principal es llegar a todas las regiones del país y fortalecer las habilidades lingüísticas y comunicativas en inglés de los colombianos.';
                        $lines = explode("\n", $text);
                    @endphp
                    
                    @if(count($lines) > 1)
                        <!-- Texto multilínea -->
                        <div class="space-y-2">
                            @foreach($lines as $line)
                                @if(trim($line))
                                    <p class="text-zinc-800 text-base leading-relaxed">
                                        <span class="font-bold">
                                            @if(str_starts_with(trim($line), '•'))
                                                {{ trim($line) }}
                                            @else
                                                • {{ trim($line) }}
                                            @endif
                                        </span>
                                    </p>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <!-- Texto de una sola línea -->
                        <p class="text-zinc-800 text-base leading-relaxed">
                            <span class="font-bold">
                                @if(str_starts_with(trim($text), '•'))
                                    {{ trim($text) }}
                                @else
                                    • {{ trim($text) }}
                                @endif
                            </span>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
</x-landing.elements> 