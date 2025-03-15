<div class="w-full mx-auto p-6 bg-white shadow-lg rounded-lg">
    <label class="block text-lg font-semibold mb-2 text-gray-700">Subir Banners:</label>

    <input type="file" wire:model="banners" multiple class="w-full border rounded-lg p-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-6">
        @foreach($uploadedBanners as $index => $banner)
            <div class="relative group">
                <a href="{{ $banner['url'] ?? '#' }}" target="_blank">
                    <img src="{{ $banner['path'] }}" class="w-full h-48 object-cover rounded-lg shadow-md">
                </a>

                <input type="text" wire:model.defer="newBannerLink.{{ $index }}" placeholder="Editar URL" class="w-full border rounded-lg p-2 text-gray-700 mt-2">
                <button wire:click="updateBannerUrl({{ $index }})" class="bg-yellow-500 text-white px-3 py-1 rounded-lg mt-1">Actualizar URL</button>

                <input type="file" wire:model="newBanners.{{ $index }}" class="w-full border rounded-lg p-2 text-gray-700 mt-2">
                <button wire:click="replaceBanner({{ $index }})" class="bg-red-500 text-white px-3 py-1 rounded-lg mt-1">Reemplazar Banner</button>

                <button wire:click="removeBanner({{ $index }})" class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm">✕</button>
            </div>
        @endforeach
    </div>

    <button wire:click="uploadBanners" class="bg-green-500 text-white px-4 py-2 rounded-lg mt-6 w-full">Subir Banners</button>
</div>
