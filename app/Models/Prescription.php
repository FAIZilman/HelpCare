<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prescription extends Model
{
    /** @use HasFactory<\Database\Factories\PrescriptionFactory> */
    use HasFactory;

    protected $fillable = ['nomor_antrian', 'doctor_id', 'medicine_name', 'instructions', 'quantity', 'dosis', 'expiration_date', 'status', 'tanggal', 'is_read'];

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}