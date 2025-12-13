<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediksi extends Model
{
    /** @use HasFactory<\Database\Factories\PrediksiFactory> */
    use HasFactory;

    protected $fillable = ['id_obat', 'hasil_prediksi'];
}