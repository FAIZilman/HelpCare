<?php

namespace App\Livewire\Components\Mycomp;

use App\Models\Obat;
use Livewire\Component;

class Counter extends Component
{
    public $stok_obat;

    public $count = 1;


    public function increment()
    {
        if ($this->count <= $this->stok_obat) {
            $this->count++;
        }
    }

    public function decrement()
    {
        if ($this->count > 1) {
            $this->count--;
        }
    }

    public function mount($idObat)
    {
        $obatMount = Obat::find($idObat);

        $this->stok_obat = $obatMount->stok_obat;
    }

    public function render()
    {
        return view('livewire.components.mycomp.counter');
    }
}