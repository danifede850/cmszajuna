<x-landing.elements :content="$content">
    @php
        $style = '';
        $classes = 'object-cover rounded-2xl';
        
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
    @endphp
    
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
</x-landing.elements>
