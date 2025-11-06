<x-landing.elements :content="$content">
    <style>
        /* Estilo simple para el hover */
        .menu-hover:hover .menu-icon {
            background-color: {{ $content['hoverColor'] ?? '#39a900' }} !important;
            transition: background-color 0.2s ease;
        }
        .menu-hover:hover .menu-text {
            background-color: {{ $content['hoverColor'] ?? '#39a900' }} !important;
            transition: background-color 0.2s ease;
        }
        
        /* Estilos para el menú responsivo */
        .menu-toggle {
            background-color: {{ $content['circleColor'] ?? '#34a900' }};
        }
        .menu-toggle-text {
            background-color: {{ $content['barColor'] ?? '#04324d' }};
        }
    </style>
    
    <div x-data="{ isMenuOpen: false }" class="w-full">
        <!-- Botón "Menú principal" - visible solo en móviles -->
        <div class="lg:hidden mb-4">
            <button @click="isMenuOpen = !isMenuOpen" 
                    class="menu-hover flex items-center gap-2 w-full">
                <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10 menu-toggle">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </div>
                <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold menu-toggle-text">
                    Menú principal
                </p>
            </button>
        </div>
        
        <!-- Contenedor del menú con transiciones -->
        <div x-show="isMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="lg:block space-y-2">
            @foreach ($content['items'] as $index => $item)
                <div class="flex items-center gap-2">
                    <a href="{{ $item['redirect'] ?? '#' }}"
                        class="menu-hover flex items-center gap-2 w-full {{ !empty($item['redirect']) ? '' : 'pointer-events-none' }}">
                        <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10"
                             style="background-color: {{ $content['circleColor'] ?? '#34a900' }};">
                            @if(!empty($item['zajunaIcon']))
                                <i class="{{ $item['zajunaIcon'] }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($item['icon']))
                                <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}"
                                    class="menu-icon w-8 h-8 object-cover rounded-full">
                            @else
                                <!-- Círculo vacío cuando no hay icono -->
                                <div class="w-6 h-6 rounded-full"></div>
                            @endif
                        </div>
                        <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold"
                           style="background-color: {{ $content['barColor'] ?? '#04324d' }};">
                            {{ $item['title'] }}</p>
                    </a>
                </div>
            @endforeach
        </div>
        
        <!-- Menú siempre visible en desktop -->
        <div class="hidden lg:block space-y-2">
            @foreach ($content['items'] as $index => $item)
                <div class="flex items-center gap-2">
                    <a href="{{ $item['redirect'] ?? '#' }}"
                        class="menu-hover flex items-center gap-2 w-full {{ !empty($item['redirect']) ? '' : 'pointer-events-none' }}">
                        <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10"
                             style="background-color: {{ $content['circleColor'] ?? '#34a900' }};">
                            @if(!empty($item['zajunaIcon']))
                                <i class="{{ $item['zajunaIcon'] }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @elseif(!empty($item['icon']))
                                <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}"
                                    class="menu-icon w-8 h-8 object-cover rounded-full">
                            @else
                                <!-- Círculo vacío cuando no hay icono -->
                                <div class="w-6 h-6 rounded-full"></div>
                            @endif
                        </div>
                        <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold"
                           style="background-color: {{ $content['barColor'] ?? '#04324d' }};">
                            {{ $item['title'] }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</x-landing.elements>