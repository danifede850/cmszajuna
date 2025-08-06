<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';
    public string $document_type = '';
    public string $document_number = '';
    public string $phone = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->document_type = Auth::user()->document_type ?? '';
        $this->document_number = Auth::user()->document_number ?? '';
        $this->phone = Auth::user()->phone ?? '';
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
            'document_type' => ['nullable', 'string', 'in:cedula,cedula_extranjeria,pasaporte,tarjeta_identidad'],
            'document_number' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'phone' => ['nullable', 'string', 'max:15', 'regex:/^[+]?[0-9\s\-()]+$/'],
        ], [
            'document_number.regex' => 'El número de documento debe contener solo números.',
        ]);

        // Convert empty strings to null for enum fields
        $validated['document_type'] = $validated['document_type'] ?: null;
        $validated['document_number'] = $validated['document_number'] ?: null;
        $validated['phone'] = $validated['phone'] ?: null;
        
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout heading="{{ __('Profile') }}" subheading="{{ __('Actualiza tu información personal') }}">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" label="{{ __('Nombre') }}" type="text" name="name" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" label="{{ __('Email') }}" type="email" name="email" required autocomplete="email" />
            
            <!-- Campos de Documento de Identidad -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                <div>
                    <flux:select wire:model="document_type" label="Tipo de Documento" placeholder="Seleccionar tipo">
                        <option value="">Seleccionar tipo</option>
                        <option value="cedula">Cédula de Ciudadanía</option>
                        <option value="cedula_extranjeria">Cédula de Extranjería</option>
                        <option value="pasaporte">Pasaporte</option>
                        <option value="tarjeta_identidad">Tarjeta de Identidad</option>
                    </flux:select>
                </div>
                
                <div>
                    <flux:input wire:model="document_number" label="Número de Documento" type="text" name="document_number" autocomplete="off" inputmode="numeric" />
                </div>
            </div>
            
            <!-- Campo de Teléfono -->
            <flux:input wire:model="phone" label="Teléfono" type="tel" name="phone" autocomplete="tel" placeholder="+57 300 123 4567" />

            <div>

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div>
                        <p class="mt-2 text-sm text-gray-800">
                            {{ __('Your email address is unverified.') }}

                            <button
                                wire:click.prevent="resendVerificationNotification"
                                class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                            >
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-sm font-medium text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end gap-4 ">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Guardar') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        @can('admin')
            <div class="mt-6">
                <a href="{{ route('settings.users') }}" class="text-blue-600 hover:underline">Ir a la gestión de usuarios</a>
            </div>
        @endcan

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>

<script>
    // Función para hacer campos numéricos
    function makeNumericOnly(selector) {
        const inputs = document.querySelectorAll(selector);
        inputs.forEach(input => {
            // Prevenir teclas no numéricas
            input.addEventListener('keypress', function(e) {
                if (e.charCode < 48 || e.charCode > 57) {
                    e.preventDefault();
                }
            });
            
            // Limpiar cualquier carácter no numérico al escribir
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Prevenir pegar texto no numérico
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const numericOnly = pastedText.replace(/[^0-9]/g, '');
                this.value = numericOnly;
            });
        });
    }

    // Función para campos de teléfono (permite números, espacios, guiones, paréntesis y +)
    function makePhoneOnly(selector) {
        const inputs = document.querySelectorAll(selector);
        inputs.forEach(input => {
            // Prevenir teclas no válidas para teléfono
            input.addEventListener('keypress', function(e) {
                const char = String.fromCharCode(e.charCode);
                const allowedChars = /[0-9\s\-()+ ]/;
                if (!allowedChars.test(char)) {
                    e.preventDefault();
                }
            });
            
            // Limpiar caracteres no válidos al escribir
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9\s\-()+ ]/g, '');
            });
            
            // Prevenir pegar texto no válido
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const phoneOnly = pastedText.replace(/[^0-9\s\-()+ ]/g, '');
                this.value = phoneOnly;
            });
        });
    }
    
    // Aplicar cuando se carga la página
    document.addEventListener('DOMContentLoaded', function() {
        makeNumericOnly('input[name="document_number"]');
        makePhoneOnly('input[name="phone"]');
    });
    
    // Aplicar cuando Livewire actualiza el DOM
    document.addEventListener('livewire:init', function() {
        makeNumericOnly('input[name="document_number"]');
        makePhoneOnly('input[name="phone"]');
    });
</script>
