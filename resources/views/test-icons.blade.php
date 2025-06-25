<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Test Iconos Zajuna</title>
    
    <!-- Cargar exactamente lo mismo que en head.blade.php -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fuente de iconos Zajuna -->
    <link rel="stylesheet" href="{{ asset('zajunaicons/style-fixed.css') }}">
    
    <style>
        body { 
            font-family: 'Instrument Sans', sans-serif; 
            padding: 20px; 
            background: #f0f0f0; 
        }
        .icon-test { 
            font-size: 32px; 
            margin: 10px; 
            display: inline-block; 
            color: #04324d;
        }
        .separator-preview {
            background: #04324d;
            padding: 10px 20px;
            border-radius: 8px;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }
        .test-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <h1>🧪 Test de Iconos Zajuna en Laravel</h1>
    
    <div class="test-container">
        <h2>🎯 Simulación del Separator Component</h2>
        <div class="separator-preview">
            <i class="zicon-campesena" style="font-size: 27px; font-family: 'zajunaicons' !important;"></i>
            <span style="font-weight: bold;">Esto debería mostrar el icono campesena</span>
        </div>
        
        <div class="separator-preview">
            <i class="zicon-person" style="font-size: 27px; font-family: 'zajunaicons' !important;"></i>
            <span style="font-weight: bold;">Esto debería mostrar el icono person</span>
        </div>
    </div>

    <div class="test-container">
        <h2>🔤 Iconos de muestra</h2>
        <p>Si ves iconos personalizados abajo (no cuadraditos), la fuente funciona:</p>
        
        <div style="line-height: 2;">
            <i class="zicon-campesena icon-test" title="zicon-campesena"></i>
            <i class="zicon-person icon-test" title="zicon-person"></i>
            <i class="zicon-home icon-test" title="zicon-home"></i>
            <i class="zicon-menu icon-test" title="zicon-menu"></i>
            <i class="zicon-add icon-test" title="zicon-add"></i>
            <i class="zicon-edit icon-test" title="zicon-edit"></i>
            <i class="zicon-dashboard icon-test" title="zicon-dashboard"></i>
            <i class="zicon-settings icon-test" title="zicon-settings"></i>
        </div>
        
        <h3>🎓 Iconos de accesibilidad:</h3>
        <div style="line-height: 2;">
            <i class="zicon-contrast icon-test" title="zicon-contrast"></i>
            <i class="zicon-dislexia icon-test" title="zicon-dislexia"></i>
            <i class="zicon-voice-assistant icon-test" title="zicon-voice-assistant"></i>
            <i class="zicon-a icon-test" title="zicon-a"></i>
            <i class="zicon-a- icon-test" title="zicon-a-"></i>
        </div>
    </div>
    
    <div class="test-container">
        <h2>🔍 Información de Debug</h2>
        <p><strong>URL del CSS:</strong> {{ asset('zajunaicons/style-fixed.css') }}</p>
        <p><strong>Fuente:</strong> zajunaicons</p>
        <p><strong>Environment:</strong> {{ app()->environment() }}</p>
        <p><strong>Asset URL:</strong> {{ asset('') }}</p>
    </div>

    <script>
        console.log('🔍 Iniciando verificación de fuentes...');
        
        // Verificar si las fuentes están disponibles
        document.fonts.ready.then(function() {
            console.log('✅ Fuentes cargadas:', document.fonts.size, 'fuentes detectadas');
            
            // Verificar zajunaicons específicamente
            document.fonts.forEach(function(font) {
                console.log('📝 Fuente encontrada:', font.family, font.status);
            });
            
            // Test específico para zajunaicons
            if (document.fonts.check('1em zajunaicons')) {
                console.log('🎉 Fuente zajunaicons DETECTADA correctamente');
            } else {
                console.error('❌ Fuente zajunaicons NO detectada');
            }
        });
        
        // Verificar errores de carga
        window.addEventListener('error', function(e) {
            if (e.target.tagName === 'LINK') {
                console.error('❌ Error cargando CSS:', e.target.href);
            }
        });
        
        // Verificar si el CSS se cargó
        const cssLoaded = Array.from(document.styleSheets).some(sheet => {
            try {
                return sheet.href && sheet.href.includes('zajunaicons');
            } catch(e) {
                return false;
            }
        });
        
        if (cssLoaded) {
            console.log('✅ CSS de zajunaicons cargado correctamente');
        } else {
            console.error('❌ CSS de zajunaicons NO cargado');
        }
    </script>
</body>
</html> 