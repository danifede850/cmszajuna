<x-layouts.app>
    <div class="flex flex-row gap-4 justify-between">
        <h1 class="text-2xl font-bold"> Editar página: {{ $page->name }}</h1>
        <div class="flex flex-row gap-4">
            <flux:button size="sm" icon="eye" variant="ghost" inset />
            <flux:button size="sm" icon="save" variant="ghost" inset />
        </div>
    </div>
</x-layouts.app>