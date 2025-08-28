# Estilos de Título de Imagen - CMS Zajuna

## Fecha: 18-07-2025

### Nueva Funcionalidad: Estilos Personalizables para Títulos de Imagen

Se han agregado controles de estilo avanzados para personalizar completamente la apariencia del título de las imágenes.

### Controles de Estilo Disponibles

#### 1. **Tamaño de Fuente**
- **Opciones**: Muy pequeño, Pequeño, Normal, Grande, Muy grande, Extra grande
- **Clases CSS**: `text-xs`, `text-sm`, `text-base`, `text-lg`, `text-xl`, `text-2xl`
- **Descripción**: Controla el tamaño del texto del título

#### 2. **Peso de Fuente**
- **Opciones**: Normal, Medio, Semi-negrita, Negrita
- **Clases CSS**: `font-normal`, `font-medium`, `font-semibold`, `font-bold`
- **Descripción**: Controla el grosor del texto

#### 3. **Alineación de Texto**
- **Opciones**: Izquierda, Centro, Derecha
- **Clases CSS**: `text-left`, `text-center`, `text-right`
- **Descripción**: Controla la alineación horizontal del texto

#### 4. **Color de Texto**
- **Tipo**: Selector de color
- **Descripción**: Permite elegir cualquier color para el texto del título
- **Valor por defecto**: `#374151` (gris oscuro)

#### 5. **Color de Fondo**
- **Tipo**: Selector de color
- **Descripción**: Permite agregar un color de fondo al contenedor del título
- **Valor por defecto**: `transparent`

#### 6. **Espaciado Interno (Padding)**
- **Opciones**: Mínimo, Pequeño, Medio, Grande
- **Clases CSS**: `p-1`, `p-2`, `p-3`, `p-4`
- **Descripción**: Controla el espacio interno alrededor del texto

#### 7. **Bordes Redondeados**
- **Opciones**: Sin bordes, Suave, Medio, Grande, Completo
- **Clases CSS**: `rounded-none`, `rounded`, `rounded-lg`, `rounded-xl`, `rounded-full`
- **Descripción**: Controla el redondeo de las esquinas del contenedor

#### 8. **Sombra de Texto**
- **Tipo**: Checkbox
- **Clase CSS**: `drop-shadow-sm`
- **Descripción**: Agrega una sombra sutil al texto para mejor legibilidad

### Cómo Usar los Estilos

1. **Activar el título**: Marca la casilla "Mostrar título de la imagen"
2. **Escribir el título**: Completa el campo de texto del título
3. **Personalizar estilos**: Usa los controles en la sección "Estilos del título"
4. **Vista previa**: Los cambios se ven en tiempo real en el editor
5. **Guardar**: Los estilos se aplican al guardar los cambios

### Ejemplos de Combinaciones de Estilos

#### Estilo Elegante
- Tamaño: Grande (`text-lg`)
- Peso: Semi-negrita (`font-semibold`)
- Alineación: Centro (`text-center`)
- Color: Azul oscuro (`#1e40af`)
- Fondo: Gris claro (`#f3f4f6`)
- Padding: Medio (`p-3`)
- Bordes: Suave (`rounded`)
- Sombra: Activada

#### Estilo Minimalista
- Tamaño: Normal (`text-base`)
- Peso: Normal (`font-normal`)
- Alineación: Izquierda (`text-left`)
- Color: Negro (`#000000`)
- Fondo: Transparente
- Padding: Mínimo (`p-1`)
- Bordes: Sin bordes (`rounded-none`)
- Sombra: Desactivada

#### Estilo Destacado
- Tamaño: Muy grande (`text-xl`)
- Peso: Negrita (`font-bold`)
- Alineación: Centro (`text-center`)
- Color: Blanco (`#ffffff`)
- Fondo: Rojo (`#dc2626`)
- Padding: Grande (`p-4`)
- Bordes: Grande (`rounded-xl`)
- Sombra: Activada

### Archivos Modificados

1. **`app/Livewire/Dashboard/Editor/Elements/Image.php`**
   - Agregadas propiedades para estilos de texto
   - Nuevo método `updateTitleStyles()`
   - Validación actualizada

2. **`resources/views/livewire/dashboard/editor/elements/image.blade.php`**
   - Controles de estilo en la interfaz del editor
   - Vista previa con estilos aplicados
   - Tooltips de ayuda para cada control

3. **`resources/views/livewire/landing/elements/image.blade.php`**
   - Renderizado de estilos en el landing
   - Aplicación de clases CSS y estilos inline

4. **`config/help.php`**
   - Configuraciones de ayuda para todos los controles de estilo

5. **`test-image-fix.blade.php`**
   - Información actualizada sobre las nuevas funcionalidades

### Beneficios

- **Personalización completa**: Control total sobre la apariencia del título
- **Vista previa en tiempo real**: Los cambios se ven inmediatamente
- **Interfaz intuitiva**: Controles organizados y fáciles de usar
- **Compatibilidad**: Funciona con el sistema existente
- **Flexibilidad**: Permite crear títulos únicos para cada imagen

### Notas Técnicas

- Los estilos se guardan como propiedades del contenido de la imagen
- Se utilizan clases CSS de Tailwind para la mayoría de estilos
- Los colores se manejan como valores hexadecimales
- La sombra utiliza la clase `drop-shadow-sm` de Tailwind
- Todos los estilos son opcionales y tienen valores por defecto

### Compatibilidad

- ✅ Compatible con el sistema existente
- ✅ No requiere migraciones de base de datos
- ✅ Funciona con todas las imágenes existentes
- ✅ Mantiene la funcionalidad anterior intacta
- ✅ Responsive y accesible

