<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'user';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:user,admin'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Remover el rol de los datos validados para crear el usuario
        $userData = $validated;
        $selectedRole = $userData['role'];
        unset($userData['role']);

        event(new Registered(($user = User::create($userData))));

        // Asignar el rol seleccionado (si las tablas existen)
        try {
            $user->assignRole($selectedRole);
        } catch (\Exception $e) {
            // Si las tablas de roles no existen, asignar rol por defecto
            \Log::warning('No se pudo asignar rol: ' . $e->getMessage());
        }

        Auth::login($user);

        $this->redirect(route('dashboard.editor', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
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
        <flux:input
            wire:model="password"
            label="{{ __('Password') }}"
            type="password"
            name="password"
            required
            autocomplete="new-password"
            placeholder="Mínimo 8 caracteres"
        />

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
        </flux:select>

        <div class="flex items-center justify-end">
            <flux:button variant="primary" type="submit" class="w-full">{{ __('Solicitar cuenta') }}</flux:button>
        </div>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
        ¿Ya tienes una cuenta?
        <flux:link href="{{ route('login') }}" wire:navigate>Iniciar sesión</flux:link>
    </div>
</div>
