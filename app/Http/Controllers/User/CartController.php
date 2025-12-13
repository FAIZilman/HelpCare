<?php

namespace App\Http\Controllers\User;

use App\Models\Cart;
use App\Models\Obat;
use App\Models\CartItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    public function index()
    {
        // $cart = Cart::where('user_id', auth()->id())
        //     ->first();

        // $cartItems = CartItem::with('obat')->where('cart_id', '=', $cart->id)->get();

        return view('pages.user.cart.index', [
            // 'cartItems' => $cartItems,
        ]);
    }


    public function addToCart(Request $request, $slug)
    {
        $obat = Obat::where('slug', '=', $slug)->first();

        if (!auth()->user()) {
            flash()->option('position', 'bottom-right')->info('Anda Harus Login Terlebih Dahulu');
            return redirect()->route('obat.detail', ['slug' => $obat->slug]);
        }

        $user = auth()->user();

        // cek stok
        if ($request->jumlah_obat > $obat->stok_obat) {
            flash()->option('position', 'bottom-right')->info('Jumlah Melebihi Stok Yang Tersedia');
            return redirect()->route('obat.detail', ['slug' => $obat->slug]);
        }

        // 1. cari cart active user, atau buat jika belum ada
        $cart = Cart::firstOrCreate(
            [
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'total' => 0
            ]
        );

        // 2. cek apakah item sudah ada
        $item = CartItem::where('cart_id', $cart->id)
            ->where('obat_id', $obat->id)
            ->first();

        if ($item) {
            // update jumlah
            $item->jumlah_obat = $request->jumlah_obat;

            // cek stok lagi jika digabung
            if ($item->jumlah_obat > $obat->stok_obat) {
                flash()->option('position', 'bottom-right')->info('Jumlah Melebihi Stok Yang Tersedia');
                return redirect()->route('obat.detail', ['slug' => $obat->slug]);
            }

            $item->subtotal = $item->jumlah_obat * $obat->harga_obat;
            $item->save();
        } else {

            // item baru
            CartItem::create([
                'cart_id' => $cart->id,
                'obat_id' => $obat->id,
                'jumlah_obat' => $request->jumlah_obat,
                'harga' => $obat->harga_obat,
                'subtotal' => $obat->harga_obat * $request->jumlah_obat,
            ]);
        }

        // 3. update total cart
        $cart->total = $cart->items()->sum('subtotal');
        $cart->save();

        flash()->option('position', 'bottom-right')->success('Data Berhasil Ditambahkan di Cart');
        return redirect()->route('cart');
    }

}