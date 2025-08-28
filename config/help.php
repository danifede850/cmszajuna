<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Textos de Ayuda del Sistema
    |--------------------------------------------------------------------------
    |
    | Aquí se definen todos los textos de ayuda que aparecerán en los tooltips
    | del sistema para explicar a los usuarios qué hace cada campo o elemento.
    |
    */

    'sections' => [
        'columns' => 'Define el número de columnas que tendrá esta sección. Puedes elegir entre 1 y 12 columnas.',
        'colspan' => 'Especifica cuántas columnas ocupará este elemento en la grilla principal. Útil para controlar el ancho del elemento.',
        'show_section_bg' => 'Activa esta opción para mostrar un fondo personalizado en la sección, permitiendo destacarla visualmente.',
        'section_bg_color' => 'Color de fondo de la sección. Puedes usar el selector de color o escribir un código hexadecimal (ej: #f8f9fa).',
        'section_border_radius' => 'Define qué tan redondeadas serán las esquinas de la sección. Acepta valores en píxeles (ej: 12px).',
        'section_padding' => 'Espacio interno de la sección. Controla la distancia entre el borde y el contenido interno (ej: 20px).',
    ],

        'images' => [
        'src' => 'URL o ruta de la imagen que deseas mostrar.',
        'alt' => 'Texto alternativo para accesibilidad. Describe detalladamente la imagen para usuarios con discapacidades visuales y lectores de pantalla. Sé específico sobre el contenido, colores, personas, acciones y contexto de la imagen.',
        'redirect' => 'URL a la que se redirigirá al hacer clic en la imagen. Déjalo vacío si no quieres redirección.',
        'width' => 'Ancho personalizado de la imagen.',
        'height' => 'Alto personalizado de la imagen.',
        'use_custom_size' => 'Activa esta opción para usar dimensiones personalizadas en lugar del tamaño original.',
        'show_title' => 'Activa esta opción para mostrar un título debajo de la imagen.',
        'image_title' => 'Texto que aparecerá como título debajo de la imagen cuando esté activada la opción de mostrar título.',
        'title_font_size' => 'Tamaño de la fuente del título. Puedes elegir desde muy pequeño hasta extra grande.',
        'title_font_weight' => 'Grosor de la fuente del título. Desde normal hasta negrita.',
        'title_text_align' => 'Alineación del texto del título: izquierda, centro o derecha.',
        'title_color' => 'Color del texto del título. Usa el selector de color para personalizar.',
        'title_background_color' => 'Color de fondo del título. Útil para crear contraste o efectos visuales.',
        'title_padding' => 'Espaciado interno alrededor del texto del título.',
        'title_border_radius' => 'Redondeo de las esquinas del contenedor del título.',
        'title_shadow' => 'Agrega una sombra sutil al texto del título para mejor legibilidad.',
    ],

    'videos' => [
        'src' => 'URL del video que deseas reproducir.',
        'title' => 'Título opcional que aparecerá superpuesto en el video.',
        'background' => 'Color de fondo del reproductor de video.',
    ],

 

    'menus' => [
        'items' => 'Lista de elementos que aparecerán en el menú de navegación.',
        'hover_color' => 'Color que aparecerá cuando el usuario pase el cursor sobre los elementos del menú.',
    ],

    'separators' => [
        'text' => 'Texto que aparecerá en el separador para dividir secciones de contenido.',
        'text_align' => 'Alineación del texto del separador: izquierda, centro o derecha.',
        'show_icon' => 'Mostrar un icono junto al texto del separador.',
        'separator_icon' => 'Icono que acompañará al texto del separador.',
    ],

    'sliders' => [
        'slides' => 'Lista de imágenes que se mostrarán en el carrusel rotativo.',
        'autoplay' => 'Reproducción automática del carrusel.',
        'interval' => 'Tiempo en segundos entre cada cambio de imagen.',
    ],

    'forms' => [
        'label' => 'Etiqueta descriptiva que aparecerá encima del campo.',
        'placeholder' => 'Texto de ejemplo que aparece dentro del campo cuando está vacío.',
        'required' => 'Campo obligatorio que debe ser completado.',
        'validation' => 'Reglas de validación que debe cumplir el contenido del campo.',
    ],

    'forms' => [
        'label' => 'Etiqueta descriptiva que aparecerá encima del campo.',
        'placeholder' => 'Texto de ejemplo que aparece dentro del campo cuando está vacío.',
        'required' => 'Campo obligatorio que debe ser completado.',
        'validation' => 'Reglas de validación que debe cumplir el contenido del campo.',
        'description' => 'Descripción adicional que ayuda al usuario a entender el propósito del campo.',
    ],

    'animations' => [
        'has_animation' => 'Activa transiciones suaves para mejorar la experiencia visual.',
        'animation_type' => 'Tipo de propiedad CSS que se animará (margin, transform, opacity, scale).',
        'animation_duration' => 'Tiempo que toma completar la animación.',
        'animation_delay' => 'Tiempo de espera antes de iniciar la animación.',
    ],

    'layout' => [
        'responsive' => 'El elemento se adapta automáticamente a diferentes tamaños de pantalla.',
        'grid_system' => 'Sistema de 12 columnas para organizar el contenido de manera flexible.',
        'breakpoints' => 'Puntos de quiebre donde el diseño cambia para adaptarse a la pantalla.',
    ],

    'editor' => [
        'preview' => 'Vista previa de cómo se verá el elemento en la página final.',
        'properties' => 'Panel donde puedes modificar las características del elemento seleccionado.',
        'structure' => 'Organización jerárquica de todos los elementos en la página.',
        'save_page' => 'Guarda todos los cambios realizados en la página actual.',
    ],

    'accessibility' => [
        'alt_text' => 'Descripción de imagen para usuarios con discapacidades visuales y lectores de pantalla.',
        'aria_label' => 'Etiqueta invisible que describe la función del elemento para tecnologías asistivas.',
        'keyboard_navigation' => 'Posibilidad de usar el teclado para navegar por la interfaz.',
        'color_contrast' => 'Diferencia suficiente entre colores de texto y fondo para facilitar la lectura.',
    ],

    'performance' => [
        'lazy_loading' => 'Carga contenido solo cuando es necesario para mejorar la velocidad.',
        'optimization' => 'Técnicas para reducir el tiempo de carga y mejorar la experiencia del usuario.',
        'caching' => 'Almacenamiento temporal de datos para acelerar futuras cargas.',
    ],

    'general' => [
        'save_changes' => 'Guarda todas las modificaciones realizadas en este elemento.',
        'cancel' => 'Descarta los cambios y cierra el formulario de edición.',
        'delete' => 'Elimina permanentemente este elemento. Esta acción no se puede deshacer.',
        'move_up' => 'Mueve este elemento una posición hacia arriba en la página.',
        'move_down' => 'Mueve este elemento una posición hacia abajo en la página.',
        'edit' => 'Abre el formulario de edición para modificar las propiedades de este elemento.',
        'add_content' => 'Añade un nuevo elemento o sección a esta área.',
        'duplicate' => 'Crea una copia exacta de este elemento.',
        'visibility' => 'Controla si el elemento es visible o está oculto en la página.',
        'advanced_settings' => 'Opciones adicionales para usuarios experimentados.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Mensajes de Sistema
    |--------------------------------------------------------------------------
    |
    | Mensajes informativos y de error que aparecen en diferentes situaciones
    |
    */

    'messages' => [
        'no_help_available' => 'Ayuda no disponible para este elemento. Consulta la documentación.',
        'loading_help' => 'Cargando información de ayuda...',
        'help_error' => 'Error al cargar la ayuda. Inténtalo de nuevo.',
        'contact_support' => 'Si necesitas más ayuda, contacta al equipo de soporte técnico.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Atajos de Teclado
    |--------------------------------------------------------------------------
    |
    | Descripción de atajos de teclado disponibles en el sistema
    |
    */

    'shortcuts' => [
        'save' => 'Ctrl+S - Guardar cambios',
        'undo' => 'Ctrl+Z - Deshacer última acción',
        'redo' => 'Ctrl+Y - Rehacer acción',
        'copy' => 'Ctrl+C - Copiar elemento',
        'paste' => 'Ctrl+V - Pegar elemento',
        'delete' => 'Supr - Eliminar elemento seleccionado',
        'help' => 'F1 - Mostrar esta ayuda',
    ],

    /*
    |--------------------------------------------------------------------------
    | Modal Añadir Contenido
    |--------------------------------------------------------------------------
    |
    | Textos de ayuda para el modal de añadir contenido
    |
    */

    'add_content' => [
        'modal_title' => 'Selecciona qué tipo de contenido deseas agregar a tu página.',
        'section_tab' => 'Crea contenedores organizados en columnas para estructurar el diseño de tu página.',
        'elements_tab' => 'Añade componentes específicos como imágenes, videos, texto y otros elementos interactivos.',
        
        // Opciones de secciones
        'section_description' => 'Las secciones organizan el contenido en columnas, permitiendo un diseño estructurado y responsive.',
        'one_column' => 'Ideal para contenido principal, texto largo o elementos que necesitan ocupar todo el ancho disponible.',
        'two_columns' => 'Perfecto para comparaciones, contenido lado a lado o distribuir información equilibradamente.',
        'three_columns' => 'Excelente para mostrar características, servicios o contenido distribuido uniformemente.',
        'four_columns' => 'Útil para galerías, menús extensos o contenido que requiere múltiples divisiones.',
        
        // Elementos específicos
        'elements_description' => 'Cada elemento tiene una función específica y se puede configurar individualmente.',
        
        // Elementos multimedia
        'image' => 'Añade imágenes con opciones de redimensionado, enlaces y texto alternativo para accesibilidad.',
        'video' => 'Integra videos locales con controles personalizables y reproducción manual.',
        'youtube' => 'Inserta videos de YouTube de forma optimizada, responsive y con carga diferida.',
        'twitter' => 'Embebe contenido de Twitter (posts, hilos) de forma nativa en tu página.',
        
        // Elementos de navegación y estructura
        'separator' => 'Crea divisiones visuales entre secciones con líneas, iconos personalizados o texto.',
        'menu' => 'Genera menús de navegación personalizables con múltiples niveles y estilos.',
        'slider' => 'Carrusel de imágenes o contenido con transiciones automáticas y controles manuales.',
        
        // Elementos funcionales
        'login' => 'Formulario de inicio de sesión integrado con el sistema de autenticación.',
        'niveles' => 'Sistema de niveles jerárquicos para organizar contenido por categorías o dificultad.',
        'niveles_pdf_button_color' => 'Color de fondo del botón "Ver PDF" en los niveles.',
        'niveles_pdf_text_color' => 'Color del texto del botón "Ver PDF" en los niveles.',
        'niveles_inscripcion_button_color' => 'Color de fondo del botón "Inscríbete" en los niveles.',
        'niveles_inscripcion_text_color' => 'Color del texto del botón "Inscríbete" en los niveles.',
        'niveles_nombre_background_color' => 'Color de fondo para el nombre del nivel cuando no hay imagen.',
        'niveles_nombre_text_color' => 'Color del texto del nombre del nivel.',
        'desplegable' => 'Contenido colapsable que se puede expandir/contraer para ahorrar espacio.',
        
        // Elementos informativos
        'info' => 'Bloques informativos destacados con iconos, colores y descripciones llamativas.',
        'manuales-usuario' => 'Documentación organizada en pestañas para guías de usuario y manuales.',
        'playlist-videos' => 'Colección organizada de videos con filtros por tipo de usuario o categoría.',
        'campesena-desplegable' => 'Componente especializado con iconos y descripciones expandibles.',
        'info-card' => 'Tarjetas informativas con números, títulos, descripciones y colores personalizables.',
        'video-section' => 'Sección completa con video, botones interactivos y texto explicativo.',
        'card' => 'Tarjetas simples con imagen y descripción para mostrar contenido resumido.',
        'icon-text' => 'Combina iconos con texto descriptivo en diseños atractivos y funcionales.',
    ],
]; 