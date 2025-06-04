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
                    <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}"
                        class="menu-icon size-12 object-cover rounded-full p-1 translate-x-3 z-10 w-[4%] h-[4%]"
                        style="background-color: #34a900;">
                    <p class="menu-text w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold"
                       style="background-color: #04324d;">
                        {{ $item['title'] }}</p>
                </a>
            </div>
        @endforeach
    </div>
</x-landing.elements>