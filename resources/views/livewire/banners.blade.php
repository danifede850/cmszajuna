<div class="max-w-6xl mx-auto p-6 bg-white">
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <h2 class="text-xl font-medium text-gray-800">Galería de Banners</h2>
        <div class="flex gap-3">
            <label for="upload-banners" class="bg-white hover:bg-gray-50 text-gray-700 px-4 py-2 rounded border border-gray-200 transition cursor-pointer flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Subir
            </label>
            <input id="upload-banners" type="file" wire:model="banners" multiple class="hidden">
            
            @if($banners && count($banners) > 0)
                <button wire:click="uploadBanners" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded transition text-sm">
                    Publicar ({{ count($banners) }})
                </button>
            @endif
        </div>
    </div>

    @if($uploadedBanners && count($uploadedBanners) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($uploadedBanners as $index => $banner)
                <div class="bg-white overflow-hidden transition-all group border border-gray-100">
                    <div class="relative aspect-video">
                        <img src="{{ $banner['path'] }}" class="w-full h-full object-cover">
                        
                        <div class="absolute top-2 right-2 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ $banner['url'] ?? '#' }}" target="_blank" class="bg-white/80 backdrop-blur-sm p-2 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                            <button wire:click="removeBanner({{ $index }})" class="bg-white/80 backdrop-blur-sm p-2 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="p-4 space-y-3">
                        <div>
                            <h3 class="text-gray-700 text-sm mb-2">Enlace</h3>
                            <div class="flex items-center gap-2">
                                <input type="text" wire:model.defer="newBannerLink.{{ $index }}" placeholder="https://..." 
                                       class="w-full bg-gray-50 border border-gray-100 rounded px-3 py-2 text-sm focus:outline-none focus:border-gray-200">
                                <button wire:click="updateBannerUrl({{ $index }})" class="bg-gray-800 text-white p-2 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-gray-700 text-sm mb-2">Reemplazar</h3>
                            <div class="flex items-center gap-2">
                                <label for="replace-banner-{{ $index }}" 
                                       class="w-full bg-gray-50 hover:bg-gray-100 text-gray-600 px-3 py-2 rounded cursor-pointer transition text-xs flex items-center border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ isset($newBanners[$index]) ? $newBanners[$index]->getClientOriginalName() : 'Seleccionar' }}
                                </label>
                                <input id="replace-banner-{{ $index }}" type="file" wire:model="newBanners.{{ $index }}" class="hidden">
                                <button wire:click="replaceBanner({{ $index }})" class="bg-gray-800 text-white p-2 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="flex flex-col items-center justify-center text-center py-12">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h3 class="text-gray-700 text-base font-medium mb-2">No hay banners</h3>
            <p class="text-gray-500 mb-4 text-sm">Sube imágenes para comenzar</p>
            <label for="upload-banners-empty" class="bg-white hover:bg-gray-50 text-gray-700 px-4 py-2 rounded border border-gray-200 transition cursor-pointer text-sm">
                Subir imágenes
            </label>
            <input id="upload-banners-empty" type="file" wire:model="banners" multiple class="hidden">
        </div>
    @endif
</div>
