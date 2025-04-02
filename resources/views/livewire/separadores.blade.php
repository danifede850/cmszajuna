<div class="bg-white shadow-md rounded-lg w-full">
    <!-- Cabecera -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 rounded-t-lg">
        <h2 class="text-xl font-bold text-white">Gestión de Separadores</h2>
    </div>

    <!-- Contenido -->
    <div class="p-4">
        <!-- Formulario -->
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <input type="text" wire:model="separatorName" placeholder="Nombre del separador" 
                        class="w-full border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block mb-1 text-gray-700">Color de fondo</label>
                    <input type="color" wire:model="separatorColor" class="w-full h-10 rounded border-gray-300">
                </div>
                
                <div>
                    <label class="block mb-1 text-gray-700">Color del ícono</label>
                    <input type="color" wire:model="iconBackground" class="w-full h-10 rounded border-gray-300">
                </div>
                
                <div>
                    <label class="block mb-1 text-gray-700">Ícono FontAwesome</label>
                    <input type="text" wire:model="separatorIcon" placeholder="fa-solid fa-star" 
                        class="w-full border-gray-300 rounded p-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label class="block mb-1 text-gray-700">Ícono personalizado</label>
                    <input type="file" wire:model="customIcon" 
                        class="w-full p-2 border border-gray-300 rounded">
                </div>
            </div>
            
            <button wire:click="addSeparator" 
                class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-medium">
                Agregar Separador
            </button>
        </div>

        <!-- Lista de separadores -->
        <div class="grid gap-3">
            @forelse($separators as $separator)
                <div class="flex items-center p-3 rounded transition-all hover:shadow-md" 
                    style="background-color: {{ $separator['color'] }};">
                    <div class="flex items-center gap-3">
                        <div class="rounded flex items-center justify-center w-10 h-10" 
                            style="background-color: {{ $separator['iconBg'] }};">
                            @if($separator['customIcon'])
                                <img src="{{ asset('storage/' . $separator['customIcon']) }}" class="w-6 h-6 rounded">
                            @elseif($separator['icon'])
                                <i class="{{ $separator['icon'] }} text-white"></i>
                            @endif
                        </div>
                        <span class="font-medium text-white">{{ $separator['name'] }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-gray-500">
                    <p>No hay separadores creados</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
