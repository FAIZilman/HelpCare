<?php

namespace App\Livewire\Admin\Obat;

use App\Models\Obat;
use Livewire\Component;

class ShowNotif extends Component
{
    public $queue = [];     // antrian peringatan
    public $current = null; // notifikasi yang sedang tampil

    public function mount()
    {
        $threshold = 20;

        $menipis = Obat::where('stok_obat', '<=', $threshold)->orderByDesc('created_at')->get();

        foreach ($menipis as $obat) {
            $this->queue[] = [
                'id' => $obat->id,
                'pesan' => "Stok {$obat->nama_obat} menipis ({$obat->stok_obat})",
                'harga' => $obat->harga_obat
            ];
        }

        // Tampilkan notifikasi pertama
        $this->tampilkanBerikutnya();
    }

    public function tampilkanBerikutnya()
    {
        // Jika masih ada antrian
        if (count($this->queue) > 0) {
            $this->current = array_shift($this->queue);
        }
        $this->dispatch('lanjutkan');
    }

    public function lihatDetail($id)
    {
        return redirect()->route('admin.obat.show', ['id' => $id]);
    }
    public function render()
    {
        return view('livewire.admin.obat.show-notif');
    }
}