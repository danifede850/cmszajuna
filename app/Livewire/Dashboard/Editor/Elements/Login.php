<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Login extends Component
{
    public $content;
    public $loginAdmin = false;
    public $isCAP = false;
    public $redes = [
        [
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/zajunacollege/',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/channel/UCnqQbO3sYhPmZpQ4Qw0w6xg',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Twitter',
            'url' => 'https://twitter.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
    ];

    public function mount($content = [])
    {
        $this->content = $content;
        $this->isCAP = request()->url() === 'https://caplms.sena.edu.co/';
        if ($this->isCAP) {
            $this->loginAdmin = true;
        }
    }

    public function toggleLogin()
    {
        $this->loginAdmin = !$this->loginAdmin;
    }

    public function render()
    {
        return view('livewire.dashboard.editor.elements.login');
    }
}
