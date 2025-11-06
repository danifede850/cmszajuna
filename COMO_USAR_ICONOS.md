# 📦 Guía para usar la carpeta de iconos en tu proyecto

## 🎯 Ubicaciones de iconos

Tu proyecto tiene iconos en varias ubicaciones:
- `public/zajunaicons/` - Tu carpeta de iconos personalizados
- `public/assets/zajunaicons/` - Otra ubicación de iconos
- URLs externas como `https://zajuna.sena.edu.co/img/icons/` (ya en uso)

## 🚀 Formas de usar los iconos

### 1. **Usando el componente `<x-icon>` (RECOMENDADO)**

```blade
<!-- Desde tu carpeta de iconos -->
<x-icon name="mi-icono" type="svg" size="24" fill="#04324d" />

<!-- Iconos predefinidos en el componente -->
<x-icon name="accessibility" size="24" fill="white" />
<x-icon name="zoom-in" size="20" fill="#04324d" />
<x-icon name="contrast" size="28" fill="currentColor" />

<!-- SVG inline personalizado -->
<x-icon type="inline">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="red">
        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
    </svg>
</x-icon>

<!-- Fuente de iconos (si tienes) -->
<x-icon name="heart" type="font" size="16" fill="red" />
```

### 2. **Directamente desde tu carpeta**

```blade
<!-- Método simple -->
<img src="{{ asset('zajunaicons/mi-icono.svg') }}" 
     alt="Mi Icono" 
     width="24" 
     height="24">

<!-- Con clases de Tailwind -->
<img src="{{ asset('zajunaicons/accessibility.svg') }}" 
     alt="Accesibilidad" 
     class="w-6 h-6 text-blue-500">
```

### 3. **Como CSS Background**

```css
.mi-boton {
    background-image: url('/zajunaicons/mi-icono.svg');
    background-size: 20px 20px;
    background-repeat: no-repeat;
    background-position: center;
    padding: 10px;
}
```

## 📂 Organizando tu carpeta de iconos

Estructura recomendada para `public/zajunaicons/`:

```
public/zajunaicons/
├── accessibility/
│   ├── accessibility.svg
│   ├── zoom-in.svg
│   ├── zoom-out.svg
│   ├── contrast.svg
│   ├── dyslexia.svg
│   └── reader.svg
├── navigation/
│   ├── menu.svg
│   ├── close.svg
│   ├── arrow-up.svg
│   └── arrow-down.svg
├── social/
│   ├── facebook.svg
│   ├── instagram.svg
│   ├── youtube.svg
│   └── twitter.svg
└── general/
    ├── home.svg
    ├── search.svg
    ├── user.svg
    └── settings.svg
```

## 🎨 Para crear una fuente de iconos

Si tienes muchos iconos SVG, puedes convertirlos en una fuente de iconos:

1. **Usando herramientas online:**
   - [IcoMoon](https://icomoon.io/)
   - [Font Awesome Icons](https://fontawesome.com/icons)

2. **Generar archivos:**
   ```
   public/assets/fonts/
   ├── zajuna-icons.woff2
   ├── zajuna-icons.woff
   ├── zajuna-icons.ttf
   └── zajuna-icons.eot
   ```

3. **CSS para la fuente:**
   ```css
   @font-face {
       font-family: 'zajuna-icons';
       src: url('/assets/fonts/zajuna-icons.woff2') format('woff2'),
            url('/assets/fonts/zajuna-icons.woff') format('woff');
       font-weight: normal;
       font-style: normal;
   }
   
   .zajuna-icon {
       font-family: 'zajuna-icons';
       font-style: normal;
       font-weight: normal;
       font-variant: normal;
       text-transform: none;
       line-height: 1;
   }
   
   .zajuna-icon-accessibility:before { content: "\e900"; }
   .zajuna-icon-zoom-in:before { content: "\e901"; }
   .zajuna-icon-contrast:before { content: "\e902"; }
   ```

## 🔧 Comandos útiles para gestionar iconos

### Optimizar SVGs
```bash
# Instalar SVGO
npm install -g svgo

# Optimizar todos los SVGs
svgo -f public/zajunaicons/ -o public/zajunaicons/optimized/
```

### Buscar iconos no utilizados
```bash
# Buscar referencias a iconos
grep -r "zajunaicons" resources/views/
grep -r "asset.*\.svg" resources/views/
```

## 💡 Ejemplos de uso en tu proyecto

### En el componente de accesibilidad:
```blade
<!-- Botón de accesibilidad -->
<x-icon name="accessibility" type="svg" size="24" fill="white" />

<!-- O si tienes el archivo -->
<x-icon name="accessibility-universal" type="svg" size="24" fill="white" />
```

### En navegación:
```blade
<!-- Menú hamburguesa -->
<x-icon name="hamburger" type="svg" size="24" fill="#04324d" />

<!-- Redes sociales -->
<x-icon name="facebook" type="svg" size="20" fill="#1877F2" />
<x-icon name="instagram" type="svg" size="20" fill="#E4405F" />
```

### En formularios:
```blade
<!-- Búsqueda -->
<x-icon name="search" type="svg" size="16" fill="gray" class="absolute left-3 top-3" />

<!-- Usuario -->
<x-icon name="user" type="svg" size="18" fill="currentColor" />
```

## ⚡ Ventajas del componente `<x-icon>`

✅ **Reutilizable**: Un solo componente para todos los iconos
✅ **Flexible**: Soporta SVG, fuentes e inline
✅ **Consistente**: Tamaños y colores uniformes
✅ **Mantenible**: Cambios centralizados
✅ **Performance**: Carga optimizada
✅ **Accesible**: Attributes aria automáticos

## 🚨 Mejores prácticas

1. **Nombres consistentes**: usa kebab-case (`zoom-in.svg`)
2. **Optimiza los SVG**: elimina metadatos innecesarios
3. **Usa viewBox**: para escalabilidad perfecta
4. **Colores configurables**: usa `fill="currentColor"`
5. **Fallbacks**: siempre ten un icono por defecto
6. **Lazy loading**: para iconos grandes
7. **Cache**: configura headers adecuados

## 🔄 Migrar iconos existentes

```bash
# Mover iconos de URLs externas a local
wget https://zajuna.sena.edu.co/img/icons/facebook-icon.svg -O public/zajunaicons/facebook.svg
wget https://zajuna.sena.edu.co/img/icons/instagram-icon.svg -O public/zajunaicons/instagram.svg
```

Luego reemplazar:
```blade
<!-- Antes -->
<img src="https://zajuna.sena.edu.co/img/icons/facebook-icon.svg" alt="Facebook">

<!-- Después -->
<x-icon name="facebook" type="svg" size="24" />
``` 