<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Product;
use App\Models\Ripot;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk' => Product::count(),
            'totalPesanan' => Pesanan::count(),
            'totalKeluhan' => Ripot::count(),
        ]);
    }
}
