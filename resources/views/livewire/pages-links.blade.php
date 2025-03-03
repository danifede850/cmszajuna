<flux:navlist.group heading="Paginas" expandable :expanded="false">
    @foreach($pages as $page)
        <flux:navlist.item href="{{ route('dashboard.page', $page->id) }}">{{ $page->name }}</flux:navlist.item>
    @endforeach
    <flux:modal.trigger name="create-page">
        <flux:navlist.item href="" icon="plus">Crear Página</flux:navlist.item>
    </flux:modal.trigger>
    <flux:modal name="create-page" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Crear Página</flux:heading>
                <flux:subheading>Crea una nueva página para organizar y estructurar tu contenido de manera eficiente. Las páginas te permiten segmentar la información, facilitar la navegación de los usuarios y mantener tu sitio web ordenado. Asigna un nombre claro y descriptivo que refleje el propósito de esta sección y ayude a los usuarios a encontrar fácilmente lo que buscan.</flux:subheading>
            </div>

            <flux:input wire:model="name" label="Nombre" placeholder="Nombre de la página" />

            <div class="flex">
                <flux:spacer />

                <flux:button wire:click="createPage" type="submit" variant="primary">Crear Página</flux:button>
            </div>
        </div>
    </flux:modal>
</flux:navlist.group>