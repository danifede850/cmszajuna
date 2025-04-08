<x-landing.elements :content="$content">
    @foreach ($content['data'] as $child)
            @livewire('landing.elements.' . $child['type'], ['content' => $child, 'parentId' => $content['id']])
    @endforeach
</x-landing.elements>
