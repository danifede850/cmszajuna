<div 
class="grid grid-cols-{{ $content['columns'] }} col-span-{{ $content['colspan'] }} gap-4 border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-900 shadow-md transition-all hover:shadow-lg"
 
x-data="{
    content: @entangle('content').live
}">
    <div class="col-span-full flex justify-between items-center p-3 bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
        <div class="flex items-center gap-2">
            <div class="flex items-center justify-center rounded-full w-8 h-8 bg-accent/10 text-accent">
                <flux:icon name="layout-panel-top" class="w-4 h-4" />
            </div>
            <flux:heading size="sm" class="text-zinc-800 dark:text-zinc-200 font-semibold">{{ $content['type'] }} <span class="text-xs text-zinc-500 dark:text-zinc-400 ml-2">{{ $content['columns'] }} columna(s)</span></flux:heading>
        </div>
        <div class="flex gap-2">
            <flux:button size="xs" icon="pencil" variant="ghost" class="hover:text-accent transition-colors duration-200" x-on:click=""></flux:button>
            <flux:button size="xs" icon="trash" variant="ghost" class="hover:text-red-500 transition-colors duration-200" x-on:click=""></flux:button>
            <flux:button size="xs" icon="plus" variant="ghost" class="hover:bg-accent hover:text-white transition-all duration-200" x-on:click=""></flux:button>
        </div>
    </div>
    
    <div class="col-span-full grid grid-cols-{{ $content['columns'] }} gap-4 p-4 min-h-[100px]">
        @for ($i = 0; $i < $content['columns']; $i++)
            <div class="border border-dashed border-zinc-200 dark:border-zinc-700 rounded-md p-3 flex items-center justify-center bg-zinc-50/50 dark:bg-zinc-800/50 transition-all hover:bg-zinc-50 dark:hover:bg-zinc-800">
                <span class="text-sm text-zinc-400 dark:text-zinc-500">Contenido {{ $i + 1 }}</span>
            </div>
        @endfor
    </div>
</div>