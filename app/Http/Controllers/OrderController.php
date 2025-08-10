<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $cart = (new CartController)->getUserCart();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة');
        }
        return view('orders.create', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = (new CartController)->getUserCart();

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $cart->items->sum(fn($item) => $item->quantity * $item->product->price),
            'status' => 'pending',
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // حذف محتويات السلة بعد الطلب
        $cart->items()->delete();

        return redirect()->route('orders.show', $order->id)->with('success', 'تم إنشاء الطلب بنجاح');
    }
}
