<div class="container mx-auto p-4 space-y-4" 
    x-data="{
        page: [],
        editingItem: null,
        showEditModal: false,
        tempColumns: 1,
        tempColspan: 1,
        selectedItem: null,
        items: JSON.parse(localStorage.getItem('editor-page') || '[]'),
        
        init() {
            // Cargar desde localStorage al iniciar si existe
            const savedPage = localStorage.getItem('editor-page');
            if (savedPage) {
                this.page = JSON.parse(savedPage);
            }
            
            // Observar cambios en page y guardar en localStorage
            this.$watch('page', (value) => {
                localStorage.setItem('editor-page', JSON.stringify(value));
            });
            
            // Añadir listener para deseleccionar al hacer clic fuera
            document.addEventListener('click', (e) => {
                // Si el clic fue dentro del editor o dentro del modal, no hacer nada
                if (this.$el.contains(e.target) || (this.showEditModal && document.querySelector('.inline-block.align-bottom') && document.querySelector('.inline-block.align-bottom').contains(e.target))) {
                    return;
                }
                // Deseleccionar el elemento
                this.clearSelection();
            });
            
            // Definir métodos para manipular la estructura
            this.addContent = function(item, parentId) {
                // Asignar ID único al nuevo elemento
                item.id = this.generateUniqueId();
                
                // Si no se proporciona data, inicializarlo como array vacío
                if (!item.data) {
                    item.data = [];
                }
                
                // Si existe parentId, buscar el elemento padre y agregar a su data
                if (parentId) {
                    let found = false;
                    this.updateParentItemData(parentId, item, found);
                    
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
            
            this.updateParentItemData = function(parentId, newItem, found, items = null) {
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
                        found = true;
                        return;
                    }
                    
                    // Si el elemento tiene hijos en 'data', buscar recursivamente
                    if (item.data && Array.isArray(item.data)) {
                        this.updateParentItemData(parentId, newItem, found, item.data);
                        if (found) {
                            return;
                        }
                    }
                }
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
            
            // Nueva función para editar elemento
            this.editItem = function(itemId) {
                // Buscar el elemento a editar
                const item = this.searchParentId(itemId);
                if (item) {
                    this.editingItem = item;
                    this.tempColumns = item.columns || 1;
                    this.tempColspan = item.colspan || 1;
                    this.showEditModal = true;
                }
            };
            
            // Función para guardar los cambios del modal
            this.saveItemChanges = function() {
                if (this.editingItem) {
                    // Validar valores
                    this.tempColumns = Math.max(1, Math.min(12, parseInt(this.tempColumns) || 1));
                    this.tempColspan = Math.max(1, Math.min(12, parseInt(this.tempColspan) || 1));
                    
                    // Aplicar cambios
                    this.editingItem.columns = this.tempColumns;
                    this.editingItem.colspan = this.tempColspan;
                    
                    this.showToast('Elemento actualizado correctamente', 3000);
                    this.showEditModal = false;
                    this.editingItem = null;
                }
            };
            
            // Función para eliminar un elemento
            this.deleteItem = function(itemId, parentId = null) {
                let found = false;
                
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
        }
    }"
    x-init="init"
    @keydown.alt.up="selectedItem && moveItem(selectedItem, 'up')"
    @keydown.alt.down="selectedItem && moveItem(selectedItem, 'down')"
    @keydown.escape="clearSelection()"
    tabindex="0"
>
    <pre x-show="false" x-text="JSON.stringify(page, null, 2)"></pre>
    
    <template x-if="page && page.length > 0">
        <div>
            <template x-for="item in page" :key="item.id">
                <div class="mb-4">
                    <div x-data="{ collapsed: false }">
                        <!-- Cabecera de la sección o componente -->
                        <div class="bg-zinc-100 dark:bg-zinc-800 p-2 flex justify-between items-center rounded-t border border-zinc-200 dark:border-zinc-700" 
                            :class="{'ring-2 ring-blue-500 dark:ring-blue-400': selectedItem === item.id}"
                            @click.stop="selectItem(item.id)">
                            <div class="flex items-center">
                                <span class="font-medium text-zinc-800 dark:text-white" x-text="`${item.type} (${item.columns} columna${item.columns > 1 ? 's' : ''})`"></span>
                            </div>
                            <div class="flex space-x-2">
                                <button @click="moveItem(item.id, 'up')" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Mover arriba">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                    </svg>
                                </button>
                                <button @click="moveItem(item.id, 'down')" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Mover abajo">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <button @click="editItem(item.id)" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Editar propiedades">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button @click="deleteItem(item.id)" class="text-red-600 hover:text-red-800 dark:text-red-300 dark:hover:text-red-200 p-1" title="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                                <button @click="collapsed = !collapsed" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1">
                                    <span x-show="!collapsed">▼</span>
                                    <span x-show="collapsed">►</span>
                                </button>
                                <button @click.stop="$dispatch('update-parent-id', { parentId: item.id })" class="text-blue-600 hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-200 p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Contenido de la sección -->
                        <div x-show="!collapsed" class="p-4 border border-t-0 border-zinc-200 dark:border-zinc-700 rounded-b bg-white dark:bg-zinc-900">
                            <!-- Grid para las columnas -->
                            <div :class="`grid grid-cols-${item.columns} gap-4`">
                                <template x-if="item.data && item.data.length > 0">
                                    <template x-for="subItem in item.data" :key="subItem.id">
                                        <div :class="`col-span-${subItem.colspan}`" class="border border-dashed border-zinc-300 dark:border-zinc-600 p-2 rounded bg-zinc-50 dark:bg-zinc-800">
                                            <!-- Encabezado del elemento anidado -->
                                            <div class="bg-zinc-100 dark:bg-zinc-700 p-2 mb-2 flex justify-between items-center rounded border border-zinc-200 dark:border-zinc-600"
                                                :class="{'ring-2 ring-blue-500 dark:ring-blue-400': selectedItem === subItem.id}"
                                                @click.stop="selectItem(subItem.id)">
                                                <span class="text-zinc-800 dark:text-white font-medium" x-text="`${subItem.type} ${subItem.type === 'image' ? '(imagen)' : '('+subItem.columns+' columna'+(subItem.columns > 1 ? 's' : '')+')'}, colspan: ${subItem.colspan}`"></span>
                                                <div class="flex space-x-1">
                                                    <button @click.stop="moveItem(subItem.id, 'up')" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Mover arriba">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                        </svg>
                                                    </button>
                                                    <button @click.stop="moveItem(subItem.id, 'down')" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Mover abajo">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                        </svg>
                                                    </button>
                                                    <button @click.stop="editItem(subItem.id)" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Editar propiedades">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                    <button @click.stop="deleteItem(subItem.id)" class="text-red-600 hover:text-red-800 dark:text-red-300 dark:hover:text-red-200 p-1" title="Eliminar">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                    <!-- Solo mostrar botón de añadir si es una sección -->
                                                    <template x-if="subItem.type === 'section'">
                                                        <button @click.stop="$dispatch('update-parent-id', { parentId: subItem.id })" class="text-blue-600 hover:text-blue-800 dark:text-blue-300 dark:hover:text-blue-200 p-1" title="Añadir">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                            </svg>
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>
                                            
                                            <!-- Contenido específico según el tipo de componente -->
                                            <template x-if="subItem.type === 'section'">
                                                <!-- Elementos anidados (recursivamente) -->
                                                <template x-if="subItem.data && subItem.data.length > 0">
                                                    <div :class="`grid grid-cols-${subItem.columns} gap-2`">
                                                        <template x-for="nestedItem in subItem.data" :key="nestedItem.id">
                                                            <div :class="`col-span-${nestedItem.colspan}`" class="border border-dotted border-zinc-300 dark:border-zinc-600 p-1 rounded bg-zinc-50 dark:bg-zinc-700">
                                                                <div class="flex justify-between items-center p-1 border border-zinc-200 dark:border-zinc-600 rounded bg-zinc-100 dark:bg-zinc-600"
                                                                    :class="{'ring-2 ring-blue-500 dark:ring-blue-400': selectedItem === nestedItem.id}"
                                                                    @click.stop="selectItem(nestedItem.id)">
                                                                    <span class="text-zinc-800 dark:text-white" x-text="`${nestedItem.type} ${nestedItem.type === 'image' ? '' : '(colspan: '+nestedItem.colspan+')'}`"></span>
                                                                    <div class="flex space-x-1">
                                                                        <button @click.stop="moveItem(nestedItem.id, 'up')" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Mover arriba">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                                            </svg>
                                                                        </button>
                                                                        <button @click.stop="moveItem(nestedItem.id, 'down')" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Mover abajo">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                                            </svg>
                                                                        </button>
                                                                        <button @click.stop="editItem(nestedItem.id)" class="text-zinc-700 hover:text-zinc-900 dark:text-zinc-200 dark:hover:text-white p-1" title="Editar propiedades">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                            </svg>
                                                                        </button>
                                                                        <button @click.stop="deleteItem(nestedItem.id)" class="text-red-600 hover:text-red-800 dark:text-red-300 dark:hover:text-red-200 p-1" title="Eliminar">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                            </svg>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                
                                                                <!-- Contenido de imagen si es de tipo image -->
                                                                <template x-if="nestedItem.type === 'image'">
                                                                    <div class="mt-2 p-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded">
                                                                        <template x-if="nestedItem.url">
                                                                            <a :href="nestedItem.url" target="_blank" class="block">
                                                                                <img :src="'/storage/images/' + nestedItem.image" alt="Imagen" class="max-w-full h-auto rounded transition-opacity hover:opacity-90">
                                                                            </a>
                                                                        </template>
                                                                        <template x-if="!nestedItem.url">
                                                                            <img :src="'/storage/images/' + nestedItem.image" alt="Imagen" class="max-w-full h-auto rounded">
                                                                        </template>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                            </template>
                                            
                                            <!-- Renderizar imagen si el tipo es image -->
                                            <template x-if="subItem.type === 'image'">
                                                <div class="p-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded">
                                                    <template x-if="subItem.url">
                                                        <a :href="subItem.url" target="_blank" class="block">
                                                            <img :src="'/storage/images/' + subItem.image" alt="Imagen" class="max-w-full h-auto rounded transition-opacity hover:opacity-90">
                                                        </a>
                                                    </template>
                                                    <template x-if="!subItem.url">
                                                        <img :src="'/storage/images/' + subItem.image" alt="Imagen" class="max-w-full h-auto rounded">
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </template>
    
    <template x-if="!page || page.length === 0">
        <div class="flex flex-col justify-center items-center h-64 bg-white dark:bg-zinc-800 rounded-lg shadow p-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-zinc-400 dark:text-zinc-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
    <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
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
                                <!-- Campos para tipo section -->
                                <template x-if="editingItem && editingItem.type === 'section'">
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
                                <template x-if="editingItem && editingItem.type === 'image'">
                                    <div>
                                        <div>
                                            <label for="image-url" class="block text-sm font-medium text-zinc-700 dark:text-white">URL del enlace</label>
                                            <input type="url" id="image-url" x-model="editingItem.url" placeholder="https://example.com" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <p class="mt-1 text-xs text-zinc-500">URL opcional para convertir la imagen en un enlace</p>
                                        </div>
                                        <div class="mt-4">
                                            <label for="image-colspan" class="block text-sm font-medium text-zinc-700 dark:text-white">Colspan (1-12)</label>
                                            <input type="number" id="image-colspan" x-model="editingItem.colspan" min="1" max="12" class="mt-1 block w-full border border-zinc-300 dark:border-zinc-600 rounded-md shadow-sm py-2 px-3 bg-white dark:bg-zinc-700 text-zinc-900 dark:text-white focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        </div>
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
</div>