<?php

namespace App\Livewire\Admin\ResepObat;

use App\Models\Prescription;
use Livewire\Component;
use Livewire\WithPagination;

class Tabel extends Component
{
    use WithPagination;
    protected $listeners = ['resepObatDokterAdded' => '$refresh'];

    public function reseps()
    {
        return Prescription::orderByDesc('created_at')->paginate(15);
    }

    public function delete($id)
    {
        Prescription::where('id', '=', $id)->delete();
        flash()->success('Data Berhasil Di Hapus!');
        $this->dispatch('resepObatDokterAdded');

    }

    public function render()
    {
        return view('livewire.admin.resep-obat.tabel', [
            'reseps' => $this->reseps()
        ]);
    }
}