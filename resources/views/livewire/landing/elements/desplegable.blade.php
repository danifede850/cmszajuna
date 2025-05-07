<div x-data="{ open: false }" class="w-full">
    <!-- Botón desplegable con fondo verde -->
    <div class="bg-[#39a900] text-white rounded-lg cursor-pointer px-4 py-3 flex justify-between items-center mb-2"
         @click="open = !open">
        <h3 class="font-medium">{{ $content['title'] ?? 'Título del desplegable' }}</h3>
        <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white" :class="{'rotate-180': open}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                 stroke="#39a900" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 class="transition-transform duration-300">
                <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
        </div>
    </div>
    
    <!-- Panel de contenido separado -->
    <div x-show="open" x-transition.opacity style="display: none;">
        <div class="bg-white rounded-lg border border-gray-200 px-5 py-4">
            <div class="space-y-3">
                @if(!empty($content['pdfUrl']))
                    <div class="py-2">
                        <a href="{{ $content['pdfUrl'] }}" target="_blank" 
                           class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                            <span class="font-medium">Ver PDF</span>
                            <div class="flex-shrink-0">
                                <!-- Icono de documento similar al de la imagen -->
                                <img src="http://localhost/frontcmd/img/icons/libro-icon.svg" width="20" height="20" alt="Libro icono">
                            </div>
                        </a>
                    </div>
                @endif

                @if(!empty($content['videoUrl']))
                    <div class="py-2">
                        <a href="{{ $content['videoUrl'] }}" target="_blank" 
                           class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                            <span class="font-medium">Ver Video</span>
                            <div class="flex-shrink-0">
                                <!-- Icono de laptop similar al de la imagen -->
                                <img src="http://localhost/frontcmd/img/icons/computador-icon.svg" width="20" height="20" alt="Computador icono">
                            </div>
                        </a>
                    </div>
                @endif

                @if(isset($content['showOfferButton']) && $content['showOfferButton'])
                    <div class="py-2">
                        <a href="{{ $content['offerUrl'] ?? '#' }}" target="_blank" 
                           class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                            <span class="font-medium">{{ $content['offerText'] ?? 'Ver oferta' }}</span>
                            <div class="flex-shrink-0">
                                <!-- Icono de globo similar al de la imagen -->
                                <img src="http://localhost/frontcmd/img/icons/mundo.svg" width="20" height="20" alt="Mundo icono">
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div> 