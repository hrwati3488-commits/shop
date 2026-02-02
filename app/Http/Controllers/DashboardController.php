<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {

        $produkTerbaru = DB::table('products')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();


        $produkTerlaris = DB::table('products')
            ->leftJoin('pesanan_items', 'products.id', '=', 'pesanan_items.product_id')
            ->select(
                'products.*',
                DB::raw('COALESCE(SUM(pesanan_items.qty), 0) as total_terjual')
            )
            ->groupBy('products.id')
            ->orderByDesc('total_terjual')
            ->limit(6)
            ->get();

        return view('user.dashboard', [
            'produkTerbaru'  => $produkTerbaru,
            'produkTerlaris' => $produkTerlaris,
        ]);
    }
}
