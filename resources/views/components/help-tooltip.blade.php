{{-- 
    Alias para compatibilidad hacia atrás
    Este componente redirige al componente reorganizado
--}}

<x-help.tooltip 
    :content="$content ?? ''"
    :position="$position ?? 'top'"
    :size="$size ?? 'micro'"
    :variant="$variant ?? 'ghost'"
    {{ $attributes }}
/> 