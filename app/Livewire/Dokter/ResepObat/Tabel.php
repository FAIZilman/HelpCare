<?php

namespace App\Livewire\Dokter\ResepObat;

use Livewire\Component;
use App\Models\Prescription;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Crypt;

class Tabel extends Component
{
    use WithPagination;

    public $userId;
    protected $listeners = ['resepObatDokterAdded' => '$refresh'];

    public function mount($id)
    {
        $this->userId = $id;
    }

    public function reseps()
    {
        return Prescription::where('doctor_id', '=', $this->userId)->orderByDesc('created_at')->paginate(15);
    }

    public function delete($id)
    {
        Prescription::where('id', '=', $id)->delete();
        flash()->success('Data Berhasil Di Hapus!');

    }

    public function render()
    {
        return view('livewire.dokter.resep-obat.tabel', [
            'reseps' => $this->reseps()
        ]);
    }
}