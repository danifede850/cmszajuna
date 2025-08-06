# Configuración de Contraseña de Administrador para Registro

## Descripción
El sistema ahora requiere una contraseña de administrador para poder acceder al formulario de solicitud de cuenta.

## Configuración

### 1. Configurar en el archivo .env
Agrega la siguiente línea a tu archivo `.env`:

```env
CMS_ADMIN_REGISTRATION_PASSWORD=tu_contraseña_segura_aqui
```

### 2. Contraseña por defecto
Si no configuras la variable de entorno, la contraseña por defecto será: `admin123`

**⚠️ IMPORTANTE:** Cambia esta contraseña por defecto en producción.

## Funcionamiento

1. **Paso 1**: El usuario hace clic en "Solicitar cuenta"
2. **Paso 2**: Se muestra un formulario pidiendo la contraseña de administrador
3. **Paso 3**: Si la contraseña es correcta, se muestra el formulario de registro
4. **Paso 4**: El usuario completa sus datos y se crea la cuenta

## Seguridad

- La contraseña se valida en el servidor
- Se limpia automáticamente después de la validación
- Solo administradores con la contraseña pueden crear nuevas cuentas
- Se puede cambiar la contraseña desde el archivo `.env`

## Ejemplo de uso

```bash
# En tu archivo .env
CMS_ADMIN_REGISTRATION_PASSWORD=Zajuna2024!@#
```

## Notas adicionales

- La contraseña es sensible a mayúsculas y minúsculas
- Se recomienda usar una contraseña fuerte con caracteres especiales
- Puedes cambiar la contraseña en cualquier momento editando el archivo `.env` 