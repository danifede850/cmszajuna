<div class="p-6 bg-white dark:bg-zinc-800 rounded-lg shadow-sm border border-gray-200 dark:border-zinc-700"
     x-data="{
         isDragging: false,
         previewImages: [],
         
         handleFileDrop(event) {
             this.isDragging = false;
             const files = Array.from(event.dataTransfer.files);
             const allowedTypes = [
                 'image/jpeg', 'image/jpg', 'image/png', 
                 'image/gif', 'image/webp', 'image/svg+xml'
             ];
             const imageFiles = files.filter(file => 
                 file.type.startsWith('image/') || allowedTypes.includes(file.type)
             );
             
             if (imageFiles.length > 0) {
                 this.previewImages = [];
                 imageFiles.forEach((file, index) => {
                     const reader = new FileReader();
                     reader.onload = (e) => {
                         this.previewImages.push({
                             index: index,
                             name: file.name,
                             url: e.target.result,
                             size: file.size,
                             type: file.type
                         });
                     };
                     reader.readAsDataURL(file);
                 });
                 
                 // Set files to Livewire
                 this.$wire.set('images', imageFiles);
             }
         },
         
         formatFileSize(bytes) {
             if (bytes === 0) return '0 Bytes';
             const k = 1024;
             const sizes = ['Bytes', 'KB', 'MB', 'GB'];
             const i = Math.floor(Math.log(bytes) / Math.log(k));
             return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
         }
     }"
     @dragover.prevent="isDragging = true"
     @dragleave.prevent="isDragging = false"
     @drop.prevent="handleFileDrop($event)"
>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-zinc-100 mb-2">
            <i class="fas fa-images text-blue-600 mr-2"></i>
            Carga Múltiple de Imágenes
        </h2>
        <p class="text-gray-600 dark:text-zinc-400">
            Selecciona hasta {{ $maxFiles }} imágenes para subir de una vez
        </p>
    </div>

    <!-- Zona de Drag & Drop -->
    <div class="mb-6">
        <div 
            class="border-2 border-dashed rounded-lg p-8 text-center transition-colors duration-300
                   {{ count($images) > 0 ? 'border-green-300 bg-green-50 dark:bg-green-900/20' : 'border-gray-300 dark:border-zinc-600' }}
                   hover:border-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20"
            :class="isDragging ? 'border-blue-500 bg-blue-100 dark:bg-blue-900/30' : ''"
        >
            @if(count($images) > 0)
                <div class="text-green-600 dark:text-green-400">
                    <i class="fas fa-check-circle text-4xl mb-3"></i>
                    <p class="text-lg font-semibold">{{ count($images) }} imagen(es) seleccionada(s)</p>
                    <p class="text-sm mt-2">Puedes agregar más imágenes o proceder a subirlas</p>
                </div>
            @else
                <div class="text-gray-500 dark:text-zinc-400">
                    <i class="fas fa-cloud-upload-alt text-4xl mb-3"></i>
                    <p class="text-lg font-semibold mb-2">Arrastra y suelta tus imágenes aquí</p>
                    <p class="text-sm">o haz clic en el botón de abajo para seleccionar archivos</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Input de archivos -->
    <div class="mb-6">
        <input 
            type="file" 
            wire:model="images" 
            multiple 
            accept="image/*,.webp"
            id="image-upload"
            class="hidden"
        >
        
        <div class="flex flex-wrap gap-3 justify-center">
            <label for="image-upload" 
                   class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer inline-flex items-center">
                <i class="fas fa-folder-open mr-2"></i>
                Seleccionar Imágenes
            </label>
            
            @if(count($images) > 0)
                <button type="button" 
                        wire:click="clearAll"
                        class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                    <i class="fas fa-times mr-2"></i>
                    Limpiar Todo
                </button>
                
                <button type="button" 
                        wire:click="uploadImages"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-75 cursor-not-allowed"
                        class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    <span wire:loading.remove wire:target="uploadImages">
                        <i class="fas fa-upload mr-2"></i>
                        Subir {{ count($images) }} Imagen(es)
                    </span>
                    <span wire:loading wire:target="uploadImages">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Subiendo...
                    </span>
                </button>
            @endif
        </div>
    </div>

    <!-- Progress bar durante subida -->
    @if($isUploading)
        <div class="mb-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700 dark:text-zinc-300">Progreso de subida</span>
                <span class="text-sm text-gray-500 dark:text-zinc-400">
                    {{ count($uploadProgress) }} / {{ count($images) }}
                </span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-zinc-700 rounded-full h-3">
                <div class="bg-green-600 h-3 rounded-full transition-all duration-300" 
                     style="width: {{ count($images) > 0 ? (count($uploadProgress) / count($images)) * 100 : 0 }}%">
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-zinc-400 mt-1">
                Subiendo imágenes, por favor espera...
            </p>
        </div>
    @endif

    <!-- Preview de imágenes seleccionadas -->
    @if(count($images) > 0)
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-zinc-100 mb-4">
                Vista previa ({{ count($images) }} imagen(es))
            </h3>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($images as $index => $image)
                    <div class="relative group bg-gray-100 dark:bg-zinc-700 rounded-lg overflow-hidden">
                        <!-- Vista previa de imagen -->
                        <div class="aspect-square bg-gradient-to-br from-gray-200 to-gray-300 dark:from-zinc-600 dark:to-zinc-700 flex items-center justify-center">
                            @if($image)
                                <img src="{{ $image->temporaryUrl() }}" 
                                     alt="{{ $image->getClientOriginalName() }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-image text-2xl text-gray-400 dark:text-zinc-500"></i>
                            @endif
                        </div>
                        
                        <!-- Info de la imagen -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-200 flex items-center justify-center">
                            <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 text-center text-white">
                                <p class="text-xs font-medium mb-1 px-2 truncate">{{ $image->getClientOriginalName() }}</p>
                                <p class="text-xs">{{ number_format($image->getSize() / 1024, 1) }} KB</p>
                            </div>
                        </div>
                        
                        <!-- Botón eliminar -->
                        <button type="button" 
                                wire:click="removeImage({{ $index }})"
                                class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 hover:bg-red-600">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                        
                        <!-- Badge de validación -->
                        @error("images.{$index}")
                            <div class="absolute bottom-0 left-0 right-0 bg-red-500 text-white text-xs p-1 text-center">
                                <i class="fas fa-exclamation-triangle"></i> Error
                            </div>
                        @else
                            <div class="absolute bottom-0 left-0 right-0 bg-green-500 text-white text-xs p-1 text-center">
                                <i class="fas fa-check"></i> Válida
                            </div>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Mensajes de error -->
    @if($errors->any())
        <div class="mb-6">
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <h4 class="text-red-800 dark:text-red-400 font-semibold mb-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Se encontraron algunos errores:
                </h4>
                <ul class="list-disc list-inside text-red-700 dark:text-red-300 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Información útil -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <h4 class="text-blue-800 dark:text-blue-400 font-semibold mb-2">
            <i class="fas fa-info-circle mr-1"></i>
            Información importante:
        </h4>
        <ul class="text-blue-700 dark:text-blue-300 text-sm space-y-1">
            <li>• <strong>Formatos soportados:</strong> {{ implode(', ', array_map('strtoupper', $allowedExtensions)) }} (incluye WebP)</li>
            <li>• <strong>WebP recomendado:</strong> Formato moderno con mejor compresión</li>
            <li>• <strong>Tamaño máximo:</strong> {{ $maxFileSize / 1024 }}MB por imagen</li>
            <li>• <strong>Cantidad:</strong> Hasta {{ $maxFiles }} imágenes por vez</li>
            <li>• <strong>Arrastrar y soltar:</strong> Funciona directamente en la zona azul</li>
        </ul>
    </div>

    <!-- Mensajes de sesión -->
    @if(session()->has('success'))
        <div class="mt-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <p class="text-green-800 dark:text-green-400">
                <i class="fas fa-check-circle mr-1"></i>
                {{ session('success') }}
            </p>
        </div>
    @endif

    @if(session()->has('warning'))
        <div class="mt-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
            <p class="text-yellow-800 dark:text-yellow-400">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                {{ session('warning') }}
            </p>
        </div>
    @endif
</div>

<script>
document.addEventListener('livewire:load', function () {
    // Manejar el evento de imágenes subidas
    Livewire.on('images-uploaded', (data) => {
        console.log('Imágenes subidas:', data);
        // Aquí puedes agregar notificaciones adicionales o refrescar otros componentes
    });
});
</script> 