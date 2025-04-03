@props(['content', 'icon'])
<div class="grid grid-cols-{{ $content['columns'] }} col-span-{{ $content['colspan'] }} gap-4 border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden bg-white dark:bg-zinc-900 shadow-md transition-all hover:shadow-lg m-4"
    x-data="{
    content: @entangle('content').live,

    findAndRemoveSection(items, id) {
        for (let i = 0; i < items.length; i++) {
            if (items[i].id === id) {
                items.splice(i, 1);
                return true;
            }
            if (items[i].data && items[i].data.length > 0) {
                if (this.findAndRemoveSection(items[i].data, id)) {
                    return true;
                }
            }
        }
        return false;
    },

    removeSection(id) {
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        if (this.findAndRemoveSection(editorPage, id)) {
            localStorage.setItem('editor-page', JSON.stringify(editorPage));
            window.location.reload();
        }
        $flux.modal('delete-section').close();
    },
}">
    <div
        class="col-span-full flex justify-between items-center p-3 bg-zinc-50 dark:bg-zinc-800 border-b border-zinc-200 dark:border-zinc-700">
        <div class="flex items-center gap-2">
            <div class="flex items-center justify-center rounded-full w-8 h-8 bg-accent/10 text-accent">
                <flux:icon :name="$icon" class="w-4 h-4" />
            </div>
            <flux:heading size="sm" class="text-zinc-800 dark:text-zinc-200 font-semibold">{{ $content['type'] }} <span
                    class="text-xs text-zinc-500 dark:text-zinc-400 ml-2">{{ $content['columns'] }} columna(s)
                    {{ $content['id'] }}</span>
            </flux:heading>
        </div>
        <div class="flex gap-2 items-center">
            <flux:button size="xs" icon="pencil" variant="ghost"
                class="hover:text-accent transition-colors duration-200" x-on:click=""></flux:button>
            <flux:modal.trigger name="delete-section-{{ $content['id'] }}">
                <flux:button size="xs" icon="trash" variant="ghost"
                    class="hover:text-red-500 transition-colors duration-200"></flux:button>
            </flux:modal.trigger>
            <flux:modal name="delete-section-{{ $content['id'] }}" class="min-w-[22rem]">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">¿Estas seguro de querer eliminar esta sección?</flux:heading>
                        <flux:text class="mt-2">
                            <p>Esta acción no se puede revertir.</p>
                        </flux:text>
                    </div>
                    <div class="flex gap-2">
                        <flux:spacer />
                        <flux:modal.close>
                            <flux:button variant="ghost">Cancel</flux:button>
                        </flux:modal.close>
                        <flux:button type="submit" variant="danger" x-on:click="removeSection({{ $content['id'] }})">Eliminar sección</flux:button>
                    </div>
                </div>
            </flux:modal>
            @if ($content['type'] === 'section')
                <livewire:dashboard.editor.add-content :contentId="$content['id']" size="xs" variant="ghost" />
            @endif
        </div>
    </div>
    {{ $slot }}
</div>