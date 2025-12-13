<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\Obat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    /** @use HasFactory<\Database\Factories\CartItemFactory> */
    use HasFactory;

    protected $fillable = ['cart_id', 'obat_id', 'jumlah_obat', 'harga', 'subtotal'];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}