<div x-data="{
    editorData: null,
    loadEditorData() {
        this.editorData = JSON.parse(localStorage.getItem('editor-page') || '[]');
        $wire.set('view', this.editorData);
    }
}">
    <div class="flex justify-between items-center">
        <div>
            <flux:heading size="xl">Editor de páginas</flux:heading>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Cree su contenido y luego presione "Guardar" para guardarlo en una página
            </p>
        </div>
        <div class="flex gap-2">
            
            <a href="{{ url('/') }}" target="_blank">
                <flux:button variant="ghost" icon="eye">Vista previa</flux:button>
            </a>
            <select 
                x-ref="pageSelector"
                wire:model.live="pageId" 
                @focus="window._lastPageId = $event.target.value"
                @change="
                    let current = $wire.view;
                    let saved = localStorage.getItem('editor-page');
                    try {
                        current = JSON.stringify(current ?? {});
                        saved = JSON.stringify(JSON.parse(saved ?? '{}'));
                    } catch (e) {
                        current = '';
                        saved = '';
                    }
                    if (current !== saved && !(current === '{}' && saved === '{}') && !(current === '[]' && saved === '[]')) {
                        if (!window.confirm('No has guardado tu progreso, se borrará si no guardas. ¿Deseas continuar?')) {
                            $event.target.value = window._lastPageId;
                            $wire.pageId = window._lastPageId;
                            return;
                        }
                    }
                    $wire.loadPage($event.target.value);
                "
                class="block w-48 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600"
            >
                <option value="">Seleccionar página</option>
                @forelse($pages as $page)
                    <option value="{{ $page->id }}">{{ $page->name }}</option>
                @empty
                    <option value="" disabled>No hay páginas disponibles</option>
                @endforelse
            </select>
            <flux:modal.trigger name="save-page-modal">
                <flux:button variant="primary" @click="loadEditorData()" wire:click="$refresh">Guardar</flux:button>
            </flux:modal.trigger>
        </div>
    </div>

    <flux:modal name="save-page-modal" class="md:w-96 space-y-6">
        <div>
            <flux:heading size="lg">Guardar Página</flux:heading>
            <flux:subheading>Seleccione la página donde desea guardar la estructura del editor</flux:subheading>
        </div>
        
        <div class="mb-4">
            <div class="flex justify-between items-center mb-1">
                <label for="pageId" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Página</label>
                <button wire:click="refreshPagesList" type="button" class="text-xs text-blue-600 dark:text-blue-400 hover:underline flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Actualizar lista
                </button>
            </div>
            <select 
                wire:model="pageId" 
                id="pageId" 
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600"
            >
                <option value="">Seleccione una página</option>
                @forelse($pages as $page)
                    <option value="{{ $page->id }}">{{ $page->name }}</option>
                @empty
                    <option value="" disabled>No hay páginas disponibles</option>
                @endforelse
            </select>
            <div class="mt-2 text-xs">
                <p class="text-blue-600 dark:text-blue-400">
                    Las páginas se crean en el <a href="{{ route('dashboard.navbar') }}" class="underline">Gestor de Navegación</a>
                </p>
                <p class="mt-1 text-gray-500 dark:text-gray-400">
                    Si no encuentra la página que busca, haga clic en "Actualizar lista" o cree un nuevo enlace en el gestor.
                </p>
                <p class="mt-1 text-gray-500 dark:text-gray-400">
                    <strong>Importante:</strong> Las páginas creadas se verán en <code class="text-xs bg-gray-100 dark:bg-gray-800 px-1 py-0.5 rounded">/{tu-slug}</code>
                </p>
            </div>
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
