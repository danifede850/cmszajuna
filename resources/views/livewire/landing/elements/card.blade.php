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

<div class="bg-white dark:bg-zinc-900 rounded-lg shadow-lg overflow-hidden">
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
        <div class="p-6">
            <div class="text-gray-700 dark:text-gray-300 leading-relaxed text-center">
                {!! nl2br(e($content['description'])) !!}
            </div>
        </div>
    @endif
</div>
</x-landing.elements> 