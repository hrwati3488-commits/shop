<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('superadmin.dashboard', [
            'totalUser' => User::where('role', 'user')->count(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'totalPesanan' => Pesanan::count(),
        ]);
    }
}
