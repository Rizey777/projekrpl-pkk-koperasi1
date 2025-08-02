<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
{
     
    $cartItems = session('cart', []);

    $totalPrice = array_sum(array_map(function ($item) {
        return $item['price'] * $item['quantity'];
    }, $cartItems));

    return view('cart.index', compact('cartItems', 'totalPrice'));
}


 public function addToCart(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        $cart[$id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'image' => $product->image, // ✅ INI HARUS ADA
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
}



    public function remove($id)
{
    $cart = session()->get('cart', []);
    unset($cart[$id]);
    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
}

public function checkoutProcess(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_class' => 'required|string|max:255',
        'contact' => 'required|string|max:20',
        'delivery_option' => 'required|in:pickup,delivery',
    ]);

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->back()->with('error', 'Keranjang kosong.');
    }

    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    $deliveryOption = $request->delivery_option;
    $deliveryFee = $deliveryOption === 'delivery' ? 2000 : 0;

    $totalPrice = $subtotal + $deliveryFee;

    $order = Order::create([
        'formatted_id' => strtoupper(Str::random(8)), // ID abstrak
        'customer_name' => $request->customer_name,
        'customer_class' => $request->customer_class,
        'contact' => $request->contact,
        'delivery_option' => $deliveryOption,
        'total_price' => $totalPrice,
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



}
