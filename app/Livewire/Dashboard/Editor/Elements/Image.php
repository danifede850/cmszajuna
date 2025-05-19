<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;
use Livewire\WithFileUploads;
class Image extends Component
{
    use WithFileUploads;

    public $content;

    public $parentId;

    public $src;

    public $showFileManager = false;

    protected $listeners = ['imagenSeleccionada' => 'seleccionarImagen'];

    public function updatedSrc()
    {
        $this->validate([
            'src' => 'required|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        $this->src->store('images', 'public');

        $this->content['src'] = asset('storage/images/' . $this->src->hashName());
    }
    
    public function seleccionarImagen($url)
    {
        $this->content['src'] = $url;
    }
    
    public function abrirSelector()
    {
        $this->dispatch('openSelectorImagenes');
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.image');
    }
}
