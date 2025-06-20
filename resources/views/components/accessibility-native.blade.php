<!-- Botón de Accesibilidad Nativo -->
<div class="accesibilidad">
    <button class="accesibilidad__inicio" id="toggle-inicio">
    </button>

    <div class="accesibilidad__buttons" id="toggle-buttons">
        <div class="accesibilidad__inicio-1">
            <span style="color: white; font-weight: bold; font-size: 14px;">Accesibilidad</span>
        </div>

        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-zoom-in">
                <div class="icono-contenedor">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        <path d="M7 14h2v2H7v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2z"/>
                    </svg>
                    <span class="letra-muestra">A+</span>
                </div>
                <div class="accesibilidad__boton--text">Aumentar<br>Letra</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-zoom-out">
                <div class="icono-contenedor">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        <path d="M9 14h6v2H9v-2z"/>
                    </svg>
                    <span class="letra-muestra">A-</span>
                </div>
                <div class="accesibilidad__boton--text">Disminuir<br>Letra</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-contrast-propio">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M12 18C8.69 18 6 15.31 6 12S8.69 6 12 6V18Z"/>
                        <path d="M12 2C6.48 2 2 6.48 2 12S6.48 22 12 22S22 17.52 22 12S17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12S7.59 4 12 4S20 7.59 20 12S16.41 20 12 20Z"/>
                        <circle cx="8" cy="8" r="1.5"/>
                        <circle cx="16" cy="8" r="1.5"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Contraste</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-dislexia">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.89 22 5.99 22H18C19.1 22 20 21.1 20 20V8L14 2ZM18 20H6V4H13V9H18V20Z"/>
                        <path d="M8 12H16V14H8V12Z"/>
                        <path d="M8 16H13V18H8V16Z"/>
                        <path d="M8 8H12V10H8V8Z"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Dislexia</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-lector">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M12 14C9.79 14 8 15.79 8 18V22H16V18C16 15.79 14.21 14 12 14ZM12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2Z"/>
                        <path d="M21 9V7L15 5.5C14.8 5.4 14.6 5.4 14.4 5.5L12 6.5L9.6 5.5C9.4 5.4 9.2 5.4 9 5.5L3 7V9L9 7.5L12 8.5L15 7.5L21 9Z"/>
                        <path d="M6 10H18V12H6V10Z"/>
                        <path d="M9 12H15V13H9V12Z"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Lector</div>
            </button>
            <div id="mensaje-voz" class="mensaje-voz" style="display:none;">
                <div class="mensaje-text">Este es un lector de pantalla para personas con discapacidad visual.
                    <div class="list_false-acc">&nbsp;</div>
                </div>
            </div>
        </div>
        
        <div class="accesibilidad__container">
            <div class="contraste_buttons" id="toggle-contraste-buttons">
                <button class="contrast_types" title="Alto Contraste - Fondo negro con texto blanco y enlaces amarillos" aria-label="Alto contraste tipo A">
                    <p class="contrast_types-text">A</p>
                </button>
                <button class="contrast_types" title="Escala de Grises - Sin colores, solo blanco y negro con alto contraste" aria-label="Contraste en escala de grises tipo B">
                    <p class="contrast_types-text">B</p>
                </button>
                <button class="contrast_types" title="Modo Oscuro Invertido - Invierte todos los colores de la página" aria-label="Modo oscuro invertido tipo C">
                    <p class="contrast_types-text">C</p>
                </button>
            </div>
            <button class="accesibilidad__boton" id="toggle-contrast" title="Ver opciones de contraste para personas con daltonismo" aria-label="Opciones de contraste">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5S21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12S9.24 7 12 7S17 9.24 17 12S14.76 17 12 17Z"/>
                        <path d="M12 9C10.34 9 9 10.34 9 12S10.34 15 12 15S15 13.66 15 12S13.66 9 12 9Z"/>
                        <path d="M18 6H20V8H18V6Z"/>
                        <path d="M4 6H6V8H4V6Z"/>
                        <path d="M18 16H20V18H18V16Z"/>
                        <path d="M4 16H6V18H4V16Z"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Contraste</div>
            </button>
        </div>
        
        <div class="accesibilidad__container-rest">
            <button class="accesibilidad__boton" id="toggle-restore">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="white">
                    <path d="M12 5V1L7 6L12 11V7C15.31 7 18 9.69 18 13S15.31 19 12 19S6 16.31 6 13H4C4 17.42 7.58 21 12 21S20 17.42 20 13S16.42 5 12 5Z"/>
                    <path d="M10 15H14V17H10V15Z"/>
                    <path d="M10 9H14V11H10V9Z"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<style>
.accesibilidad {
    position: fixed;
    z-index: 3000;
    right: 0;
    top: 205px;
    gap: 4px;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}

.accesibilidad__inicio {
    background-color: #fbad20;
    padding: 10px;
    border-radius: 21px;
    border: none;
    cursor: pointer;
    display: flex;
    transition: background-color 0.25s ease-in-out;
}

.accesibilidad__buttons {
    display: grid;
    grid-template-columns: repeat(2,1fr);
    padding: 5px;
    background-color: #04324d;
    align-items: center;
    border-radius: 20px;
    transition: transform 0.25s ease-in-out;
    position: fixed;
    transform: translateX(100%);
    justify-content: space-between;
    justify-items: center;
    width: 180px;
    height: 440px;
}

.accesibilidad__inicio-1{
    grid-column: span 2;
    display: flex;
    justify-content: center;
}

.accesibilidad__buttons.visible {
    transform: translateX(0); 
}

.accesibilidad__boton {
    width: 50px;           
    height: 50px;  
    background-color: transparent;
    cursor: pointer;
    border: none;
    display: flex;
    flex-direction: column;
    transition: none;
    justify-content: center;
    align-items: center;
}

.icono-contenedor {
    background: white;
    padding: 8px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    width: 32px;
    height: 32px;
}

.letra-muestra {
    font-size: 12px;
    font-weight: bold;
    color: #04324d;
    margin-left: 2px;
}

.accesibilidad__boton--text {
    color: white;
    font-size: 13px;
    text-align: center;
    margin-top: 4px;
}

.contrast_types-text{
    color: #000000;
    font-size: 13px;
    margin: 0;
}

.contraste_buttons {
    position: absolute;
    right: 10px;
    z-index: -10;
    bottom: 170px;
    height: 32px;
    background-color: #04324d;
    padding: 5px;
    border-radius: 5px;
    overflow: hidden;
    display: flex;
    gap: 2px;
    opacity: 0;
    transform: translateY(100%);
    transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
}

.contrast_types{
    width: 20px;
    background-color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}

.contraste_buttons.visible {
    opacity: 1;
    transform: translateX(0);
}

.mensaje-voz {
    background-color: #ffd700;
    border-radius: 11px;
    position: absolute;
    top: 250px;
    left: -200px;
    z-index: 10;
    width: auto;
    max-width: 200px;
    display: none;
}

.mensaje-text {
    color: black;
    padding: 10px;
}

.mensaje-voz::after {
    content: "";
    position: absolute;
    top: 38%;
    left: 199px; 
    border-width: 10px;
    z-index: -10;
    border-style: solid;
    border-color: transparent transparent transparent #ffd700;
}

.list_false-acc{
    background-color: #39a900;
    border-radius: 0 0 9px 9px;
}

.accesibilidad__container-rest{
    grid-column: span 2;
    display: flex;
    justify-content: center;
}

/* Estilos para Fuente Apta para Dislexia */
.dyslexia-friendly {
    font-family: 'OpenDyslexic', sans-serif !important; poengo el contraste 
    letter-spacing: 0.2em !important;
    word-spacing: 0.2em !important;
    line-height: 1.6 !important;
}

/* Contraste básico - Fondo negro, barras verdes, texto blanco */
.contrast {
    background-color: #000000 !important;
    color: #ffffff !important;
}

.contrast img,
.contrast iframe,
.contrast video {
    /* Mantener imágenes sin inversión para mejor legibilidad */
}

/* Reglas específicas para contraste básico (puedes personalizar aquí) */
.contrast *:not(img):not(iframe):not(video) {
    /* Personaliza aquí si necesitas estilos específicos para el contraste básico */
}

/* Cambiar colores principales en contraste básico - Targeting específico */
.contrast header > div:first-child, /* Barra azul #3366cc del navbar */
.contrast header > div:nth-child(3), /* Barra azul marina #04324d del navbar */
.contrast footer > div:first-child, /* Primera sección del footer "Sector empleo" */
.contrast footer > div:nth-child(3) { /* Tercera sección del footer con ministerios */
    background-color: #39a900 !important; /* Barras verde SENA */
}

/* Backup: si las reglas anteriores no funcionan, forzar por clases */
.contrast .bg-\[#04324d\],
.contrast .bg-\[#3366cc\] {
    background-color: #39a900 !important;
}

.contrast [style*="color: #04324d"],
.contrast [style*="color:#04324d"],
.contrast .text-\[#04324d\] {
    color: #ffffff !important; /* Texto blanco */
}

.contrast svg[fill="#04324d"] {
    fill: #ffffff !important; /* Iconos blancos */
}

/* Forzar fondo negro solo en elementos estructurales principales */
.contrast body {
    background-color: #000000 !important;
    color: #ffffff !important;
}

/* Asegurar texto blanco solo en elementos de navegación y estructura */
.contrast header,
.contrast footer,
.contrast nav {
    color: #ffffff !important;
}

/* Excepciones para mantener colores específicos */
.contrast .bg-\[#04324d\],
.contrast .bg-\[#3366cc\],
.contrast [style*="background-color: #04324d"],
.contrast [style*="background-color:#04324d"],
.contrast [style*="background-color: #3366cc"],
.contrast [style*="background-color:#3366cc"] {
    color: #ffffff !important; /* Texto blanco en barras verdes */
}

/* Reglas específicas para componente de info */
.contrast .bg-white {
    background-color: #000000 !important; /* Fondo negro */
}

.contrast .text-zinc-800 {
    color: #ffffff !important; /* Texto blanco */
}

.contrast .border-red-900 {
    border-color: #ffffff !important; /* Bordes blancos */
}

/* Forzar cambio de color con máxima especificidad - Targeting directo a Tailwind */
.contrast [class~="bg-[#04324d]"],
.contrast .bg-\[#04324d\],
html .contrast [class~="bg-[#04324d]"],
html body .contrast [class~="bg-[#04324d]"],
html body div .contrast [class~="bg-[#04324d]"] {
    background-color: #39a900 !important; /* Barra verde SENA */
}

/* Regla nuclear - usar el selector de atributo más específico */
.contrast *[class*="bg-[#04324d]"] {
    background-color: #39a900 !important; /* Barra verde SENA */
}

/* Arreglar estados hover específicos en modo contraste - Solo el elemento tocado */
.contrast a:hover {
    color: #000000 !important; /* Texto negro solo para el enlace tocado */
}

.contrast button:hover {
    color: #000000 !important; /* Texto negro solo para el botón tocado */
}

/* Sobrescribir clases específicas de hover de Tailwind */
.contrast .hover\:text-\[#39a900\]:hover {
    color: #000000 !important; /* Forzar texto negro en hover específico */
}

.contrast a {
    /* Personaliza enlaces del contraste básico aquí */
}

.contrast button {
    /* Personaliza botones del contraste básico aquí */
}

/* Contraste A: Modo oscuro invertido personalizable */
.contrast-a {
    background-color: #000000 !important;
    color: #ffffff !important;
}

.contrast-a img,
.contrast-a iframe,
.contrast-a video {
    filter: invert(1) hue-rotate(180deg) !important;
}

/* Reglas específicas para contraste A (puedes personalizar aquí) */
.contrast-a *:not(img):not(iframe):not(video) {
    /* Personaliza aquí si necesitas estilos específicos para A */
}

.contrast-a header > div:first-child, /* Barra azul #3366cc del navbar */
.contrast-a header > div:nth-child(3), /* Barra azul marina #04324d del navbar */
.contrast-a footer > div:first-child, /* Primera sección del footer "Sector empleo" */
.contrast-a footer > div:nth-child(3) { /* Tercera sección del footer con ministerios */
    background-color: #96caff !important; /* Barras verde SENA */
}

/* Cambiar colores principales a verde en contraste A */
.contrast-a [style*="background-color: #04324d"],
.contrast-a [style*="background-color:#04324d"],
.contrast-a .bg-\[#04324d\] {
    background-color: #059669 !important;
}

.contrast-a [style*="color: #04324d"],
.contrast-a [style*="color:#04324d"],
.contrast-a .text-\[#04324d\] {
    color: #059669 !important;
}

.contrast-a svg[fill="#04324d"] {
    fill: #059669 !important;
}

.contrast-a a {
    /* Personaliza enlaces del contraste A aquí */
}

.contrast-a button {
    /* Personaliza botones del contraste A aquí */
}

/* Contraste B: Modo oscuro invertido personalizable */
.contrast-b {
    background-color:rgb(255, 255, 255) !important;
    color: #000000 !important;
}

.contrast-b img,
.contrast-b iframe,
.contrast-b video {
    filter: invert(1) hue-rotate(180deg) !important;
}

/* Reglas específicas para contraste B (puedes personalizar aquí) */
.contrast-b *:not(img):not(iframe):not(video) {
    /* Personaliza aquí si necesitas estilos específicos para B */
}

.contrast-b header > div:first-child, /* Barra azul #3366cc del navbar */
.contrast-b header > div:nth-child(3), /* Barra azul marina #04324d del navbar */
.contrast-b footer > div:first-child, /* Primera sección del footer "Sector empleo" */
.contrast-b footer > div:nth-child(3) { /* Tercera sección del footer con ministerios */
    background-color: #007bff !important; /* Barras verde SENA */
}

/* Cambiar colores principales a verde en contraste B */
.contrast-b [style*="background-color: #04324d"],
.contrast-b [style*="background-color:#04324d"],
.contrast-b .bg-\[#04324d\] {
    background-color:rgb(0, 26, 255) !important;
}

.contrast-b [style*="color: #04324d"],
.contrast-b [style*="color:#04324d"],
.contrast-b .text-\[#04324d\] {
    color:rgb(0, 0, 0) !important;
}

.contrast-b svg[fill="#04324d"] {
    fill: #059669 !important;
}

.contrast-b a {
    /* Personaliza enlaces del contraste B aquí */
}

.contrast-b button {
    /* Personaliza botones del contraste B aquí */
}

/* Contraste C: Modo oscuro invertido personalizable */
.contrast-c {
    
}

.contrast-c img,
.contrast-c iframe,
.contrast-c video {
    filter: invert(1) hue-rotate(180deg) !important;
}

/* Reglas específicas para contraste C (puedes personalizar aquí) */
.contrast-c *:not(img):not(iframe):not(video) {
    /* Personaliza aquí si necesitas estilos específicos para C */
}

.contrast-c header > div:first-child, /* Barra azul #3366cc del navbar */
.contrast-c header > div:nth-child(3), /* Barra azul marina #04324d del navbar */
.contrast-c footer > div:first-child, /* Primera sección del footer "Sector empleo" */
.contrast-c footer > div:nth-child(3) { /* Tercera sección del footer con ministerios */
    background-color: #ff6600 !important; /* Barras verde SENA */
}

/* Cambiar colores principales a verde en contraste C */
.contrast-c [style*="background-color: #04324d"],
.contrast-c [style*="background-color:#04324d"],
.contrast-c .bg-\[#04324d\] {
    background-color: #059669 !important;
}

.contrast-c [style*="color: #04324d"],
.contrast-c [style*="color:#04324d"],
.contrast-c .text-\[#04324d\] {
    color: #059669 !important;
}

.contrast-c svg[fill="#04324d"] {
    fill: #059669 !important;
}

.contrast-c a {
    /* Personaliza enlaces del contraste C aquí */
}

.contrast-c button {
    /* Personaliza botones del contraste C aquí */
}

/* Estilos adicionales para mejor legibilidad */
.contrast *:focus,
.contrast-a *:focus,
.contrast-b *:focus,
.contrast-c *:focus {
    outline: 3px solid #ffff00 !important;
    outline-offset: 2px !important;
}

/* Mejorar contraste en formularios */
.contrast input,
.contrast textarea,
.contrast select,
.contrast-a input,
.contrast-a textarea,
.contrast-a select,
.contrast-b input,
.contrast-b textarea,
.contrast-b select {
    background-color: #fff !important;
    color: #000 !important;
    border: 2px solid #000 !important;
}

.contrast-c input,
.contrast-c textarea,
.contrast-c select {
    filter: invert(1) hue-rotate(180deg) !important;
}

/* Todos los contrastes ahora usan el mismo filtro de inversión - no necesitamos reglas específicas */

/* Estilos para tooltips mejorados */
.contrast_types {
    position: relative;
}

.contrast_types:hover::after {
    content: attr(title);
    position: absolute;
    bottom: 120%;
    left: 50%;
    transform: translateX(-50%);
    background-color: #333;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    white-space: nowrap;
    z-index: 1000;
    opacity: 0;
    animation: tooltipFadeIn 0.3s ease-in-out forwards;
    max-width: 200px;
    white-space: normal;
    text-align: center;
    line-height: 1.3;
}

.contrast_types:hover::before {
    content: '';
    position: absolute;
    bottom: 110%;
    left: 50%;
    transform: translateX(-50%);
    border: 5px solid transparent;
    border-top-color: #333;
    z-index: 1000;
}

@keyframes tooltipFadeIn {
    from {
        opacity: 0;
        transform: translateX(-50%) translateY(5px);
    }
    to {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }
}

/* Indicadores visuales para botones activos */
.contrast_types.active {
    background-color: #fbad20 !important;
}

.contrast_types.active .contrast_types-text {
    color: #fff !important;
    font-weight: bold;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleInicioButton = document.getElementById('toggle-inicio');
    const toggleButtons = document.getElementById('toggle-buttons');
    const toggleContrastButton = document.getElementById('toggle-contrast');
    const toggleContrasteButtons = document.getElementById('toggle-contraste-buttons');
    const toggleZoomInButton = document.getElementById('toggle-zoom-in');
    const toggleZoomOutButton = document.getElementById('toggle-zoom-out');
    const toggleDislexiaButton = document.getElementById('toggle-dislexia');
    const toggleContrastPropioButton = document.getElementById('toggle-contrast-propio');
    const toggleLectorButton = document.getElementById('toggle-lector');
    const mensajeVoz = document.getElementById('mensaje-voz');
    const rootElement = document.documentElement;
    const contrastTypes = document.querySelectorAll('.contrast_types');

    // Mostrar/ocultar panel de botones de accesibilidad
    toggleInicioButton.addEventListener('click', () => {
        toggleButtons.classList.toggle('visible');
    });

    // Alternar contraste y mostrar opciones de contraste
    toggleContrastButton.addEventListener('click', () => {
        toggleContrasteButtons.classList.toggle('visible');
    });

    // Alternar contraste con el botón específico
    toggleContrastPropioButton.addEventListener('click', () => {
        const isContrastEnabled = rootElement.classList.toggle('contrast');
        applyImageContrast();
        localStorage.setItem('contrastSetting', isContrastEnabled ? 'contrast' : 'none');
    });

    // Asignar contrastes según la opción seleccionada (A, B, C)
    contrastTypes.forEach((button, index) => {
        button.addEventListener('click', () => {
            const contrastClasses = ['contrast-a', 'contrast-b', 'contrast-c'];
            const currentClass = contrastClasses[index];

            // Remover clase active de todos los botones
            contrastTypes.forEach(btn => btn.classList.remove('active'));

            if (rootElement.classList.contains(currentClass)) {
                // Si ya está activo, desactivar
                rootElement.classList.remove(currentClass);
                localStorage.setItem('contrastSetting', 'none');
            } else {
                // Activar el nuevo contraste
                rootElement.classList.remove(...contrastClasses);
                rootElement.classList.remove('contrast'); // También remover el contraste básico
                rootElement.classList.add(currentClass);
                button.classList.add('active');
                localStorage.setItem('contrastSetting', currentClass);
            }
            applyImageContrast();
            updateContrastButtons();
        });
    });

    // Función para actualizar el estado visual de los botones
    function updateContrastButtons() {
        contrastTypes.forEach((button, index) => {
            const contrastClasses = ['contrast-a', 'contrast-b', 'contrast-c'];
            const currentClass = contrastClasses[index];
            
            if (rootElement.classList.contains(currentClass)) {
                button.classList.add('active');
            } else {
                button.classList.remove('active');
            }
        });
    }

    // Función mejorada para aplicar el contraste a medios
    function applyImageContrast() {
        const images = document.querySelectorAll('img, iframe, video, canvas, svg');
        
        images.forEach(img => {
            // Limpiar filtros anteriores
            img.style.filter = '';
            
            if (rootElement.classList.contains('contrast')) {
                // Contraste básico: mantener colores pero aumentar contraste
                img.style.filter = 'contrast(150%) brightness(1.2)';
            } else if (rootElement.classList.contains('contrast-a')) {
                // Contraste A: alto contraste manteniendo algo de color
                img.style.filter = 'contrast(200%) brightness(1.3) saturate(0.8)';
            } else if (rootElement.classList.contains('contrast-b')) {
                // Contraste B: escala de grises con alto contraste
                img.style.filter = 'grayscale(100%) contrast(180%) brightness(1.2)';
            } else if (rootElement.classList.contains('contrast-c')) {
                // Contraste C: invertido (se aplica automáticamente por CSS)
                // No necesita filtro adicional ya que se maneja por CSS
                img.style.filter = '';
            }
        });
    }

    // Alternar fuente apta para dislexia
    toggleDislexiaButton.addEventListener('click', () => {
        rootElement.classList.toggle('dyslexia-friendly');
        const isDyslexiaFriendly = rootElement.classList.contains('dyslexia-friendly');
        localStorage.setItem('dyslexiaSetting', isDyslexiaFriendly);
        
        if (isDyslexiaFriendly) {
            document.body.style.fontFamily = "'OpenDyslexic', sans-serif";
            document.body.style.letterSpacing = '0.1em';
            document.body.style.wordSpacing = '0.15em';
            document.body.style.lineHeight = '1.6';
        } else {
            document.body.style.fontFamily = '';
            document.body.style.letterSpacing = '';
            document.body.style.wordSpacing = '';
            document.body.style.lineHeight = '';
        }
    });

    // Variables para el control de tamaño de fuente
    let currentFontScale = 100; // Porcentaje base
    
    // Cargar tamaño de fuente desde localStorage
    const storedFontScale = localStorage.getItem('fontScale');
    if (storedFontScale) {
        currentFontScale = parseInt(storedFontScale);
        applyFontScale(currentFontScale);
    }

    // Función para aplicar el escalado de fuente
    function applyFontScale(scale) {
        // Aplicar al elemento raíz usando CSS custom property
        document.documentElement.style.setProperty('--accessibility-font-scale', scale / 100);
        
        // También aplicar directamente para compatibilidad
        document.body.style.fontSize = (scale / 100) + 'rem';
        
        // Aplicar a elementos específicos que necesiten escalado
        const textElements = document.querySelectorAll('p, span, a, button, input, textarea, label, h1, h2, h3, h4, h5, h6, li, td, th');
        textElements.forEach(element => {
            if (!element.hasAttribute('data-accessibility-font-applied')) {
                const originalSize = window.getComputedStyle(element).fontSize;
                const numericSize = parseFloat(originalSize);
                element.style.fontSize = (numericSize * (scale / 100)) + 'px';
                element.setAttribute('data-accessibility-font-applied', 'true');
            } else {
                // Recalcular basado en el tamaño original
                const originalSize = element.getAttribute('data-original-font-size') || window.getComputedStyle(element).fontSize;
                if (!element.getAttribute('data-original-font-size')) {
                    element.setAttribute('data-original-font-size', originalSize);
                }
                const numericSize = parseFloat(originalSize);
                element.style.fontSize = (numericSize * (scale / 100)) + 'px';
            }
        });
        
        console.log(`Tamaño de fuente ajustado a: ${scale}%`);
    }

    // Aumentar tamaño de fuente
    toggleZoomInButton.addEventListener('click', () => {
        if (currentFontScale < 150) { // Límite máximo 150%
            currentFontScale += 10; // Incremento de 10%
            applyFontScale(currentFontScale);
            localStorage.setItem('fontScale', currentFontScale);
        }
    });

    // Disminuir tamaño de fuente
    toggleZoomOutButton.addEventListener('click', () => {
        if (currentFontScale > 80) { // Límite mínimo 80%
            currentFontScale -= 10; // Decremento de 10%
            applyFontScale(currentFontScale);
            localStorage.setItem('fontScale', currentFontScale);
        }
    });

    // Función para mostrar feedback visual del tamaño de fuente
    function showFontSizeFeedback(message) {
        // Remover feedback anterior si existe
        const existingFeedback = document.querySelector('.font-size-feedback');
        if (existingFeedback) {
            existingFeedback.remove();
        }

        // Crear nuevo feedback
        const feedback = document.createElement('div');
        feedback.className = 'font-size-feedback';
        feedback.textContent = message;
        feedback.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #04324d;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            z-index: 9999;
            font-size: 16px;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            animation: fadeInOut 2s ease-in-out;
        `;

        // Agregar animación CSS si no existe
        if (!document.querySelector('#font-feedback-styles')) {
            const style = document.createElement('style');
            style.id = 'font-feedback-styles';
            style.textContent = `
                @keyframes fadeInOut {
                    0% { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
                    20% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
                    80% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
                    100% { opacity: 0; transform: translate(-50%, -50%) scale(0.8); }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(feedback);

        // Remover después de 2 segundos
        setTimeout(() => {
            if (feedback.parentNode) {
                feedback.remove();
            }
        }, 2000);
    }

    // Mostrar mensaje al pasar el cursor
    toggleLectorButton.addEventListener('mouseover', () => {
        mensajeVoz.style.display = 'block';
    });

    // Ocultar mensaje al quitar el cursor
    toggleLectorButton.addEventListener('mouseout', () => {
        mensajeVoz.style.display = 'none';
    });

    // Lector de pantalla
    toggleLectorButton.addEventListener('click', () => {
        if ('speechSynthesis' in window) {
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
            }

            const mensaje = new SpeechSynthesisUtterance('Bienvenido. Este es un lector de pantalla diseñado para personas con discapacidad visual. Si estás en Windows, puedes activar el Narrador presionando Control más Windows más Enter. Usa las flechas para moverte entre secciones y enlaces.');
            mensaje.lang = 'es-ES';
            mensaje.rate = 1;
            mensaje.pitch = 1;

            window.speechSynthesis.speak(mensaje);
        } else {
            console.log('El navegador no soporta la API de síntesis de voz.');
        }
    });

    // Función para restaurar la página a su estado original
    function restaurarAccesibilidad() {
        rootElement.classList.remove('contrast', 'contrast-a', 'contrast-b', 'contrast-c', 'dyslexia-friendly');
        
        const images = document.querySelectorAll('iframe, img');
        images.forEach(img => {
            img.style.filter = 'none';
        });

        // Restaurar fuentes
        document.body.style.fontFamily = '';
        document.body.style.letterSpacing = '';
        document.body.style.wordSpacing = '';
        document.body.style.lineHeight = '';
        document.body.style.fontSize = '';
        document.documentElement.style.fontSize = '';
        document.documentElement.style.removeProperty('--accessibility-font-scale');

        // Restaurar tamaños de fuente de todos los elementos
        const textElements = document.querySelectorAll('[data-accessibility-font-applied]');
        textElements.forEach(element => {
            const originalSize = element.getAttribute('data-original-font-size');
            if (originalSize) {
                element.style.fontSize = originalSize;
            } else {
                element.style.fontSize = '';
            }
            element.removeAttribute('data-accessibility-font-applied');
            element.removeAttribute('data-original-font-size');
        });

        // Restaurar variable de escalado
        currentFontScale = 100;

        // Limpiar estados visuales de botones
        contrastTypes.forEach(btn => btn.classList.remove('active'));

        // Limpiar localStorage
        localStorage.removeItem('contrastSetting');
        localStorage.removeItem('dyslexiaSetting');
        localStorage.removeItem('fontSize'); // Mantener por compatibilidad
        localStorage.removeItem('fontScale'); // Nueva implementación

        toggleButtons.classList.remove('visible');
        toggleContrasteButtons.classList.remove('visible');
    }

    // Botón de restauración
    const toggleRestoreButton = document.getElementById('toggle-restore');
    toggleRestoreButton.addEventListener('click', restaurarAccesibilidad);

    // Cargar configuraciones desde localStorage al iniciar
    const storedContrast = localStorage.getItem('contrastSetting');
    const storedDyslexia = localStorage.getItem('dyslexiaSetting');
    
    // Migrar fontSize antigua a fontScale nueva si existe
    const oldFontSize = localStorage.getItem('fontSize');
    if (oldFontSize && !localStorage.getItem('fontScale')) {
        // Convertir px a porcentaje aproximado (asumiendo base de 16px)
        const baseSize = 16;
        const percentage = Math.round((parseFloat(oldFontSize) / baseSize) * 100);
        localStorage.setItem('fontScale', percentage);
        localStorage.removeItem('fontSize');
    }

    if (storedContrast && storedContrast !== 'none') {
        rootElement.classList.add(storedContrast);
        applyImageContrast();
        updateContrastButtons(); // Actualizar estado visual de botones
    }

    if (storedDyslexia === 'true') {
        rootElement.classList.add('dyslexia-friendly');
        document.body.style.fontFamily = "'OpenDyslexic', sans-serif";
        document.body.style.letterSpacing = '0.1em';
        document.body.style.wordSpacing = '0.15em';
        document.body.style.lineHeight = '1.6';
    }

    // Cerrar los menús cuando se hace clic fuera de ellos
    document.addEventListener('click', (event) => {
        const isClickInside = toggleButtons.contains(event.target) || toggleInicioButton.contains(event.target);

        if (!isClickInside) {
            toggleButtons.classList.remove('visible');
            toggleContrasteButtons.classList.remove('visible');
        }
    });
});
</script> 