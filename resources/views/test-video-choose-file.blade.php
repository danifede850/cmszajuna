<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test - Choose File VideoSection | CMS Zajuna</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">🎥 Test - Choose File VideoSection</h1>
                <p class="text-gray-600">Prueba de la nueva funcionalidad de subida de archivos de video</p>
            </div>

            <!-- Estado del Sistema -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">📊 Estado del Sistema</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center p-3 bg-green-50 rounded-lg">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-green-700">✅ Enlace simbólico configurado</span>
                    </div>
                    <div class="flex items-center p-3 bg-green-50 rounded-lg">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-green-700">✅ Directorio videos/ existe</span>
                    </div>
                    <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-blue-700">🔧 Componente VideoSection actualizado</span>
                    </div>
                    <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-blue-700">🎨 Vista del editor actualizada</span>
                    </div>
                </div>
            </div>

            <!-- Funcionalidades Implementadas -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">✅ Funcionalidades Implementadas</h2>
                
                <div class="space-y-4">
                    <div class="border-l-4 border-green-500 pl-4">
                        <h3 class="font-semibold text-gray-800">🔧 Backend (PHP)</h3>
                        <ul class="text-gray-600 mt-2 space-y-1">
                            <li>• Nueva propiedad <code class="bg-gray-100 px-1 rounded">$videoFile</code></li>
                            <li>• Método <code class="bg-gray-100 px-1 rounded">updatedVideoFile()</code> para manejo automático</li>
                            <li>• Validación de formatos: MP4, WebM, OGG, AVI, MOV, MKV, FLV, WMV</li>
                            <li>• Límite de tamaño: 100MB máximo</li>
                            <li>• Manejo de errores con try-catch</li>
                            <li>• Almacenamiento seguro usando <code class="bg-gray-100 px-1 rounded">FileUpload::storeWithOriginalName()</code></li>
                        </ul>
                    </div>

                    <div class="border-l-4 border-blue-500 pl-4">
                        <h3 class="font-semibold text-gray-800">🎨 Frontend (Blade)</h3>
                        <ul class="text-gray-600 mt-2 space-y-1">
                            <li>• Campo de entrada de archivo con <code class="bg-gray-100 px-1 rounded">type="file" accept="video/*"</code></li>
                            <li>• Texto de ayuda con formatos soportados</li>
                            <li>• Mensajes de error dinámicos</li>
                            <li>• Integración con el sistema de validación de Livewire</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Instrucciones de Prueba -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">🧪 Instrucciones de Prueba</h2>
                
                <div class="space-y-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-blue-800 mb-2">Paso 1: Acceder al Editor</h3>
                        <ol class="text-blue-700 space-y-1">
                            <li>1. Ir al dashboard del CMS Zajuna</li>
                            <li>2. Abrir el editor de páginas</li>
                            <li>3. Agregar un elemento "VideoSection"</li>
                        </ol>
                    </div>

                    <div class="bg-green-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-green-800 mb-2">Paso 2: Probar Subida de Archivo</h3>
                        <ol class="text-green-700 space-y-1">
                            <li>1. En la sección "Video" del modal de edición</li>
                            <li>2. Buscar el campo "Subir archivo de video"</li>
                            <li>3. Hacer clic en "Choose File" o arrastrar archivo</li>
                            <li>4. Seleccionar un archivo de video válido</li>
                        </ol>
                    </div>

                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-purple-800 mb-2">Paso 3: Verificar Resultado</h3>
                        <ol class="text-purple-700 space-y-1">
                            <li>1. El archivo se sube automáticamente</li>
                            <li>2. La URL del video se actualiza</li>
                            <li>3. Aparece mensaje de confirmación verde</li>
                            <li>4. El video se muestra en la vista previa</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Formatos Soportados -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">📹 Formatos Soportados</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <h3 class="font-semibold text-green-700">✅ Formatos Válidos:</h3>
                        <ul class="text-gray-600 space-y-1">
                            <li>• <strong>MP4</strong> - Formato más común y compatible</li>
                            <li>• <strong>WebM</strong> - Formato web optimizado</li>
                            <li>• <strong>OGG</strong> - Formato de código abierto</li>
                            <li>• <strong>AVI</strong> - Formato tradicional</li>
                            <li>• <strong>MOV</strong> - Formato de Apple</li>
                            <li>• <strong>MKV</strong> - Formato contenedor</li>
                            <li>• <strong>FLV</strong> - Flash Video</li>
                            <li>• <strong>WMV</strong> - Windows Media Video</li>
                        </ul>
                    </div>
                    
                    <div class="space-y-2">
                        <h3 class="font-semibold text-red-700">❌ Formatos No Válidos:</h3>
                        <ul class="text-gray-600 space-y-1">
                            <li>• <strong>TXT</strong> - Archivos de texto</li>
                            <li>• <strong>PDF</strong> - Documentos PDF</li>
                            <li>• <strong>JPG/PNG</strong> - Imágenes</li>
                            <li>• <strong>ZIP/RAR</strong> - Archivos comprimidos</li>
                            <li>• <strong>Archivos > 100MB</strong> - Exceden el límite</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Código de Ejemplo -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">💻 Código de Ejemplo</h2>
                
                <div class="space-y-4">
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Método PHP:</h3>
                        <pre class="bg-gray-100 p-4 rounded-lg text-sm overflow-x-auto"><code>public function updatedVideoFile()
{
    if (!$this->videoFile) {
        return;
    }

    $this->validate([
        'videoFile' => 'required|file|mimes:mp4,webm,ogg,avi,mov,mkv,flv,wmv|max:102400',
    ]);

    try {
        $videoPath = FileUpload::storeWithOriginalName($this->videoFile, 'videos', 'public');
        
        if ($videoPath) {
            $this->videoUrl = Storage::disk('public')->url($videoPath);
            $this->hasChanges = true;
            $this->videoFile = null;
        }
    } catch (\Exception $e) {
        $this->addError('videoFile', 'Error: ' . $e->getMessage());
    }
}</code></pre>
                    </div>

                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Vista Blade:</h3>
                        <pre class="bg-gray-100 p-4 rounded-lg text-sm overflow-x-auto"><code>&lt;flux:field&gt;
    &lt;flux:label&gt;Subir archivo de video&lt;/flux:label&gt;
    &lt;flux:input wire:model="videoFile" type="file" accept="video/*" class="w-full" /&gt;
    &lt;flux:text class="text-xs text-gray-500"&gt;
        Formatos soportados: MP4, WebM, OGG, AVI, MOV, MKV, FLV, WMV (máx. 100MB)
    &lt;/flux:text&gt;
    @error('videoFile')
        &lt;flux:text class="text-xs text-red-500"&gt;{{ $message }}&lt;/flux:text&gt;
    @enderror
&lt;/flux:field&gt;</code></pre>
                    </div>
                </div>
            </div>

            <!-- Notas Importantes -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-lg">
                <h2 class="text-xl font-semibold text-yellow-800 mb-4">⚠️ Notas Importantes</h2>
                <ul class="text-yellow-700 space-y-2">
                    <li>• <strong>Compatibilidad:</strong> El componente mantiene compatibilidad con URLs externas (YouTube, Vimeo)</li>
                    <li>• <strong>Rendimiento:</strong> Los archivos grandes pueden tardar en subir</li>
                    <li>• <strong>Almacenamiento:</strong> Considerar límites de espacio en el servidor</li>
                    <li>• <strong>Backup:</strong> Los videos subidos deben incluirse en el backup del sistema</li>
                    <li>• <strong>Seguridad:</strong> Se valida el tipo de archivo y se sanitiza el nombre</li>
                </ul>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8">
                <p class="text-gray-500">CMS Zajuna - Funcionalidad "Choose File" para VideoSection</p>
                <p class="text-sm text-gray-400">Implementado el 18 de enero de 2025</p>
            </div>

        </div>
    </div>
</body>
</html>



