<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CartController extends Controller
{
    public function produk()
    {
        $products = Product::all();

        return view('user.produk', compact('products'));
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock < 1) {
            return back()->with('success', 'Stok produk habis');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            if ($cart[$id]['qty'] < $product->stock) {
                $cart[$id]['qty']++;
            }
        } else {

            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'qty' => 1,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function keranjang()
    {
        return view('user.keranjang');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return back();
    }
}
