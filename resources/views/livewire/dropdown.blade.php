<div class="relative w-full">
    <!-- Botón para abrir el dropdown -->
    <button wire:click="toggleDropdown" class="w-full p-4 text-left  rounded-lg shadow focus:outline-none">
        {{ $selectedOption }}
    </button>

    <!-- Dropdown -->
    @if($isOpen)
        <div class="absolute w-full mt-2  rounded-lg shadow-lg">
            <ul class="">
                @foreach($options as $option)
                    <li wire:click="selectOption({{ json_encode($option) }})"
                        class="px-4 py-2  cursor-pointer">
                        {{ $option['label'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
