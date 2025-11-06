<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CMS Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración general para el sistema CMS
    |
    */

    'name' => env('CMS_NAME', 'CMS Zajuna'),
    
    'version' => '1.0.0',

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Configuración de cache para páginas y componentes
    |
    */

    'cache' => [
        'pages_ttl' => env('CMS_CACHE_PAGES_TTL', 60), // minutos
        'components_ttl' => env('CMS_CACHE_COMPONENTS_TTL', 30), // minutos
        'enabled' => env('CMS_CACHE_ENABLED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    |
    | Configuraciones de rendimiento
    |
    */

    'performance' => [
        'minify_html' => env('CMS_MINIFY_HTML', true),
        'optimize_images' => env('CMS_OPTIMIZE_IMAGES', true),
        'lazy_load' => env('CMS_LAZY_LOAD', true),
        'preload_critical' => env('CMS_PRELOAD_CRITICAL', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Component Defaults
    |--------------------------------------------------------------------------
    |
    | Valores por defecto para componentes
    |
    */

    'components' => [
        'info_card' => [
            'bg_color' => '#22c55e',
            'text_color' => '#ffffff',
            'background_color' => '#f3f4f6',
        ],
        
        'landing' => [
            'max_components_per_page' => 50,
            'allowed_types' => [
                'section', 'image', 'video', 'youtube', 'sena-tv', 'slider',
                'menu', 'info', 'desplegable', 'niveles', 'separator',
                'login', 'info-card', 'video-section', 'campesena-desplegable'
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    |
    | Configuraciones de seguridad
    |
    */

    'security' => [
        'max_upload_size' => env('CMS_MAX_UPLOAD_SIZE', 10240), // KB
        'allowed_file_types' => ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'pdf'],
        'sanitize_html' => env('CMS_SANITIZE_HTML', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Registration Settings
    |--------------------------------------------------------------------------
    |
    | Configuraciones para el registro de usuarios
    |
    */

    'admin_registration_password' => env('CMS_ADMIN_REGISTRATION_PASSWORD', 'admin123'),

]; 