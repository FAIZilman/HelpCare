<?php

namespace App\Livewire\Admin\RequestResepObat;

use Livewire\Component;
use App\Models\RequestResepObat;
use Livewire\Attributes\Validate;

class Tambah extends Component
{
    #[Validate('required')]
    public $keluhan = '';

    #[Validate('required')]
    public $id_pasien;
    public $alasan_permintaan;

    public $status;

    public $catatan_dokter;

    public $flashMessage;

    public function save()
    {
        $validated = $this->validate();

        try {
            RequestResepObat::create([
                "id_pasien" => $this->id_pasien,
                "keluhan" => $this->keluhan,
                "alasan_permintaan" => $this->alasan_permintaan ?? null,
                "catatan_dokter" => $this->catatan_dokter ?? null,
                "status" => 'menunggu'
            ]);

            // Success notification
            flash()->success('Data Berhasil Ditambahkan!');

            // Reset form
            $this->reset(['id_pasien', 'keluhan', 'alasan_permintaan', 'catatan_dokter']);

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function render()
    {
        return view('livewire.admin.request-resep-obat.tambah');
    }
}