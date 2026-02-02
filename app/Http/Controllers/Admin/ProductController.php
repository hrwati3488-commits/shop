<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        return view('admin.produk.buat');
    }

    public function store(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'nullable',
            'image' => 'nullable|image',
        ]);

        $imageName = null;
        if ($r->hasFile('image')) {
            $imageName = time().'.'.$r->image->extension();
            $r->image->move(public_path('storage/produk'), $imageName);
        }

        Product::create([
            'name' => $r->name,
            'price' => $r->price,
            'stock' => $r->stock,
            'description' => $r->description,
            'image' => $imageName,
        ]);

        return redirect('/admin/produk')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.produk.edit', compact('product'));
    }

    public function update(Request $r, $id)
    {
        $product = Product::findOrFail($id);

        $r->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'description' => 'nullable',
            'image' => 'nullable|image',
        ]);

        $data = $r->only('name', 'price', 'stock', 'description');

        if ($r->hasFile('image')) {
            $imageName = time().'.'.$r->image->extension();
            $r->image->move(public_path('storage/produk'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect('/admin/produk')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/admin/produk')
            ->with('success', 'Produk berhasil dihapus');
    }
}
