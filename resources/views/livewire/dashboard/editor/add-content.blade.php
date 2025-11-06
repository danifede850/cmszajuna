<div x-data="{
    activeTab: 'section',
    parentId: @entangle('contentId'),

    // Textos de ayuda para cada elemento
    helpTexts: {
        'image': '{{ config('help.add_content.image') }}',
        'video': '{{ config('help.add_content.video') }}',
        'youtube': '{{ config('help.add_content.youtube') }}',
        'sena-tv': '{{ config('help.add_content.sena-tv') }}',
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
            type: 'sena-tv',
            icon: 'tv',
            colspan: 1,
            src: '',
            title: 'Programa SENA TV',
            description: 'Contenido educativo del SENA',
            videoType: 'youtube',
            showEpisodes: true,
            episodes: []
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
            colspan: 1,
            description: 'Descripción del componente...',
            image: '',
            textColor: '#374151',
            zajunaIcon: '',
            useZajunaIcon: false,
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
    <flux:modal name="add-content-{{ $contentId }}" class="md:w-3/4 lg:w-2/3 max-w-7xl">
        <div class="space-y-6" 
             x-data="{ 
            showHelpModal: false, 
            currentHelp: { 
                title: 'Ayuda del Sistema', 
                content: 'Información de ayuda contextual.' 
            },
            showHelp(title, content) {
                this.currentHelp = { title, content };
                this.showHelpModal = true;
            }
        }">
            <!-- Header con botón de ayuda -->
            <div class="flex items-center justify-between pr-10">
                <div>
                    <flux:heading size="lg">Añadir contenido</flux:heading>
                    <flux:text class="mt-2">Selecciona el tipo de contenido que deseas añadir.</flux:text>
                    
                </div>
                <button 
                    @click="showHelp('Centro de Ayuda', 'Este modal te permite añadir diferentes tipos de contenido a tu página. Puedes elegir entre secciones para organizar el diseño y elementos específicos como imágenes, videos, menús y más.')"
                    class="p-2 text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                    title="Mostrar ayuda"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </button>
            </div>
            <!-- Pestañas mejoradas -->
            <div class="flex flex-wrap gap-4">
                <div class="relative flex-1">
                    <flux:button 
                        class="w-full relative h-16" 
                        x-bind:variant="activeTab === 'section' ? 'primary' : 'ghost'" 
                        @click="changeTab('section')"
                    >
                        <div class="flex items-center gap-4 pr-[17px]">
                            <div class="w-8 h-8 bg-slate-100 dark:bg-slate-700 rounded flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-lg">Secciones</span>
                            <span class="ml-auto px-3 py-1 text-sm bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-400 rounded-md">Layout</span>
                        </div>
                    </flux:button>
                    <div class="absolute top-1 right-1">
                        <x-help.tooltip
                            content="{{ config('help.add_content.section_tab') }}"
                            position="top"
                            size="xs"
                            @click="showHelp('Secciones', '{{ config('help.add_content.section_tab') }}')"
                        />
                    </div>
                </div>
                <div class="relative flex-1">
                    <flux:button 
                        class="w-full relative h-16" 
                        x-bind:variant="activeTab === 'elements' ? 'primary' : 'ghost'" 
                        @click="changeTab('elements')"
                    >
                        <div class="flex items-center gap-4 pr-[17px]">
                            <div class="w-8 h-8 bg-slate-100 dark:bg-slate-700 rounded flex items-center justify-center">
                                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            <span class="font-semibold text-lg">Elementos</span>
                            <span class="ml-auto px-3 py-1 text-sm bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-400 rounded-md">Contenido</span>
                        </div>
                    </flux:button>
                    <div class="absolute top-1 right-1">
                        <x-help.tooltip 
                            content="{{ config('help.add_content.elements_tab') }}"
                            position="top"
                            size="xs"
                            @click="showHelp('Elementos', '{{ config('help.add_content.elements_tab') }}')"
                        />
                    </div>
                </div>
            </div>
            <flux:separator />
            <div class="space-y-4" x-show="activeTab === 'section'">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="lg">Sección</flux:heading>
                        <flux:text class="mt-2">Selecciona el tipo de sección que deseas añadir.</flux:text>
                    </div>
                    <button 
                        @click="showHelp('Ayuda de Secciones', '{{ config('help.add_content.section_description') }}')"
                        class="p-2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                        title="Ayuda sobre secciones"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex flex-wrap gap-4">
                    <!-- Una columna -->
                    <div class="relative flex-1 min-w-[calc(50%-0.5rem)]">
                        <button 
                            class="w-full bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg p-4 hover:border-slate-300 hover:bg-slate-50 dark:hover:bg-zinc-750 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md group" 
                            x-on:click="addSection(1, parentId)"
                            type="button"
                        >
                            <!-- Badge de tipo más sutil -->
                            <div class="absolute top-3 left-3">
                                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300 rounded font-medium">SECCIÓN</span>
                            </div>
                            
                            <div class="h-16 bg-zinc-50 dark:bg-zinc-800 rounded flex items-center justify-center mb-3 mt-2 group-hover:bg-slate-100 dark:group-hover:bg-zinc-700 transition-colors">
                                <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-5 h-5 bg-blue-100 dark:bg-blue-900/50 rounded flex items-center justify-center">
                                    <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Una columna</p>
                            </div>
                        </button>
                        <div class="absolute top-2 right-2 z-10">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.one_column') }}"
                                position="top"
                                size="xs"
                                @click="showHelp('Una Columna', '{{ config('help.add_content.one_column') }}')"
                            />
                        </div>
                    </div>
                    
                    <!-- Dos columnas -->
                    <div class="relative flex-1 min-w-[calc(50%-0.5rem)]">
                        <button 
                            class="w-full bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg p-4 hover:border-slate-300 hover:bg-slate-50 dark:hover:bg-zinc-750 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md group" 
                            x-on:click="addSection(2, parentId)"
                            type="button"
                        >
                            <!-- Badge de tipo más sutil -->
                            <div class="absolute top-3 left-3">
                                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300 rounded font-medium">SECCIÓN</span>
                            </div>
                            
                            <div class="h-16 bg-zinc-50 dark:bg-zinc-800 rounded flex items-center justify-center gap-2 mb-3 mt-2 group-hover:bg-slate-100 dark:group-hover:bg-zinc-700 transition-colors">
                                <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                                <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-5 h-5 bg-blue-100 dark:bg-blue-900/50 rounded flex items-center justify-center">
                                    <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h6a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Dos columnas</p>
                            </div>
                        </button>
                        <div class="absolute top-2 right-2 z-10">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.two_columns') }}"
                                position="top"
                                size="xs"
                                @click="showHelp('Dos Columnas', '{{ config('help.add_content.two_columns') }}')"
                            />
                        </div>
                    </div>
                    
                    <!-- Tres columnas -->
                    <div class="relative flex-1 min-w-[calc(50%-0.5rem)]">
                        <button 
                            class="w-full bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg p-4 hover:border-slate-300 hover:bg-slate-50 dark:hover:bg-zinc-750 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md group" 
                            x-on:click="addSection(3, parentId)"
                            type="button"
                        >
                            <!-- Badge de tipo más sutil -->
                            <div class="absolute top-3 left-3">
                                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300 rounded font-medium">SECCIÓN</span>
                            </div>
                            
                            <div class="h-16 bg-zinc-50 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-3 mt-2 group-hover:bg-slate-100 dark:group-hover:bg-zinc-700 transition-colors">
                                <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                                <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                                <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-5 h-5 bg-blue-100 dark:bg-blue-900/50 rounded flex items-center justify-center">
                                    <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM10 5a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 01-1 1h-2a1 1 0 01-1-1V5zM16 5a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 01-1 1h-2a1 1 0 01-1-1V5z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Tres columnas</p>
                            </div>
                        </button>
                        <div class="absolute top-2 right-2 z-10">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.three_columns') }}"
                                position="top"
                                size="xs"
                                @click="showHelp('Tres Columnas', '{{ config('help.add_content.three_columns') }}')"
                            />
                        </div>
                    </div>
                    
                    <!-- Cuatro columnas -->
                    <div class="relative flex-1 min-w-[calc(50%-0.5rem)]">
                        <button 
                            class="w-full bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg p-4 hover:border-slate-300 hover:bg-slate-50 dark:hover:bg-zinc-750 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md group" 
                            x-on:click="addSection(4, parentId)"
                            type="button"
                        >
                            <!-- Badge de tipo más sutil -->
                            <div class="absolute top-3 left-3">
                                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300 rounded font-medium">SECCIÓN</span>
                            </div>
                            
                            <div class="h-16 bg-zinc-50 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-3 mt-2 group-hover:bg-slate-100 dark:group-hover:bg-zinc-700 transition-colors">
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                                <div class="w-1/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm"></div>
                            </div>
                            <div class="flex items-center justify-center gap-2">
                                <div class="w-5 h-5 bg-blue-100 dark:bg-blue-900/50 rounded flex items-center justify-center">
                                    <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM8 5a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 01-1 1H9a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 01-1 1h-2a1 1 0 01-1-1V5zM18 5a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 01-1 1h-2a1 1 0 01-1-1V5z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Cuatro columnas</p>
                            </div>
                        </button>
                        <div class="absolute top-2 right-2 z-10">
                            <x-help.tooltip 
                                content="{{ config('help.add_content.four_columns') }}"
                                position="top"
                                size="xs"
                                @click="showHelp('Cuatro Columnas', '{{ config('help.add_content.four_columns') }}')"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-4" x-show="activeTab === 'elements'">
                <div class="flex items-center justify-between">
                    <div>
                        <flux:heading size="lg">Elementos</flux:heading>
                        <flux:text class="mt-2">Selecciona el tipo de elemento que deseas añadir.</flux:text>
                    </div>
                    <button 
                        @click="showHelp('Ayuda de Elementos', '{{ config('help.add_content.elements_description') }}')"
                        class="p-2 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                        title="Ayuda sobre elementos"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex flex-wrap gap-4">
                    <template x-for="element in elements.filter(el => el.type !== 'section')" :key="element.type">
                        <div class="relative flex-1 min-w-[calc(50%-0.5rem)]">
                            <button 
                                class="w-full bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg p-4 hover:border-slate-300 hover:bg-slate-50 dark:hover:bg-zinc-750 transition-all duration-200 cursor-pointer shadow-sm hover:shadow-md group" 
                                x-on:click="addElement(element.type, parentId)"
                                type="button"
                            >
                                <!-- Badge de tipo más sutil -->
                                <div class="absolute top-3 left-3">
                                    <span class="px-2 py-0.5 text-xs bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-300 rounded font-medium">ELEMENTO</span>
                                </div>
                                
                                <div class="h-16 bg-zinc-50 dark:bg-zinc-800 rounded flex items-center justify-center mb-3 mt-2 group-hover:bg-slate-100 dark:group-hover:bg-zinc-700 transition-colors">
                                    <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 shadow-sm flex items-center justify-center">
                                        <span class="text-zinc-500 dark:text-zinc-400 text-xs font-medium capitalize" x-text="
                                            element.type === 'campesena-radial' ? 'CampeSENA Radial' :
                                            (element.type === 'playlist-videos' ? 'Lista Videos' : element.type.replace('-', ' '))
                                        "></span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-5 h-5 bg-green-100 dark:bg-green-900/50 rounded flex items-center justify-center">
                                        <svg class="w-3 h-3 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 capitalize" x-text="
                                        element.type === 'campesena-radial' ? 'CampeSENA Radial' :
                                        (element.type === 'playlist-videos' ? 'Lista Videos' : element.type.replace('-', ' '))
                                    "></p>
                                </div>
                            </button>
                            <div class="absolute top-2 right-2 z-10">
                                <flux:tooltip position="top">
                                    <flux:button 
                                        size="xs" 
                                        variant="ghost"
                                        class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                                        type="button"
                                        aria-label="Mostrar ayuda"
                                        @click="showHelp(element.type.charAt(0).toUpperCase() + element.type.slice(1), helpTexts[element.type] || 'Elemento de contenido personalizable para tu página.')"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </flux:button>
                                    <flux:tooltip.content>
                                        <span x-text="helpTexts[element.type] || '{{ config('help.add_content.elements_description') }}'"></span>
                                    </flux:tooltip.content>
                                </flux:tooltip>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            
            <!-- Modal de Ayuda -->
            <div x-show="showHelpModal" x-transition.opacity class="fixed inset-0 z-[9999] flex items-center justify-center bg-black bg-opacity-50 p-4" @click.self="showHelpModal = false" style="align-items: center !important; justify-content: center !important;">
                <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-xl max-w-7xl w-full mx-auto my-auto" @click.stop style="margin: auto !important;">
                    <!-- Header del modal -->
                    <div class="flex items-center justify-between p-4 border-b border-zinc-200 dark:border-zinc-700">
                        <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100" x-text="currentHelp.title"></h3>
                        <button 
                            @click="showHelpModal = false"
                            class="p-1 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700 rounded transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Contenido del modal -->
                    <div class="p-4">
                        <div class="flex items-start gap-3 mb-4">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed whitespace-normal break-words" x-text="currentHelp.content"></p>
                            </div>
                        </div>
                        
                        <!-- Tip mejorado -->
                        <div class="space-y-3">
                            <div class="p-3 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-lg">
                                <div class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-medium text-amber-800 dark:text-amber-200">Consejo de Navegación</p>
                                        <p class="text-xs text-amber-700 dark:text-amber-300 mt-1">Los elementos ahora tienen badges de color que identifican claramente si son SECCIONES (azul) o ELEMENTOS (verde).</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Nueva sección informativa -->
                            <div class="p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg">
                                <div class="flex items-start gap-2">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-xs font-medium text-blue-800 dark:text-blue-200">Diferencias</p>
                                        <ul class="text-xs text-blue-700 dark:text-blue-300 mt-1 space-y-1">
                                            <li>• <strong>Secciones:</strong> Organizan el layout (columnas)</li>
                                            <li>• <strong>Elementos:</strong> Contienen información específica</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer del modal -->
                    <div class="px-4 py-3 bg-zinc-50 dark:bg-zinc-700 rounded-b-lg">
                        <button 
                            @click="showHelpModal = false"
                            class="w-full px-4 py-2 bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 dark:text-zinc-900 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </flux:modal>
</div>