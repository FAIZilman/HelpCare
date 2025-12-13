<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestResepObat extends Model
{
    /** @use HasFactory<\Database\Factories\RequestResepObatFactory> */
    use HasFactory;

    protected $fillable = ['id_pasien', 'keluhan', 'alasan_permintaan', 'status', 'catatan_dokter'];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pasien');
    }

}