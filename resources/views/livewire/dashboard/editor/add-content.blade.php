<div x-data="{
    activeTab: 'section',
    parentId: @entangle('contentId'),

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
            items: [],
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
            title: 'Ambiental',
            selectedIcon: 'academic-cap',
            description: 'Contenido del desplegable',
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
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(1, parentId)">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center mb-2">
                            <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Una columna</p>
                    </div>
                    
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(2, parentId)">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-2 mb-2">
                            <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/2 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Dos columnas</p>
                    </div>
                    
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(3, parentId)">
                        <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center gap-1 mb-2">
                            <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                            <div class="w-1/3 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600"></div>
                        </div>
                        <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200">Tres columnas</p>
                    </div>
                    
                    <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addSection(4, parentId)">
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
                        <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 hover:border-accent hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-all cursor-pointer shadow-sm hover:shadow" x-on:click="addElement(element.type, parentId)">
                            <div class="h-16 bg-zinc-100 dark:bg-zinc-800 rounded flex items-center justify-center mb-2">
                                <div class="w-3/4 h-10 bg-white dark:bg-zinc-700 rounded border border-zinc-200 dark:border-zinc-600 flex items-center justify-center">
                                    <span class="text-zinc-500 dark:text-zinc-400 capitalize" x-text="element.type"></span>
                                </div>
                            </div>
                            <p class="text-center text-sm font-medium text-zinc-800 dark:text-zinc-200 capitalize" x-text="element.type === 'campesena-radial' ? 'CampeSENA Radial' : element.type"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </flux:modal>
</div>