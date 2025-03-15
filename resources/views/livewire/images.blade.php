<div class="w-full mx-auto p-6 bg-white shadow-lg rounded-lg">
    <label class="block text-lg font-semibold mb-2 text-gray-700">Subir Imágenes:</label>

    <input type="file" wire:model="images" multiple class="w-full border rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

    @if(session()->has('message'))
        <div class="text-green-500 font-semibold mt-3">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-3 md:grid-cols-3 gap-4 mt-6">
        @foreach($images as $index => $image)
            <div class="relative group transition-transform transform hover:scale-105">
                <a href="{{ $imageLinks[$index] ?? '#' }}" target="_blank">
                    <img src="{{ $image->temporaryUrl() }}" class="w-full h-48 object-cover rounded-lg shadow-md">
                </a>
                <input type="text" wire:model.defer="newImageLink.{{ $index }}" placeholder="Añadir URL" class="w-full border rounded-lg p-2 text-gray-700 mt-2">
                <button wire:click="addImageLink({{ $index }})" class="bg-blue-500 text-white px-3 py-1 rounded-lg mt-1">Guardar URL</button>
                <button wire:click="removeImage({{ $index }})" class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm opacity-0 group-hover:opacity-100 transition-opacity">✕</button>
            </div>
        @endforeach
    </div>

    <button wire:click="uploadImages" class="bg-green-500 text-white px-4 py-2 rounded-lg mt-6 w-full">Subir Imágenes</button>

    @if(!empty($uploadedImages))
        <h2 class="text-lg font-semibold text-gray-700 mt-6">Imágenes Subidas:</h2>
        <div class="grid grid-cols-3 md:grid-cols-3 gap-4 mt-4">
            @foreach($uploadedImages as $index => $img)
                <div class="relative group">
                    <a href="{{ $img['url'] }}" target="_blank">
                        <img src="{{ $img['path'] }}" class="w-full h-48 object-cover rounded-lg shadow-md">
                    </a>
                    <input type="text" wire:model.defer="newImageLink.{{ $index }}" placeholder="Editar URL" class="w-full border rounded-lg p-2 text-gray-700 mt-2">
                    <button wire:click="updateImageUrl({{ $index }})" class="bg-yellow-500 text-white px-3 py-1 rounded-lg mt-1">Actualizar URL</button>

                    <input type="file" wire:model="newImages.{{ $index }}" class="w-full border rounded-lg p-2 text-gray-700 mt-2">
                    <button wire:click="replaceImage({{ $index }})" class="bg-red-500 text-white px-3 py-1 rounded-lg mt-1">Reemplazar Imagen</button>
                </div>
            @endforeach
        </div>
    @endif
</div>
