<?php

namespace App\Livewire\Dokter\ResepObat;

use Livewire\Component;
use App\Models\Prescription;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Crypt;

class FormEdit extends Component
{
    public $resep;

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

    public function update()
    {
        $validated = $this->validate();

        try {

            $this->resep->update([
                "medicine_name" => $this->medicine_name,
                "instructions" => $this->instructions,
                "quantity" => $this->quantity,
                "dosis" => $this->dosis,
                "expiration_date" => $this->expiration_date,
            ]);
            // Success notification
            flash()->success('Data Berhasil Di Updated!');
            return redirect()->route('dokter.resepObat');
        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function mount($id)
    {
        $this->resep = Prescription::find(Crypt::decrypt($id));
        $this->medicine_name = $this->resep->medicine_name;
        $this->instructions = $this->resep->instructions;
        $this->quantity = $this->resep->quantity;
        $this->expiration_date = $this->resep->expiration_date;
        $this->dosis = $this->resep->dosis;
    }


    public function render()
    {
        return view('livewire.dokter.resep-obat.form-edit');
    }
}