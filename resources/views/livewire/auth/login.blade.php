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
    #[Validate('required|string|email')]
    public string $email = '';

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

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard.editor', absolute: false), navigate: true);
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
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="relative">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col items-center gap-2 font-medium mb-4">
            <span class="logo-container flex items-center justify-center">
                <x-app-logo-icon class="size-10 fill-current text-white" />
            </span>
            <span class="mt-3 text-xl font-bold text-white">{{ config('app.name', 'cms-zajuna') }}</span>
        </div>
        <x-auth-header title="Acceso al Panel de Administración" description="Gestiona tu contenido, usuarios y configuración del CMS" />
        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />
        <form wire:submit="login" class="flex flex-col gap-6">
            <!-- Email Address -->
            <flux:input
                wire:model="email"
                label="{{ __('Email address') }}"
                type="email"
                name="email"
                required
                autofocus
                autocomplete="email"
                placeholder="tu@correo.com"
            />
            <!-- Password -->
            <div class="relative">
                <flux:input
                    wire:model="password"
                    label="{{ __('Password') }}"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Contraseña"
                />
                @if (Route::has('password.request'))
                    <flux:link class="absolute right-0 top-0 text-sm" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </flux:link>
                @endif
            </div>
            <!-- Remember Me -->
            <flux:checkbox wire:model="remember" label="{{ __('Remember me') }}" />
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Ingresar al CMS') }}</flux:button>
            </div>
        </form>
        <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
            ¿No tienes acceso al sistema?
            <flux:link href="{{ route('register') }}" wire:navigate>Solicitar cuenta</flux:link>
        </div>
        <div>TEST ICONOS</div>
        <div class="flex flex-row justify-center gap-3 mt-4">
            <a href="https://www.facebook.com/zajunacollege" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/icons/facebook-icon.svg" alt="Facebook" class="w-8 h-8" />
            </a>
            <a href="https://www.instagram.com/zajunacollege/" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/icons/instagram-icon.svg" alt="Instagram" class="w-8 h-8" />
            </a>
            <a href="https://www.youtube.com/channel/UCnqQbO3sYhPmZpQ4Qw0w6xg" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/icons/youtube-icon.svg" alt="YouTube" class="w-8 h-8" />
            </a>
            <a href="https://twitter.com/zajunacollege" target="_blank">
                <img src="https://zajuna.sena.edu.co/img/icons/x-icon.svg" alt="X" class="w-8 h-8" />
            </a>
        </div>
    </div>
</div>
