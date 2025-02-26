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
    <div class="bg-[#04324d] px-4">
        <div class="container mx-auto py-4 flex flex-col lg:flex-row lg:justify-end items-center">
            <ul class="hidden lg:flex items-center gap-2 text-white">
                @foreach ($menu as $item)
                <li>
                    <a class="flex items-center gap-2 hover:text-[#39a900]" href="{{ $item['url'] }}">{{ $item['name'] }}
                        @if ($item['notification'])
                        <img src="https://zajuna.sena.edu.co/img/icons/campana.png" alt="Notification" class="w-4 h-4">
                        @endif
                        @if (!$loop->last)
                        <span class="ml-1 text-white">|</span>
                        @endif
                    </a>
                </li>
                @endforeach
            </ul>
            <button wire:click="toggleMenu" class="lg:hidden p-1 bg-[#39a900] rounded-full size-8 ml-auto">
                <img src="https://zajuna.sena.edu.co/img/icons/hamburger-icon.svg" alt="Menu" class="size-full">
            </button>
            <div class="lg:hidden w-full">
                @if ($isOpen)
                <ul wire:transition.collapse class="flex flex-col items-start gap-2 text-white w-full">
                    @foreach ($menu as $item)
                    <li>
                        <a class="flex items-center gap-2 hover:text-[#39a900]" href="{{ $item['url'] }}">
                            {{ $item['name'] }}
                            @if ($item['notification'])
                            <img src="https://zajuna.sena.edu.co/img/icons/campana.png" alt="Notification" class="w-4 h-4">
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>

        </div>
    </div>
</header>