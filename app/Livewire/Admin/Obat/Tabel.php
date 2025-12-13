<?php

namespace App\Livewire\Admin\Obat;

use App\Models\Obat;
use Livewire\Component;
use Livewire\WithPagination;

class Tabel extends Component
{
    use WithPagination;
    protected $listeners = ['obatAdded' => '$refresh'];

    public $search;

    public function search()
    {
        $this->resetPage();
    }

    public function obats()
    {
        return Obat::where('nama_obat', 'like', '%' . $this->search . '%')->orderByDesc('created_at')->simplePaginate(8);
    }

    public function delete($id)
    {
        Obat::where('id', '=', $id)->delete();
        flash()->success('Data Berhasil Di Hapus!');
        $this->dispatch('obatAdded');
    }
    public function render()
    {
        return view('livewire.admin.obat.tabel', [
            'obats' => $this->obats()
        ]);
    }
}