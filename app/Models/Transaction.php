<?php

namespace App\Models;

use App\Models\TransactionItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'alamat_lengkap',   // checkout / buy_now
        'total_bayar',
        'provinsi',
        'kota/kabupaten',
        'kota/kabupaten',
        'kode_pos',
        'pengiriman',
        'metode_pembayaran',
        'tipe_transaksi',
        'total_bayar',
        'status_pembayaran',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}