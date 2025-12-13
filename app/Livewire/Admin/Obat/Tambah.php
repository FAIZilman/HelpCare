<?php

namespace App\Livewire\Admin\Obat;

use App\Models\Obat;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;

class Tambah extends Component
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

    #[Validate('required|image|max:10240')]
    public $path_obat;

    public $flashMessage;

    public function save()
    {
        $validated = $this->validate();

        if ($this->path_obat) {
            $validated['path_obat'] = $this->path_obat->store('obats', 'public');
        }

        try {
            Obat::create([
                "nama_obat" => $this->nama_obat,
                "slug" => Str::slug($this->nama_obat),
                "id_kategori" => $this->id_kategori,
                "path_obat" => $validated['path_obat'],
                "stok_obat" => $this->stok_obat,
                "harga_obat" => $this->harga_obat,
                "tanggal_expired" => $this->tanggal_expired,
                "description_obat" => $this->description_obat,
                "indikasi_sakit" => $this->indikasi_sakit,
                "kandungan_zat_aktif" => $this->kandungan_zat_aktif,
                "dosis" => $this->dosis,
                "produksi" => $this->produksi,
            ]);

            // Success notification
            flash()->success('Data Berhasil Ditambahkan!');
            $this->dispatch('obatAdded');

            // Reset form
            $this->reset(['nama_obat', 'stok_obat', 'harga_obat', 'tanggal_expired', 'id_kategori', 'path_obat', 'indikasi_sakit', 'kandungan_zat_aktif', 'produksi', 'dosis']);

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function render()
    {
        return view('livewire.admin.obat.tambah');
    }
}