<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Playlist - Nuevo Diseño</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold mb-8 text-center">Nuevo Diseño de Lista de Reproducción</h1>
        
        <div class="max-w-6xl mx-auto">
            <!-- Lista de Reproducción con nuevo diseño -->
            @livewire('landing.elements.playlist-videos', [
                'content' => [
                    'id' => 'playlist-test',
                    'title' => 'Videos de Capacitación',
                    'userType' => 'Conozca el CMS de Zajuna',
                    'videos' => [
                        [
                            'id' => 'video_1',
                            'title' => 'Conozca el CMS de Zajuna',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Videocápsula relacionada con los contenidos del CMS de la plataforma LMS Zajuna.',
                            'userType' => 'Conozca el CMS de Zajuna'
                        ],
                        [
                            'id' => 'video_2',
                            'title' => 'Conozca la Landing de Zajuna',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Videocápsula relacionada con la Landing y sus contenidos, ubicados en el LMS Zajuna.',
                            'userType' => 'Conozca la Landing de Zajuna'
                        ],
                        [
                            'id' => 'video_3',
                            'title' => 'Ingreso LMS Instructor',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Videocápsula relacionada con el módulo de ingreso a la plataforma LMS Zajuna - Rol Instructor.',
                            'userType' => 'Ingreso LMS Instructor'
                        ],
                        [
                            'id' => 'video_4',
                            'title' => 'Gestión de Cursos',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Aprende a gestionar y crear cursos efectivos en la plataforma.',
                            'userType' => 'Conozca el CMS de Zajuna'
                        ],
                        [
                            'id' => 'video_5',
                            'title' => 'Panel de Control',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Conoce todas las funcionalidades del panel de control administrativo.',
                            'userType' => 'Conozca el CMS de Zajuna'
                        ],
                        [
                            'id' => 'video_6',
                            'title' => 'Configuración de la Landing',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Tutorial completo para personalizar y configurar la página de inicio.',
                            'userType' => 'Conozca la Landing de Zajuna'
                        ],
                        [
                            'id' => 'video_7',
                            'title' => 'Evaluaciones y Calificaciones',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Guía completa para crear y gestionar evaluaciones para tus estudiantes.',
                            'userType' => 'Ingreso LMS Instructor'
                        ],
                        [
                            'id' => 'video_8',
                            'title' => 'Reportes y Estadísticas',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Aprende a generar reportes detallados del progreso de tus estudiantes.',
                            'userType' => 'Ingreso LMS Instructor'
                        ],
                        [
                            'id' => 'video_9',
                            'title' => 'Configuración Avanzada',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Configuraciones avanzadas para administradores del sistema.',
                            'userType' => 'Conozca el CMS de Zajuna'
                        ],
                        [
                            'id' => 'video_10',
                            'title' => 'Módulos de Comunicación',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Herramientas de comunicación entre instructores y estudiantes.',
                            'userType' => 'Ingreso LMS Instructor'
                        ],
                        [
                            'id' => 'video_11',
                            'title' => 'Personalización de Temas',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Cambia la apariencia y el estilo de tu landing page.',
                            'userType' => 'Conozca la Landing de Zajuna'
                        ],
                        [
                            'id' => 'video_12',
                            'title' => 'Backup y Seguridad',
                            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                            'description' => 'Protege tu información con copias de seguridad automáticas.',
                            'userType' => 'Conozca el CMS de Zajuna'
                        ]
                    ]
                ]
            ])
        </div>
        
        <div class="mt-12 bg-white rounded-lg shadow p-6 max-w-4xl mx-auto">
            <h3 class="font-semibold text-gray-800 mb-4">🎨 Características del Nuevo Diseño:</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="space-y-2">
                    <p><strong>✅ Título con background #04324d</strong> - Encima de cada video</p>
                    <p><strong>✅ Buscador integrado</strong> - Búsqueda en tiempo real</p>
                    <p><strong>✅ Grid 3x3</strong> - 3 videos por fila, máximo 9 por página</p>
                </div>
                <div class="space-y-2">
                    <p><strong>✅ Paginación automática</strong> - Navegación entre páginas</p>
                    <p><strong>✅ Miniaturas de YouTube</strong> - Con botón play superpuesto</p>
                    <p><strong>✅ Diseño responsive</strong> - Se adapta a móviles y tablets</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 