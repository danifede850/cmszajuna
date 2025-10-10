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
        'sena-tv' => 'Embebe contenido educativo de SENA TV con diseño especializado y branding oficial.',
        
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

    'cards' => [
        'description' => 'Texto que aparecerá en la tarjeta. Puede incluir información descriptiva del contenido.',
        'text_size' => 'Tamaño de la fuente del texto. Elige desde extra pequeño hasta súper grande según la importancia.',
        'text_align' => 'Alineación del texto dentro de la tarjeta: izquierda, centrado, derecha o justificado.',
        'text_weight' => 'Grosor de la fuente: desde normal hasta negrilla para dar énfasis al contenido.',
        'text_style' => 'Estilo del texto: normal o cursiva para dar personalidad al diseño.',
        'text_color' => 'Color del texto. Usa el selector de color o introduce un código hexadecimal.',
        'image' => 'Imagen principal de la tarjeta. Se mostrará en la parte superior.',
        'image_height' => 'Altura de la imagen: automática, pequeña, mediana, grande o pantalla completa.',
        'image_object_fit' => 'Cómo se ajusta la imagen: contener (mantiene proporciones), cubrir (llena el espacio) o llenar (estira).',
        'image_url' => 'URL a la que redirigirá cuando se haga clic en la imagen. Opcional.',
    ],

    'youtube' => [
        'src' => 'URL del video de YouTube. Puedes usar la URL completa o solo el ID del video.',
        'alt' => 'Descripción del video para accesibilidad. Explica de qué trata el contenido del video.',
        'autoplay' => 'Reproducir automáticamente cuando se carga la página. Nota: algunos navegadores bloquean la reproducción automática.',
        'controls' => 'Mostrar los controles de reproducción del video (play, pausa, volumen, etc.).',
        'loop' => 'Repetir el video automáticamente cuando termine.',
        'mute' => 'Silenciar el video por defecto. Útil cuando se usa reproducción automática.',
    ],

    'video' => [
        'src' => 'URL del archivo de video local o externo. Soporta formatos MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V.',
        'title' => 'Título del video que se mostrará al usuario.',
        'altText' => 'Descripción del video para accesibilidad. Explica de qué trata el contenido del video.',
        'autoplay' => 'Reproducir automáticamente cuando se carga la página. Nota: algunos navegadores bloquean la reproducción automática. Se aplica muted automáticamente para mejor compatibilidad.',
        'backgroundColor' => 'Color de fondo del contenedor del video. Útil para videos que no llenan completamente el espacio.',
        'showTitle' => 'Mostrar u ocultar el título del video.',
        'titlePosition' => 'Posición del título: arriba o abajo del video.',
        'useCustomSize' => 'Activar tamaño personalizado para el video en lugar del tamaño automático.',
        'width' => 'Ancho personalizado del video cuando useCustomSize está activado.',
        'height' => 'Altura personalizada del video cuando useCustomSize está activado.',
        'widthUnit' => 'Unidad de medida para el ancho: px, %, rem, em, vw, vh.',
        'heightUnit' => 'Unidad de medida para la altura: px, %, rem, em, vw, vh.',
    ],

    'sena-tv' => [
        'src' => 'URL del programa de SENA TV en YouTube. Acepta formatos: youtube.com/watch?v=ID, youtu.be/ID o youtube.com/embed/ID',
        'title' => 'Título del programa educativo de SENA TV.',
        'description' => 'Descripción del contenido educativo que se presenta en el programa.',
        'videoType' => 'Tipo de fuente: YouTube para videos en línea o Local para archivos subidos.',
        'showEpisodes' => 'Mostrar u ocultar la lista de episodios debajo del video principal.',
        'episodes' => 'Lista de episodios con título, descripción, URL y duración de cada programa.',
        'theme' => 'El componente incluye branding oficial de SENA TV con colores institucionales y lista de episodios.',
        'upload_video' => 'Sube un archivo de video local desde tu computadora. Formatos: MP4, WebM, OGG, AVI, MOV, WMV, FLV, M4V.',
        'episode_title' => 'Título del episodio individual.',
        'episode_description' => 'Descripción breve del contenido del episodio.',
        'episode_url' => 'URL del episodio (puede ser YouTube o archivo local).',
        'episode_duration' => 'Duración del episodio (ej: 25:30).',
        'episode_date' => 'Fecha de publicación o emisión del episodio.',
    ],


    'sliders' => [
        'slides' => 'Lista de imágenes que conformarán el carrusel. Puedes agregar, eliminar y reordenar.',
        'autoplay' => 'Reproducción automática del carrusel. Las imágenes cambiarán sin intervención del usuario.',
        'interval' => 'Tiempo en milisegundos entre cada cambio de imagen (ej: 3000 = 3 segundos).',
        'show_indicators' => 'Mostrar puntos indicadores en la parte inferior para navegar entre imágenes.',
        'show_arrows' => 'Mostrar flechas de navegación a los lados para cambiar manualmente las imágenes.',
    ],

    'menus' => [
        'items' => 'Lista de elementos del menú. Cada item puede tener texto, enlace y subitems.',
        'item_text' => 'Texto que aparecerá en el elemento del menú.',
        'item_url' => 'URL a la que redirige cuando se hace clic en el elemento del menú.',
        'item_target' => 'Dónde abrir el enlace: misma ventana (_self) o nueva ventana (_blank).',
        'hover_color' => 'Color que aparecerá cuando el usuario pase el cursor sobre los elementos.',
        'bar_color' => 'Color de fondo de la barra de texto del menú.',
        'circle_color' => 'Color de fondo del círculo que contiene el icono.',
        'background_color' => 'Color de fondo del menú completo.',
        'text_color' => 'Color del texto de los elementos del menú.',
    ],

    'info' => [
        'title' => 'Título principal del bloque informativo.',
        'description' => 'Descripción o contenido del bloque informativo.',
        'element_text' => 'Texto descriptivo que acompañará a la imagen o icono del elemento.',
        'element_image' => 'Imagen representativa del elemento. Puedes usar una imagen personalizada o un icono Zajuna.',
        'icon' => 'Icono que acompañará al contenido para hacerlo más visual.',
        'background_color' => 'Color de fondo del bloque informativo.',
        'text_color' => 'Color del texto del contenido.',
        'border_color' => 'Color del borde del bloque (opcional).',
    ],

    'icon_text' => [
        'description' => 'Texto descriptivo que acompañará al icono.',
        'text_color' => 'Color del texto descriptivo.',
        'image' => 'Imagen personalizada que se usará en lugar del icono.',
        'zajuna_icon' => 'Icono de la librería Zajuna Icons.',
        'use_zajuna_icon' => 'Usar un icono de la librería Zajuna en lugar de imagen.',
        'visual_type' => 'Selecciona si usarás una imagen personalizada o un icono de Zajuna.',
    ],

    'desplegables' => [
        'items' => 'Lista de elementos desplegables con título y contenido.',
        'item_title' => 'Título del elemento desplegable que siempre será visible.',
        'item_content' => 'Contenido que se mostrará cuando se expanda el elemento.',
        'default_open' => 'Si el elemento debe estar abierto por defecto.',
        'accordion_mode' => 'Solo permitir un elemento abierto a la vez.',
        'tipo_formacion' => 'Tipo de formación ofrecida: Tecnólogo o Técnico.',
        'especializacion' => 'Nombre personalizado de la especialización si aplica (opcional).',
        'duracion' => 'Duración total del programa educativo.',
        'modalidad' => 'Modalidad de estudio: presencial, virtual, mixta, etc.',
        'nivel_academico' => 'Nivel académico requerido o que se obtiene.',
        'codigo_programa' => 'Código identificador del programa en el sistema.',
        'requisitos' => 'Requisitos necesarios para inscribirse al programa.',
        'objetivos' => 'Objetivos de aprendizaje y competencias que se desarrollarán.',
        'info_url' => 'URL con información adicional o página oficial del programa.',
        'hover_bg_color' => 'Color de fondo que aparece al pasar el mouse sobre el elemento.',
        'hover_text_color' => 'Color del texto al pasar el mouse sobre el elemento.',
        'hover_border_color' => 'Color del borde al pasar el mouse sobre el elemento.',
        'show_offer_button' => 'Mostrar u ocultar el botón de oferta educativa.',
        'visibility' => 'Controla si el elemento es visible o está oculto.',
    ],

    'video_section' => [
        'button_text' => 'Texto que aparecerá en el botón de acción.',
        'button_color' => 'Color de fondo del botón.',
        'button_text_color' => 'Color del texto del botón.',
        'video_url' => 'URL del video que se reproducirá.',
        'video_title' => 'Título del video que aparecerá como encabezado.',
        'video_position' => 'Posición del video: izquierda o derecha del contenido de texto.',
        'paragraphs' => 'Párrafos de texto explicativo que acompañarán al video.',
        'additional_text' => 'Texto adicional que aparecerá al final.',
        'video_file' => 'Subir un archivo de video desde tu computadora.',
        'text_color' => 'Color del texto principal del contenido.',
        'font_family' => 'Tipo de letra o fuente tipográfica del texto.',
        'text_align' => 'Alineación del texto: izquierda, centro, derecha o justificado.',
        'font_weight' => 'Grosor de la fuente del texto.',
        'line_height' => 'Altura de línea entre párrafos para mejor legibilidad.',
        'additional_text_color' => 'Color del texto adicional al final del contenido.',
    ],

    'playlist_videos' => [
        'videos' => 'Lista de videos organizados por categorías o tipos de usuario.',
        'component_title' => 'Título principal del componente de lista de reproducción que se mostrará al público.',
        'default_category' => 'Categoría que se mostrará por defecto cuando se cargue la lista. Si está vacía, se mostrarán todos los videos.',
        'user_type' => 'Tipo de usuario para filtrar los videos relevantes.',
        'available_user_types' => 'Tipos de usuario disponibles para el filtrado.',
        'video_title' => 'Título descriptivo del video que aparecerá en la lista.',
        'video_url' => 'URL completa del video de YouTube (ej: https://www.youtube.com/watch?v=...).',
        'video_description' => 'Descripción breve del contenido del video para orientar al usuario.',
        'video_category' => 'Categoría opcional para organizar videos por tipo de usuario. Los videos pueden funcionar sin categoría.',
    ],

    'manuales_usuario' => [
        'tabs' => 'Pestañas organizadas con diferentes tipos de manuales.',
        'tab_title' => 'Título de la pestaña del manual (ej: Instructor, Aprendiz, Administrador).',
        'tab_content' => 'Contenido de la pestaña (documentos, enlaces, etc.).',
        'document_title' => 'Título del documento o manual.',
        'document_url' => 'Enlace al documento o manual.',
        'document_type' => 'Tipo de documento (PDF, Word, etc.).',
        'tab_image' => 'Imagen representativa del manual. Se mostrará como portada de la pestaña.',
        'tab_pdf' => 'Archivo PDF del manual que se podrá ver o descargar. Si está configurado, aparecerá un botón "Ver PDF".',
    ],

    'info_cards' => [
        'number' => 'Número que aparecerá destacado en la tarjeta.',
        'title' => 'Título principal de la tarjeta informativa.',
        'description' => 'Descripción detallada del contenido de la tarjeta.',
        'bg_color' => 'Color de fondo del número destacado.',
        'text_color' => 'Color del texto del número.',
        'background_color' => 'Color de fondo general de la tarjeta.',
        'circle_content' => 'Elige si mostrar un número o un icono en el círculo destacado.',
        'title_size' => 'Tamaño de la fuente del título.',
        'title_weight' => 'Grosor de la fuente del título: normal, medio, semi-negrita o negrita.',
        'title_align' => 'Alineación del título: izquierda, centro, derecha o justificado.',
        'title_style' => 'Estilo del título: normal o cursiva.',
        'title_decoration' => 'Decoración del texto: ninguna, subrayado o tachado.',
        'title_color' => 'Color del texto del título.',
        'title_url' => 'URL a la que redirigirá el título si se hace clic (opcional).',
        'title_target' => 'Abrir enlace en la misma pestaña o en nueva ventana.',
        'description_size' => 'Tamaño de la fuente de la descripción.',
        'description_weight' => 'Grosor de la fuente de la descripción.',
        'description_align' => 'Alineación de la descripción.',
        'description_style' => 'Estilo de la descripción: normal o cursiva.',
        'description_line_height' => 'Altura de línea para mejorar la legibilidad.',
        'description_color' => 'Color del texto de la descripción.',
        'description_url' => 'URL a la que redirigirá la descripción (opcional).',
        'description_target' => 'Abrir enlace en la misma pestaña o en nueva ventana.',
    ],

    'campesena_desplegable' => [
        'general_title' => 'Título general que aparecerá en la parte superior del componente (ej: Catálogo 2024).',
        'title_background_color' => 'Color de fondo del título principal que se muestra arriba.',
        'icon_background_color' => 'Color de fondo del círculo que contiene el icono de cada desplegable.',
        'bar_background_color' => 'Color de fondo de la barra principal donde aparece el título del desplegable.',
        'desplegable_title' => 'Título del desplegable que aparecerá en la barra principal (ej: Ambiental, Salud).',
        'element_name' => 'Nombre del elemento o programa dentro del desplegable.',
        'info_programa_url' => 'URL del enlace "Info. Programa". Aparecerá un botón si está configurada.',
        'ver_video_url' => 'URL del enlace "Ver Video". Aparecerá un botón si está configurada.',
        'descargar_app_url' => 'URL del enlace "Descargar APP". Aparecerá un botón si está configurada.',
        'cartilla_url' => 'URL del enlace "Cartilla". Aparecerá un botón si está configurada.',
    ],

    'niveles' => [
        'name' => 'Nombre del nivel educativo (ej: Nivel Básico, Nivel Intermedio, Nivel Avanzado).',
        'description' => 'Descripción detallada del contenido y objetivos del nivel.',
        'pdf_url' => 'URL del archivo PDF con información detallada del nivel. El botón "Ver PDF" estará deshabilitado si está vacío.',
        'inscripcion_url' => 'URL de inscripción al nivel. El botón "Inscríbete" estará deshabilitado si está vacío.',
        'image' => 'Imagen representativa del nivel. Si no se carga, se mostrará el nombre con color de fondo.',
        'pdf_button_color' => 'Color de fondo del botón "Ver PDF".',
        'pdf_text_color' => 'Color del texto del botón "Ver PDF".',
        'inscripcion_button_color' => 'Color de fondo del botón "Inscríbete".',
        'inscripcion_text_color' => 'Color del texto del botón "Inscríbete".',
        'nombre_background_color' => 'Color de fondo cuando se muestra el nombre en lugar de imagen.',
        'nombre_text_color' => 'Color del texto del nombre del nivel.',
    ],
]; 