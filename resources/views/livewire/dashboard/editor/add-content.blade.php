<div x-data="{
    activeTab: 'section',
    parentId: @entangle('contentId'),

    // Textos de ayuda para cada elemento
    helpTexts: {
        'image': '{{ config('help.add_content.image') }}',
        'video': '{{ config('help.add_content.video') }}',
        'youtube': '{{ config('help.add_content.youtube') }}',
        'twitter': '{{ config('help.add_content.twitter') }}',
        'separator': '{{ config('help.add_content.separator') }}',
        'login': '{{ config('help.add_content.login') }}',
        'slider': '{{ config('help.add_content.slider') }}',
        'menu': '{{ config('help.add_content.menu') }}',
        'niveles': '{{ config('help.add_content.niveles') }}',
        'desplegable': '{{ config('help.add_content.desplegable') }}',
        'info': '{{ config('help.add_content.info') }}',
        'manuales-usuario': '{{ config('help.add_content.manuales-usuario') }}',
        'playlist-videos': '{{ config('help.add_content.playlist-videos') }}',
        'campesena-desplegable': '{{ config('help.add_content.campesena-desplegable') }}',
        'info-card': '{{ config('help.add_content.info-card') }}',
        'video-section': '{{ config('help.add_content.video-section') }}',
        'card': '{{ config('help.add_content.card') }}',
        'icon-text': '{{ config('help.add_content.icon-text') }}'
    },

    elements:[
        {
            type: 'section',
            icon: 'layout-panel-top',
            columns: 1,
            colspan: 1,
            data: [],
        },
        {
            type: 'image',
            icon: 'image',
            colspan: 1,
            src: '',
            alt: '',
            redirect: '',
            width: '',
            widthUnit: 'px',
            height: '',
            heightUnit: 'px',
            useCustomSize: false,
        },
        {
            type: 'video',
            icon: 'video',
            colspan: 1,
            src: '',
            title: '',
            background: '#f3f4f6',
        },
        {
            type: 'youtube',
            icon: 'youtube',
            colspan: 1,
            src: '',
            alt: '',
        },
        {
            type: 'twitter',
            icon: 'x',
            colspan: 1,
            src: '',
            alt: '',
        },
        {
            type: 'separator',
            icon: 'table-rows-split',
            colspan: 1,
            text: '',
            separatorIcon: '',
            selectedZajunaIcon: '',
            textAlign: 'left',
            showIcon: true,
        },
        {
            type: 'login',
            icon: 'user-circle',
            colspan: 1,
        },
        {
            type: 'slider',
            icon: 'gallery-thumbnails',
            colspan: 1,
            slides: [],
        },
        {
            type: 'menu',
            icon: 'menu',
            colspan: 1,
            items: [],
        },
        {
            type: 'niveles',
            icon: 'layers',
            colspan: 1,
            items: [],
        },
        {
            type: 'desplegable',
            icon: 'chevron-down',
            colspan: 1,
            items: [],
        },
        {
            type: 'info',
            icon: 'info',
            colspan: 1,
        },
        {
            type: 'manuales-usuario',
            icon: 'book-open',
            colspan: 1,
            tabs: [],
        },
        {
            type: 'playlist-videos',
            icon: 'play-circle',
            colspan: 1,
            videos: [],
            userType: '',
            availableUserTypes: [],
        },
        {
            type: 'campesena-desplegable',
            icon: 'chevron-down',
            colspan: 1,
            generalTitle: 'Catálogo 2024',
            titleBackgroundColor: '#04324d',
            iconBackgroundColor: '#04324d',
            barBackgroundColor: '#39a900',
            desplegables: [],
        },
        {
            type: 'info-card',
            icon: 'information-circle',
            colspan: 1,
            number: '1',
            title: 'Material de apoyo',
            description: 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.',
            bgColor: '#22c55e',
            textColor: '#ffffff',
            backgroundColor: '#f3f4f6',
        },
        {
            type: 'video-section',
            icon: 'play',
            colspan: 1,
            buttonText: '¿Qué es esto?',
            buttonColor: '#22c55e',
            buttonTextColor: '#ffffff',
            videoUrl: '',
            videoTitle: 'Video Informativo',
            videoPosition: 'right',
            paragraphs: [
                'Es una iniciativa transformadora para nuestros campesinos y campesinas, marcando un antes y un después en su desarrollo profesional y personal.',
                'Esta estrategia resalta la importancia de la radio como un poderoso medio de difusión cultural y educativo, capaz de fortalecer competencias, conocimientos y habilidades esenciales en el campo, mejorando así la competitividad y productividad del sector rural.'
            ],
            additionalText: ''
        },
        {
            type: 'card',
            icon: 'identification',
            colspan: 1,
            image: '',
            imageUrl: '',
            description: '',
        },
        {
            type: 'icon-text',
            icon: 'image',
            colspan: 6,
            description: 'Descripción del componente...',
            image: '',
            textColor: '#374151',
        },

    ],

    changeTab(tab) {
        this.activeTab = tab;
    },

    generateId() {
        return Math.floor(10000000 + Math.random() * 90000000);
    },

    addContent(element) {
        const newContent = {...element, id: this.generateId()};
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        editorPage.push(newContent);
        localStorage.setItem('editor-page', JSON.stringify(editorPage));
        this.pageContent = editorPage;
        $flux.modal('add-content').close();
        window.location.reload();
    },
    
    findParentAndAddSection(editorPage, parentId, newSection) {
        for (let i = 0; i < editorPage.length; i++) {
            if (editorPage[i].id === parentId) {
                if (!editorPage[i].data) {
                    editorPage[i].data = [];
                }
                editorPage[i].data.push(newSection);
                return true;
            }
            if (editorPage[i].data && editorPage[i].data.length > 0) {
                if (this.findParentAndAddSection(editorPage[i].data, parentId, newSection)) {
                    return true;
                }
            }
        }
        return false;
    },

    addSection(columns, parentId) {
        const sectionElement = {
            ...this.elements.find(element => element.type === 'section'), 
            columns: columns, 
            id: this.generateId(),
            data: []
        };
        
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        
        if (!parentId) {
            editorPage.push(sectionElement);
        } else {
            this.findParentAndAddSection(editorPage, parentId, sectionElement);
        }
        
        localStorage.setItem('editor-page', JSON.stringify(editorPage));
        this.pageContent = editorPage;
        $flux.modal('add-content').close();
        window.location.reload();
    },

    addElement(type, parentId) {
        const newElement = {...this.elements.find(element => element.type === type), id: this.generateId()};
        const editorPage = JSON.parse(localStorage.getItem('editor-page')) || [];
        
        const findParentAndAddElement = (elements, targetId, element) => {
            for (let i = 0; i < elements.length; i++) {
                if (elements[i].id === targetId) {
                    if (!elements[i].data) {
                        elements[i].data = [];
                    }
                    elements[i].data.push(element);
                    return true;
                }
                if (elements[i].data && elements[i].data.length > 0) {
                    if (findParentAndAddElement(elements[i].data, targetId, element)) {
                        return true;
                    }
                }
            }
            return false;
        };

        if (!parentId) {
            editorPage.push(newElement);
        } else {
            findParentAndAddElement(editorPage, parentId, newElement);
        }
        
        localStorage.setItem('editor-page', JSON.stringify(editorPage));
        this.pageContent = editorPage;
        $flux.modal('add-content').close();
        window.location.reload();
    },

}">
    <flux:modal.trigger name="add-content-{{ $contentId }}">
        <flux:button icon="plus" :size="$size" :variant="$variant">{{ !$size ? "Añadir contenido" : "" }}</flux:button>
    </flux:modal.trigger>
    <flux:modal name="add-content-{{ $contentId }}" class="md:w-1/2">
        <div class="space-y-6">
            <div class="flex items-center gap-2">
                <div>
                    <flux:heading size="lg">Añadir contenido</flux:heading>
                    <flux:text class="mt-2">Selecciona el tipo de contenido que deseas añadir.</flux:text>
                </div>
                <x-help.tooltip 
                    content="{{ config('help.add_content.modal_title') }}" 
                    position="right"
                    size="sm"
                />
            </div>
            <div class="space-x-4 grid grid-cols-2 gap-4">
                <div class="relative">
                    <flux:button class="w-full" variant="ghost" @click="changeTab('section')">
                        Sección
                    </flux:button>
                    <div class="absolute -top-2 -right-2">
                        <x-help.tooltip 
                            content="{{ config('help.add_content.section_tab') }}" 
                            position="top"
                            size="micro"
                        />
                    </div>
                </div>
                <div class="relative">
                    <flux:button class="w-full" variant="ghost" @click="changeTab('elements')">
                        Elementos
                    </flux:button>
                    <div class="absolute -top-2 -right-2">
                        <x-help.tooltip 
                            content="{{ config('help.add_content.elements_tab') }}" 
                            position="top"
                            size="micro"
                        />
                    </div>
                </div>
            </div>
            <flux:separator />
            <div class="space-y-4" x-show="activeTab === 'section'">
                <div class="flex items-center gap-2">
                    <div>
                        <flux:heading size="lg">Sección</flux:heading>
                        <flux:text class="mt-2">Selecciona el tipo de sección que deseas añadir.</flux:text>
                    </div>
                    <x-help.tooltip 
                        content="{{ config('help.add_content.section_description') }}" 
                        position="right"
                        size="xs"
                    />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <!-- Una columna -->
                    <div class="relative">
                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(1, parentId)">
                            <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center mb-2">
                                <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            </div>
                            <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Una columna</p>
                        </div>
                        <div class="absolute top-2 right-2">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.one_column') }}" 
                                position="left"
                                size="micro"
                            />
                        </div>
                    </div>
                    
                    <!-- Dos columnas -->
                    <div class="relative">
                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(2, parentId)">
                            <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-2 mb-2">
                                <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                                <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            </div>
                            <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Dos columnas</p>
                        </div>
                        <div class="absolute top-2 right-2">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.two_columns') }}" 
                                position="left"
                                size="micro"
                            />
                        </div>
                    </div>
                    
                    <!-- Tres columnas -->
                    <div class="relative">
                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(3, parentId)">
                            <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-2">
                                <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                                <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                                <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            </div>
                            <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Tres columnas</p>
                        </div>
                        <div class="absolute top-2 right-2">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.three_columns') }}" 
                                position="left"
                                size="micro"
                            />
                        </div>
                    </div>
                    
                    <!-- Cuatro columnas -->
                    <div class="relative">
                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(4, parentId)">
                            <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-2">
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            </div>
                            <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Cuatro columnas</p>
                        </div>
                        <div class="absolute top-2 right-2">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.four_columns') }}" 
                                position="left"
                                size="micro"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-4" x-show="activeTab === 'elements'">
                <div class="flex items-center gap-2">
                    <div>
                        <flux:heading size="lg">Elementos</flux:heading>
                        <flux:text class="mt-2">Selecciona el tipo de elemento que deseas añadir.</flux:text>
                    </div>
                    <x-help.tooltip 
                        content="{{ config('help.add_content.elements_description') }}" 
                        position="right"
                        size="xs"
                    />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <template x-for="element in elements.filter(el => el.type !== 'section')" :key="element.type">
                        <div class="relative">
                            <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addElement(element.type, parentId)">
                                <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center mb-2">
                                    <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 flex items-center justify-center">
                                        <span class="text-zinc-500 dark:text-zinc-400 capitalize" x-text="element.type"></span>
                                    </div>
                                </div>
                                <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200 capitalize" x-text="element.type === 'campesena-radial' ? 'CampeSENA Radial' : element.type"></p>
                            </div>
                            <!-- Tooltip específico para cada elemento -->
                            <div class="absolute top-2 right-2" x-show="helpTexts[element.type]">
                                <div 
                                    x-data="{ showTooltip: false }"
                                    @mouseenter="showTooltip = true" 
                                    @mouseleave="showTooltip = false"
                                    class="relative"
                                >
                                    <button 
                                        type="button"
                                        class="text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-300 transition-colors duration-200"
                                        aria-label="Mostrar ayuda"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </button>
                                    
                                    <!-- Tooltip personalizado -->
                                    <div 
                                        x-show="showTooltip"
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 transform scale-95"
                                        x-transition:enter-end="opacity-100 transform scale-100"
                                        x-transition:leave="transition ease-in duration-150"
                                        x-transition:leave-start="opacity-100 transform scale-100"
                                        x-transition:leave-end="opacity-0 transform scale-95"
                                        class="absolute z-50 px-3 py-2 text-xs font-medium text-white bg-gray-900 rounded-lg shadow-sm tooltip dark:bg-gray-700 whitespace-nowrap"
                                        style="right: 0; bottom: calc(100% + 8px); max-width: 200px; white-space: normal;"
                                        x-text="helpTexts[element.type]"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </flux:modal>
</div>