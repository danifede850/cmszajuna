<x-landing.elements :content="$content">
@if(isset($content['items']) && count($content['items']) > 0)
    <div class="space-y-3">
        @foreach($content['items'] as $item)
            @if(($item['visible'] ?? true))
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
                @click="open = !open">
                <h3 class="font-medium">{{ $item['title'] ?? 'Título del desplegable' }}</h3>
                <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white border border-[#39a900]"
                    :class="{'bg-white': open, 'text-[#39a900]': open, 'rotate-180': open}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="transition-transform duration-300">
                        <polyline points="18 15 12 9 6 15"></polyline>
                    </svg>
                </div>
            </div>
            
            <!-- Banner de tipo de formación visible cuando está abierto -->
            <div x-show="open">
                @if(!empty($item['especializacionPersonalizada']))
                    <div class="mb-4 mt-4 p-3 border rounded-lg"
                         style="
                            border-color: {{ $item['especializacionBorderColor'] ?? '#3b82f6' }};
                            background-color: {{ $item['especializacionBackgroundColor'] ?? '#eff6ff' }};
                         ">
                        <p class="font-medium text-center text-lg" 
                           style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['especializacionPersonalizada'] }}</p>
                        
                        <!-- Información adicional para especializaciones personalizadas -->
                        <div class="mt-3 space-y-2">
                            @if(!empty($item['duracionPrograma']))
                                <div class="flex items-center justify-center text-sm">
                                    <svg class="w-4 h-4 mr-2" style="color: {{ $item['especializacionIconColor'] ?? '#2563eb' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="font-medium" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['tituloDuracion'] ?? 'Duración' }}: {{ $item['duracionPrograma'] }}</span>
                                </div>
                            @endif
                            
                            @if(!empty($item['modalidad']))
                                <div class="flex items-center justify-center text-sm">
                                    <svg class="w-4 h-4 mr-2" style="color: {{ $item['especializacionIconColor'] ?? '#2563eb' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <span class="font-medium" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['tituloModalidad'] ?? 'Modalidad' }}: 
                                        @switch($item['modalidad'])
                                            @case('presencial')
                                                Presencial
                                                @break
                                            @case('virtual')
                                                Virtual
                                                @break
                                            @case('distancia')
                                                A Distancia
                                                @break
                                            @default
                                                {{ ucfirst($item['modalidad']) }}
                                        @endswitch
                                    </span>
                                </div>
                            @endif
                            
                            @if(!empty($item['nivelAcademico']))
                                <div class="flex items-center justify-center text-sm">
                                    <svg class="w-4 h-4 mr-2" style="color: {{ $item['especializacionIconColor'] ?? '#2563eb' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    <span class="font-medium" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['tituloNivel'] ?? 'Nivel' }}: 
                                        @switch($item['nivelAcademico'])
                                            @case('pregrado')
                                                Complementaria Virtual
                                                @break
                                            @case('posgrado')
                                                Operario
                                                @break
                                            @case('especializacion')
                                                Profundización Técnica
                                                @break
                                            @case('maestria')
                                                Auxiliar
                                                @break
                                            @default
                                                {{ ucfirst($item['nivelAcademico']) }}
                                        @endswitch
                                    </span>
                                </div>
                            @endif
                            
                            @if(!empty($item['codigoPrograma']))
                                <div class="flex items-center justify-center text-sm">
                                    <svg class="w-4 h-4 mr-2" style="color: {{ $item['especializacionIconColor'] ?? '#2563eb' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    <span class="font-medium" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['tituloCodigo'] ?? 'Código' }}: {{ $item['codigoPrograma'] }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Requisitos de ingreso -->
                        @if(!empty($item['requisitosIngreso']))
                            <div class="mt-3 p-2 rounded border-l-4" 
                                 style="
                                    background-color: {{ $item['especializacionBackgroundColor'] ?? '#eff6ff' }};
                                    border-left-color: {{ $item['especializacionBorderColor'] ?? '#3b82f6' }};
                                 ">
                                <h4 class="font-semibold text-sm mb-1" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">📋 {{ $item['tituloRequisitos'] ?? 'Requisitos de ingreso' }}:</h4>
                                <p class="text-sm" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['requisitosIngreso'] }}</p>
                            </div>
                        @endif
                        
                        <!-- Objetivos del programa -->
                        @if(!empty($item['objetivosPrograma']))
                            <div class="mt-3 p-2 rounded border-l-4" 
                                 style="
                                    background-color: {{ $item['especializacionBackgroundColor'] ?? '#eff6ff' }};
                                    border-left-color: {{ $item['especializacionBorderColor'] ?? '#3b82f6' }};
                                 ">
                                <h4 class="font-semibold text-sm mb-1" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">🎯 {{ $item['tituloObjetivos'] ?? 'Objetivos del programa' }}:</h4>
                                <p class="text-sm" style="color: {{ $item['especializacionTextColor'] ?? '#1e40af' }};">{{ $item['objetivosPrograma'] }}</p>
                            </div>
                        @endif
                        
                        <!-- URL de información adicional -->
                        @if(!empty($item['urlInformacionAdicional']))
                            <div class="mt-3 text-center">
                                <a href="{{ $item['urlInformacionAdicional'] }}" target="_blank" 
                                   class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors"
                                   style="
                                        color: {{ $item['especializacionIconColor'] ?? '#2563eb' }};
                                        background-color: {{ $item['especializacionBackgroundColor'] ?? '#eff6ff' }};
                                   ">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    {{ $item['tituloMasInformacion'] ?? 'Más información' }}
                                </a>
                            </div>
                        @endif
                    </div>
                @elseif(!empty($item['tipoFormacion']))

                @endif
                
                @if(!empty($item['tipoFormacion']) && $item['tipoFormacion'] === 'tecnólogo' && !empty($item['sniesCode']))
                    <div class="mb-4 mt-4 p-2 border-t border-b border-[#39a900] bg-gray-100">
                        <p class="text-[#04324d] font-bold text-center">Código SNIES: {{ $item['sniesCode'] }}</p>
                        <p class="text-[#04324d] text-xs text-center mt-1">Sistema Nacional de Información de la Educación Superior</p>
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
            @endif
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
            @click="open = !open">
            <h3 class="font-medium">{{ $content['title'] ?? 'Título del desplegable' }}</h3>
            <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white border border-[#39a900]"
                :class="{'bg-white': open, 'text-[#39a900]': open, 'rotate-180': open}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="transition-transform duration-300">
                    <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
            </div>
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