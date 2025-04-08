<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon']">
    <div class="w-full p-4 flex items-center gap-2 bg-[#04324d]">
        <img class="size-6" src="{{ $content['separatorIcon'] != '' ? $content['separatorIcon'] : 'https://zajuna.sena.edu.co/img/icons/pulgar-icon.svg' }}" alt="SENA" class="w-12 h-12">
        <flux:text class="text-white font-bold text-lg">{{ $content['text'] != '' ? $content['text'] : 'Separador' }}</flux:text>
    </div>
    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96 overflow-hidden">
        <div class="space-y-6" x-data="{
            src: @entangle('content.src'),
            text: @entangle('content.text'),
            colspan: @entangle('content.colspan'),
        }">
            <div>
                <flux:heading size="lg">Editar Separador</flux:heading>
                <flux:text class="mt-2">Haz cambios al separador.</flux:text>
            </div>
            <flux:input label="Icono" placeholder="Icono" x-model="src" />
            <flux:input label="Texto" placeholder="Texto" x-model="text" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary"
                    @click="$dispatch('edit-element', {id: {{ $content['id'] }}, object: {src: src, text: text}}), $flux.modal('edit-element-{{ $content['id'] }}').close()">
                    Guardar cambios</flux:button>
            </div>
        </div>
    </flux:modal>
</x-dashboard.editor.card-elements>
