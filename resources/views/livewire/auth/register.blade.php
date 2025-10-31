<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'user';
    
    // Campos de documento
    public string $documentType = '';
    public string $document = '';
    
    // Nuevas propiedades para validación de admin
    public string $adminPassword = '';
    public bool $adminPasswordValidated = false;

    /**
     * Validar contraseña de administrador
     */
    public function validateAdminPassword(): void
    {
        $this->validate([
            'adminPassword' => ['required', 'string'],
        ]);

        // Verificar si la contraseña coincide con la configurada
        if ($this->adminPassword === config('cms.admin_registration_password', 'admin123')) {
            $this->adminPasswordValidated = true;
            $this->adminPassword = ''; // Limpiar la contraseña por seguridad
        } else {
            $this->addError('adminPassword', 'Contraseña de administrador incorrecta.');
        }
    }

    /**
     * Volver al paso de validación de admin
     */
    public function backToAdminValidation(): void
    {
        $this->adminPasswordValidated = false;
        $this->reset(['name', 'email', 'password', 'password_confirmation', 'role', 'documentType', 'document']);
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated =         $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', 'min:8', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/'],
            'role' => ['required', 'string', 'in:user,admin,editor'],
            'documentType' => ['required', 'string', 'in:CC,TI,CE,PEP,PPT'],
            'document' => [
                'required',
                'string',
                'max:20',
                Rule::unique('users', 'document_number')->where(fn ($q) => $q->where('document_type', $this->documentType)),
            ],
        ], [
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula y un número.',
            'document.unique' => 'Ya existe un usuario con ese tipo y número de documento.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Remover el rol de los datos validados para crear el usuario
        $userData = $validated;
        $selectedRole = $userData['role'];
        unset($userData['role']);

        // Mapear los nombres de campos para que coincidan con el modelo
        $userData['document_type'] = $userData['documentType'];
        $userData['document_number'] = $userData['document'];
        unset($userData['documentType'], $userData['document']);

        event(new Registered(($user = User::create($userData))));

        // Asignar el rol seleccionado (si las tablas existen)
        try {
            $user->assignRole($selectedRole);
            
            // Refrescar el usuario para que los permisos se carguen correctamente
            $user->refresh();
            $user->load('roles', 'permissions');
            
        } catch (\Exception $e) {
            // Si las tablas de roles no existen, asignar rol por defecto
            \Log::warning('No se pudo asignar rol: ' . $e->getMessage());
        }

        Auth::login($user);
        
        // Regenerar la sesión para asegurar que los permisos se carguen
        if (request()->hasSession()) {
            request()->session()->regenerate();
        }

        // Redirigir al dashboard principal que maneja la lógica de permisos
        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    @if(!$adminPasswordValidated)
        <!-- Paso 1: Validación de contraseña de administrador -->
        <x-auth-header title="Acceso Restringido" description="Ingresa la contraseña de administrador para solicitar una cuenta" />

        <form wire:submit="validateAdminPassword" class="flex flex-col gap-6">
            <!-- Admin Password -->
            <flux:input
                wire:model="adminPassword"
                label="Contraseña de Administrador"
                type="password"
                name="adminPassword"
                required
                autofocus
                placeholder="Ingresa la contraseña de administrador"
            />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">Validar Acceso</flux:button>
            </div>
        </form>

        <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
            ¿Ya tienes una cuenta?
            <flux:link href="{{ route('login') }}" wire:navigate>Iniciar sesión</flux:link>
        </div>
    @else
        <!-- Paso 2: Formulario de registro -->
        <x-auth-header title="Solicitar acceso al CMS" description="Completa tus datos para solicitar una cuenta de administrador" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form wire:submit="register" class="flex flex-col gap-6">
            <!-- Name -->
            <flux:input
                wire:model="name"
                label="{{ __('Name') }}"
                type="text"
                name="name"
                required
                autofocus
                autocomplete="name"
                placeholder="Nombre completo"
            />

            <!-- Tipo de Documento -->
            <flux:select 
                wire:model="documentType" 
                label="Tipo de Documento"
                name="documentType"
                required
            >
                <option value="">Seleccione su documento</option>
                <option value="CC">Cédula de Ciudadanía</option>
                <option value="TI">Tarjeta de Identidad</option>
                <option value="CE">Cédula de Extranjería</option>
                <option value="PEP">PEP</option>
                <option value="PPT">Permiso por Protección Temporal</option>
            </flux:select>

            <!-- Número de Documento -->
            <flux:input
                wire:model="document"
                label="Número de Documento"
                type="text"
                name="document"
                required
                placeholder="Escriba su número de documento"
            />

            <!-- Email Address -->
            <flux:input
                wire:model="email"
                label="{{ __('Email address') }}"
                type="email"
                name="email"
                required
                autocomplete="username"
                placeholder="tu@correo.com"
            />

            <!-- Password -->
            <div>
                <flux:input
                    wire:model="password"
                    label="{{ __('Password') }}"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Mínimo 8 caracteres"
                />
                <div class="mt-1 text-xs text-gray-600">
                    <p>La contraseña debe contener al menos:</p>
                    <ul class="list-disc list-inside ml-2">
                        <li>Una letra mayúscula</li>
                        <li>Una letra minúscula</li>
                        <li>Un número</li>
                        <li>Mínimo 8 caracteres</li>
                    </ul>
                </div>
            </div>

            <!-- Confirm Password -->
            <flux:input
                wire:model="password_confirmation"
                label="{{ __('Confirm Password') }}"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirma tu contraseña"
            />

            <!-- Role Selection -->
            <flux:select 
                wire:model="role" 
                label="Tipo de cuenta"
                name="role"
                required
            >
                <option value="user">Usuario</option>
                <option value="admin">Administrador</option>
                <option value="editor">Editor</option>
            </flux:select>

            <div class="flex items-center justify-end gap-3">
                <flux:button variant="ghost" type="button" wire:click="backToAdminValidation">
                    Volver
                </flux:button>
                <flux:button variant="primary" type="submit" class="flex-1">{{ __('Solicitar cuenta') }}</flux:button>
            </div>
        </form>

        <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
            ¿Ya tienes una cuenta?
            <flux:link href="{{ route('login') }}" wire:navigate>Iniciar sesión</flux:link>
        </div>
    @endif
</div>
