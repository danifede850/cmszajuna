<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('A reset link will be sent if the account exists.'));
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Recuperar contraseña" description="Ingresa tu correo para recibir un enlace de recuperación de acceso" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            label="{{ __('Correo electronico') }}"
            type="email"
            name="email"
            required
            autofocus
            autocomplete="email"
            placeholder="tu@correo.com"
        />

        <div class="flex flex-col gap-4">
            <flux:button variant="primary" type="submit" class="w-full">
                {{ __('Enviar enlace de recuperación') }}
            </flux:button>

            <flux:link href="{{ route('login') }}" class="text-center text-sm" wire:navigate>
                {{ __('Volver al inicio de sesión') }}
            </flux:link>
        </div>
    </form>
</div>
