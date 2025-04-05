<x-landing.elements :content="$content">
    <div class="space-y-2">
        @foreach ($content['items'] as $index => $item)
            <div class="flex items-center gap-2">
                <a href="{{ $item['redirect'] ?? '#' }}"
                    class="flex items-center gap-2 w-full {{ !empty($item['redirect']) ? '' : 'pointer-events-none' }}">
                    <img src="{{ $item['icon'] }}" alt="{{ $item['title'] }}"
                        class="size-12 object-cover bg-[#34a900] rounded-full p-1 translate-x-3 z-10">
                    <p class="bg-[#04324d] w-full text-white py-2 pl-6 pr-1 rounded-lg -translate-x-3 z-0 font-bold">
                        {{ $item['title'] }}</p>
                </a>
            </div>
        @endforeach
    </div>
</x-landing.elements>