<div class="w-full mx-auto bg-gray-50 rounded-xl overflow-hidden shadow-md">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-5 text-white">
        <h2 class="text-xl font-bold">Gestor de Imágenes</h2>
        <p class="text-blue-100 text-sm">Sube y administra tus imágenes</p>
    </div>

    <!-- Upload Section -->
    <div class="p-6">
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-medium mb-2" for="image-upload">Seleccionar imágenes</label>
            <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-500 transition-colors">
                <input id="image-upload" type="file" wire:model="images" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                <div class="flex flex-col items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="text-gray-500 text-sm">Arrastra y suelta imágenes o <span class="text-blue-500 font-medium">navega</span></p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, GIF hasta 10MB</p>
                </div>
            </div>
        </div>

        <!-- Upload success message -->
        @if(session()->has('message'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 rounded">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-green-700 text-sm">{{ session('message') }}</span>
                </div>
            </div>
        @endif

        <!-- Selected Images Preview -->
        @if(count($images ?? []) > 0)
            <div class="mb-6">
                <h3 class="text-md font-medium text-gray-700 mb-3">Imágenes seleccionadas ({{ count($images) }})</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($images as $index => $image)
                        <div class="relative group bg-white rounded-lg shadow overflow-hidden">
                            <div class="aspect-w-16 aspect-h-9">
                                <a href="{{ $imageLinks[$index] ?? '#' }}" target="_blank" class="block">
                                    <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover group-hover:opacity-90 transition-opacity">
                                </a>
                            </div>
                            <div class="p-3">
                                <div class="relative mb-2">
                                    <input type="text" wire:model.defer="newImageLink.{{ $index }}" placeholder="Añadir URL" 
                                        class="w-full bg-gray-50 border border-gray-200 rounded py-2 px-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="flex space-x-2">
                                    <button wire:click="addImageLink({{ $index }})" 
                                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs py-2 px-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition-colors">
                                        Guardar URL
                                    </button>
                                    <button wire:click="removeImage({{ $index }})" 
                                        class="bg-red-100 hover:bg-red-200 text-red-600 text-xs py-2 px-3 rounded focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button wire:click="uploadImages" class="mt-4 w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium py-3 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition-all transform hover:scale-[1.01] shadow-md flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    Subir Imágenes
                </button>
            </div>
        @endif

        <!-- Uploaded Images Section -->
        @if(!empty($uploadedImages))
            <div class="mt-10 pt-6 border-t border-gray-200">
                <h3 class="text-md font-medium text-gray-700 mb-4 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M5.5 13a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 13H11V9.413l1.293 1.293a1 1 0 001.414-1.414l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13H5.5z" />
                        <path d="M9 13h2v5a1 1 0 11-2 0v-5z" />
                    </svg>
                    Biblioteca de Imágenes
                </h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($uploadedImages as $index => $img)
                        <div class="bg-white rounded-lg overflow-hidden shadow-md transition-all hover:shadow-lg">
                            <div class="aspect-w-16 aspect-h-9 relative group">
                                <a href="{{ $img['url'] }}" target="_blank">
                                    <img src="{{ $img['path'] }}" class="w-full h-full object-cover">
                                </a>
                                <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                    <a href="{{ $img['url'] }}" target="_blank" class="bg-white bg-opacity-90 text-gray-800 p-2 rounded-full mx-1 hover:bg-white transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="mb-3">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">URL de la imagen</label>
                                    <div class="flex">
                                        <input type="text" wire:model.defer="newImageLink.{{ $index }}" placeholder="Editar URL" 
                                            class="flex-grow bg-gray-50 border border-gray-200 rounded-l py-2 px-3 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <button wire:click="updateImageUrl({{ $index }})" 
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-r text-sm focus:outline-none">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-1">
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Reemplazar imagen</label>
                                    <div class="relative">
                                        <input type="file" wire:model="newImages.{{ $index }}" class="hidden" id="replace-image-{{ $index }}">
                                        <label for="replace-image-{{ $index }}" class="flex items-center justify-center w-full bg-gray-50 border border-gray-200 rounded py-2 px-3 text-sm text-gray-700 cursor-pointer hover:bg-gray-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0l-4 4m4-4v12" />
                                            </svg>
                                            Seleccionar archivo
                                        </label>
                                    </div>
                                    <button wire:click="replaceImage({{ $index }})" 
                                        class="mt-2 w-full bg-red-500 hover:bg-red-600 text-white py-2 px-3 rounded text-sm focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors">
                                        Reemplazar Imagen
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
