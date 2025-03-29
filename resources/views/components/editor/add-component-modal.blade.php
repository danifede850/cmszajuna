@props(['open' => false])

<div
    x-data="{ 
        parentId: null,
        modalOpen: false,
        activeTab: 'sections',
        selectedFile: null,
        imageLink: '',
        videoUrl: '',
        showingForm: null,
        availableComponents: [],
        
        init() {
            // Escuchar el evento para actualizar el parentId
            window.addEventListener('update-parent-id', (event) => {
                console.log('Evento recibido', event.detail);
                this.parentId = event.detail?.parentId || null;
                // Obtener los componentes disponibles del componente principal
                this.availableComponents = $data.components || [];
                // Abrir el modal directamente
                this.modalOpen = true;
                // Reiniciar el formulario visible
                this.showingForm = null;
            });
        },
        
        close() {
            this.modalOpen = false;
            this.selectedFile = null;
            this.imageLink = '';
            this.videoUrl = '';
            this.showingForm = null;
        },
        
        showForm(formName) {
            this.showingForm = formName;
        },
        
        addSection(columns) {
            $data.addContent({
                type: 'section', 
                columns: columns, 
                colspan: 1, 
                data: []
            }, this.parentId);
            this.close();
        },
        
        addComponent(componentType) {
            // Buscar el componente en la lista de componentes disponibles
            const componentToAdd = this.availableComponents.find(c => c.type === componentType);
            if (!componentToAdd) {
                Livewire.dispatch('showToastMessage', { 
                    params: {
                        text: 'Tipo de componente no encontrado',
                        variant: 'error',
                        duration: 3000
                    }
                });
                return;
            }

            // Si es una imagen, mostrar el formulario de imagen
            if (componentType === 'image') {
                this.showForm('image');
                return;
            }

            // Si es un video, mostrar el formulario de video
            if (componentType === 'video') {
                this.showForm('video');
                return;
            }

            // Para otros tipos de componentes, clonar y añadir directamente
            const newComponent = JSON.parse(JSON.stringify(componentToAdd));
            $data.addContent(newComponent, this.parentId);
            this.close();
        },
        
        addImageBlock() {
            // Validar que se haya seleccionado una imagen
            if (!this.selectedFile) {
                // Mostrar error
                Livewire.dispatch('showToastMessage', { 
                    params: {
                        text: 'Debes seleccionar una imagen',
                        variant: 'error',
                        duration: 3000
                    }
                });
                return;
            }
            
            // Simular la carga de la imagen (en un entorno real, esta función cargaría el archivo al servidor)
            // En este ejemplo simplemente usamos el nombre del archivo
            const imageFileName = this.selectedFile.name;
            
            // Obtener el componente base de tipo imagen
            const imageTemplate = this.availableComponents.find(c => c.type === 'image');
            if (!imageTemplate) {
                Livewire.dispatch('showToastMessage', { 
                    params: {
                        text: 'Plantilla de imagen no encontrada',
                        variant: 'error',
                        duration: 3000
                    }
                });
                return;
            }
            
            // Crear el objeto de bloque de imagen basado en la plantilla
            const imageBlock = JSON.parse(JSON.stringify(imageTemplate));
            imageBlock.image = imageFileName;
            imageBlock.url = this.imageLink;
            
            // Añadir el bloque al editor
            $data.addContent(imageBlock, this.parentId);
            
            // Cerrar el modal
            this.close();
        },
        
        addVideoBlock() {
            // Validar que se haya ingresado una URL de video
            if (!this.videoUrl) {
                // Mostrar error
                Livewire.dispatch('showToastMessage', { 
                    params: {
                        text: 'Debes ingresar una URL de video',
                        variant: 'error',
                        duration: 3000
                    }
                });
                return;
            }
            
            // Crear el objeto de bloque de video
            const videoBlock = {
                type: 'video',
                colspan: 1,
                id: $data.generateUniqueId(),
                videoUrl: this.videoUrl
            };
            
            // Añadir el bloque al editor
            $data.addContent(videoBlock, this.parentId);
            
            // Cerrar el modal
            this.close();
        }
    }"
    x-cloak
>
    <!-- Modal para añadir componentes usando Alpine.js -->
    <div 
        id="add-component-modal"
        x-show="modalOpen"
        class="fixed inset-0 z-50 overflow-y-auto"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="close()"
    >
        <!-- Overlay de fondo -->
        <div class="fixed inset-0 bg-black bg-opacity-50" @click="close()"></div>
        
        <!-- Modal -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div 
                class="relative bg-white dark:bg-zinc-800 rounded-lg max-w-md w-full mx-auto shadow-xl"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                @click.outside="close()"
            >
                <!-- Header del modal -->
                <div class="flex items-center justify-between p-4 border-b border-zinc-200 dark:border-zinc-700">
                    <h3 class="text-lg font-medium text-zinc-900 dark:text-white">
                        Añadir componente <span x-show="parentId" class="text-sm text-zinc-500">(en sección anidada)</span>
                    </h3>
                    <button @click="close()" class="text-zinc-400 hover:text-zinc-500 focus:outline-none">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <!-- Tabs de componentes -->
                <div class="p-4">
                    <div class="flex border-b border-zinc-200 dark:border-zinc-700 mb-4">
                        <button @click="activeTab = 'sections'; showingForm = null" :class="{ 'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'sections', 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400': activeTab !== 'sections' }" class="px-4 py-2 border-b-2 font-medium text-sm">
                            Secciones
                        </button>
                        <button @click="activeTab = 'content'; showingForm = null" :class="{ 'border-blue-500 text-blue-600 dark:text-blue-400': activeTab === 'content', 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400': activeTab !== 'content' }" class="px-4 py-2 border-b-2 font-medium text-sm">
                            Contenido
                        </button>
                    </div>
                    
                    <!-- Contenido de las tabs -->
                    <div x-show="activeTab === 'sections'" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <button @click.stop="addSection(1)" class="p-3 border border-zinc-200 dark:border-zinc-700 rounded hover:bg-zinc-50 dark:hover:bg-zinc-700 flex flex-col items-center">
                                <div class="w-full h-10 bg-zinc-100 dark:bg-zinc-600 rounded mb-2"></div>
                                <span class="text-sm">1 Columna</span>
                            </button>
                            <button @click.stop="addSection(2)" class="p-3 border border-zinc-200 dark:border-zinc-700 rounded hover:bg-zinc-50 dark:hover:bg-zinc-700 flex flex-col items-center">
                                <div class="w-full h-10 grid grid-cols-2 gap-1 mb-2">
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                </div>
                                <span class="text-sm">2 Columnas</span>
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click.stop="addSection(3)" class="p-3 border border-zinc-200 dark:border-zinc-700 rounded hover:bg-zinc-50 dark:hover:bg-zinc-700 flex flex-col items-center">
                                <div class="w-full h-10 grid grid-cols-3 gap-1 mb-2">
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                </div>
                                <span class="text-sm">3 Columnas</span>
                            </button>
                            <button @click.stop="addSection(4)" class="p-3 border border-zinc-200 dark:border-zinc-700 rounded hover:bg-zinc-50 dark:hover:bg-zinc-700 flex flex-col items-center">
                                <div class="w-full h-10 grid grid-cols-4 gap-1 mb-2">
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                    <div class="bg-zinc-100 dark:bg-zinc-600 rounded"></div>
                                </div>
                                <span class="text-sm">4 Columnas</span>
                            </button>
                        </div>
                    </div>
                    
                    <div x-show="activeTab === 'content'" class="space-y-4">
                        <div x-show="!showingForm" class="grid grid-cols-2 gap-3">
                            <!-- Generación dinámica de componentes disponibles -->
                            <template x-for="component in availableComponents.filter(c => c.type !== 'section')" :key="component.type">
                                <div class="p-3 border border-zinc-200 dark:border-zinc-700 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-700 flex flex-col items-center cursor-pointer" @click="addComponent(component.type)">
                                    <template x-if="component.type === 'image'">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-zinc-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </template>
                                    <template x-if="component.type === 'video'">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-zinc-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    </template>
                                    <span class="text-base font-medium" x-text="component.name || component.type"></span>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1" x-text="component.description || (component.type === 'image' ? 'Cargar imagen' : 'Insertar componente')"></p>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Formulario para imágenes -->
                        <div x-show="showingForm === 'image'" class="mt-4 p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-sm font-medium text-zinc-900 dark:text-white">Añadir imagen</h4>
                                <button @click="showingForm = null" class="text-zinc-400 hover:text-zinc-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                                        Imagen
                                    </label>
                                    <input type="file" accept="image/*" @change="selectedFile = $event.target.files[0]" class="block w-full text-sm text-zinc-900 border border-zinc-300 rounded-lg cursor-pointer bg-zinc-50 dark:text-zinc-400 focus:outline-none dark:bg-zinc-700 dark:border-zinc-600 dark:placeholder-zinc-400">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                                        URL del enlace (opcional)
                                    </label>
                                    <input type="url" x-model="imageLink" placeholder="https://example.com" class="mt-1 block w-full px-3 py-2 bg-white dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                
                                <div class="flex space-x-2 pt-2">
                                    <button type="button" @click="showingForm = null" class="px-3 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded-md hover:bg-zinc-50 dark:hover:bg-zinc-700">
                                        Cancelar
                                    </button>
                                    <button type="button" @click="addImageBlock()" class="px-3 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-md shadow-sm">
                                        Añadir imagen
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Formulario para videos -->
                        <div x-show="showingForm === 'video'" class="mt-4 p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg">
                            <div class="flex justify-between items-center mb-3">
                                <h4 class="text-sm font-medium text-zinc-900 dark:text-white">Añadir video</h4>
                                <button @click="showingForm = null" class="text-zinc-400 hover:text-zinc-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">
                                        URL del video (YouTube, Vimeo, etc.)
                                    </label>
                                    <input type="url" x-model="videoUrl" placeholder="https://www.youtube.com/watch?v=..." class="mt-1 block w-full px-3 py-2 bg-white dark:bg-zinc-700 border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                
                                <div class="flex space-x-2 pt-2">
                                    <button type="button" @click="showingForm = null" class="px-3 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded-md hover:bg-zinc-50 dark:hover:bg-zinc-700">
                                        Cancelar
                                    </button>
                                    <button type="button" @click="addVideoBlock()" class="px-3 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-md shadow-sm">
                                        Añadir video
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Footer del modal -->
                <div class="bg-zinc-50 dark:bg-zinc-700 px-4 py-3 flex justify-end">
                    <button @click="close()" class="px-4 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm hover:bg-zinc-50 dark:hover:bg-zinc-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div> 