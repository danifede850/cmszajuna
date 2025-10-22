<div x-data="{
    editorData: null,
    lastPagesUpdate: localStorage.getItem('pages-last-updated') || '0',
    
    loadEditorData() {
        this.editorData = JSON.parse(localStorage.getItem('editor-page') || '[]');
        $wire.set('view', this.editorData);
        
        // También cargar el pageId seleccionado
        const savedPageId = localStorage.getItem('editor-selected-page-id');
        if (savedPageId && !$wire.get('pageId')) {
            $wire.set('pageId', savedPageId);
        }
    },
    
    checkForPageUpdates() {
        const currentUpdate = localStorage.getItem('pages-last-updated') || '0';
        if (currentUpdate !== this.lastPagesUpdate) {
            this.lastPagesUpdate = currentUpdate;
            $wire.call('refreshPagesListSilent');
        }
    }
}" x-init="loadEditorData(); setInterval(() => checkForPageUpdates(), 2000)">
    <div class="md:flex justify-between items-center grid grid-cols-1 gap-4">
        <div>
            <flux:heading size="xl">Editor de páginas</flux:heading>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Cree su contenido y luego presione "Guardar" para guardarlo en una página
            </p>
            
            @if($pageId)
                @php
                    $selectedPage = $pages->firstWhere('id', $pageId);
                @endphp
                @if($selectedPage)
                    <div class="mt-3 flex items-center gap-2 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-blue-900 dark:text-blue-100">
                                Editando: <span class="font-semibold">{{ $selectedPage['name'] }}</span>
                            </p>
                            <p class="text-xs text-blue-700 dark:text-blue-300">
                                @if($selectedPage['is_homepage'])
                                    Página principal (/)
                                @else
                                    URL: /{{ $selectedPage['slug'] }}
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
            @else
                <div class="mt-3 flex items-center gap-2 p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.664-.833-2.464 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-amber-900 dark:text-amber-100">
                            Ninguna página seleccionada
                        </p>
                        <p class="text-xs text-amber-700 dark:text-amber-300">
                            Seleccione una página para comenzar a editar
                        </p>
                    </div>
                </div>
            @endif
        </div>
        <div class="md:flex gap-2 grid grid-cols-1 gap-2">
            @php
                if ($pageId) {
                    $page = $pages->firstWhere('id', $pageId);
                    if ($page) {
                        $previewUrl = $page['is_homepage'] ? route('homepage') : route('page.show', ['pageSlug' => $page['slug']]);
                    } else {
                        $previewUrl = route('homepage');
                    }
                } else {
                    $previewUrl = route('homepage');
                }
            @endphp
            <a href="{{ $previewUrl }}" target="_blank">
                <flux:button variant="ghost" icon="eye">Vista previa</flux:button>
            </a>
            <div class="md:flex items-center gap-2">
                <select 
                    x-ref="pageSelector"
                    wire:model.live="pageId" 
                    @focus="window._lastPageId = $event.target.value"
                    @change="$wire.loadPage($event.target.value)"
                    class="block w-48 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600"
                >
                    <option value="">Seleccionar página</option>
                    @forelse($pages as $page)
                        <option value="{{ $page['id'] }}">{{ $page['name'] }}</option>
                    @empty
                        <option value="" disabled>No hay páginas disponibles</option>
                    @endforelse
                </select>
                <flux:button 
                    wire:click="refreshPagesList" 
                    variant="ghost" 
                    size="sm"
                    icon="arrow-path"
                    title="Sincronizar con el Gestor de Navegación"
                >
                    Sincronizar
                </flux:button>
            </div>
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
                    Sincronizar elementos
                </button>
            </div>
            <select 
                wire:model="pageId"                                                                                                                                                                                     
                id="pageId" 
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md dark:bg-zinc-800 dark:border-zinc-600"
            >
                <option value="">Seleccione una página</option>
                @forelse($pages as $page)
                    <option value="{{ $page['id'] }}">{{ $page['name'] }}</option>
                @empty
                    <option value="" disabled>No hay páginas disponibles</option>
                @endforelse
            </select>
            <div class="mt-2 text-xs">
                <p class="text-blue-600 dark:text-blue-400">
                    💡 Solo se muestran páginas activas en el <a class="underline font-medium">Gestor de Navegación</a>
                </p>
                <p class="mt-1 text-gray-500 dark:text-gray-400">
                    🔄 Si no ve elementos recientes o eliminó algunos, haga clic en <strong>"Sincronizar elementos"</strong>
                </p>
                <p class="mt-1 text-gray-500 dark:text-gray-400">
                    🌐 Las páginas editadas se verán en <code class="text-xs bg-gray-100 dark:bg-gray-800 px-1 py-0.5 rounded">/{tu-slug}</code>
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
