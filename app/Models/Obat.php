<?php

namespace App\Models;

use App\Models\Kategoriobat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Obat extends Model
{
    /** @use HasFactory<\Database\Factories\ObatFactory> */
    use HasFactory;

    protected $casts = [
        'tanggal_expired' => 'datetime',
    ];

    protected $fillable = [
        'id_kategori',
        'slug',
        'nama_obat',
        'path_obat',
        'stok_obat',
        'harga_obat',
        'description_obat',
        'indikasi_sakit',
        'kandungan_zat_aktif',
        'dosis',
        'produksi',
        'tanggal_expired',
    ];

    public function kategoriobat(): BelongsTo
    {
        return $this->belongsTo(Kategoriobat::class, 'id_kategori');
    }
}