<div class="container mx-auto space-y-4" x-data="{
    pageContent: Alpine.$persist(@entangle('pageContent').live).as('editor-page'),
}" x-init="if (pageContent === null || pageContent === undefined) pageContent = []">
    <div class="space-y-4">
        @foreach ($pageContent as $content)
            @if(isset($content['type']) && is_array($content))
                @livewire('dashboard.editor.elements.'. $content['type'], ['content' => $content, 'pageId' => $pageId])
            @endif
        @endforeach
    </div>
    <div class="boton-fijo-inferior-mejorado">
        <livewire:dashboard.editor.add-content />
    </div>
</div>