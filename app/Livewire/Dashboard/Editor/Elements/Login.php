<?php

namespace App\Livewire\Dashboard\Editor\Elements;

use Livewire\Component;

class Login extends Component
{
    public $content;
    public $pageId;
    public $loginAdmin = false;
    public $isCAP = false;
    public $colspan;
    public $redes = [
        [
            'name' => 'Facebook',
            'url' => 'https://www.facebook.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/facebook-icon.svg',
        ],
        [
            'name' => 'Instagram',
            'url' => 'https://www.instagram.com/zajunacollege/',
            'image' => 'https://zajuna.sena.edu.co/img/icons/instagram-icon.svg',
        ],
        [
            'name' => 'Youtube',
            'url' => 'https://www.youtube.com/channel/UCnqQbO3sYhPmZpQ4Qw0w6xg',
            'image' => 'https://zajuna.sena.edu.co/img/icons/youtube-icon.svg',
        ],
        [
            'name' => 'Twitter',
            'url' => 'https://twitter.com/zajunacollege',
            'image' => 'https://zajuna.sena.edu.co/img/icons/x-icon.svg',
        ],
    ];

    public function mount($content = [])
    {
        $this->content = $content;
        $this->colspan = $this->content['colspan'] ?? 12;
        $this->isCAP = request()->url() === 'https://caplms.sena.edu.co/';
        if ($this->isCAP) {
            $this->loginAdmin = true;
        }
    }

    public function updateColspan()
    {
        $this->validate([
            'colspan' => 'required|integer|min:1|max:12',
        ]);
        $this->content['colspan'] = $this->colspan;
    }

    public function saveChanges()
    {
        $this->dispatch('edit-element', id: $this->content['id'], object: [
            'colspan' => $this->colspan,
        ]);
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
