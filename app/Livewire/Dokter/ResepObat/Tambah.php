<?php

namespace App\Livewire\Dokter\ResepObat;

use Livewire\Component;
use App\Events\ResepCreated;
use App\Models\Prescription;
use Livewire\Attributes\Validate;

class Tambah extends Component
{

    #[Validate('required')]
    public $medicine_name;
    #[Validate('required')]
    public $instructions;
    #[Validate('required')]
    public $quantity;
    #[Validate('required')]
    public $expiration_date;
    #[Validate('required')]
    public $dosis;

    public function save()
    {
        $validated = $this->validate();

        $today = now()->toDateString();
        $last = Prescription::where('tanggal', $today)->lockForUpdate()->max('nomor_antrian');


        $nextAntrian = ($last ?? 0) + 1;


        try {
            $resep = Prescription::create([
                "nomor_antrian" => $nextAntrian,
                "doctor_id" => auth()->user()->id,
                "medicine_name" => $this->medicine_name,
                "instructions" => $this->instructions,
                "quantity" => $this->quantity,
                "dosis" => $this->dosis,
                "expiration_date" => $this->expiration_date,
                "status" => $this->status ?? 'pending',
                "tanggal" => $today,
            ]);

            broadcast(new ResepCreated($resep))->toOthers();
            // Success notification
            flash()->success('Data Berhasil Ditambahkan!');


            // Reset form
            $this->dispatch('resepObatDokterAdded');
            $this->reset(['medicine_name', 'instructions', 'quantity', 'dosis', 'expiration_date']);

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function render()
    {
        return view('livewire.dokter.resep-obat.tambah');
    }
}