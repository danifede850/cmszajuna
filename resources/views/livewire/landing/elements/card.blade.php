<x-landing.elements :content="$content">
@php
    // Configurar clases dinámicas para la imagen
    $imageHeightClass = '';
    switch($content['imageHeight'] ?? 'auto') {
        case 'small':
            $imageHeightClass = 'h-32';
            break;
        case 'medium':
            $imageHeightClass = 'h-48';
            break;
        case 'large':
            $imageHeightClass = 'h-64';
            break;
        case 'full':
            $imageHeightClass = 'h-96';
            break;
        default:
            $imageHeightClass = 'h-auto';
    }
    
    $objectFitClass = '';
    switch($content['imageObjectFit'] ?? 'contain') {
        case 'cover':
            $objectFitClass = 'object-cover';
            break;
        case 'fill':
            $objectFitClass = 'object-fill';
            break;
        default:
            $objectFitClass = 'object-contain';
    }
@endphp

<div class="rounded-lg shadow-lg overflow-hidden"
     style="background-color: {{ $content['backgroundColor'] ?? '#ffffff' }}; 
            padding: {{ ($content['padding'] ?? 'medium') === 'custom' ? ($content['customPadding'] ?? '16px') : match($content['padding'] ?? 'medium') {
                'small' => '8px',
                'medium' => '16px', 
                'large' => '24px',
                default => '16px'
            } }};">
    @if(isset($content['image']) && !empty($content['image']))
        <div class="w-full {{ $imageHeightClass }} overflow-hidden">
            @if(isset($content['imageUrl']) && !empty($content['imageUrl']))
                <a href="{{ $content['imageUrl'] }}" target="_blank" rel="noopener noreferrer" class="block">
                    <img 
                        src="{{ $content['image'] }}" 
                        alt="{{ $content['description'] ?? 'Imagen del card' }}" 
                        class="w-full {{ $imageHeightClass }} {{ $objectFitClass }} hover:opacity-90 transition-opacity cursor-pointer"
                        loading="lazy"
                    >
                </a>
            @else
                <img 
                    src="{{ $content['image'] }}" 
                    alt="{{ $content['description'] ?? 'Imagen del card' }}" 
                    class="w-full {{ $imageHeightClass }} {{ $objectFitClass }}"
                    loading="lazy"
                >
            @endif
        </div>
    @endif
    
    @if(isset($content['description']) && !empty($content['description']))
        <div style="background-color: {{ $content['textBackgroundColor'] ?? '#ffffff' }}; padding: 8px; border-radius: 0px 0px 8px 8px;">
            @php
                $textSizeClass = match($content['textSize'] ?? 'base') {
                    'xs' => 'text-xs',
                    'sm' => 'text-sm',
                    'base' => 'text-base',
                    'lg' => 'text-lg',
                    'xl' => 'text-xl',
                    '2xl' => 'text-2xl',
                    '3xl' => 'text-3xl',
                    default => 'text-base'
                };
                
                $textAlignClass = match($content['textAlign'] ?? 'center') {
                    'left' => 'text-left',
                    'center' => 'text-center',
                    'right' => 'text-right',
                    'justify' => 'text-justify',
                    default => 'text-center'
                };
                
                $textWeightClass = match($content['textWeight'] ?? 'normal') {
                    'normal' => 'font-normal',
                    'medium' => 'font-medium',
                    'semibold' => 'font-semibold',
                    'bold' => 'font-bold',
                    default => 'font-normal'
                };
                
                $textStyleClass = ($content['textStyle'] ?? 'normal') === 'italic' ? 'italic' : 'not-italic';
                $textColor = $content['textColor'] ?? '#374151';
            @endphp
            
            <div class="leading-relaxed {{ $textSizeClass }} {{ $textAlignClass }} {{ $textWeightClass }} {{ $textStyleClass }}" 
                 style="color: {{ $textColor }};">
                {!! nl2br(e($content['description'])) !!}
            </div>
        </div>
    @endif
</div>
</x-landing.elements> 