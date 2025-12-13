<?php

namespace App\Livewire\Admin\Obat;

use App\Models\Obat;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

class FormEdit extends Component
{
    use WithFileUploads;

    #[Validate('required')]
    public $nama_obat = '';

    #[Validate('required')]
    public $id_kategori;

    #[Validate('required')]
    public $stok_obat = 0;

    #[Validate('required')]
    public $harga_obat = 0;

    #[Validate('required')]
    public $tanggal_expired;
    #[Validate('required')]
    public $indikasi_sakit;
    #[Validate('required')]
    public $kandungan_zat_aktif;
    #[Validate('required')]
    public $dosis;
    #[Validate('required')]
    public $produksi;
    #[Validate('required')]
    public $description_obat;

    #[Validate('max:10240')]
    public $path_obat;
    public $path_obat_sebelumnya;

    public $flashMessage;
    public $obat;


    public function update()
    {
        $validated = $this->validate();

        try {
            if ($this->path_obat) {
                $validated['path_obat'] = $this->path_obat->store('obats', 'public');
                Storage::disk('public')->delete($this->path_obat_sebelumnya);
                $this->obat->update([
                    "nama_obat" => $this->nama_obat,
                    "slug" => Str::slug($this->nama_obat),
                    "id_kategori" => $this->id_kategori,
                    "path_obat" => $validated['path_obat'] ?? $this->path_obat_sebelumnya,
                    "stok_obat" => $this->stok_obat,
                    "harga_obat" => $this->harga_obat,
                    "tanggal_expired" => $this->tanggal_expired,
                    "description_obat" => $this->description_obat,
                    "indikasi_sakit" => $this->indikasi_sakit,
                    "kandungan_zat_aktif" => $this->kandungan_zat_aktif,
                    "dosis" => $this->dosis,
                    "produksi" => $this->produksi,
                ]);
            } else {
                $this->obat->update([
                    "nama_obat" => $this->nama_obat,
                    "slug" => Str::slug($this->nama_obat),
                    "id_kategori" => $this->id_kategori,
                    "stok_obat" => $this->stok_obat,
                    "harga_obat" => $this->harga_obat,
                    "tanggal_expired" => $this->tanggal_expired,
                    "description_obat" => $this->description_obat,
                    "indikasi_sakit" => $this->indikasi_sakit,
                    "kandungan_zat_aktif" => $this->kandungan_zat_aktif,
                    "dosis" => $this->dosis,
                    "produksi" => $this->produksi,
                ]);
            }

            // Success notification
            flash()->success('Data Berhasil Di Updated!');

            return redirect()->route('admin.obat');

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function mount($id)
    {

        $this->obat = Obat::find($id);
        // if ($this->id_kategori) {
        // $this->path_obat = $this->obat->path_obat;
        $this->id_kategori = $this->obat->id_kategori;
        $this->nama_obat = $this->obat->nama_obat;
        $this->stok_obat = $this->obat->stok_obat;
        $this->harga_obat = $this->obat->harga_obat;
        $this->description_obat = $this->obat->description_obat;
        $this->indikasi_sakit = $this->obat->indikasi_sakit;
        $this->kandungan_zat_aktif = $this->obat->kandungan_zat_aktif;
        $this->dosis = $this->obat->dosis;
        $this->produksi = $this->obat->produksi;
        $this->tanggal_expired = $this->obat->tanggal_expired->format('Y-m-d');
        $this->path_obat_sebelumnya = $this->obat->path_obat;
        // }
    }
    public function render()
    {
        // @dd($this->path_obat_sebelumnya);
        // @dd($this->path_obat_sebelumnya);
        return view('livewire.admin.obat.form-edit', [
            "countObat" => Obat::count()
        ]);
    }
}