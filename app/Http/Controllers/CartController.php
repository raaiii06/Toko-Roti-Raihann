<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
class CartController extends Controller
{
    public function add(Product $product)
{
    $cart = session()->get('cart', []);

    $jumlah = ($cart[$product->id] ?? 0) + 1;

    if ($jumlah > $product->stock) {
        return redirect()->route('products.index')
            ->with('error', 'Stok tidak mencukupi.');
    }

    $cart[$product->id] = $jumlah;
    session()->put('cart', $cart);

    return redirect()->route('products.index')
        ->with('success', 'Produk ditambahkan ke keranjang.');
}

public function index()
{
    $cart = session()->get('cart', []);

    $products = Product::whereIn('id', array_keys($cart))->get();

    $total = 0;
    foreach ($products as $product) {
        $total += $product->price * $cart[$product->id];
    }

    return view('cart.index', compact('cart', 'products', 'total'));
}

public function checkout()
{
    $cart = session()->get('cart', []);

    // 1) Keranjang tidak boleh kosong
    if (empty($cart)) {
        return redirect()->route('cart.index')
            ->with('error', 'Keranjang masih kosong.');
    }

    $products = Product::whereIn('id', array_keys($cart))->get();

    // 2) Cek stok semua produk dulu, sebelum menyimpan apa pun
    foreach ($products as $product) {
        if ($cart[$product->id] > $product->stock) {
            return redirect()->route('cart.index')
                ->with('error', 'Stok ' . $product->name . ' tidak mencukupi.');
        }
    }

    $total = 0;
    foreach ($products as $product) {
        $total += $product->price * $cart[$product->id];
    }

    // 3) Simpan pesanan
    $order = Order::create([
        'user_id' => auth()->id(),
        'total'   => $total,
    ]);

    // 4) Simpan tiap item, lalu kurangi stok
    foreach ($products as $product) {
        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
            'quantity'   => $cart[$product->id],
            'price'      => $product->price,
        ]);

        $product->update([
            'stock' => $product->stock - $cart[$product->id],
        ]);
    }

    // 5) Kosongkan keranjang
    session()->forget('cart');

    return redirect()->route('products.index')
        ->with('success', 'Checkout berhasil!');
}
}
