<div x-data="{
    editorData: null,
    loadEditorData() {
        this.editorData = JSON.parse(localStorage.getItem('editor-page') || '[]');
        $wire.set('view', this.editorData);
    }
}">
    <div class="flex justify-between items-center">
        <flux:heading size="xl">Editor de paginas</flux:heading>
        <div class="flex gap-2">
            <flux:button variant="ghost" @click="location.href='http://127.0.0.1:8000/'">
                <flux:icon name="eye" class="w-4 h-4 mr-1" /> Vista previa
            </flux:button>
            <flux:modal.trigger name="save-page-modal">
                <flux:button variant="primary" @click="loadEditorData()">Guardar</flux:button>
            </flux:modal.trigger>
        </div>
    </div>

    <flux:modal name="save-page-modal" class="md:w-96 space-y-6">
        <div>
            <flux:heading size="lg">Guardar Página</flux:heading>
            <flux:subheading>Seleccione la página donde desea guardar la estructura del editor</flux:subheading>
        </div>
        
        <div class="mb-4">
            <label for="pageId" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Página</label>
            <select 
                wire:model="pageId" 
                id="pageId" 
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600"
            >
                <option value="">Seleccione una página</option>
                @foreach($pages as $page)
                    <option value="{{ $page->id }}">{{ $page->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Cancelar</flux:button>
            </flux:modal.close>
            <flux:button wire:click="savePage" type="submit" variant="primary">Guardar</flux:button>
        </div>
    </flux:modal>
</div>
