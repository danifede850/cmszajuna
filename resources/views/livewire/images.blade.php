<div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <label class="block text-lg font-semibold mb-2 text-gray-700">Subir Imágenes:</label>
    <input type="file" wire:model="images" multiple class="w-full border rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">
        @foreach($images as $index => $image)
            <div class="relative group transition-transform transform hover:scale-105">
                <a href="{{ $imageLinks[$index] ?? '#' }}" target="_blank">
                    <img src="{{ $image->temporaryUrl() }}" class="w-full h-48 object-cover rounded-lg shadow-md {{ $transitionEffect }}">
                </a>
                <input type="text" wire:model.defer="newImageLink.{{ $index }}" placeholder="Añadir URL" class="w-full border rounded-lg p-2 text-gray-700 mt-2">
                <button wire:click="addImageLink({{ $index }})" class="bg-blue-500 text-white px-3 py-1 rounded-lg mt-1">Guardar</button>
                <button wire:click="removeImage({{ $index }})" class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm opacity-0 group-hover:opacity-100 transition-opacity">✕</button>
            </div>
        @endforeach
    </div>
</div>
