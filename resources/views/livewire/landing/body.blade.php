<div class="my-4">
    @foreach ($pageContent as $content)
            @livewire('landing.elements.'. $content['type'], ['content' => $content])
    @endforeach
</div>
