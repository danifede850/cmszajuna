<div class="w-full mx-auto bg-white shadow-lg rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-center">Gestión de Menú</h2>

    <form wire:submit.prevent="addItem" class="space-y-4">
        <div>
            <label class="block text-gray-700">Nombre del menú</label>
            <input type="text" wire:model="name" class="w-full border rounded p-2" placeholder="Ejemplo: Inicio">
        </div>

        <div>
            <label class="block text-gray-700">Ícono (FontAwesome)</label>
            <input type="text" wire:model="icon" class="w-full border rounded p-2" placeholder="Ejemplo: fas fa-home">
        </div>

        <div>
            <label class="block text-gray-700">Color de Fondo</label>
            <input type="color" wire:model="background" class="w-full h-10 border rounded">
        </div>

        <div>
            <label class="block text-gray-700">Color del Círculo del Ícono</label>
            <input type="color" wire:model="iconBackground" class="w-full h-10 border rounded">
        </div>

        <div>
            <label class="block text-gray-700">Color de Hover</label>
            <input type="color" wire:model="hoverColor" class="w-full h-10 border rounded">
        </div>

        <div>
            <label class="block text-gray-700">URL</label>
            <input type="text" wire:model="url" class="w-full border rounded p-2" placeholder="Ejemplo: https://ejemplo.com">
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-700">
            {{ $editingIndex !== null ? 'Actualizar' : 'Agregar' }}
        </button>
    </form>

    <!-- 🔥 Vista previa en tiempo real -->
    <div class="mt-6 p-4">
        <h3 class="text-lg font-semibold mb-2 text-center ">Vista previa</h3>
        <div class="relative flex items-center p-2 rounded-lg shadow-lg"
             style="background: {{ $background ?? '#cccccc' }};"
             onmouseover="this.style.background='{{ $hoverColor ?? '#ffffff' }}'"
             onmouseout="this.style.background='{{ $background ?? '#cccccc' }}'">
            
            <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-14 h-14 flex items-center justify-center rounded-full shadow-lg"
                 style="background: {{ $iconBackground ?? '#666666' }};">
                <i class="{{ $icon ?? 'fas fa-question' }} text-white text-xl"></i>
            </div>

            <span class="pl-12 font-bold text-lg text-white flex-grow">
                {{ $name ?? 'Ejemplo' }}
            </span>
        </div>
    </div>

    <!-- Lista de elementos agregados -->
    <ul class="mt-6 space-y-4 p-4 flex flex-col gap-2">
        @foreach ($menuItems as $index => $item)
            <a href="{{ $item['url'] ?? '#' }}" target="_blank" class="block">
                <li class="relative flex items-center p-4 rounded-lg shadow-lg cursor-pointer transition-all duration-300"
                    style="background: {{ $item['background'] }};"
                    onmouseover="this.style.background='{{ $item['hoverColor'] }}'"
                    onmouseout="this.style.background='{{ $item['background'] }}'">
                    
                    <div class="absolute -left-6 top-1/2 transform -translate-y-1/2 w-14 h-14 flex items-center justify-center rounded-full shadow-lg"
                         style="background: {{ $item['iconBackground'] }};">
                        <i class="{{ $item['icon'] }} text-white text-xl"></i>
                    </div>

                    <span class="pl-12 font-bold text-lg text-white flex-grow">
                        {{ $item['name'] }}
                    </span>

                    <div class="ml-auto flex space-x-2">
                        <button type="button" wire:click.prevent="editItem({{ $index }})"
                                class="text-yellow-500 bg-yellow-100 p-1 rounded-full hover:bg-yellow-500 hover:text-white transition-all">
                            ✏️
                        </button>

                        <button type="button" wire:click.prevent="deleteItem({{ $index }})"
                                class="text-red-500 bg-red-100 p-1 rounded-full hover:bg-red-500 hover:text-white transition-all">
                            🗑️
                        </button>
                    </div>
                </li>
            </a>
        @endforeach
    </ul>
</div>
