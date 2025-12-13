<?php

namespace App\Livewire\Admin\Obat;

use App\Models\Obat;
use App\Models\Prescription;
use Livewire\Component;

class Notification extends Component
{

    public function combines()
    {
        $obat = Obat::select('id', 'slug', 'nama_obat', 'stok_obat', 'created_at')->where('stok_obat', '<=', 20)
            ->get();

        $resep = Prescription::select('id', 'medicine_name', 'status', 'created_at')->where('status', '=', 'pending')
            ->get();

        // Gabungkan dan urutkan berdasarkan waktu terbaru
        return $obat->merge($resep)->sortByDesc('created_at');
    }

    public function render()
    {
        return view('livewire.admin.obat.notification', [
            'combines' => $this->combines()
        ]);
    }
}