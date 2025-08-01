<x-landing.elements :content="$content" :noColspan="true">
    <!-- Desplegables Campesena -->
    <div class="space-y-6">
        <!-- Título general -->
        @if(isset($content['generalTitle']) && $content['generalTitle'])
            <div class="text-center">
                <div class="inline-block text-white px-6 py-3 rounded-full font-medium text-lg shadow-lg" 
                     style="background-color: {{ $content['titleBackgroundColor'] ?? '#04324d' }};">
                    {{ $content['generalTitle'] }}
                </div>
            </div>
        @endif
        
        @if(isset($content['desplegables']) && count($content['desplegables']) > 0)
            <div class="space-y-8">
                @foreach($content['desplegables'] as $desplegable)
                    <div class="relative overflow-hidden p-[10px]" x-data="{ open: false }">
                        <!-- Contenedor principal del botón -->
                        <div @click="open = !open" class="relative flex items-center cursor-pointer ">
                            <!-- Elemento azul con estilos específicos -->
                            <div class="relative h-16 rounded-l-[8rem] rounded-r-[3rem] text-start flex items-center pl-4 shadow-lg z-0 max-w-full" 
                                 style="width: min(95%, calc(100% - 2rem)); background-color: {{ $content['iconBackgroundColor'] ?? '#04324d' }};">
                                @if(!empty($desplegable['zajunaIcon']))
                                    <i class="{{ $desplegable['zajunaIcon'] }} text-white" style="font-size: 28px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                @else
                                    <!-- Icono por defecto si no hay Zajuna -->
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m0 0l7-7m0 0l7 7"/>
                                    </svg>
                                @endif
                            </div>
                            
                            <!-- Barra principal verde con estilos específicos -->
                            <div class="absolute h-12 rounded-xl text-center text-white font-medium flex items-center justify-between px-4 bottom-6 shadow-lg z-10" 
                                 style="left: min(3.5rem, 10%); width: min(calc(100% - 4rem), calc(100% - 56px)); max-width: calc(100% - 4rem); background-color: {{ $content['barBackgroundColor'] ?? '#39a900' }};">
                                <span>{{ $desplegable['title'] ?? 'Desplegable' }}</span>
                                <!-- Indicador de expansión integrado -->
                                <flux:icon 
                                    name="chevron-down" 
                                    class="w-5 h-5 text-white transition-transform duration-200"
                                    x-bind:class="open ? 'rotate-180' : ''"
                                />
                            </div>
                        </div>
                        
                        <!-- Contenido desplegable -->
                        <div 
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform -translate-y-2"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform -translate-y-2"
                            class="mt-4 bg-white p-6 rounded-xl border border-gray-200 shadow-lg"
                        >
                            @if(isset($desplegable['elements']) && count($desplegable['elements']) > 0)
                                <div class="space-y-6">
                                    @foreach($desplegable['elements'] as $element)
                                        <div class="border border-gray-200 rounded-lg p-4">
                                            <h4 class="font-medium text-gray-900 mb-4 text-lg">{{ $element['name'] }}</h4>
                                            <div class="flex flex-wrap gap-3">
                                                @if(!empty($element['infoPrograma']))
                                                    <a href="{{ $element['infoPrograma'] }}" 
                                                       target="_blank"
                                                       class="bg-[#04324d] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-opacity-90 transition-colors">
                                                        Info. Programa
                                                    </a>
                                                @endif
                                                @if(!empty($element['verVideo']))
                                                    <a href="{{ $element['verVideo'] }}" 
                                                       target="_blank"
                                                       class="bg-[#04324d] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-opacity-90 transition-colors">
                                                        Ver Video
                                                    </a>
                                                @endif
                                                @if(!empty($element['descargarApp']))
                                                    <a href="{{ $element['descargarApp'] }}" 
                                                       target="_blank"
                                                       class="bg-[#04324d] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-opacity-90 transition-colors">
                                                        Descargar APP
                                                    </a>
                                                @endif
                                                @if(!empty($element['cartilla']))
                                                    <a href="{{ $element['cartilla'] }}" 
                                                       target="_blank"
                                                       class="bg-[#04324d] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-opacity-90 transition-colors">
                                                        Cartilla
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <p class="text-gray-500">No hay elementos configurados para este desplegable</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500">No hay desplegables configurados</p>
            </div>
        @endif
    </div>
</x-landing.elements> 