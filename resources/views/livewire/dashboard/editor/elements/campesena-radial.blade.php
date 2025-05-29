<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    <div class="space-y-4 p-6">
        
        <!-- Título -->
        <div>
            <flux:label>Título</flux:label>
            <flux:input wire:model.live="title" placeholder="¿Qué es Campesena Radial?" />
        </div>

        <!-- Texto -->
        <div>
            <flux:label>Texto</flux:label>
            <flux:textarea wire:model.live="text" rows="4" placeholder="Es una iniciativa transformadora..." />
        </div>

        <!-- URL del video -->
        <div>
            <flux:label>URL del video de YouTube (embed)</flux:label>
            <flux:input wire:model.live="videoUrl" placeholder="https://www.youtube.com/embed/VIDEO_ID" />
            <flux:description>Usa el formato embed de YouTube. Ejemplo: https://www.youtube.com/embed/dQw4w9WgXcQ</flux:description>
        </div>

        <!-- Vista previa -->
        <div class="border-t pt-4">
            <flux:label>Vista previa</flux:label>
            <div class="mt-2 p-4 bg-gray-50 rounded-lg">
                <div class="text-sm">
                    <div class="font-semibold text-gray-900 mb-2">{{ $title ?: 'Título' }}</div>
                    <div class="text-gray-600 mb-2">{{ Str::limit($text, 100) ?: 'Texto...' }}</div>
                    @if($videoUrl)
                        <div class="text-green-600 text-xs">✓ Video configurado</div>
                    @else
                        <div class="text-red-600 text-xs">⚠ Sin video</div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</x-dashboard.editor.card-elements> 