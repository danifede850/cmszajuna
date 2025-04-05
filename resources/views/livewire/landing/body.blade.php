<div class="flex flex-col gap-3 my-3">
    @foreach ($pageContent as $content)
            @livewire('landing.elements.'. $content['type'], ['content' => $content])
    @endforeach
</div>
