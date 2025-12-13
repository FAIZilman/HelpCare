<?php

namespace App\Livewire\Admin\RequestResepObat;

use App\Models\Obat;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\RequestResepObat;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

class FormEdit extends Component
{
    #[Validate('required')]
    public $keluhan = '';

    #[Validate('required')]
    public $id_pasien;
    public $alasan_permintaan;
    public $status;
    public $catatan_dokter;
    public $flashMessage;
    public $requestResepObat;

    public function update()
    {
        $validated = $this->validate();

        try {
            $this->requestResepObat->update([
                "id_pasien" => $this->id_pasien,
                "keluhan" => $this->keluhan,
                "alasan_permintaan" => $this->alasan_permintaan ?? null,
                "catatan_dokter" => $this->catatan_dokter ?? null,
                "status" => 'menunggu'
            ]);
            // Success notification
            flash()->success('Data Berhasil Di Updated!');

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function mount($id)
    {
        $this->requestResepObat = RequestResepObat::find($id);

        $this->id_pasien = $this->requestResepObat->id_pasien;
        $this->keluhan = $this->requestResepObat->keluhan;
        $this->alasan_permintaan = $this->requestResepObat->alasan_permintaan;
        $this->status = $this->requestResepObat->status;
        $this->catatan_dokter = $this->requestResepObat->catatan_dokter;
    }
    public function render()
    {
        return view('livewire.admin.request-resep-obat.form-edit', [
            // "countObat" => Obat::count()
        ]);
    }
}