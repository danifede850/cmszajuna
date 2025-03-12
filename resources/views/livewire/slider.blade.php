<div class="p-4">
    <h2 class="text-xl font-bold mb-4">Gestor de Slider</h2>

    <!-- Botón para activar/desactivar previsualización -->
    <button wire:click="togglePreview" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-700 transition">
        {{ $previewMode ? 'Ocultar Previsualización' : 'Ver Previsualización' }}
    </button>

    <!-- Previsualización de imágenes -->
    @if($previewMode)
        <div class="mt-4 border border-gray-300 p-4 rounded">
            <h2 class="text-lg font-semibold mb-2">Previsualización del Slider</h2>
            <div class="flex space-x-4 overflow-x-auto">
                @foreach ($slides as $slide)
                    <div class="w-64 h-40 bg-gray-200 rounded overflow-hidden">
                        <img src="{{ asset($slide['image_path']) }}" alt="Slide" class="w-full h-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Formulario para subir imágenes -->
    <form wire:submit.prevent="addSlide" class="mt-4">
        <div class="mb-4">
            <label class="block text-gray-700">Subir Imagen:</label>
            <input type="file" wire:model="image" class="mt-2 border rounded p-2 w-full">
            @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Vista previa de la imagen seleccionada -->
        @if ($preview)
            <div class="mb-4">
                <p class="text-gray-700">Previsualización:</p>
                <img src="{{ $preview }}" class="w-64 h-40 rounded mt-2">
            </div>
        @endif

        <div class="mb-4">
            <label class="block text-gray-700">Enlace (opcional):</label>
            <input type="text" wire:model="imageLink" class="mt-2 border rounded p-2 w-full">
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Agregar Imagen
        </button>
    </form>

    <!-- Lista de imágenes guardadas -->
    <div class="mt-6">
        <h2 class="text-lg font-semibold">Imágenes en el Slider</h2>
        <ul class="mt-2">
            @foreach ($slides as $index => $slide)
                <li class="flex items-center justify-between bg-gray-100 p-2 rounded mt-2">
                    <img src="{{ asset($slide['image_path']) }}" alt="Slide" class="w-20 h-12 object-cover rounded">
                    <a href="{{ $slide['image_link'] }}" target="_blank" class="text-blue-500 underline">
                        {{ $slide['image_link'] ?: 'Sin enlace' }}
                    </a>
                    <button wire:click="removeSlide({{ $index }})" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-700 transition">
                        Eliminar
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
</div>
