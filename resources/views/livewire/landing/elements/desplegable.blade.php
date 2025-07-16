<x-landing.elements :content="$content">
@if(isset($content['items']) && count($content['items']) > 0)
    <div class="space-y-3">
        @foreach($content['items'] as $item)
        <div x-data="{ open: false }" class="w-full">
            <!-- Botón desplegable -->
            <div class="bg-white text-[#04324d] border border-[#39a900] rounded-lg cursor-pointer px-4 py-3 flex justify-between items-center mb-2 transition-all duration-300"
                style="
                    background-color: white;
                    color: #04324d;
                    border-color: #39a900;
                "
                :style="open ? `
                    background-color: {{ $content['hoverBackgroundColor'] ?? '#39a900' }};
                    color: {{ $content['hoverTextColor'] ?? '#ffffff' }};
                    border-color: {{ $content['hoverBorderColor'] ?? '#39a900' }};
                ` : ''"
                @click="open = !open"
                @mouseenter="
                    if (!open) {
                        $el.style.backgroundColor = '{{ $content['hoverBackgroundColor'] ?? '#39a900' }}';
                        $el.style.color = '{{ $content['hoverTextColor'] ?? '#ffffff' }}';
                        $el.style.borderColor = '{{ $content['hoverBorderColor'] ?? '#39a900' }}';
                    }
                "
                @mouseleave="
                    if (!open) {
                        $el.style.backgroundColor = 'white';
                        $el.style.color = '#04324d';
                        $el.style.borderColor = '#39a900';
                    }
                ">
                <h3 class="font-medium">{{ $item['title'] ?? 'Título del desplegable' }}</h3>
                <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white" :class="{'rotate-180': open}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="#39a900" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="transition-transform duration-300">
                        <polyline points="18 15 12 9 6 15"></polyline>
                    </svg>
                </div>
            </div>
            
            <!-- Banner SNIES visible solo cuando está abierto y es tecnólogo -->
            <div x-show="open">
                @if(!empty($item['tipoFormacion']) && $item['tipoFormacion'] === 'tecnólogo')
                    <div class="mb-4 mt-4 p-1 border border-[#39a900] rounded-lg">
                        <p class="text-[#39a900] font-medium text-center">Código SNIES: {{ $item['sniesCode'] ?? '110731' }}</p>
                    </div>
                @endif
            </div>
            
            <!-- Panel de contenido separado -->
            <div x-show="open" x-transition.opacity style="display: none;">
                <div class="bg-white rounded-lg border border-gray-200 p-5">
                    <div class="space-y-4">
                        <!-- Enlaces en la parte inferior -->
                        <div class="space-y-3 mt-2">
                            @if(!empty($item['pdfUrl']))
                                <div class="py-2">
                                    <a href="{{ $item['pdfUrl'] }}" target="_blank" 
                                    class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                                        <span class="font-medium">Ver PDF</span>
                                        <div class="flex-shrink-0">
                                            @if(!empty($item['pdfImage']))
                                                <img src="{{ $item['pdfImage'] }}" alt="Icono PDF" class="w-5 h-5 object-cover rounded">
                                            @elseif(!empty($item['pdfIcon']))
                                                <i class="{{ $item['pdfIcon'] }} text-[#04324d]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" 
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="2" y="3" width="20" height="18" rx="2" ry="2"></rect>
                                                    <line x1="2" y1="8" x2="22" y2="8"></line>
                                                    <line x1="12" y1="12" x2="18" y2="12"></line>
                                                    <line x1="12" y1="16" x2="18" y2="16"></line>
                                                    <path d="M8 12h.01"></path>
                                                    <path d="M8 16h.01"></path>
                                                </svg>
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endif

                            @if(!empty($item['videoUrl']))
                                <div class="py-2">
                                    <a href="{{ $item['videoUrl'] }}" target="_blank" 
                                    class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                                        <span class="font-medium">Ver Video</span>
                                        <div class="flex-shrink-0">
                                            @if(!empty($item['videoImage']))
                                                <img src="{{ $item['videoImage'] }}" alt="Icono Video" class="w-5 h-5 object-cover rounded">
                                            @elseif(!empty($item['videoIcon']))
                                                <i class="{{ $item['videoIcon'] }} text-[#04324d]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" 
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                                    <rect x="6" y="17" width="12" height="2"></rect>
                                                    <line x1="12" y1="17" x2="12" y2="19"></line>
                                                </svg>
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endif

                            @if(isset($item['showOfferButton']) && $item['showOfferButton'])
                                <div class="py-2">
                                    <a href="{{ $item['offerUrl'] ?? '#' }}" target="_blank" 
                                    class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                                        <span class="font-medium">{{ $item['offerText'] ?? 'Ver oferta' }}</span>
                                        <div class="flex-shrink-0">
                                            @if(!empty($item['offerImage']))
                                                <img src="{{ $item['offerImage'] }}" alt="Icono Oferta" class="w-5 h-5 object-cover rounded">
                                            @elseif(!empty($item['offerIcon']))
                                                <i class="{{ $item['offerIcon'] }} text-[#39a900]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" 
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                    <circle cx="12" cy="10" r="3"></circle>
                                                </svg>
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <!-- Compatibilidad con el formato anterior -->
    <div x-data="{ open: false }" class="w-full">
        <!-- Botón desplegable -->
        <div class="bg-white text-[#04324d] border border-[#39a900] rounded-lg cursor-pointer px-4 py-3 flex justify-between items-center mb-2 transition-all duration-300"
            style="
                background-color: white;
                color: #04324d;
                border-color: #39a900;
            "
            :style="open ? `
                background-color: {{ $content['hoverBackgroundColor'] ?? '#39a900' }};
                color: {{ $content['hoverTextColor'] ?? '#ffffff' }};
                border-color: {{ $content['hoverBorderColor'] ?? '#39a900' }};
            ` : ''"
            @click="open = !open"
            @mouseenter="
                if (!open) {
                    $el.style.backgroundColor = '{{ $content['hoverBackgroundColor'] ?? '#39a900' }}';
                    $el.style.color = '{{ $content['hoverTextColor'] ?? '#ffffff' }}';
                    $el.style.borderColor = '{{ $content['hoverBorderColor'] ?? '#39a900' }}';
                }
            "
            @mouseleave="
                if (!open) {
                    $el.style.backgroundColor = 'white';
                    $el.style.color = '#04324d';
                    $el.style.borderColor = '#39a900';
                }
            ">
            <h3 class="font-medium">{{ $content['title'] ?? 'Título del desplegable' }}</h3>
            <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white" :class="{'rotate-180': open}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="#39a900" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="transition-transform duration-300">
                    <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
            </div>
        </div>
        
        <!-- Banner SNIES visible solo cuando está abierto y es tecnólogo -->
        <div x-show="open">
            @if(!empty($content['tipoFormacion']) && $content['tipoFormacion'] === 'tecnólogo')
                <div class="mb-2 py-3 px-4 bg-[#f0f9eb] border border-[#39a900] rounded-lg">
                    <p class="text-[#39a900] font-medium text-center">Código SNIES: {{ $content['sniesCode'] ?? '110731' }}</p>
                </div>
            @endif
        </div>
        
        <!-- Panel de contenido separado -->
        <div x-show="open" x-transition.opacity style="display: none;">
            <div class="bg-white rounded-lg border border-gray-200 p-5">
                <div class="space-y-4">
                    <!-- Enlaces en la parte inferior -->
                    <div class="space-y-3 mt-2">
                        @if(!empty($content['pdfUrl']))
                            <div class="py-2">
                                <a href="{{ $content['pdfUrl'] }}" target="_blank" 
                                class="text-[#04324d] hover:text-[#39a900] flex items-center justify-between">
                                    <span class="font-medium">Ver PDF</span>
                                    <div class="flex-shrink-0">
                                        @if(!empty($content['pdfImage']))
                                            <img src="{{ $content['pdfImage'] }}" alt="Icono PDF" class="w-5 h-5 object-cover rounded">
                                        @elseif(!empty($content['pdfIcon']))
                                            <i class="{{ $content['pdfIcon'] }} text-[#04324d]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" 
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="3" width="20" height="18" rx="2" ry="2"></rect>
                                                <line x1="2" y1="8" x2="22" y2="8"></line>
                                                <line x1="12" y1="12" x2="18" y2="12"></line>
                                                <line x1="12" y1="16" x2="18" y2="16"></line>
                                                <path d="M8 12h.01"></path>
                                                <path d="M8 16h.01"></path>
                                            </svg>
                                        @endif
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
                                        @if(!empty($content['videoImage']))
                                            <img src="{{ $content['videoImage'] }}" alt="Icono Video" class="w-5 h-5 object-cover rounded">
                                        @elseif(!empty($content['videoIcon']))
                                            <i class="{{ $content['videoIcon'] }} text-[#04324d]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" 
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                                <rect x="6" y="17" width="12" height="2"></rect>
                                                <line x1="12" y1="17" x2="12" y2="19"></line>
                                            </svg>
                                        @endif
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
                                        @if(!empty($content['offerImage']))
                                            <img src="{{ $content['offerImage'] }}" alt="Icono Oferta" class="w-5 h-5 object-cover rounded">
                                        @elseif(!empty($content['offerIcon']))
                                            <i class="{{ $content['offerIcon'] }} text-[#39a900]" style="font-size: 20px; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" 
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                <circle cx="12" cy="10" r="3"></circle>
                                            </svg>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
</x-landing.elements> 