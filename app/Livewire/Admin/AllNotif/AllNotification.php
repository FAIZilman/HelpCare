<?php

namespace App\Livewire\Admin\AllNotif;

use App\Models\Obat;
use Livewire\Component;
use App\Models\Prescription;

class AllNotification extends Component
{
    public function obats()
    {
        return Obat::select('id', 'slug', 'nama_obat', 'stok_obat', 'created_at')->where('stok_obat', '<=', 20)
            ->get();
    }

    public function reseps()
    {

        return Prescription::select('id', 'doctor_id', 'nomor_antrian', 'medicine_name', 'quantity', 'dosis', 'status', 'created_at')->with('dokter')->where('status', '=', 'pending')
            ->get();
    }

    public function countNotif()
    {

        return count($this->obats()) + count($this->reseps());
    }

    public function render()
    {
        return view('livewire.admin.all-notif.all-notification', [
            'obats' => $this->obats(),
            'reseps' => $this->reseps(),
            'countNotif' => $this->countNotif()
        ]);
    }
}