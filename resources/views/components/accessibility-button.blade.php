<!-- Botón de Accesibilidad -->
<div x-data="accessibilityWidget()" class="fixed top-4 right-4 z-50">
    <!-- Botón principal -->
    <button 
        @click="togglePanel()"
        class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full shadow-lg transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-blue-300"
        aria-label="Abrir menú de accesibilidad"
        :aria-expanded="isOpen"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
        </svg>
    </button>

    <!-- Panel de opciones -->
    <div 
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform translate-y-2"
        class="absolute top-16 right-0 bg-white rounded-lg shadow-xl border border-gray-200 p-4 w-72"
        x-cloak
    >
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Opciones de Accesibilidad</h3>
        
        <!-- Control de tamaño de fuente -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Tamaño de texto</label>
            <div class="flex items-center space-x-2">
                <button 
                    @click="decreaseFontSize()"
                    class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    aria-label="Disminuir tamaño de texto"
                >
                    A-
                </button>
                <span class="text-sm text-gray-600" x-text="'Tamaño: ' + fontSize + '%'"></span>
                <button 
                    @click="increaseFontSize()"
                    class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    aria-label="Aumentar tamaño de texto"
                >
                    A+
                </button>
            </div>
        </div>

        <!-- Alto contraste -->
        <div class="mb-4">
            <label class="flex items-center cursor-pointer">
                <input 
                    type="checkbox" 
                    x-model="highContrast"
                    @change="toggleHighContrast()"
                    class="sr-only"
                >
                <div class="relative">
                    <div class="block bg-gray-300 w-14 h-8 rounded-full"></div>
                    <div class="absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition-transform"
                         :class="highContrast ? 'translate-x-6' : ''"></div>
                </div>
                <span class="ml-3 text-sm font-medium text-gray-700">Alto contraste</span>
            </label>
        </div>

        <!-- Lector de pantalla -->
        <div class="mb-4">
            <label class="flex items-center cursor-pointer">
                <input 
                    type="checkbox" 
                    x-model="screenReader"
                    @change="toggleScreenReader()"
                    class="sr-only"
                >
                <div class="relative">
                    <div class="block bg-gray-300 w-14 h-8 rounded-full"></div>
                    <div class="absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition-transform"
                         :class="screenReader ? 'translate-x-6' : ''"></div>
                </div>
                <span class="ml-3 text-sm font-medium text-gray-700">Guías de navegación</span>
            </label>
        </div>

        <!-- Reiniciar configuración -->
        <button 
            @click="resetSettings()"
            class="w-full px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors"
        >
            Reiniciar configuración
        </button>

        <!-- Cerrar panel -->
        <button 
            @click="togglePanel()"
            class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded"
            aria-label="Cerrar menú de accesibilidad"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>

<script>
function accessibilityWidget() {
    return {
        isOpen: false,
        fontSize: 100,
        highContrast: false,
        screenReader: false,

        init() {
            // Cargar configuración guardada
            this.loadSettings();
            // Aplicar configuración al cargar
            this.applySettings();
        },

        togglePanel() {
            this.isOpen = !this.isOpen;
        },

        increaseFontSize() {
            if (this.fontSize < 150) {
                this.fontSize += 10;
                this.applyFontSize();
                this.saveSettings();
            }
        },

        decreaseFontSize() {
            if (this.fontSize > 80) {
                this.fontSize -= 10;
                this.applyFontSize();
                this.saveSettings();
            }
        },

        applyFontSize() {
            document.documentElement.style.fontSize = this.fontSize + '%';
        },

        toggleHighContrast() {
            if (this.highContrast) {
                document.body.classList.add('high-contrast');
            } else {
                document.body.classList.remove('high-contrast');
            }
            this.saveSettings();
        },

        toggleScreenReader() {
            if (this.screenReader) {
                this.addNavigationHelpers();
            } else {
                this.removeNavigationHelpers();
            }
            this.saveSettings();
        },

        addNavigationHelpers() {
            // Agregar indicadores de foco mejorados
            const style = document.createElement('style');
            style.id = 'accessibility-focus-helpers';
            style.textContent = `
                *:focus {
                    outline: 3px solid #4F46E5 !important;
                    outline-offset: 2px !important;
                }
                
                .accessibility-skip-link {
                    position: absolute;
                    top: -40px;
                    left: 6px;
                    background: #000;
                    color: #fff;
                    padding: 8px;
                    text-decoration: none;
                    z-index: 9999;
                    border-radius: 4px;
                }
                
                .accessibility-skip-link:focus {
                    top: 6px;
                }
            `;
            document.head.appendChild(style);

            // Agregar enlace de salto al contenido principal
            if (!document.querySelector('.accessibility-skip-link')) {
                const skipLink = document.createElement('a');
                skipLink.href = '#main-content';
                skipLink.textContent = 'Saltar al contenido principal';
                skipLink.className = 'accessibility-skip-link';
                document.body.insertBefore(skipLink, document.body.firstChild);
            }
        },

        removeNavigationHelpers() {
            const style = document.getElementById('accessibility-focus-helpers');
            const skipLink = document.querySelector('.accessibility-skip-link');
            
            if (style) style.remove();
            if (skipLink) skipLink.remove();
        },

        resetSettings() {
            this.fontSize = 100;
            this.highContrast = false;
            this.screenReader = false;
            this.applySettings();
            this.saveSettings();
        },

        applySettings() {
            this.applyFontSize();
            this.toggleHighContrast();
            this.toggleScreenReader();
        },

        saveSettings() {
            const settings = {
                fontSize: this.fontSize,
                highContrast: this.highContrast,
                screenReader: this.screenReader
            };
            localStorage.setItem('accessibility-settings', JSON.stringify(settings));
        },

        loadSettings() {
            const saved = localStorage.getItem('accessibility-settings');
            if (saved) {
                const settings = JSON.parse(saved);
                this.fontSize = settings.fontSize || 100;
                this.highContrast = settings.highContrast || false;
                this.screenReader = settings.screenReader || false;
            }
        }
    }
}
</script>

<style>
/* Estilos para alto contraste */
body.high-contrast {
    background-color: #000 !important;
    color: #fff !important;
}

body.high-contrast * {
    background-color: #000 !important;
    color: #fff !important;
    border-color: #fff !important;
}

body.high-contrast a {
    color: #ffff00 !important;
}

body.high-contrast button {
    background-color: #333 !important;
    color: #fff !important;
    border: 2px solid #fff !important;
}

body.high-contrast input, 
body.high-contrast textarea, 
body.high-contrast select {
    background-color: #333 !important;
    color: #fff !important;
    border: 2px solid #fff !important;
}

[x-cloak] {
    display: none !important;
}
</style> 