<?php

namespace App\Livewire\User\Cart;

use App\Models\Cart;
use Livewire\Component;
use App\Models\CartItem;

class ShoppingCart extends Component
{
    public $userId;

    protected $listeners = ['cartUpdated' => 'countCart'];

    public function mount($userId)
    {
        $this->userId = $userId;
    }

    public function countCart()
    {
        if (auth()->user()) {
            $cart = Cart::where('user_id', '=', $this->userId)->first();
            if ($cart) {
                return CartItem::where('cart_id', '=', $cart->id)->count();
            }
        }
    }

    public function render()
    {
        return view('livewire.user.cart.shopping-cart', [
            'countCart' => $this->countCart()
        ]);
    }
}