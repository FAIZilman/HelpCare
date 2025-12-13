<?php

namespace App\Livewire\Admin\Obat;

use App\Models\Obat;
use Livewire\Component;
use App\Events\ObatCreated;

class PengambilanObat extends Component
{
    public $stok = 1;

    public function updateStok($obatId)
    {
        $obat = Obat::find($obatId);
        if ($this->stok > $obat->stok_obat) {
            flash()->info(' Stok obat Yang diambil melebihi stok tersedia.');
            return redirect()->back();
        } elseif ($this->stok < $obat->stok_obat) {
            $obat->stok_obat = $obat->stok_obat - (int) $this->stok;
            $obat->save();
        }
        flash()->success($this->stok . ' Stok obat berhasil Di Ambil.');
        broadcast(new ObatCreated($obat));
        $this->dispatch('obatAdded');
        // $this->dispatch('obatNotifAdded');
    }

    public function obats()
    {
        return Obat::select('id', 'nama_obat as name', 'stok_obat as stock', 'harga_obat as price', 'description_obat as description')->get();
    }
    public function render()
    {
        return view('livewire.admin.obat.pengambilan-obat', [
            'obats' => $this->obats()
        ]);
    }
}