<x-landing.elements :content="$content">
    @php
        $style = '';
        $classes = 'object-cover rounded-2xl max-w-full overflow-auto';
        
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

    <div class="{{ $widthClass }} overflow-auto">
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
