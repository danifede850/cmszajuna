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
    </style>
    <div class="space-y-2">
        @foreach ($content['items'] as $index => $item)
            <div class="flex items-center gap-2">
                <a href="{{ $item['redirect'] ?? '#' }}"
                    class="menu-hover flex items-center gap-2 w-full {{ !empty($item['redirect']) ? '' : 'pointer-events-none' }}">
                    @if(!empty($item['zajunaIcon']) || !empty($item['icon']))
                        <div class="relative flex items-center justify-center w-12 h-12 rounded-full translate-x-3 z-10"
                             style="background-color: #34a900;">
                            @if(!empty($item['zajunaIcon']))
                                <i class="{{ $item['zajunaIcon'] }} text-white" style="font-size: 24px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @else
                                <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}"
                                    class="menu-icon w-8 h-8 object-cover rounded-full">
                            @endif
                        </div>
                        <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold"
                           style="background-color: {{ $content['barColor'] ?? '#04324d' }};">
                            {{ $item['title'] }}</p>
                    @else
                        <p class="menu-text w-full text-white py-2 px-4 rounded-lg font-bold"
                           style="background-color: {{ $content['barColor'] ?? '#04324d' }};">
                            {{ $item['title'] }}</p>
                    @endif
                </a>
            </div>
        @endforeach
    </div>
</x-landing.elements>