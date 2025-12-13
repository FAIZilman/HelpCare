<?php

namespace App\Livewire\Components\Mycomp;

use Livewire\Component;

class FlashMessage extends Component
{

    public ?string $message = null;
    public ?string $type = 'success'; // success, error, warning

    protected $listeners = [];
    public function showMessage(string $message, string $type = 'success')
    {
        $this->message = $message;
        $this->type = $type;

        // auto clear setelah 3 detik
        $this->dispatchBrowserEvent('flash-message-clear');
    }
    public function render()
    {
        return view('livewire.components.mycomp.flash-message');
    }
}