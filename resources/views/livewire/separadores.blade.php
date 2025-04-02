<div class="bg-white w-full">
    <!-- Header -->
    <div class="border-b border-gray-200 pb-4 mb-6">
        <h2 class="font-medium text-gray-900">Separadores</h2>
    </div>

    <!-- Form -->
    <div class="space-y-6 mb-8">
        <div class="grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <input type="text" wire:model="separatorName" placeholder="Nombre del separador" 
                    class="w-full border-0 border-b border-gray-200 p-2 focus:ring-0 focus:border-gray-400">
            </div>
            
            <div>
                <label class="block text-gray-600 mb-1">Color de fondo</label>
                <input type="color" wire:model="separatorColor" class="w-full border-gray-200">
            </div>
            
            <div>
                <label class="block text-gray-600 mb-1">Color del ícono</label>
                <input type="color" wire:model="iconBackground" class="w-full border-gray-200">
            </div>
            
            <div>
                <label class="block text-gray-600 mb-1">Ícono FontAwesome</label>
                <input type="text" wire:model="separatorIcon" placeholder="fa-solid fa-star" 
                    class="w-full border-0 border-b border-gray-200 p-2 focus:ring-0 focus:border-gray-400">
            </div>
            
            <div>
                <label class="block text-gray-600 mb-1">Ícono personalizado</label>
                <input type="file" wire:model="customIcon" 
                    class="w-full text-gray-600">
            </div>
        </div>
        
        <button wire:click="addSeparator" 
            class="w-full bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 font-medium transition-colors">
            Agregar Separador
        </button>
    </div>

    <!-- Separators List -->
    <div class="space-y-2">
        @forelse($separators as $separator)
            <div class="flex items-center p-3 transition-colors" 
                style="background-color: {{ $separator['color'] }};">
                <div class="flex items-center gap-3">
                    <div class="flex items-center justify-center" 
                        style="background-color: {{ $separator['iconBg'] }};">
                        @if($separator['customIcon'])
                            <img src="{{ asset('storage/' . $separator['customIcon']) }}" class="w-full">
                        @elseif($separator['icon'])
                            <i class="{{ $separator['icon'] }} text-white"></i>
                        @endif
                    </div>
                    <span class="text-white">{{ $separator['name'] }}</span>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-gray-400">
                No hay separadores creados
            </div>
        @endforelse
    </div>
</div>
