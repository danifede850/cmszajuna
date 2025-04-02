<div x-data="{
    activeTab: 'section',

    elements:[
        {
            type: 'section',
            icon: 'section',
            columns: 1,
            colspan: 1,
            data: [],
        },
        {
            type: 'image',
            icon: 'image',
            colspan: 1,
            image: '',
            redirect: '',
            alt: '',
        },
    ],

    changeTab(tab) {
        this.activeTab = tab;
    },

    addContent(element) {
        const newContent = {...element, id: Date.now() + Math.random()};
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        editorPage.push(newContent);
        localStorage.setItem('editor-page', JSON.stringify(editorPage));
        this.pageContent = editorPage;
        $flux.modal('add-content').close();
        window.location.reload();
    },
    
    addSection(columns) {
        const sectionElement = {...this.elements.find(element => element.type === 'section'), columns: columns, id: Date.now() + Math.random()};
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        editorPage.push(sectionElement);
        localStorage.setItem('editor-page', JSON.stringify(editorPage));
        this.pageContent = editorPage;
        $flux.modal('add-content').close();
        window.location.reload();
    }
}" @add-content.window="addContent($event.detail)" @add-section.window="addSection($event.detail.columns)">
    <flux:modal.trigger name="add-content">
        <flux:button icon="plus">Añadir contenido</flux:button>
    </flux:modal.trigger>
    <flux:modal name="add-content" class="md:w-1/2">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Añadir contenido</flux:heading>
                <flux:text class="mt-2">Selecciona el tipo de contenido que deseas añadir.</flux:text>
            </div>
            <div class="space-x-4 grid grid-cols-2 gap-4">
                <flux:button class="w-full" variant="ghost" @click="changeTab('section')">Sección</flux:button>
                <flux:button class="w-full" variant="ghost" @click="changeTab('elements')">Elementos</flux:button>
            </div>
            <flux:separator />
            <div class="space-y-4" x-show="activeTab === 'section'">
                <flux:heading size="lg">Sección</flux:heading>
                <flux:text class="mt-2">Selecciona el tipo de sección que deseas añadir.</flux:text>
                <div class="grid grid-cols-2 gap-4">
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" @click="$dispatch('add-section', {columns: 1})">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center mb-2">
                            <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Una columna</p>
                    </div>
                    
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" @click="$dispatch('add-section', {columns: 2})">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-2 mb-2">
                            <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Dos columnas</p>
                    </div>
                    
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" @click="$dispatch('add-section', {columns: 3})">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-2">
                            <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Tres columnas</p>
                    </div>
                    
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" @click="$dispatch('add-section', {columns: 4})">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-2">
                            <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Cuatro columnas</p>
                    </div>
                </div>
            </div>
            <div class="space-y-4" x-show="activeTab === 'elements'">
                <flux:heading size="lg">Elementos</flux:heading>
                <flux:text class="mt-2">Selecciona el tipo de elemento que deseas añadir.</flux:text>
                <div class="grid grid-cols-2 gap-4">
                    <template x-for="element in elements.filter(el => el.type !== 'section')" :key="element.type">
                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" @click="$dispatch('add-content', element)">
                            <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center mb-2">
                                <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 flex items-center justify-center">
                                    <span class="text-zinc-500 dark:text-zinc-400 capitalize" x-text="element.type"></span>
                                </div>
                            </div>
                            <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200 capitalize" x-text="element.type"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </flux:modal>
</div>