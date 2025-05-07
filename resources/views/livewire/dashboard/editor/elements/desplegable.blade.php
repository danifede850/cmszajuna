<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'chevron-down'">
    <div class="p-4" x-data="{ open: false }">
        <div class="flex items-center justify-between cursor-pointer p-3 rounded-lg border transition-all duration-300"
             :class="open ? 'bg-[#39a900] text-white' : 'bg-white text-[#04324d] border-[#39a900] hover:bg-[#39a900] hover:text-white'"
             @click="open = !open">
            <h3 class="font-medium">{{ $content['title'] ?? 'Título del desplegable' }}</h3>
            <div class="flex items-center justify-center w-6 h-6 rounded-full bg-white border border-[#39a900]" 
                 :class="{'bg-white': open, 'text-[#39a900]': open, 'rotate-180': open}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" 
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                     class="transition-transform duration-300">
                    <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
            </div>
        </div>
        
        <div x-show="open" x-transition style="display: none;" class="bg-white 
         border border-[#39a900] rounded-lg mt-3 p-6">
            <div class="space-y-5">
                @if(isset($content['links']) && count($content['links']) > 0)
                    @foreach($content['links'] as $link)
                        <div class="flex items-center gap-3">
                            <a href="{{ $link['url'] ?? '#' }}" class="text-[#39a900] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                                @if(isset($link['icon']))
                                    <flux:icon name="{{ $link['icon'] }}" class="w-5 h-5" />
                                @endif
                                {{ $link['text'] ?? 'Enlace' }}
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="flex items-center gap-3">
                        <a href="#" class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                            Ver PDF
                            <flux:icon name="scroll-text" class="w-5 h-5" />
                        </a>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="#" class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                            Ver Video
                            <flux:icon name="youtube" class="w-5 h-5" />
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <flux:modal name="edit-element-{{ $content['id'] }}" class="md:w-96">
        <form wire:submit.prevent="saveChanges" class="space-y-6">
            <div>
                <flux:heading size="lg">Editar desplegable</flux:heading>
                <flux:text class="mt-2">Personaliza el contenido del desplegable.</flux:text>
            </div>
            <flux:input label="Título" placeholder="Título del desplegable" wire:model="title" />
            <div x-data="{ links: @entangle('links').defer }" class="space-y-4">
                <div class="flex items-center justify-between">
                    <flux:label>Enlaces</flux:label>
                    <flux:button type="button" size="xs" variant="ghost" @click="links.push({text: 'Nuevo enlace', url: '#', icon: 'link'})">
                        <flux:icon name="plus" class="w-4 h-4 mr-1" /> Añadir enlace
                    </flux:button>
                </div>
                <template x-for="(link, index) in links" :key="index">
                    <div class="space-y-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <div class="flex justify-between items-center">
                            <flux:label>Enlace #<span x-text="index + 1"></span></flux:label>
                            <flux:button type="button" size="xs" variant="ghost" class="text-red-500" @click="links.splice(index, 1)">
                                <flux:icon name="trash" class="w-4 h-4" />
                            </flux:button>
                        </div>
                        <flux:input placeholder="Texto del enlace" x-model="link.text" />
                        <flux:input placeholder="URL del enlace" x-model="link.url" />
                        <flux:input placeholder="Icono (ej: scroll-text, youtube, link)" x-model="link.icon" />
                    </div>
                </template>
            </div>
            <flux:input label="Colspan" placeholder="colspan" wire:model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary">Guardar cambios</flux:button>
            </div>
        </form>
    </flux:modal>
</x-dashboard.editor.card-elements> 