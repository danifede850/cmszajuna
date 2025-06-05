# Integración del Login de Zajuna

## Descripción
Esta integración permite a los estudiantes autenticarse usando sus credenciales JOSSO del SENA y ser redirigidos automáticamente al LMS de Zajuna.

## Componentes

### 1. Servicios

#### `App\Services\JossoAuthService`
Maneja toda la comunicación con el servicio JOSSO del SENA para:
- Generar assertions de identidad
- Crear sesiones de usuario
- Obtener información del usuario autenticado

#### `App\Services\LmsLoginService`
Maneja la generación del formulario auto-submit para el LMS:
- Encripta los datos necesarios
- Genera el HTML para auto-submit al LMS

### 2. Controlador

#### `App\Http\Controllers\ZajunaLoginController`
Controla el flujo de autenticación:
- Valida los datos del formulario
- Coordina los servicios JOSSO y LMS
- Retorna el HTML de auto-submit

### 3. Componente Livewire

#### `App\Livewire\Landing\Elements\Login`
Componente que maneja la interfaz de usuario:
- Controla la alternancia entre formularios (estudiantes/administrativos)
- Maneja el estado de errores
- Renderiza la vista del login

### 4. Vista

#### `resources/views/livewire/landing/elements/login.blade.php`
Vista que contiene:
- Formulario tradicional para estudiantes (POST a `/zajuna/login/student`)
- Formulario Livewire para administrativos
- Manejo de errores y validaciones

## Flujo de Autenticación

1. **Usuario llena formulario**: Tipo de documento, número y contraseña
2. **Envío a controlador**: POST a `/zajuna/login/student`
3. **Validación**: Se validan los campos requeridos
4. **Autenticación JOSSO**: Se verifica con el servicio JOSSO del SENA
5. **Generación LMS**: Se preparan los datos para el LMS
6. **Auto-submit**: Se retorna HTML que se envía automáticamente al LMS

## Configuración JOSSO

Los endpoints JOSSO configurados son:
- **Identity Provider**: `http://authpre.senasofiaplus.edu.co/josso/services/SSOIdentityProvider?wsdl`
- **Identity Manager**: `http://authpre.senasofiaplus.edu.co/josso/services/SSOIdentityManager?wsdl`

## Configuración LMS

- **URL de destino**: `/zajuna/login/index.php`
- **Método**: POST
- **Encriptación**: AES-256-CBC para el token JOSSO

## Rutas

- `POST /zajuna/login/student` → Autenticación de estudiantes

## Manejo de Errores

Los errores se manejan en múltiples niveles:
- **Validación de formulario**: Campos requeridos, longitud mínima
- **Errores JOSSO**: Credenciales incorrectas, servicio no disponible
- **Errores de conexión**: Timeouts, problemas de red

Los errores se muestran en la interfaz de usuario y se redirige de vuelta al formulario con el mensaje correspondiente.

## Migración desde PHP Plano

Los archivos originales han sido integrados:
- `jossoLogin.php` → `App\Services\JossoAuthService`
- `lmsLogin.php` → `App\Services\LmsLoginService`
- `singIn.php` → `App\Http\Controllers\ZajunaLoginController`

La funcionalidad es idéntica pero ahora utiliza las mejores prácticas de Laravel. 