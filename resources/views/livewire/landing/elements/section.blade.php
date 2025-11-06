@php
    $colspan = $content['colspan'] ?? 1;
    $colspanClass = $colspan > 1 ? 'col-span-' . $colspan : '';
@endphp
<div class="{{ $colspanClass }}">
    <x-landing.elements :content="$content">
        @if(isset($content['data']) && is_array($content['data']))
            @foreach ($content['data'] as $child)
                @livewire('landing.elements.' . $child['type'], ['content' => $child, 'parentId' => $content['id']])
            @endforeach
        @endif
    </x-landing.elements>
</div>
