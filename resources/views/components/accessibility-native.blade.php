<!-- Botón de Accesibilidad Nativo -->
<div class="accesibilidad">
    <button class="accesibilidad__inicio" id="toggle-inicio">
        <svg width="35" height="35" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 5.5C14.8 5.4 14.6 5.4 14.4 5.5L12 6.5L9.6 5.5C9.4 5.4 9.2 5.4 9 5.5L3 7V9L9 7.5L12 8.5L15 7.5L21 9ZM12 20.5C11.2 20.5 10.5 20.3 9.9 19.9L7 18.5V22H5V17.5L9.2 19.3C10.1 19.7 11.1 19.7 12 19.3L14.8 18.1L17 19.5V22H19V18.5L15.1 16.9C14.5 16.6 13.8 16.6 13.2 16.9L12 17.5V20.5Z"/>
        </svg>
    </button>

    <div class="accesibilidad__buttons" id="toggle-buttons">
        <div class="accesibilidad__inicio-1">
            <svg width="35" height="35" viewBox="0 0 24 24" fill="white">
                <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 5.5C14.8 5.4 14.6 5.4 14.4 5.5L12 6.5L9.6 5.5C9.4 5.4 9.2 5.4 9 5.5L3 7V9L9 7.5L12 8.5L15 7.5L21 9ZM12 20.5C11.2 20.5 10.5 20.3 9.9 19.9L7 18.5V22H5V17.5L9.2 19.3C10.1 19.7 11.1 19.7 12 19.3L14.8 18.1L17 19.5V22H19V18.5L15.1 16.9C14.5 16.6 13.8 16.6 13.2 16.9L12 17.5V20.5Z"/>
            </svg>
        </div>

        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-zoom-in">
                <div class="icono-contenedor">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                    </svg>
                    <span class="letra-muestra">A</span>
                </div>
                <div class="accesibilidad__boton--text">Aumentar<br>Letra</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-zoom-out">
                <div class="icono-contenedor">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M19 13H5v-2h14v2z"/>
                    </svg>
                    <span class="letra-muestra">A</span>
                </div>
                <div class="accesibilidad__boton--text">Disminuir<br>Letra</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-contrast-propio">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zM12 20c-4.41 0-8-3.59-8-8s3.59-8 8-8c4.41 0 8 3.59 8 8s-3.59 8-8 8zM12 4v8l-5.66-5.66A7.95 7.95 0 0112 4z"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Contraste</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-dislexia">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M3 3h18v2H3V3zm0 4h12v2H3V7zm0 4h18v2H3v-2zm0 4h12v2H3v-2zm0 4h18v2H3v-2z"/>
                        <path d="M16 7h5v10h-5V7zm2 2v6h1V9h-1z"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Dislexia</div>
            </button>
        </div>
        
        <div class="accesibilidad__container">
            <button class="accesibilidad__boton" id="toggle-lector">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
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
                <button class="contrast_types">
                    <p class="contrast_types-text">A</p>
                </button>
                <button class="contrast_types">
                    <p class="contrast_types-text">B</p>
                </button>
                <button class="contrast_types">
                    <p class="contrast_types-text">C</p>
                </button>
            </div>
            <button class="accesibilidad__boton" id="toggle-contrast">
                <div class="icono-contenedor">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="#04324d">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                </div>
                <div class="accesibilidad__boton--text">Daltonismo</div>
            </button>
        </div>
        
        <div class="accesibilidad__container-rest">
            <button class="accesibilidad__boton" id="toggle-restore">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="white">
                    <path d="M17.65 6.35A7.958 7.958 0 0012 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0112 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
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
    font-family: 'OpenDyslexic', sans-serif !important;
    letter-spacing: 0.2em !important;
    word-spacing: 0.2em !important;
    line-height: 1.6 !important;
}

/* Estilos de contraste */
.contrast {
    filter: contrast(150%) brightness(1.2);
}

.contrast-a {
    filter: contrast(120%) brightness(1.1);
}

.contrast-b {
    filter: grayscale(100%);
}

.contrast-c {
    filter: invert(1) hue-rotate(180deg);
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

            if (rootElement.classList.contains(currentClass)) {
                rootElement.classList.remove(currentClass);
            } else {
                rootElement.classList.remove(...contrastClasses);
                rootElement.classList.add(currentClass);
            }
            applyImageContrast();
            localStorage.setItem('contrastSetting', currentClass);
        });
    });

    // Función para aplicar el contraste a las imágenes
    function applyImageContrast() {
        const images = document.querySelectorAll('iframe, img');
        
        images.forEach(img => {
            if (rootElement.classList.contains('contrast')) {
                img.style.filter = 'grayscale(0%)';
            } else if (rootElement.classList.contains('contrast-a')) {
                img.style.filter = 'grayscale(0%)';
            } else if (rootElement.classList.contains('contrast-b')) {
                img.style.filter = 'grayscale(100%)';
            } else if (rootElement.classList.contains('contrast-c')) {
                img.style.filter = 'grayscale(100%)';
            } else {
                img.style.filter = 'none';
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

    // Aumentar tamaño de fuente
    toggleZoomInButton.addEventListener('click', () => {
        let fontSize = parseFloat(getComputedStyle(document.documentElement).fontSize);
        fontSize += 1;
        fontSize = Math.min(20, fontSize);
        document.documentElement.style.fontSize = fontSize + 'px';
        localStorage.setItem('fontSize', fontSize);
    });

    // Disminuir tamaño de fuente
    toggleZoomOutButton.addEventListener('click', () => {
        let fontSize = parseFloat(getComputedStyle(document.documentElement).fontSize);
        fontSize -= 1;
        fontSize = Math.max(13, fontSize);
        document.documentElement.style.fontSize = fontSize + 'px';
        localStorage.setItem('fontSize', fontSize);
    });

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

        document.body.style.fontFamily = '';
        document.body.style.letterSpacing = '';
        document.body.style.wordSpacing = '';
        document.body.style.lineHeight = '';
        document.documentElement.style.fontSize = '';

        localStorage.removeItem('contrastSetting');
        localStorage.removeItem('dyslexiaSetting');
        localStorage.removeItem('fontSize');

        toggleButtons.classList.remove('visible');
        toggleContrasteButtons.classList.remove('visible');
    }

    // Botón de restauración
    const toggleRestoreButton = document.getElementById('toggle-restore');
    toggleRestoreButton.addEventListener('click', restaurarAccesibilidad);

    // Cargar configuraciones desde localStorage al iniciar
    const storedContrast = localStorage.getItem('contrastSetting');
    const storedDyslexia = localStorage.getItem('dyslexiaSetting');
    const storedFontSize = localStorage.getItem('fontSize');

    if (storedContrast && storedContrast !== 'none') {
        rootElement.classList.add(storedContrast);
        applyImageContrast();
    }

    if (storedDyslexia === 'true') {
        rootElement.classList.add('dyslexia-friendly');
        document.body.style.fontFamily = "'OpenDyslexic', sans-serif";
        document.body.style.letterSpacing = '0.1em';
        document.body.style.wordSpacing = '0.15em';
        document.body.style.lineHeight = '1.6';
    }

    if (storedFontSize) {
        document.documentElement.style.fontSize = storedFontSize + 'px';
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