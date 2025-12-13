<?php

namespace App\Livewire\User\Obat;

use App\Models\Obat;
use Livewire\Component;
use App\Models\Kategoriobat;
use Livewire\WithPagination;
// use App\Models\Obat;

class ObatUser extends Component
{
    use WithPagination;

    public $kategoriobats;
    public $query = '';

    public function mount()
    {
        $this->kategoriobats = Kategoriobat::select('id', 'nama_kategori', 'slug_kategori')->get();
    }

    public function getObatsProperty()
    {
        return Obat::with('kategoriobat')
            ->select('id', 'id_kategori', 'nama_obat', 'harga_obat', 'path_obat', 'slug')
            ->where('nama_obat', 'like', "%{$this->query}%")
            ->paginate(20);
    }


    public function search()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.user.obat.obat-user', [
            'obats' => $this->getObatsProperty()
        ]);
    }
}