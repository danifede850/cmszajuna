<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|in:CC,TI,CE,PEP,PPT')]
    public string $document_type = '';

    #[Validate('required|string')]
    public string $document_number = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        // Buscar usuario por tipo y número de documento
        $user = \App\Models\User::where('document_type', $this->document_type)
                                ->where('document_number', $this->document_number)
                                ->first();
        
        if (!$user || !Auth::attempt(['document_type' => $this->document_type, 'document_number' => $this->document_number, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'document_number' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirect(route('dashboard.editor', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->document_number).'|'.request()->ip());
    }
}; ?>

<div class="relative">
    <div class="flex flex-col gap-6">
        <x-auth-header title="Acceso al Panel de Administración" description="Gestiona tu contenido, usuarios y configuración del CMS" />
        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />
        <form wire:submit="login" class="flex flex-col gap-6">
            <!-- Document Type -->
            <flux:select
                wire:model="document_type"
                label="{{ __('Tipo de Documento') }}"
                name="document_type"
                required
                autofocus
                placeholder="Seleccionar tipo"
            >
                <option value="">Seleccionar tipo</option>
                <option value="CC">Cédula de Ciudadanía</option>
                <option value="TI">Tarjeta de Identidad</option>
                <option value="CE">Cédula de Extranjería</option>
                <option value="PEP">PEP</option>
                <option value="PPT">Permiso por Protección Temporal</option>
            </flux:select>
            
            <!-- Document Number -->
            <flux:input
                wire:model="document_number"
                label="{{ __('Número de Documento') }}"
                type="text"
                name="document_number"
                required
                autocomplete="username"
                placeholder="12345678"
            />
            <!-- Password -->
            <div class="relative">
                <flux:input
                    wire:model="password"
                    label="{{ __('Contraseña') }}"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Contraseña"
                />
               
            </div>
            <!-- Remember Me -->
            <flux:checkbox wire:model="remember" label="{{ __('Recuerdame') }}" />
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Ingresar al CMS') }}</flux:button>
            </div>
        </form>
        <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
            ¿No tienes acceso al sistema?
            <flux:link href="{{ route('register') }}" wire:navigate>Solicitar cuenta</flux:link>
        </div>
    </div>
</div>
