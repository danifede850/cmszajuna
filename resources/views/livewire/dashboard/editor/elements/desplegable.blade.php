<x-dashboard.editor.card-elements :content="$content" :icon="$content['icon'] ?? 'chevron-down'">
    <div class="p-4" x-data="{ open: false }">
        <div class="flex items-center justify-between cursor-pointer p-3 rounded-xl border transition-all duration-300"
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

        <!-- Banner SNIES visible solo cuando está abierto y es tecnólogo -->
        <div x-show="open">
            @if(!empty($content['tipoFormacion']) && $content['tipoFormacion'] === 'tecnólogo')
                <div class="mt-2 p-1 bg-[#f0f9eb] border border-[#39a900] rounded-xl">
                    <p class="text-[#39a900] font-medium text-center">Código SNIES: {{ $content['sniesCode'] ?? '110731' }}</p>
                </div>
            @endif
        </div>

        <div x-show="open" x-transition style="display: none;" class="bg-white 
         border border-[#39a900] rounded-lg mt-3 p-6">
            <div class="space-y-4">
                <!-- Enlaces en la parte inferior -->
                <div class="space-y-3 mt-2">
                    @if(!empty($content['pdfUrl']))
                    <div class="flex items-center gap-3">
                        <a href="{{ $content['pdfUrl'] }}" target="_blank"
                            class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                            Ver PDF
                            <flux:icon name="scroll-text" class="w-5 h-5" />
                        </a>
                    </div>
                    @endif

                    @if(!empty($content['videoUrl']))
                    <div class="flex items-center gap-3">
                        <a href="{{ $content['videoUrl'] }}" target="_blank"
                            class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                            Ver Video
                            <flux:icon name="youtube" class="w-5 h-5" />
                        </a>
                    </div>
                    @endif

                    @if(isset($content['showOfferButton']) && $content['showOfferButton'])
                    <div class="flex items-center gap-3">
                        <a href="{{ $content['offerUrl'] ?? '#' }}" target="_blank"
                            class="text-[#04324d] hover:text-primary-800 dark:text-primary-400 hover:underline font-medium flex items-center gap-3">
                            {{ $content['offerText'] ?? 'Ver oferta' }}
                            <div class="flex items-center justify-center w-5 h-5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="#39a900" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                    <line x1="9" y1="9" x2="9.01" y2="9" />
                                    <line x1="15" y1="9" x2="15.01" y2="9" />
                                </svg>
                            </div>
                        </a>
                    </div>
                    @endif
                </div>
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

            <div>
                <flux:field>
                    <flux:label>Tipo de Formación</flux:label>
                    <flux:select wire:model.live="tipoFormacion">
                        <option value="">Seleccionar tipo</option>
                        <option value="tecnólogo">Tecnólogo</option>
                        <option value="técnico">Técnico</option>
                    </flux:select>
                </flux:field>
            </div>

            @if($tipoFormacion === 'tecnólogo')
            <div>
                <flux:field>
                    <flux:label>Código SNIES</flux:label>
                    <flux:input label="Código SNIES" placeholder="Ej: 110731" wire:model="sniesCode" />
                </flux:field>
            </div>
            @endif

            <flux:input label="URL del PDF" placeholder="URL o ruta al archivo PDF" wire:model="pdfUrl" />
            <flux:text class="text-xs text-gray-500">Introduce la URL o ruta al archivo PDF desde el gestor de archivos
            </flux:text>

            <flux:input label="URL del Video" placeholder="URL al video" wire:model="videoUrl" />

            <div class="border-t pt-4 mt-4">
                <flux:field>
                    <flux:label>Botón de oferta</flux:label>
                    <flux:checkbox label="Mostrar botón de oferta" wire:model="showOfferButton" />
                </flux:field>

                <div class="space-y-4 mt-4" x-show="$wire.showOfferButton">
                    <flux:input label="Texto del botón" placeholder="Por ejemplo: Ver oferta" wire:model="offerText" />
                    <flux:input label="URL del enlace" placeholder="URL de destino al hacer clic"
                        wire:model="offerUrl" />
                </div>
            </div>

            <flux:input label="Colspan" placeholder="colspan" wire:model="colspan" type="number" max="12" min="1" />
            <div class="flex">
                <flux:spacer />
                <flux:button type="submit" variant="primary">Guardar cambios</flux:button>
            </div>
        </form>
    </flux:modal>
</x-dashboard.editor.card-elements>