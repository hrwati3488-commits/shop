<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function checkout()
    {
        $cart = session('cart');

        if (!$cart || count($cart) === 0) {
            return redirect('/produk');
        }

        DB::transaction(function () use ($cart) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart as $productId => $item) {
                PesananItem::create([
                    'pesanan_id' => $pesanan->id,
                    'product_id' => $productId,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                ]);

                Product::where('id', $productId)
                    ->decrement('stock', $item['qty']);
            }
        });

        session()->forget('cart');

        return redirect('/pesanan')->with('success', 'Pesanan berhasil dibuat');
    }

    public function index()
    {
        $pesanan = Pesanan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.pesanan', compact('pesanan'));
    }

    public function batal($id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($pesanan->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan');
        }

        foreach ($pesanan->items ?? [] as $item) {
            Product::where('id', $item->product_id)
                ->increment('stock', $item->qty);
        }

        $pesanan->update([
            'status' => 'dibatalkan',
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }
}
