@props(['item'])

<div class="col-span-{{ $item['colspan'] ?? 1 }}">
    @switch($item['type'])
        @case('section')
            <x-editor.section-block :item="$item" />
            @break
            
        @case('image')
            <x-editor.image-block :item="$item" />
            @break
            
        @case('text')
            <x-editor.text-block :item="$item" />
            @break
            
        @case('row')
            <x-editor.row-block :item="$item" />
            @break
            
        @default
            <div class="p-4 border border-zinc-200 dark:border-zinc-700 rounded">
                <p class="text-zinc-500 dark:text-zinc-400">Tipo de bloque no soportado: {{ $item['type'] }}</p>
            </div>
    @endswitch
</div> 