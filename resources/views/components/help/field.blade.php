{{--
    Componente de Campo con Ayuda
    
    Envuelve un campo de formulario con su label y tooltip de ayuda.
    
    @param string $label - Label del campo
    @param string $help - Texto de ayuda
    @param string $helpPosition - Posición del tooltip de ayuda
    @param bool $required - Si el campo es obligatorio
--}}

@props([
    'label',
    'help' => '',
    'helpPosition' => 'top',
    'required' => false,
    'error' => null
])

<flux:field {{ $attributes }}>
    <div class="flex items-center gap-2">
        <flux:label>
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1">*</span>
            @endif
        </flux:label>
        
        @if($help)
            <x-help.tooltip 
                :content="$help" 
                :position="$helpPosition"
                size="micro"
            />
        @endif
    </div>
    
    {{ $slot }}
    
    @if($error)
        <flux:error>{{ $error }}</flux:error>
    @endif
</flux:field> 