<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $document_type = '';
    public string $document_number = '';
    public string $phone = '';
    public string $current_password = ''; // Para validar cambios sensibles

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
        $this->current_password = ''; // Siempre vacío al cargar
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        // Verificar que el usuario tenga permisos para editar su perfil
        if (!auth()->user()->can('edit_profile')) {
            abort(403, 'No tienes permisos para editar tu perfil.');
        }
        
        $user = Auth::user();

        // Verificar si está cambiando el email
        $isChangingEmail = $this->email !== $user->email;
        
        // Validaciones base
        $rules = [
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
        ];
        
        $messages = [
            'document_number.regex' => 'El número de documento debe contener solo números.',
            'current_password.required' => 'Debes ingresar tu contraseña actual para cambiar el email.',
            'current_password.current_password' => 'La contraseña actual es incorrecta.',
        ];
        
        // Si está cambiando el email, requerir contraseña actual
        if ($isChangingEmail) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $this->validate($rules, $messages);

        // Convert empty strings to null for enum fields
        $validated['document_type'] = $validated['document_type'] ?: null;
        $validated['document_number'] = $validated['document_number'] ?: null;
        $validated['phone'] = $validated['phone'] ?: null;
        
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Limpiar la contraseña después de usarla
        $this->current_password = '';
        
        // Mostrar mensaje específico si cambió el email
        if ($isChangingEmail) {
            Session::flash('status', 'email-change-success');
            $this->dispatch('profile-updated', name: $user->name, message: 'Perfil actualizado. Revisa tu nuevo email para verificarlo.');
        } else {
            $this->dispatch('profile-updated', name: $user->name);
        }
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

    <x-settings.layout heading="{{ __('Perfil') }}" subheading="{{ __('Actualiza tu información personal') }}">
        @can('edit_profile')
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" label="{{ __('Nombre') }}" type="text" name="name" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" label="{{ __('Email') }}" type="email" name="email" required autocomplete="email" />
                
                <!-- Campo de contraseña actual que aparece solo si está cambiando el email -->
                <div x-data="{ 
                    originalEmail: '{{ auth()->user()->email }}',
                    showPasswordField: false,
                    checkEmailChange() {
                        this.showPasswordField = ($wire.email !== this.originalEmail && $wire.email.length > 0);
                    }
                }" 
                x-init="$watch('$wire.email', () => checkEmailChange())">
                    <div x-show="showPasswordField" x-transition class="mt-3">
                        <flux:input 
                            wire:model="current_password" 
                            label="Contraseña actual (requerida para cambiar email)" 
                            type="password" 
                            name="current_password" 
                            autocomplete="current-password"
                            placeholder="Ingresa tu contraseña actual"
                        />
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                            🔒 Por seguridad, necesitas confirmar tu contraseña actual para cambiar tu email.
                        </p>
                    </div>
                </div>
            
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

                @if (session('status') === 'email-change-success')
                    <div class="mt-3 p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                    Email actualizado exitosamente
                                </h3>
                                <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                                    Se ha enviado un email de verificación a tu nueva dirección. Debes verificarlo para completar el cambio.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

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
        @else
        <div class="my-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                        Sin permisos para editar perfil
                    </h3>
                    <p class="text-sm text-red-700 dark:text-red-300 mt-1">
                        No tienes permisos para editar tu información personal. Contacta al administrador.
                    </p>
                </div>
            </div>
        </div>
        @endcan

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
