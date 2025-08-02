<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        return view('checkout.index', compact('cart'));
        
    }

    public function process(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required',
            'customer_class' => 'required',
            'contact' => 'required',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'customer_class' => $data['customer_class'],
            'contact' => $data['contact'],
            'total_price' => $total,
        ]);

        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        session()->forget('cart');
      return redirect()->route('confirm.index', $order->id);

    }

    public function history()
    {
        $orders = Order::with('items.product')->latest()->get();
       return view('history.index', compact('orders'));

    }

    public function confirm($id)
{
    $order = Order::with('items.product')->findOrFail($id);
    return view('confirm.index', compact('order'));
}

public function success($id)
{
    $order = Order::with('items.product')->findOrFail($id);

    return view('success.index', compact('order'));
}


}

