<x-landing.elements :content="$content">
    @php
        $style = '';
        $classes = 'object-cover rounded-2xl max-w-full overflow-hidden';
        
        // Configuración de tamaño personalizado
        if (isset($content['useCustomSize']) && $content['useCustomSize']) {
            $styles = [];
            if (!empty($content['width'])) {
                $styles[] = 'width: ' . $content['width'] . ($content['widthUnit'] ?? 'px');
            }
            if (!empty($content['height'])) {
                $styles[] = 'height: ' . $content['height'] . ($content['heightUnit'] ?? 'px');
            }
            $style = implode('; ', $styles);
        } else {
            $classes .= ' w-full';
        }
        
        // Configuración de animación
        if (isset($content['hasAnimation']) && $content['hasAnimation']) {
            $animationType = $content['animationType'] ?? 'margin';
            $duration = $content['animationDuration'] ?? '150ms';
            
            $transition = match($animationType) {
                'margin' => "transition: margin {$duration} ease-in-out, opacity {$duration} ease-in-out;",
                'transform' => "transition: transform {$duration} ease-in-out, opacity {$duration} ease-in-out;",
                'opacity' => "transition: opacity {$duration} ease-in-out, transform {$duration} ease-in-out;",
                'scale' => "transition: transform {$duration} ease-in-out;",
                default => "transition: margin {$duration} ease-in-out, opacity {$duration} ease-in-out;"
            };
            
            if ($style) {
                $style .= ' ' . $transition;
            } else {
                $style = $transition;
            }
            
            // Agregar clases hover para la animación multi-propiedad
            $classes .= match($animationType) {
                'margin' => ' hover:mx-1 hover:opacity-95',
                'transform' => ' hover:-translate-y-1 hover:opacity-98',
                'opacity' => ' hover:opacity-90 hover:scale-102',
                'scale' => ' hover:scale-105',
                default => ' hover:mx-1 hover:opacity-95'
            };
        }
    @endphp
    
@php
    $colspan = $content['colspan'] ?? 1;
    $widthClass = match($colspan) {
        1 => 'w-full',
        2 => 'w-1/6',  // 2/12 = 1/6
        3 => 'w-1/4',  // 3/12 = 1/4
        4 => 'w-1/3',  // 4/12 = 1/3
        6 => 'w-1/2',  // 6/12 = 1/2
        8 => 'w-2/3',  // 8/12 = 2/3
        9 => 'w-3/4',  // 9/12 = 3/4
        12 => 'w-full',
        default => 'w-full'
    };
@endphp

    <div class="{{ $widthClass }} overflow-hidden">
        @if(!empty($content['redirect']))
            <a href="{{ $content['redirect'] }}" target="_blank" class="block">
                <img 
                    src="{{ $content['src'] }}" 
                    alt="{{ $content['alt'] }}" 
                    class="{{ $classes }}"
                    @if($style) style="{{ $style }}" @endif
                >
            </a>
        @else
            <img 
                src="{{ $content['src'] }}" 
                alt="{{ $content['alt'] }}" 
                class="{{ $classes }}"
                @if($style) style="{{ $style }}" @endif
            >
        @endif
        
        <!-- Título de la imagen -->
        @if(isset($content['showTitle']) && $content['showTitle'] && !empty($content['imageTitle']))
            @php
                $titleClasses = [];
                $titleClasses[] = $content['titleFontSize'] ?? 'text-sm';
                $titleClasses[] = $content['titleFontWeight'] ?? 'font-medium';
                $titleClasses[] = $content['titleTextAlign'] ?? 'text-center';
                $titleClasses[] = $content['titlePadding'] ?? 'p-2';
                $titleClasses[] = $content['titleBorderRadius'] ?? 'rounded';
                if (isset($content['titleShadow']) && $content['titleShadow']) {
                    $titleClasses[] = 'drop-shadow-sm';
                }
                $titleClasses = implode(' ', $titleClasses);
                
                $titleStyle = '';
                if (!empty($content['titleColor'])) {
                    $titleStyle .= 'color: ' . $content['titleColor'] . ';';
                }
                if (!empty($content['titleBackgroundColor']) && $content['titleBackgroundColor'] !== 'transparent') {
                    $titleStyle .= 'background-color: ' . $content['titleBackgroundColor'] . ';';
                }
            @endphp
            <div class="mt-2">
                <p class="{{ $titleClasses }}" @if($titleStyle) style="{{ $titleStyle }}" @endif>
                    {{ $content['imageTitle'] }}
                </p>
            </div>
        @endif
        
        <!-- Descripción visible para el usuario (debajo del título) -->
        @if(isset($content['showDescription']) && $content['showDescription'] && !empty($content['imageDescription']))
            @php
                $descriptionClasses = [];
                $descriptionClasses[] = $content['descriptionFontSize'] ?? 'text-sm';
                $descriptionClasses[] = $content['descriptionFontWeight'] ?? 'font-normal';
                $descriptionClasses[] = $content['descriptionTextAlign'] ?? 'text-left';
                $descriptionClasses[] = $content['descriptionPadding'] ?? 'p-3';
                $descriptionClasses[] = $content['descriptionBorderRadius'] ?? 'rounded-lg';
                if (isset($content['descriptionShadow']) && $content['descriptionShadow']) {
                    $descriptionClasses[] = 'drop-shadow-sm';
                }
                $descriptionClasses = implode(' ', $descriptionClasses);
                
                $descriptionStyle = '';
                if (!empty($content['descriptionColor'])) {
                    $descriptionStyle .= 'color: ' . $content['descriptionColor'] . ';';
                } else {
                    $descriptionStyle .= 'color: #4b5563;'; // gray-600 por defecto
                }
                
                if (!empty($content['descriptionBackgroundColor']) && $content['descriptionBackgroundColor'] !== 'transparent') {
                    $descriptionStyle .= 'background-color: ' . $content['descriptionBackgroundColor'] . ';';
                } else {
                    $descriptionStyle .= 'background-color: #f8fafc;'; // slate-50 por defecto
                }
            @endphp
            <div class="mt-2">
                <div class="{{ $descriptionClasses }} border-l-4 border-blue-500" style="{{ $descriptionStyle }}">
                    {{ $content['imageDescription'] }}
                </div>
            </div>
        @endif
    </div>
</x-landing.elements>
