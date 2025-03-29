<div class="container mx-auto p-4 space-y-4"
    x-data="{
        page: [],
        editingItem: null,
        showEditModal: false,
        tempColumns: 1,
        tempColspan: 1,
        selectedItem: null,
        uploadedImage: null,
        itemToDelete: null,

        // Registro central de componentes disponibles
        components: [
            {
                type: 'section',
                name: 'Sección',
                description: 'Contenedor para organizar el contenido',
                icon: 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z',
                columns: 1,
                colspan: 1,
                data: [],
                render: 'section', // Nombre del componente a renderizar
                editable: ['columns', 'colspan'] // Propiedades editables en el modal
            },
            {
                type: 'image',
                name: 'Imagen',
                description: 'Cargar imagen',
                icon: 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                colspan: 1,
                image: '', // ruta de la imagen
                url: '', // url de la imagen
                alt: '', // texto alternativo de la imagen
                render: 'image', // Nombre del componente a renderizar
                editable: ['colspan', 'url', 'alt', 'image'] // Propiedades editables en el modal
            },
            {
                type: 'video',
                name: 'Video',
                description: 'Insertar video',
                icon: 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
                colspan: 1,
                videoUrl: '',
                render: 'video', // Nombre del componente a renderizar
                editable: ['colspan', 'videoUrl'] // Propiedades editables en el modal
            }
        ],
        
        // FUNCIONES DEL GESTOR CENTRAL
        init() {
            // Cargar desde localStorage al iniciar si existe
            const savedPage = localStorage.getItem('editor-page');
            if (savedPage) {
                try {
                    this.page = JSON.parse(savedPage);
                } catch (e) {
                    console.error('Error al parsear los datos guardados:', e);
                    this.page = [];
                    localStorage.removeItem('editor-page');
                }
            }
            
            // Observar cambios en page y guardar en localStorage
            this.$watch('page', (value) => {
                localStorage.setItem('editor-page', JSON.stringify(value));
            });
            
            // Añadir listener para deseleccionar al hacer clic fuera
            document.addEventListener('click', (e) => {
                // Si el clic fue dentro del editor o dentro del modal, no hacer nada
                if (this.$el.contains(e.target) || 
                    document.getElementById('edit-modal')?.contains(e.target) ||
                    document.getElementById('add-component-modal')?.contains(e.target)) {
                    return;
                }
                // Deseleccionar el elemento
                this.clearSelection();
            });
            
            // Funciones de utilidad para el procesamiento de video
            this.formatVideoUrl = function(url) {
                // Verificar si existe Alpine.$videoHelpers, sino implementar una versión fallback
                if (typeof Alpine !== 'undefined' && Alpine.$videoHelpers) {
                    return Alpine.$videoHelpers.formatVideoUrl(url);
                }
                
                // Implementación fallback
                if (!url) return '';
                
                // YouTube
                if (url.includes('youtube.com') || url.includes('youtu.be')) {
                    let videoId = '';
                    if (url.includes('youtube.com/watch?v=')) {
                        videoId = url.split('v=')[1];
                        const ampersandPosition = videoId.indexOf('&');
                        if (ampersandPosition !== -1) {
                            videoId = videoId.substring(0, ampersandPosition);
                        }
                    } else if (url.includes('youtu.be/')) {
                        videoId = url.split('youtu.be/')[1];
                    }
                    return `https://www.youtube.com/embed/${videoId}`;
                }
                
                // Vimeo
                if (url.includes('vimeo.com')) {
                    let videoId = url.split('vimeo.com/')[1];
                    return `https://player.vimeo.com/video/${videoId}`;
                }
                
                return url;
            };
            
            this.getVideoProvider = function(url) {
                // Verificar si existe Alpine.$videoHelpers, sino implementar una versión fallback
                if (typeof Alpine !== 'undefined' && Alpine.$videoHelpers) {
                    return Alpine.$videoHelpers.getVideoProvider(url);
                }
                
                // Implementación fallback
                if (!url) return 'Video sin URL';
                
                if (url.includes('youtube') || url.includes('youtu.be')) {
                    return 'YouTube';
                }
                
                if (url.includes('vimeo')) {
                    return 'Vimeo';
                }
                
                return 'Video externo';
            };
            
            // Métodos para manipular la estructura
            this.addContent = function(item, parentId) {
                // Asignar ID único al nuevo elemento
                item.id = this.generateUniqueId();
                
                // Si no se proporciona data, inicializarlo como array vacío
                if (item.type === 'section' && !item.data) {
                    item.data = [];
                }
                
                // Si existe parentId, buscar el elemento padre y agregar a su data
                if (parentId) {
                    const found = this.updateParentItemData(parentId, item);
                    
                    if (found) {
                        this.showToast('Contenido anidado agregado correctamente', 3000);
                    } else {
                        // Elemento padre no encontrado
                        this.showToast('Error: Elemento padre no encontrado', 3000);
                    }
                } else {
                    // Agregar al nivel raíz
                    this.page.push(item);
                    this.showToast('Contenido agregado correctamente', 3000);
                }
            };
            
            this.updateParentItemData = function(parentId, newItem, items = null) {
                // Si no se proporciona items, usar this.page
                if (items === null) {
                    items = this.page;
                }
                
                // Recorrer todos los elementos del nivel actual
                for (let i = 0; i < items.length; i++) {
                    const item = items[i];
                    
                    // Si encontramos el ID, añadir el nuevo elemento
                    if (item.id === parentId) {
                        if (!item.data) {
                            item.data = [];
                        }
                        item.data.push(newItem);
                        return true; // Retornamos true para indicar que se encontró
                    }
                    
                    // Si el elemento tiene hijos en 'data', buscar recursivamente
                    if (item.data && Array.isArray(item.data)) {
                        if (this.updateParentItemData(parentId, newItem, item.data)) {
                            return true; // Propagar el éxito hacia arriba en la recursión
                        }
                    }
                }
                
                return false; // No se encontró en esta rama
            };
            
            this.searchParentId = function(parentId, items = null) {
                // Si no se proporciona items, usar this.page
                if (items === null) {
                    items = this.page;
                }
                
                // Recorrer todos los elementos del nivel actual
                for (let i = 0; i < items.length; i++) {
                    const item = items[i];
                    
                    // Si encontramos el ID, devolver el elemento
                    if (item.id === parentId) {
                        return item;
                    }
                    
                    // Si el elemento tiene hijos en 'data', buscar recursivamente
                    if (item.data && Array.isArray(item.data)) {
                        const found = this.searchParentId(parentId, item.data);
                        if (found !== null) {
                            return found;
                        }
                    }
                }
                
            return null;
            };
            
            this.clearPage = function() {
                this.page = [];
                localStorage.removeItem('editor-page');
                this.showToast('Contenido eliminado', 3000);
            };
            
            this.generateUniqueId = function() {
                return 'id_' + Math.random().toString(36).substr(2, 9);
            };
            
            this.showToast = function(message, duration = 3000, variant = 'success') {
                // Usar el componente Toast de Livewire con formato correcto de parámetros
                Livewire.dispatch('showToastMessage', { 
                    params: {
                        text: message,
                        variant: variant,
                        duration: duration
                    }
                });
            };
            
            // Editar elemento
            this.editItem = function(itemId) {
                // Buscar el elemento a editar
                const item = this.searchParentId(itemId);
                if (item) {
                    this.editingItem = item;
                    
                    // Inicializar valores temporales para la edición
                    if (item.type === 'section') {
                        this.tempColumns = item.columns || 1;
                        this.tempColspan = item.colspan || 1;
                    }
                    
                    this.showEditModal = true;
                }
            };
            
            // Función para guardar los cambios del modal
            this.saveItemChanges = function() {
                if (this.editingItem) {
                    // Determinar qué campos actualizar según el tipo de componente
                    const componentDef = this.components.find(c => c.type === this.editingItem.type);
                    
                    if (componentDef) {
                        // Aplicar los cambios según las propiedades editables del componente
                        if (this.editingItem.type === 'section') {
                            // Validar valores
                            this.tempColumns = Math.max(1, Math.min(12, parseInt(this.tempColumns) || 1));
                            this.tempColspan = Math.max(1, Math.min(12, parseInt(this.tempColspan) || 1));
                            
                            // Aplicar cambios
                            this.editingItem.columns = this.tempColumns;
                            this.editingItem.colspan = this.tempColspan;
                        }
                        
                        // Procesar la carga de imágenes si es necesario
                        if (this.editingItem.type === 'image' && this.uploadedImage) {
                            // Obtener el nombre de archivo o URL de la imagen cargada
                            this.editingItem.image = this.uploadedImage;
                            this.uploadedImage = null; // Limpiar después de usar
                        }
                    }
                    
                    this.showToast('Elemento actualizado correctamente', 3000);
                    this.showEditModal = false;
                    this.editingItem = null;
                }
            };
            
            // Función para eliminar un elemento
            this.deleteItem = function(itemId) {
                // En lugar de borrar de inmediato, mostrar el modal de confirmación
                this.itemToDelete = itemId;
                
                // Lanzar el evento personalizado para abrir el modal
                window.dispatchEvent(new CustomEvent('open-delete-modal'));
            };
            
            // Función real para ejecutar la eliminación después de confirmar
            this.confirmDeleteItem = function() {
                if (!this.itemToDelete) return;
                
                let found = false;
                const itemId = this.itemToDelete;
                
                const removeFromArray = (array) => {
                    for (let i = 0; i < array.length; i++) {
                        if (array[i].id === itemId) {
                            array.splice(i, 1);
                            found = true;
                            return true;
                        }
                        
                        if (array[i].data && array[i].data.length > 0) {
                            if (removeFromArray(array[i].data)) {
                                return true;
                            }
                        }
                    }
                    return false;
                };
                
                removeFromArray(this.page);
                
                if (found) {
                    this.showToast('Elemento eliminado correctamente', 3000);
                } else {
                    this.showToast('Error: No se pudo eliminar el elemento', 3000);
                }
                
                // Limpiar el ID del elemento a eliminar
                this.itemToDelete = null;
            };
            
            // Función para mover elementos con las flechas
            this.moveItem = function(itemId, direction) {
                // Buscar el elemento y su contexto (array padre)
                const result = this.findItemAndParent(itemId);
                if (!result) return;
                
                const { item, parent, index } = result;
                
                // Calcular nueva posición según la dirección
                let newIndex;
                if (direction === 'up' && index > 0) {
                    newIndex = index - 1;
                } else if (direction === 'down' && index < parent.length - 1) {
                    newIndex = index + 1;
            } else {
                    // No se puede mover en esa dirección
                    return;
                }
                
                // Eliminar el elemento de su posición actual
                parent.splice(index, 1);
                // Insertarlo en la nueva posición
                parent.splice(newIndex, 0, item);
                
                // Seleccionar el elemento movido para mantener el foco
                this.selectedItem = itemId;
                
                this.showToast(`Elemento movido ${direction === 'up' ? 'arriba' : 'abajo'}`, 1500);
            };
            
            // Función para encontrar un elemento y su contexto
            this.findItemAndParent = function(itemId, items = null, parentArray = null) {
                // Si no se proporciona items, usar this.page
                if (items === null) {
                    items = this.page;
                    parentArray = this.page;
                }
                
                // Recorrer todos los elementos del nivel actual
                for (let i = 0; i < items.length; i++) {
                    const item = items[i];
                    
                    // Si encontramos el ID, devolver el elemento, su array padre y su índice
                    if (item.id === itemId) {
                        return { item, parent: parentArray, index: i };
                    }
                    
                    // Si el elemento tiene hijos en 'data', buscar recursivamente
                    if (item.data && Array.isArray(item.data)) {
                        const found = this.findItemAndParent(itemId, item.data, item.data);
                        if (found) {
                            return found;
                        }
                    }
                }
                
                return null;
            };
            
            this.clearSelection = function() {
                this.selectedItem = null;
            };
            
            // Método para seleccionar un elemento
            this.selectItem = function(itemId) {
                this.selectedItem = itemId;
            };
            
            // Modificación del listener del documento
            document.addEventListener('keydown', (e) => {
                // Deseleccionar con tecla Escape
                if (e.key === 'Escape' && this.selectedItem) {
                    this.clearSelection();
                }
            });
            
            // Agregar listener para el evento clear-editor-page
            window.addEventListener('clear-editor-page', () => {
                this.clearPage();
            });
            
            // Obtener la definición de un componente por su tipo
            this.getComponentDef = function(type) {
                return this.components.find(c => c.type === type) || null;
            };
            
            // Verificar si un componente puede contener otros componentes
            this.canContainChildren = function(type) {
                return type === 'section'; // Por ahora, solo las secciones pueden contener hijos
            };
        }
    }"
    x-init="init"
    @keydown.alt.up="selectedItem && moveItem(selectedItem, 'up')"
    @keydown.alt.down="selectedItem && moveItem(selectedItem, 'down')"
    @keydown.escape="clearSelection()"
    tabindex="0"
>
    <!-- Vista previa de JSON para desarrollo (oculto) -->
    <pre x-show="false" x-text="JSON.stringify(page, null, 2)"></pre>
    
    <!-- RENDERIZADO DE LA ESTRUCTURA PRINCIPAL -->
    <template x-if="page && page.length > 0">
        <div class="space-y-4">
            <!-- Iteración sobre elementos de primer nivel -->
            <template x-for="item in page" :key="item.id">
                <div x-data="{ itemData: item }">
                    <!-- Componente genérico - primer nivel - necesitamos renderizar directamente, no podemos usar componentes blade con x-for -->
                    <div 
                        class="relative border border-transparent transition-all duration-150 hover:border-gray-300 dark:hover:border-gray-600 rounded overflow-visible"
                        @click.stop="selectItem(itemData.id)"
                        :class="{ 'border-blue-400 dark:border-blue-400 ring-2 ring-blue-300 dark:ring-blue-700': selectedItem === itemData.id }"
                        x-data="{ hovering: false }"
                        @mouseover.stop="hovering = true"
                        @mouseout.stop="hovering = false"
                    >
                        <!-- Controles del componente - Visibles solo al hover o cuando está seleccionado -->
                        <div 
                            class="absolute -top-3 -right-3 flex invisible z-10"
                            :class="{ 'visible': selectedItem === itemData.id || hovering }"
                        >
                            <button 
                                @click.stop="moveItem(itemData.id, 'up')" 
                                title="Mover arriba"
                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                </svg>
                            </button>
                            
                            <button 
                                @click.stop="moveItem(itemData.id, 'down')" 
                                title="Mover abajo"
                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            
                            <button 
                                @click.stop="editItem(itemData.id)" 
                                title="Editar propiedades"
                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                            
                            <button 
                                @click.stop="deleteItem(itemData.id)" 
                                title="Eliminar"
                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>

                        <!-- Renderizar el componente según su tipo -->
                        <div>
                            <!-- Sección -->
                            <template x-if="itemData.type === 'section'">
                                <div class="p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm">
                                    <!-- Encabezado de la sección -->
                                    <div class="flex justify-between items-center mb-3">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-zinc-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                            </svg>
                                            <h3 class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                                                Sección <span class="text-xs font-normal text-zinc-500">(<span x-text="itemData.columns"></span> columnas)</span>
                                            </h3>
                                        </div>
                                        
                                        <!-- Botón para añadir dentro de esta sección -->
                                        <button 
                                            @click.stop="$dispatch('update-parent-id', { parentId: itemData.id })" 
                                            class="text-zinc-500 hover:text-blue-500 dark:text-zinc-400 dark:hover:text-blue-400"
                                            title="Añadir contenido dentro de esta sección"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <!-- Contenido de la sección con grid -->
                                    <div :class="'grid grid-cols-'+itemData.columns+' gap-4'">
                                        <!-- Renderizar contenido solo si hay datos -->
                                        <template x-if="itemData.data && itemData.data.length > 0">
                                            <template x-for="nestedItem in itemData.data" :key="nestedItem.id">
                                                <div :class="'col-span-' + (nestedItem.colspan || 1)" x-data="{ itemData: nestedItem }">
                                                    <!-- Renderizado recursivo de componentes anidados -->
                                                    <div class="relative border border-transparent transition-all duration-150 hover:border-gray-300 dark:hover:border-gray-600 rounded overflow-visible"
                                                        @click.stop="selectItem(itemData.id)"
                                                        :class="{ 'border-blue-400 dark:border-blue-400 ring-2 ring-blue-300 dark:ring-blue-700': selectedItem === itemData.id }"
                                                        x-data="{ hovering: false }"
                                                        @mouseover.stop="hovering = true"
                                                        @mouseout.stop="hovering = false">
                                                        
                                                        <!-- Controles del componente anidado -->
                                                        <div class="absolute -top-3 -right-3 flex invisible z-10"
                                                            :class="{ 'visible': selectedItem === itemData.id || hovering }">
                                                            <button 
                                                                @click.stop="moveItem(itemData.id, 'up')" 
                                                                title="Mover arriba"
                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                                </svg>
                                                            </button>
                                                            
                                                            <button 
                                                                @click.stop="moveItem(itemData.id, 'down')" 
                                                                title="Mover abajo"
                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                                </svg>
                                                            </button>
                                                            
                                                            <button 
                                                                @click.stop="editItem(itemData.id)" 
                                                                title="Editar propiedades"
                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                </svg>
                                                            </button>
                                                            
                                                            <button 
                                                                @click.stop="deleteItem(itemData.id)" 
                                                                title="Eliminar"
                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs"
                                                            >
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        
                                                        <!-- Renderizar el componente según su tipo (recursivo) -->
                                                        <div>
                                                            <!-- Sección anidada -->
                                                            <template x-if="itemData.type === 'section'">
                                                                <div class="p-3 border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm">
                                                                    <!-- Encabezado de la sección anidada -->
                                                                    <div class="flex justify-between items-center mb-2">
                                                                        <div class="flex items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                                                            </svg>
                                                                            <h4 class="text-xs font-medium text-zinc-700 dark:text-zinc-300">
                                                                                Sección <span class="text-xs font-normal text-zinc-500">(<span x-text="itemData.columns"></span> columnas)</span>
                                                                            </h4>
                                                                        </div>
                                                                        
                                                                        <!-- Botón para añadir dentro de esta sección anidada -->
                                                                        <button 
                                                                            @click.stop="$dispatch('update-parent-id', { parentId: itemData.id })" 
                                                                            class="text-zinc-500 hover:text-blue-500 dark:text-zinc-400 dark:hover:text-blue-400"
                                                                            title="Añadir contenido dentro de esta sección"
                                                                        >
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                                            </svg>
                                                                        </button>
                                                                    </div>
                                                                    
                                                                    <!-- Contenido de la sección anidada con grid -->
                                                                    <div :class="'grid grid-cols-'+itemData.columns+' gap-3'">
                                                                        <!-- Renderizar contenido solo si hay datos -->
                                                                        <template x-if="itemData.data && itemData.data.length > 0">
                                                                            <template x-for="subNestedItem in itemData.data" :key="subNestedItem.id">
                                                                                <div :class="'col-span-' + (subNestedItem.colspan || 1)">
                                                                                    <!-- Aquí renderizamos un nivel más profundo, mostrando solo básico -->
                                                                                    <div class="p-2 border border-zinc-200 dark:border-zinc-700 rounded-lg relative" 
                                                                                        x-data="{ itemData: subNestedItem, hovering: false }"
                                                                                        @mouseover.stop="hovering = true"
                                                                                        @mouseout.stop="hovering = false">
                                                                                        <!-- Controles del componente para tercer nivel -->
                                                                                        <div 
                                                                                            class="absolute -top-3 -right-3 flex invisible z-10"
                                                                                            :class="{ 'visible': selectedItem === itemData.id || hovering }"
                                                                                        >
                                                                                            <button 
                                                                                                @click.stop="moveItem(itemData.id, 'up')" 
                                                                                                title="Mover arriba"
                                                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                                                                                            >
                                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                                                                </svg>
                                                                                            </button>
                                                                                            
                                                                                            <button 
                                                                                                @click.stop="moveItem(itemData.id, 'down')" 
                                                                                                title="Mover abajo"
                                                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                                                                                            >
                                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                                                                </svg>
                                                                                            </button>
                                                                                            
                                                                                            <button 
                                                                                                @click.stop="editItem(itemData.id)" 
                                                                                                title="Editar propiedades"
                                                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-blue-500 dark:hover:text-blue-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs mr-1"
                                                                                            >
                                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                                                </svg>
                                                                                            </button>
                                                                                            
                                                                                            <button 
                                                                                                @click.stop="deleteItem(itemData.id)" 
                                                                                                title="Eliminar"
                                                                                                class="bg-white dark:bg-zinc-800 text-gray-600 dark:text-gray-300 hover:text-red-500 dark:hover:text-red-400 p-1 rounded-full shadow-sm border border-gray-200 dark:border-gray-700 transition-colors text-xs"
                                                                                            >
                                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                                                </svg>
                                                                                            </button>
                                                                                        </div>
                                                                                        
                                                                                        <!-- Contenedor para selección -->
                                                                                        <div 
                                                                                            @click.stop="selectItem(itemData.id)" 
                                                                                            class="transition-all duration-150 border border-transparent rounded-lg"
                                                                                            :class="{ 'border-blue-400 dark:border-blue-400 ring-2 ring-blue-300 dark:ring-blue-700': selectedItem === itemData.id }"
                                                                                        >
                                                                                            <!-- Renderizado completo para nivel profundo -->
                                                                                            <template x-if="itemData.type === 'image'">
                                                                                                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden">
                                                                                                    <!-- Vista previa de la imagen -->
                                                                                                    <template x-if="itemData.image">
                                                                                                        <div class="relative aspect-video">
                                                                                                            <!-- Link wrapper si hay URL definida -->
                                                                                                            <template x-if="itemData.url && itemData.url.trim() !== ''">
                                                                                                                <a :href="itemData.url" target="_blank" class="block w-full h-full">
                                                                                                                    <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + itemData.image + ')'"></div>
                                                                                                                    <div class="absolute top-0 right-0 m-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                                                                                        </svg>
                                                                                                                        Link
                                                                                                                    </div>
                                                                                                                </a>
                                                                                                            </template>
                                                                                                            
                                                                                                            <!-- Imagen sin link -->
                                                                                                            <template x-if="!itemData.url || itemData.url.trim() === ''">
                                                                                                                <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + itemData.image + ')'"></div>
                                                                                                            </template>
                                                                                                        </div>
                                                                                                    </template>
                                                                                                    
                                                                                                    <!-- Mensaje cuando no hay imagen -->
                                                                                                    <template x-if="!itemData.image">
                                                                                                        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-400 dark:text-zinc-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                                                            </svg>
                                                                                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 text-center">No hay imagen</p>
                                                                                                        </div>
                                                                                                    </template>
                                                                                                    
                                                                                                    <!-- Pie con información -->
                                                                                                    <div class="p-1 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                                                                                                        <div class="flex items-center">
                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                                                            </svg>
                                                                                                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="itemData.alt || 'Sin descripción'"></span>
                                                                                                        </div>
                                                                                                        <div>
                                                                                                            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (itemData.colspan || 1)"></span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </template>
                                                                                            
                                                                                            <template x-if="itemData.type === 'video'">
                                                                                                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden">
                                                                                                    <!-- Vista previa del video -->
                                                                                                    <template x-if="itemData.videoUrl">
                                                                                                        <div class="relative aspect-video">
                                                                                                            <iframe 
                                                                                                                class="absolute inset-0 w-full h-full" 
                                                                                                                :src="formatVideoUrl(itemData.videoUrl)" 
                                                                                                                frameborder="0" 
                                                                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                                                                                allowfullscreen>
                                                                                                            </iframe>
                                                                                                        </div>
                                                                                                    </template>
                                                                                                    
                                                                                                    <!-- Mensaje cuando no hay URL de video -->
                                                                                                    <template x-if="!itemData.videoUrl">
                                                                                                        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-400 dark:text-zinc-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                                                                            </svg>
                                                                                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 text-center">No hay video</p>
                                                                                                        </div>
                                                                                                    </template>
                                                                                                    
                                                                                                    <!-- Pie con información -->
                                                                                                    <div class="p-1 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                                                                                                        <div class="flex items-center">
                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                                                                            </svg>
                                                                                                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="getVideoProvider(itemData.videoUrl)"></span>
                                                                                                        </div>
                                                                                                        <div>
                                                                                                            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (itemData.colspan || 1)"></span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </template>
                                                                                            
                                                                                            <template x-if="itemData.type === 'section'">
                                                                                                <div class="text-center p-1">
                                                                                                    <span class="text-xs">Sección anidada: </span>
                                                                                                    <span class="text-xs" x-text="itemData.columns + ' columnas'"></span>
                                                                                                    <div class="mt-1">
                                                                                                        <button 
                                                                                                            @click.stop="$dispatch('update-parent-id', { parentId: itemData.id })" 
                                                                                                            class="text-xs px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600"
                                                                                                        >
                                                                                                            Añadir
                                                                                                        </button>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </template>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </template>
                                                                        </template>
                                                                        
                                                                        <!-- Mensaje cuando no hay elementos -->
                                                                        <template x-if="!itemData.data || itemData.data.length === 0">
                                                                            <div :class="'col-span-' + itemData.columns" class="flex flex-col items-center justify-center py-4 px-3 border border-dashed border-zinc-300 dark:border-zinc-600 rounded">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-400 dark:text-zinc-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                                                </svg>
                                                                                <p class="text-xs text-zinc-500 dark:text-zinc-400">Esta sección está vacía.</p>
                                                                            </div>
                                                                        </template>
                                                                    </div>
                                                                </div>
                                                            </template>

                                                            <!-- Imagen anidada -->
                                                            <template x-if="itemData.type === 'image'">
                                                                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden">
                                                                    <!-- Vista previa de la imagen -->
                                                                    <template x-if="itemData.image">
                                                                        <div class="relative aspect-video">
                                                                            <!-- Link wrapper si hay URL definida -->
                                                                            <template x-if="itemData.url && itemData.url.trim() !== ''">
                                                                                <a :href="itemData.url" target="_blank" class="block w-full h-full">
                                                                                    <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + itemData.image + ')'"></div>
                                                                                    <div class="absolute top-0 right-0 m-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                                                        </svg>
                                                                                        Link
                                                                                    </div>
                                                                                </a>
                                                                            </template>
                                                                            
                                                                            <!-- Imagen sin link -->
                                                                            <template x-if="!itemData.url || itemData.url.trim() === ''">
                                                                                <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + itemData.image + ')'"></div>
                                                                            </template>
                                                                        </div>
                                                                    </template>
                                                                    
                                                                    <!-- Mensaje cuando no hay imagen -->
                                                                    <template x-if="!itemData.image">
                                                                        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-400 dark:text-zinc-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                            </svg>
                                                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 text-center">No hay imagen</p>
                                                                        </div>
                                                                    </template>
                                                                    
                                                                    <!-- Pie con información -->
                                                                    <div class="p-1 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                                                                        <div class="flex items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                            </svg>
                                                                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="itemData.alt || 'Sin descripción'"></span>
                                                                        </div>
                                                                        <div>
                                                                            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (itemData.colspan || 1)"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </template>

                                                            <!-- Video anidado -->
                                                            <template x-if="itemData.type === 'video'">
                                                                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden">
                                                                    <!-- Vista previa del video -->
                                                                    <template x-if="itemData.videoUrl">
                                                                        <div class="relative aspect-video">
                                                                            <iframe 
                                                                                class="absolute inset-0 w-full h-full" 
                                                                                :src="formatVideoUrl(itemData.videoUrl)" 
                                                                                frameborder="0" 
                                                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                                                allowfullscreen>
                                                                            </iframe>
                                                                        </div>
                                                                    </template>
                                                                    
                                                                    <!-- Mensaje cuando no hay URL de video -->
                                                                    <template x-if="!itemData.videoUrl">
                                                                        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-400 dark:text-zinc-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                                            </svg>
                                                                            <p class="text-xs text-zinc-500 dark:text-zinc-400 text-center">No hay video</p>
                                                                        </div>
                                                                    </template>
                                                                    
                                                                    <!-- Pie con información -->
                                                                    <div class="p-1 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                                                                        <div class="flex items-center">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                                            </svg>
                                                                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="getVideoProvider(itemData.videoUrl)"></span>
                                                                        </div>
                                                                        <div>
                                                                            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (itemData.colspan || 1)"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </template>
                                        
                                        <!-- Mensaje cuando no hay elementos -->
                                        <template x-if="!itemData.data || itemData.data.length === 0">
                                            <div :class="'col-span-' + itemData.columns" class="flex flex-col items-center justify-center py-6 px-4 border border-dashed border-zinc-300 dark:border-zinc-600 rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-zinc-400 dark:text-zinc-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                </svg>
                                                <p class="text-sm text-zinc-500 dark:text-zinc-400">Esta sección está vacía. Añade contenido haciendo clic en el botón "+" de arriba.</p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <!-- Imagen -->
                            <template x-if="itemData.type === 'image'">
                                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden">
                                    <!-- Vista previa de la imagen -->
                                    <template x-if="itemData.image">
                                        <div class="relative aspect-video">
                                            <!-- Link wrapper si hay URL definida -->
                                            <template x-if="itemData.url && itemData.url.trim() !== ''">
                                                <a :href="itemData.url" target="_blank" class="block w-full h-full">
                                                    <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + itemData.image + ')'"></div>
                                                    <div class="absolute top-0 right-0 m-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                        </svg>
                                                        Link
                                                    </div>
                                                </a>
                                            </template>
                                            
                                            <!-- Imagen sin link -->
                                            <template x-if="!itemData.url || itemData.url.trim() === ''">
                                                <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + itemData.image + ')'"></div>
                                            </template>
                                        </div>
                                    </template>
                                    
                                    <!-- Mensaje cuando no hay imagen -->
                                    <template x-if="!itemData.image">
                                        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-400 dark:text-zinc-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">No hay imagen</p>
                                        </div>
                                    </template>
                                    
                                    <!-- Pie con información -->
                                    <div class="p-3 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="itemData.alt || 'Sin descripción'"></span>
                                        </div>
                                        <div>
                                            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (itemData.colspan || 1)"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Video -->
                            <template x-if="itemData.type === 'video'">
                                <div class="border border-zinc-200 dark:border-zinc-700 rounded-lg bg-white dark:bg-zinc-800 shadow-sm overflow-hidden">
                                    <!-- Vista previa del video -->
                                    <template x-if="itemData.videoUrl">
                                        <div class="relative aspect-video">
                                            <iframe 
                                                class="absolute inset-0 w-full h-full" 
                                                :src="formatVideoUrl(itemData.videoUrl)" 
                                                frameborder="0" 
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    </template>
                                    
                                    <!-- Mensaje cuando no hay URL de video -->
                                    <template x-if="!itemData.videoUrl">
                                        <div class="aspect-video flex flex-col justify-center items-center p-4 bg-zinc-50 dark:bg-zinc-900">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-400 dark:text-zinc-500 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            <p class="text-sm text-zinc-500 dark:text-zinc-400 text-center">No hay video</p>
                                        </div>
                                    </template>
                                    
                                    <!-- Pie con información -->
                                    <div class="p-3 border-t border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                                        <div class="flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-zinc-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-xs" x-text="getVideoProvider(itemData.videoUrl)"></span>
                                        </div>
                                        <div>
                                            <span class="text-xs text-zinc-400 dark:text-zinc-500" x-text="'Col: ' + (itemData.colspan || 1)"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Componente genérico para tipos no reconocidos -->
                            <template x-if="!['section', 'image', 'video'].includes(itemData.type)">
                                <div class="p-4 border border-zinc-200 dark:border-zinc-700 rounded">
                                    <div class="flex items-center text-zinc-500 dark:text-zinc-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <span>Componente desconocido: <span x-text="itemData.type"></span></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>
    
    <!-- Mensaje cuando no hay contenido -->
    <template x-if="!page || page.length === 0">
        <div class="flex flex-col justify-center items-center h-64 bg-white dark:bg-zinc-800 rounded-lg shadow p-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-400 dark:text-zinc-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h2 class="text-xl font-semibold mt-2 text-zinc-900 dark:text-white">No hay contenido</h2>
            <p class="text-zinc-500 dark:text-zinc-300 mt-1">Comienza añadiendo una sección</p>
            <button @click.stop="$dispatch('update-parent-id', { parentId: null })" class="mt-4 bg-blue-500 hover:bg-blue-600 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium px-4 py-2 rounded shadow transition-colors">
                Añadir sección
            </button>
        </div>
    </template>
    
    <!-- Modal de edición -->
    <div id="edit-modal" x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-zinc-500 dark:bg-zinc-800 opacity-75"></div>
            </div>
            
            <div class="inline-block align-bottom bg-white dark:bg-zinc-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-zinc-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-zinc-900 dark:text-white mb-4">
                                Editar propiedades del elemento
                            </h3>
                            <div class="mt-2 space-y-4">
                                <!-- Renderizar campos de edición según el tipo de componente -->
                                <template x-if="editingItem">
                                    <div>
                                        <!-- Cada tipo de componente renderiza sus campos según la definición -->
                                        <template x-if="editingItem.type === 'section'">
                                            <div>
                                                <div>
                                                    <label for="columns" class="block text-sm font-medium text-zinc-700 dark:text-white">Columnas (1-12)</label>
                                                    <input type="number" id="columns" x-model="tempColumns" min="1" max="12" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </div>
                                                <div class="mt-4">
                                                    <label for="colspan" class="block text-sm font-medium text-zinc-700 dark:text-white">Colspan (1-12)</label>
                                                    <input type="number" id="colspan" x-model="tempColspan" min="1" max="12" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </div>
                                                <div class="p-2 bg-yellow-50 dark:bg-yellow-900 rounded text-sm mt-4">
                                                    <p class="text-yellow-700 dark:text-yellow-200">Nota: Al cambiar el número de columnas, asegúrate de que los elementos hijos tengan valores apropiados de colspan.</p>
                                                </div>
                                            </div>
                                        </template>
                                        
                                        <!-- Campos para tipo image -->
                                        <template x-if="editingItem.type === 'image'">
                                            <div>
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-zinc-700 dark:text-white mb-1">Imagen actual</label>
                                                    <div class="relative aspect-video mb-2 bg-zinc-100 dark:bg-zinc-700 rounded overflow-hidden">
                                                        <template x-if="editingItem.image">
                                                            <div class="absolute inset-0 bg-contain bg-center bg-no-repeat" :style="'background-image: url(' + editingItem.image + ')'"></div>
                                                        </template>
                                                        <template x-if="!editingItem.image">
                                                            <div class="flex items-center justify-center h-full">
                                                                <span class="text-zinc-500 dark:text-zinc-400">No hay imagen</span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    
                                                    <label class="block text-sm font-medium text-zinc-700 dark:text-white">Reemplazar imagen</label>
                                                    <input 
                                                        type="file" 
                                                        accept="image/*" 
                                                        @change="uploadedImage = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" 
                                                        class="mt-1 block w-full text-sm text-zinc-900 border border-zinc-300 rounded-lg cursor-pointer bg-zinc-50 dark:text-zinc-400 focus:outline-none dark:bg-zinc-700 dark:border-zinc-600 dark:placeholder-zinc-400"
                                                    >
                                                    <p class="mt-1 text-xs text-zinc-500">Selecciona una nueva imagen para reemplazar la actual</p>
                                                </div>
                                                
                                                <div>
                                                    <label for="image-url" class="block text-sm font-medium text-zinc-700 dark:text-white">URL del enlace</label>
                                                    <input type="url" id="image-url" x-model="editingItem.url" placeholder="https://example.com" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    <p class="mt-1 text-xs text-zinc-500">URL opcional para convertir la imagen en un enlace</p>
                                                </div>
                                                <div class="mt-4">
                                                    <label for="image-colspan" class="block text-sm font-medium text-zinc-700 dark:text-white">Colspan (1-12)</label>
                                                    <input type="number" id="image-colspan" x-model="editingItem.colspan" min="1" max="12" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </div>
                                                <div class="mt-4">
                                                    <label for="image-alt" class="block text-sm font-medium text-zinc-700 dark:text-white">Texto alternativo</label>
                                                    <input type="text" id="image-alt" x-model="editingItem.alt" placeholder="Descripción de la imagen" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </div>
                                            </div>
                                        </template>
                                        
                                        <!-- Campos para tipo video -->
                                        <template x-if="editingItem.type === 'video'">
                                            <div>
                                                <div>
                                                    <label for="video-url" class="block text-sm font-medium text-zinc-700 dark:text-white">URL del video</label>
                                                    <input type="url" id="video-url" x-model="editingItem.videoUrl" placeholder="https://www.youtube.com/watch?v=..." class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </div>
                                                <div class="mt-4">
                                                    <label for="video-colspan" class="block text-sm font-medium text-zinc-700 dark:text-white">Colspan (1-12)</label>
                                                    <input type="number" id="video-colspan" x-model="editingItem.colspan" min="1" max="12" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-zinc-50 dark:bg-zinc-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button @click="saveItemChanges()" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 dark:bg-blue-500 text-base font-medium text-white hover:bg-blue-700 dark:hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Guardar cambios
                    </button>
                    <button @click="showEditModal = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-zinc-300 dark:border-zinc-600 shadow-sm px-4 py-2 bg-white dark:bg-zinc-700 text-base font-medium text-zinc-700 dark:text-white hover:bg-zinc-50 dark:hover:bg-zinc-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Botón flotante para añadir contenido a nivel raíz -->
    <div class="fixed bottom-4 right-4">
        <button @click.stop="$dispatch('update-parent-id', { parentId: null })" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white font-medium p-4 rounded-full shadow-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
        </button>
    </div>
    
    <!-- Instrucciones para uso de teclado -->
    <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-800 rounded p-3 mb-4 text-sm text-blue-700 dark:text-blue-200">
        <div class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>
                <strong>Tip:</strong> Selecciona un elemento haciendo clic en él y usa <kbd class="px-2 py-1 bg-gray-100 dark:bg-gray-800 rounded border border-gray-300 dark:border-gray-700 font-mono text-xs">Alt + ↑</kbd> y <kbd class="px-2 py-1 bg-gray-100 dark:bg-gray-800 rounded border border-gray-300 dark:border-gray-700 font-mono text-xs">Alt + ↓</kbd> para mover elementos. Presiona <kbd class="px-2 py-1 bg-gray-100 dark:bg-gray-800 rounded border border-gray-300 dark:border-gray-700 font-mono text-xs">Esc</kbd> o haz clic fuera para deseleccionar.
            </span>
        </div>
    </div>
    
    <!-- Modal para añadir componentes -->
    <x-editor.add-component-modal />

    <!-- Modal de confirmación para eliminar -->
    <div
        x-data="{ 
            open: false,
            init() {
                window.addEventListener('open-delete-modal', () => {
                    this.open = true;
                });
            }
        }"
        x-init="init"
        x-show="open"
        class="fixed inset-0 z-[60] overflow-y-auto"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;"
    >
        <!-- Overlay de fondo -->
        <div class="fixed inset-0 bg-black bg-opacity-50" @click="open = false"></div>
        
        <!-- Modal -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div 
                class="relative bg-white dark:bg-zinc-800 rounded-lg max-w-md w-full mx-auto shadow-xl p-6 space-y-6"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                @click.outside="open = false"
            >
                <div>
                    <h3 class="text-lg font-medium text-zinc-900 dark:text-white">¿Eliminar elemento?</h3>
                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Estás a punto de eliminar este elemento.</p>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Esta acción no puede revertirse.</p>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button 
                        @click="open = false" 
                        class="px-4 py-2 text-sm font-medium text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-600 rounded-md hover:bg-zinc-50 dark:hover:bg-zinc-700"
                    >
                        Cancelar
                    </button>
                    <button 
                        @click="open = false; $data.confirmDeleteItem()" 
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 rounded-md shadow-sm"
                    >
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>