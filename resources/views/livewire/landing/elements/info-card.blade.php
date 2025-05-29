<div class="w-full col-span-{{ $content['colspan'] ?? 1 }}">
    @if(isset($content['items']) && count($content['items']) > 0)
        <div class="space-y-4">
            @foreach($content['items'] as $item)
                <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200" 
                     style="background-color: {{ $item['backgroundColor'] ?? '#f3f4f6' }};">
                    
                    <!-- Círculo con número (con posicionamiento específico) -->
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-full font-bold text-lg shadow-md"
                             style="background-color: {{ $item['bgColor'] ?? '#22c55e' }}; color: {{ $item['textColor'] ?? '#ffffff' }}; position: relative; right: 40px; display: flex; justify-content: center; align-items: center;">
                            {{ stripslashes($item['number'] ?? '1') }}
                        </div>
                    </div>
                    
                    <!-- Contenido de texto -->
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-700 text-sm leading-relaxed">
                            <span class="font-bold" style="color: #04324d;">{{ stripslashes($item['title'] ?? 'Material de apoyo') }}:</span>
                            {{ stripslashes($item['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.') }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Backward compatibility for old format -->
        <div class="flex items-start gap-4 p-4 rounded-lg shadow-sm border border-gray-200" 
             style="background-color: {{ $content['backgroundColor'] ?? '#f3f4f6' }};">
            
            <!-- Círculo con número (con posicionamiento específico) -->
            <div class="flex-shrink-0">
                <div class="w-12 h-12 rounded-full font-bold text-lg shadow-md"
                     style="background-color: {{ $content['bgColor'] ?? '#22c55e' }}; color: {{ $content['textColor'] ?? '#ffffff' }}; position: relative; right: 40px; display: flex; justify-content: center; align-items: center;">
                    {{ stripslashes($content['number'] ?? '1') }}
                </div>
            </div>
            
            <!-- Contenido de texto -->
            <div class="flex-1 min-w-0">
                <p class="text-gray-700 text-sm leading-relaxed">
                    <span class="font-bold" style="color: #04324d;">{{ stripslashes($content['title'] ?? 'Material de apoyo') }}:</span>
                    {{ stripslashes($content['description'] ?? 'son las cartillas digitales e impresas en las que se encuentra el contenido tecnico para fortalecer las competencias de cada programa de formacion.') }}
                </p>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Estilos específicos para InfoCard */
    .info-card-container {
        transition: all 0.3s ease;
    }
    
    .info-card-container:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 640px) {
        .info-card-container {
            flex-direction: column;
            text-align: center;
        }
        
        .info-card-container .flex-shrink-0 {
            align-self: center;
            margin-bottom: 1rem;
        }
    }
</style>
@endpush 