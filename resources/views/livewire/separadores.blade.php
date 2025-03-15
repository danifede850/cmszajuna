<div class=" mx-auto p-6 bg-white shadow-lg rounded-lg w-full">
    <div class="flex flex-col gap-4 w-full bg-gray-100 shadow rounded-lg p-4">
        <p class="text-lg font-semibold">Agregar Separador</p>

        <input type="text" wire:model="separatorName" placeholder="Nombre del separador" class="w-full border rounded-lg p-2">
        <p>Color de fondo del separador</p>
        <input type="color" wire:model="separatorColor" class="w-full border rounded-lg">

        <p>Ícono de FontAwesome (opcional)</p>
        <input type="text" wire:model="separatorIcon" placeholder="Ejemplo: fa-solid fa-star" class="w-full border rounded-lg p-2">

        <p>Subir un Icono Personalizado (opcional)</p>
        <input type="file" wire:model="customIcon" class="w-full border rounded-lg p-2">

        <p>Color de fondo del ícono</p>
        <input type="color" wire:model="iconBackground" class="w-full border rounded-lg">

        <button wire:click="addSeparator" class="bg-blue-500 text-white px-3 py-2 rounded-lg mt-2">Agregar Separador</button>
    </div>

    <div class="mt-6">
        @foreach($separators as $separator)
            <div class="flex items-center p-2  shadow-md mb-2" style="background-color: {{ $separator['color'] }};">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-full text-white flex items-center justify-center w-10 h-10" style="background-color: {{ $separator['iconBg'] }};">
                        @if($separator['customIcon'])
                            <img src="{{ asset('storage/' . $separator['customIcon']) }}" class="w-8 h-8 rounded-full">
                        @elseif($separator['icon'])
                            <i class="{{ $separator['icon'] }} text-xl"></i>
                        @endif
                    </div>
                    <p class="text-lg font-semibold text-white">{{ $separator['name'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
