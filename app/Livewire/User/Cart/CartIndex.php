<?php

namespace App\Livewire\User\Cart;

use App\Models\Cart;
use Livewire\Component;
use App\Models\CartItem;

class CartIndex extends Component
{

    public $cart;

    public function mount()
    {
        $this->cart = $this->cart();
    }

    public function cart()
    {
        return Cart::where('user_id', auth()->id())
            ->first();
    }

    public function cartItems()
    {
        // $a = CartItem::where('cart_id', $this->cart());
        // return $a->with('obat')->get();
        if ($this->cart) {
            return CartItem::with('obat')->where('cart_id', $this->cart->id)->get();
        }
    }

    public function removeCartItem($cartId)
    {
        if (count([$cartId]) == 1) {
            CartItem::where('id', $cartId)->delete();
        } else {
            CartItem::whereBetween('id', [$cartId])->delete();
        }
        $this->dispatch('cartUpdated');
    }
    public function render()
    {
        return view('livewire.user.cart.cart-index', [
            'cartItems' => $this->cartItems()
        ]);
    }
}