<header>
    <div class="bg-[#3366cc] px-4">
        <div class="container mx-auto py-2">
            <a href="https://www.gov.co/" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/logos/gov-logo.svg" alt="Logo" class="w-auto h-6">
            </a>
        </div>
    </div>
    <div class="px-4">
        <div class="container mx-auto py-2 flex justify-between items-center">
            <a href="https://www.sena.edu.co/" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/logos/zajuna-logo.svg" alt="Logo" class="w-auto h-9">
            </a>
            <a href="https://www.sena.edu.co/" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/logos/sena-logo.svg" alt="Logo" class="w-auto h-16">
            </a>
        </div>
    </div>
    <div class="bg-[#04324d] px-4" x-data="{ isOpen: false }">
        <div class="container mx-auto py-4 flex flex-col lg:flex-row lg:justify-end items-center">
            <ul class="hidden lg:flex items-center gap-2 text-white">
                
                
                @foreach ($menu as $index => $item)
                <li>
                    <a class="flex items-center gap-2 hover:text-[#39a900]" 
                       href="{{ str_starts_with($item->url, 'http') ? $item->url : './' . ltrim($item->url, '/') }}"
                       target="{{ $item->target }}"
                    >
                        {{ $item->name }}
                        @if ($item->notification)
                        <img x-data="{ ring: true }"
                             x-init="setInterval(() => {
                                ring = true;
                                setTimeout(() => ring = false, 1000);
                             }, 4000)"
                             :class="{ 'animate-[ring_1s_ease-in-out]': ring }"
                             class="w-4 h-4 origin-top"
                             style="transform-box: fill-box; transform-origin: top"
                             src="https://zajuna.sena.edu.co/img/icons/campana.png" 
                             alt="Notification">
                        @endif
                        @if (!$loop->last)
                        <span class="ml-1 text-white">|</span>
                        @endif
                    </a>
                </li>
                @endforeach
            </ul>
            <button @click="isOpen = !isOpen" class="lg:hidden p-1 bg-[#39a900] rounded-full size-8 ml-auto">
                <img src="https://zajuna.sena.edu.co/img/icons/hamburger-icon.svg" alt="Menu" class="size-full">
            </button>
            <div class="lg:hidden w-full">
                <ul x-show="isOpen" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-90"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-90"
                    class="flex flex-col items-start gap-2 text-white w-full">
                    @auth
                    <li>
                        <a class="flex items-center gap-2 hover:text-[#39a900] bg-[#39a900] text-white px-3 py-1 rounded-lg" 
                           href="{{ route('dashboard.editor') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Volver al Editor
                        </a>
                    </li>
                    @endauth
                    
                    @foreach ($menu as $item)
                    <li>
                        <a class="flex items-center gap-2 hover:text-[#39a900]" 
                           href="{{ str_starts_with($item->url, 'http') ? $item->url : '/' . ltrim($item->url, '/') }}"
                           target="{{ $item->target }}"
                        >
                            {{ $item->name }}
                            @if ($item->notification)
                            <img x-data="{ ring: true }"
                                 x-init="setInterval(() => {
                                    ring = true;
                                    setTimeout(() => ring = false, 1000);
                                 }, 4000)"
                                 :class="{ 'animate-[ring_1s_ease-in-out]': ring }"
                                 class="w-4 h-4 origin-top"
                                 style="transform-box: fill-box; transform-origin: top"
                                 src="https://zajuna.sena.edu.co/img/icons/campana.png" 
                                 alt="Notification">
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</header>