<!-- Botón de Accesibilidad Simple -->
<div x-data="simpleAccessibility()" class="fixed bottom-4 right-4 z-50">
    <!-- Botón principal -->
    <button 
        @click="isOpen = !isOpen"
        class="bg-indigo-600 hover:bg-indigo-700 text-white p-4 rounded-full shadow-lg focus:outline-none focus:ring-4 focus:ring-indigo-300 transition-all duration-200"
        aria-label="Opciones de accesibilidad"
        :aria-expanded="isOpen"
    >
        <!-- Icono de accesibilidad -->
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2a2 2 0 100 4 2 2 0 000-4zM21 9h-6l-2-2h-2l-2 2H3a1 1 0 100 2h4.5l.5 7a1 1 0 002 0l.5-7h.5l.5 7a1 1 0 002 0l.5-7H21a1 1 0 100-2z"/>
        </svg>
    </button>

    <!-- Panel de opciones simple -->
    <div 
        x-show="isOpen"
        x-transition
        class="absolute bottom-16 right-0 bg-white rounded-lg shadow-xl border p-4 w-64"
        x-cloak
    >
        <h3 class="font-semibold mb-3">Accesibilidad</h3>
        
        <!-- Controles de texto -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-sm">Tamaño de texto:</span>
                <div class="flex space-x-1">
                    <button @click="decreaseFont()" class="px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300">A-</button>
                    <button @click="resetFont()" class="px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300">Normal</button>
                    <button @click="increaseFont()" class="px-2 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300">A+</button>
                </div>
            </div>
            
            <div class="flex items-center justify-between">
                <span class="text-sm">Alto contraste:</span>
                <button 
                    @click="toggleContrast()" 
                    :class="contrast ? 'bg-indigo-600 text-white' : 'bg-gray-200'"
                    class="px-3 py-1 rounded text-sm transition-colors"
                >
                    <span x-text="contrast ? 'ON' : 'OFF'"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function simpleAccessibility() {
    return {
        isOpen: false,
        fontSize: 100,
        contrast: false,

        init() {
            // Cargar configuración guardada
            const saved = localStorage.getItem('simple-accessibility');
            if (saved) {
                const settings = JSON.parse(saved);
                this.fontSize = settings.fontSize || 100;
                this.contrast = settings.contrast || false;
                this.applySettings();
            }
        },

        increaseFont() {
            if (this.fontSize < 130) {
                this.fontSize += 10;
                this.applyFont();
                this.save();
            }
        },

        decreaseFont() {
            if (this.fontSize > 80) {
                this.fontSize -= 10;
                this.applyFont();
                this.save();
            }
        },

        resetFont() {
            this.fontSize = 100;
            this.applyFont();
            this.save();
        },

        applyFont() {
            document.documentElement.style.fontSize = this.fontSize + '%';
        },

        toggleContrast() {
            this.contrast = !this.contrast;
            if (this.contrast) {
                document.body.classList.add('high-contrast-simple');
            } else {
                document.body.classList.remove('high-contrast-simple');
            }
            this.save();
        },

        applySettings() {
            this.applyFont();
            if (this.contrast) {
                document.body.classList.add('high-contrast-simple');
            }
        },

        save() {
            localStorage.setItem('simple-accessibility', JSON.stringify({
                fontSize: this.fontSize,
                contrast: this.contrast
            }));
        }
    }
}
</script>

<style>
/* Estilos simples para alto contraste */
body.high-contrast-simple {
    filter: contrast(150%) brightness(1.2);
}

body.high-contrast-simple * {
    text-shadow: none !important;
    box-shadow: none !important;
}

[x-cloak] {
    display: none !important;
}
</style> 