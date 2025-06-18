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
                'margin' => "transition: margin {$duration} ease-in-out, filter {$duration} ease-in-out, opacity {$duration} ease-in-out, border-radius {$duration} ease-in-out;",
                'transform' => "transition: transform {$duration} ease-in-out, filter {$duration} ease-in-out, opacity {$duration} ease-in-out, border-radius {$duration} ease-in-out;",
                'opacity' => "transition: opacity {$duration} ease-in-out, filter {$duration} ease-in-out, transform {$duration} ease-in-out, border-radius {$duration} ease-in-out;",
                'scale' => "transition: transform {$duration} ease-in-out, filter {$duration} ease-in-out, border-radius {$duration} ease-in-out;",
                default => "transition: margin {$duration} ease-in-out, filter {$duration} ease-in-out, opacity {$duration} ease-in-out, border-radius {$duration} ease-in-out;"
            };
            
            if ($style) {
                $style .= ' ' . $transition;
            } else {
                $style = $transition;
            }
            
            // Agregar clases hover para la animación multi-propiedad (esquinas en punta al hacer hover)
            $classes .= match($animationType) {
                'margin' => ' hover:mx-1 hover:brightness-110 hover:opacity-95 hover:rounded-none',
                'transform' => ' hover:-translate-y-1 hover:brightness-105 hover:opacity-98 hover:rounded-none',
                'opacity' => ' hover:opacity-90 hover:brightness-125 hover:scale-102 hover:rounded-none',
                'scale' => ' hover:scale-105 hover:brightness-110 hover:rounded-none',
                default => ' hover:mx-1 hover:brightness-110 hover:opacity-95 hover:rounded-none'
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
    </div>
</x-landing.elements>
