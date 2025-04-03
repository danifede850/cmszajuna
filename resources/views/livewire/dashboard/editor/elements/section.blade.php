<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    @if (count($content['data']) > 0)
        @foreach ($content['data'] as $child)
            @livewire('dashboard.editor.elements.' . $child['type'], ['content' => $child, 'parentId' => $content['id']])
        @endforeach
    @else
        @for ($i = 0; $i < $content['columns']; $i++)
            <div
                class="border border-dashed border-zinc-200 dark:border-zinc-700 rounded-md p-3 flex items-center justify-center bg-zinc-50/50 dark:bg-zinc-800/50 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800 m-4">
                <span class="text-sm text-zinc-400 dark:text-zinc-500">Sin contenido</span>
            </div>
        @endfor
    @endif
</x-dashboard.editor.card-elements>