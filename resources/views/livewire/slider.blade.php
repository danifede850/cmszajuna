<div class="bg-white max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 p-4 rounded-lg flex flex-col gap-4">
    <div class="bg-gray-800 w-full p-4 rounded-lg">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" height="20" width="22.5" viewBox="0 0 576 512">
                <path fill="#ffffff"
                    d="M160 32c-35.3 0-64 28.7-64 64v224c0 35.3 28.7 64 64 64h352c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H160zM396 138.7l96 144c4.9 7.4 5.4 16.8 1.2 24.6S480.9 320 472 320H256l-48 0H128c-9.2 0-17.6-5.3-21.6-13.6s-2.9-18.2 2.9-25.4l64-80c4.6-5.7 11.4-9 18.7-9s14.2 3.3 18.7 9l17.3 21.6 56-84c4.5-6.7 12-10.7 20-10.7s15.5 4 20 10.7zM192 128a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zM48 120c0-13.3-10.7-24-24-24S0 106.7 0 120v224c0 75.1 60.9 136 136 136h320c13.3 0 24-10.7 24-24s-10.7-24-24-24H136c-48.6 0-88-39.4-88-88V120z" />
            </svg>
            <p>Gestor de imágenes</p>
        </div>
    </div>

    <div class="border border-dashed border-gray-400 w-full p-4 rounded-lg">
        <div class="flex flex-col items-center gap-2">
            <!-- Botón para subir imagen -->
            <label
                class="w-full max-w-sm flex flex-col items-center justify-center border-2 border-dashed border-blue-400 rounded-lg p-6 cursor-pointer relative hover:bg-blue-50 transition">
                <input type="file" wire:model="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                <svg xmlns="http://www.w3.org/2000/svg" height="40" width="35" viewBox="0 0 384 512">
                    <path fill="#74C0FC"
                        d="M0 64C0 28.7 28.7 0 64 0H224V128c0 17.7 14.3 32 32 32h128V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64zm384 64H256V0l128 128z" />
                </svg>
                <p class="text-blue-600 font-bold mt-2">Arrastra o selecciona una imagen</p>
            </label>
        </div>
    </div>

    <div class="flex flex-col gap-4 p-4 w-full">
        <!-- Pegar URL -->
        <div class="flex gap-2">
            <input type="text" wire:model="imageUrl" placeholder="Pegar URL de imagen"
                class="border p-2 rounded flex-grow text-black">
            <button wire:click="addImageFromUrl"
                class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">Agregar URL</button>
        </div>
        
        <!-- Mensajes de error -->
        @if (session()->has('error'))
            <p class="text-red-500 text-sm">{{ session('error') }}</p>
        @endif

        <!-- Vista previa de la imagen -->
        @if ($preview)
            <div class="flex justify-center">
                <img src="{{ $preview }}" class="max-w-xs border rounded-lg shadow-md">
            </div>
        @endif
    </div>
</div>
