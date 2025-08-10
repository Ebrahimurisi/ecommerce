<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getUserCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        } else {
            $cartId = session('cart_id');
            $cart = Cart::find($cartId);
            if (!$cart) {
                $cart = Cart::create();
                session(['cart_id' => $cart->id]);
            }
            return $cart;
        }
    }

    public function index()
    {
        $cart = $this->getUserCart();
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $productId)
    {
        $cart = $this->getUserCart();
        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create(['product_id' => $productId, 'quantity' => 1]);
        }

        return redirect()->route('cart.index');
    }

    public function update(Request $request, $itemId)
    {
        $item = CartItem::findOrFail($itemId);
        $item->quantity = $request->quantity;
        $item->save();

        return back();
    }

    public function remove($itemId)
    {
        CartItem::destroy($itemId);
        return back();
    }
}
