<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;



class ProductController extends Controller
{
public function index()
{
    $makanan = Product::where('kategori', 'Makanan')->get();
    $minuman = Product::where('kategori', 'Minuman')->get();
    $kerajinan = Product::where('kategori', 'Kerajinan')->get();

    // Jumlah total item di cart
    $cartItems = Session::get('cart', []);
    $totalCartItems = array_sum(array_column($cartItems, 'quantity'));

    return view('products.index', compact('makanan', 'minuman', 'kerajinan', 'totalCartItems'));
}
public function create()
{
    return view('products.create');
}


public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'kategori' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $imagePath = $request->file('image')->store('produk', 'public');

    Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
        'kategori' => $request->kategori,
        'image' => $imagePath,
    ]);

    return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
}



}
