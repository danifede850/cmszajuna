<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class Banners extends Component
{
    use WithFileUploads;

    public $banners = [];
    public $bannerLinks = [];
    public $newBannerLink = [];
    public $uploadedBanners = [];
    public $newBanners = [];

    public function uploadBanners()
    {
        foreach ($this->banners as $banner) {
            $path = $banner->store('banners', 'public'); // Guarda en storage/public/banners
            $this->uploadedBanners[] = [
                'path' => asset("storage/$path"),
                'url' => '',
            ];
        }
        $this->banners = []; // Limpia el array después de subir
    }

    public function updateBannerUrl($index)
    {
        if (!empty($this->newBannerLink[$index])) {
            $this->uploadedBanners[$index]['url'] = $this->newBannerLink[$index];
            $this->newBannerLink[$index] = '';
        }
    }

    public function replaceBanner($index)
    {
        if (!empty($this->newBanners[$index])) {
            $path = $this->newBanners[$index]->store('banners', 'public');
            $this->uploadedBanners[$index]['path'] = asset("storage/$path");
            $this->newBanners[$index] = null;
        }
    }

    public function removeBanner($index)
    {
        unset($this->uploadedBanners[$index]);
        $this->uploadedBanners = array_values($this->uploadedBanners);
    }

    public function render()
    {
        return view('livewire.banners');
    }
}
