<div class="w-full col-span-{{ $content['colspan'] ?? 1 }}" style="overflow: visible;">
    @if(isset($content['items']) && count($content['items']) > 0)
        <div class="space-y-4" style="overflow: visible; padding: {{ $content['padding'] ?? '20px' }};">
            @foreach($content['items'] as $item)
                <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200 info-card-container relative" 
                     style="background-color: {{ $item['backgroundColor'] ?? '#f3f4f6' }}; padding-left: 2rem; overflow: visible;">
                    
                    <!-- Círculo con número o ícono (con posicionamiento específico) -->
                    <div class="flex-shrink-0 absolute left-[-10px] top-4">
                        <div class="w-12 h-12 rounded-full font-bold text-lg shadow-lg flex items-center justify-center"
                             style="background-color: {{ $item['bgColor'] ?? '#22c55e' }}; color: {{ $item['textColor'] ?? '#ffffff' }}; z-index: 10; position: absolute; left:-46px; top:-4px;">
                            @if(!empty($item['number']))
                                {{ stripslashes($item['number']) }}
                            @elseif(!empty($item['selectedZajunaIcon']))
                                <i class="{{ $item['selectedZajunaIcon'] }}" 
                                   style="font-size: 24px; color: {{ $item['textColor'] ?? '#ffffff' }}; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                            @else
                                1
                            @endif
                        </div>
                    </div>
                    
                    <!-- Contenido de texto con formato aplicado -->
                    <div class="flex-1 min-w-0">
                        <p class="mb-1"
                           style="font-size: {{ ($item['titleSize'] ?? 'lg') === 'xs' ? '0.75rem' : (($item['titleSize'] ?? 'lg') === 'sm' ? '0.875rem' : (($item['titleSize'] ?? 'lg') === 'base' ? '1rem' : (($item['titleSize'] ?? 'lg') === 'lg' ? '1.125rem' : (($item['titleSize'] ?? 'lg') === 'xl' ? '1.25rem' : (($item['titleSize'] ?? 'lg') === '2xl' ? '1.5rem' : '1.875rem'))))) }}; 
                                  font-weight: {{ ($item['titleWeight'] ?? 'bold') === 'normal' ? '400' : (($item['titleWeight'] ?? 'bold') === 'medium' ? '500' : (($item['titleWeight'] ?? 'bold') === 'semibold' ? '600' : (($item['titleWeight'] ?? 'bold') === 'bold' ? '700' : '800'))) }}; 
                                  text-align: {{ $item['titleAlign'] ?? 'left' }}; 
                                  font-style: {{ $item['titleStyle'] ?? 'normal' }}; 
                                  color: {{ $item['titleColor'] ?? '#04324d' }}; 
                                  text-decoration: {{ $item['titleDecoration'] ?? 'none' }};">
                            @if(!empty($item['titleLink']))
                                <a href="{{ $item['titleLink'] }}" target="{{ $item['titleLinkTarget'] ?? '_self' }}" 
                                   class="hover:opacity-75 transition-all duration-200 hover:underline flex items-center gap-1 cursor-pointer inline-flex">
                                    <span>{{ stripslashes($item['title'] ?? 'Material de apoyo') }}:</span>
                                    <svg class="w-3 h-3 text-blue-500 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                            @else
                                <span>{{ stripslashes($item['title'] ?? 'Material de apoyo') }}:</span>
                            @endif
                        </p>
                        <p style="font-size: {{ ($item['descriptionSize'] ?? 'sm') === 'xs' ? '0.75rem' : (($item['descriptionSize'] ?? 'sm') === 'sm' ? '0.875rem' : (($item['descriptionSize'] ?? 'sm') === 'base' ? '1rem' : (($item['descriptionSize'] ?? 'sm') === 'lg' ? '1.125rem' : '1.25rem'))) }}; 
                                  font-weight: {{ ($item['descriptionWeight'] ?? 'normal') === 'normal' ? '400' : (($item['descriptionWeight'] ?? 'normal') === 'medium' ? '500' : (($item['descriptionWeight'] ?? 'normal') === 'semibold' ? '600' : '700')) }}; 
                                  text-align: {{ $item['descriptionAlign'] ?? 'left' }}; 
                                  font-style: {{ $item['descriptionStyle'] ?? 'normal' }}; 
                                  color: {{ $item['descriptionColor'] ?? '#374151' }}; 
                                  line-height: {{ ($item['descriptionLineHeight'] ?? 'relaxed') === 'tight' ? '1.25' : (($item['descriptionLineHeight'] ?? 'relaxed') === 'snug' ? '1.375' : (($item['descriptionLineHeight'] ?? 'relaxed') === 'normal' ? '1.5' : (($item['descriptionLineHeight'] ?? 'relaxed') === 'relaxed' ? '1.625' : '1.75'))) }};">
                            @if(!empty($item['descriptionLink']))
                                <a href="{{ $item['descriptionLink'] }}" target="{{ $item['descriptionLinkTarget'] ?? '_self' }}" 
                                   class="hover:opacity-75 transition-all duration-200 hover:underline flex items-start gap-1 cursor-pointer inline-flex">
                                    <span>{{ stripslashes($item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.') }}</span>
                                    <svg class="w-3 h-3 flex-shrink-0 mt-0.5 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                </a>
                            @else
                                {{ stripslashes($item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.') }}
                            @endif
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Backward compatibility for old format -->
        <div style="padding: {{ $content['padding'] ?? '20px' }};">
            <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200 info-card-container relative" 
                 style="background-color: {{ $content['backgroundColor'] ?? '#f3f4f6' }}; padding-left: 2rem; overflow: visible;">
            
            <!-- Círculo con número o icono (con posicionamiento específico) -->
            <div class="flex-shrink-0 absolute left-[-10px] top-4">
                <div class="w-12 h-12 rounded-full font-bold text-lg shadow-lg flex items-center justify-center"
                     style="background-color: {{ $content['bgColor'] ?? '#22c55e' }}; color: {{ $content['textColor'] ?? '#ffffff' }}; z-index: 10; position: absolute; left:-46px; top: -4px;">
                    @if(!empty($content['number']))
                        {{ stripslashes($content['number']) }}
                    @elseif(!empty($content['selectedZajunaIcon']))
                        <i class="{{ $content['selectedZajunaIcon'] }}" 
                           style="font-size: 24px; color: {{ $content['textColor'] ?? '#ffffff' }}; font-family: 'zajunaicons' !important; font-style: normal; font-weight: normal; font-variant: normal; text-transform: none; line-height: 1; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;"></i>
                    @else
                        1
                    @endif
                </div>
            </div>
            
            <!-- Contenido de texto con formato aplicado (retrocompatibilidad) -->
            <div class="flex-1 min-w-0">
                <p class="mb-1"
                   style="font-size: {{ ($content['titleSize'] ?? 'lg') === 'xs' ? '0.75rem' : (($content['titleSize'] ?? 'lg') === 'sm' ? '0.875rem' : (($content['titleSize'] ?? 'lg') === 'base' ? '1rem' : (($content['titleSize'] ?? 'lg') === 'lg' ? '1.125rem' : (($content['titleSize'] ?? 'lg') === 'xl' ? '1.25rem' : (($content['titleSize'] ?? 'lg') === '2xl' ? '1.5rem' : '1.875rem'))))) }}; 
                          font-weight: {{ ($content['titleWeight'] ?? 'bold') === 'normal' ? '400' : (($content['titleWeight'] ?? 'bold') === 'medium' ? '500' : (($content['titleWeight'] ?? 'bold') === 'semibold' ? '600' : (($content['titleWeight'] ?? 'bold') === 'bold' ? '700' : '800'))) }}; 
                          text-align: {{ $content['titleAlign'] ?? 'left' }}; 
                          font-style: {{ $content['titleStyle'] ?? 'normal' }}; 
                          color: {{ $content['titleColor'] ?? '#04324d' }}; 
                          text-decoration: {{ $content['titleDecoration'] ?? 'none' }};">
                    @if(!empty($content['titleLink']))
                        <a href="{{ $content['titleLink'] }}" target="{{ $content['titleLinkTarget'] ?? '_self' }}" 
                           class="hover:opacity-75 transition-all duration-200 hover:underline flex items-center gap-1 cursor-pointer inline-flex">
                            <span>{{ stripslashes($content['title'] ?? 'Material de apoyo') }}:</span>
                            <svg class="w-3 h-3 text-blue-500 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    @else
                        <span>{{ stripslashes($content['title'] ?? 'Material de apoyo') }}:</span>
                    @endif
                </p>
                <p style="font-size: {{ ($content['descriptionSize'] ?? 'sm') === 'xs' ? '0.75rem' : (($content['descriptionSize'] ?? 'sm') === 'sm' ? '0.875rem' : (($content['descriptionSize'] ?? 'sm') === 'base' ? '1rem' : (($content['descriptionSize'] ?? 'sm') === 'lg' ? '1.125rem' : '1.25rem'))) }}; 
                          font-weight: {{ ($content['descriptionWeight'] ?? 'normal') === 'normal' ? '400' : (($content['descriptionWeight'] ?? 'normal') === 'medium' ? '500' : (($content['descriptionWeight'] ?? 'normal') === 'semibold' ? '600' : '700')) }}; 
                          text-align: {{ $content['descriptionAlign'] ?? 'left' }}; 
                          font-style: {{ $content['descriptionStyle'] ?? 'normal' }}; 
                          color: {{ $content['descriptionColor'] ?? '#374151' }}; 
                          line-height: {{ ($content['descriptionLineHeight'] ?? 'relaxed') === 'tight' ? '1.25' : (($content['descriptionLineHeight'] ?? 'relaxed') === 'snug' ? '1.375' : (($content['descriptionLineHeight'] ?? 'relaxed') === 'normal' ? '1.5' : (($content['descriptionLineHeight'] ?? 'relaxed') === 'relaxed' ? '1.625' : '1.75'))) }};">
                    @if(!empty($content['descriptionLink']))
                        <a href="{{ $content['descriptionLink'] }}" target="{{ $content['descriptionLinkTarget'] ?? '_self' }}" 
                           class="hover:opacity-75 transition-all duration-200 hover:underline flex items-start gap-1 cursor-pointer inline-flex">
                            <span>{{ stripslashes($content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.') }}</span>
                            <svg class="w-3 h-3 flex-shrink-0 mt-0.5 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    @else
                        {{ stripslashes($content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.') }}
                    @endif
                </p>
            </div>
        </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Estilos específicos para InfoCard */
    .info-card-container {
        transition: all 0.3s ease;
    }
    
    .info-card-container:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .info-card-container {
            padding-left: 2.5rem !important;
        }
        
        .info-card-container .flex-shrink-0 {
            left: -10px !important;
        }
    }
    
    @media (max-width: 640px) {
        .info-card-container {
            padding-left: 3rem !important;
        }
        
        .info-card-container .flex-shrink-0 {
            left: -8px !important;
            top: 1rem !important;
        }
    }
    
    @media (max-width: 480px) {
        .info-card-container {
            padding-left: 1rem !important;
            text-align: center;
        }
        
        .info-card-container .flex-shrink-0 {
            position: relative !important;
            left: auto !important;
            top: auto !important;
            align-self: center;
            margin-bottom: 1rem;
        }
    }
</style>
@endpush 