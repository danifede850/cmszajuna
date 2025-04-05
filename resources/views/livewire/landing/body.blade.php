<div class="my-4">
    @foreach ($pageContent as $content)
            @livewire('dashboard.editor.elements.'. $content['type'], ['content' => $content])
    @endforeach
</div>
