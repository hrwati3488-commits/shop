<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index($id)
    {
        if (!Session::has('user')) {
            return redirect('/login');
        }

        $product = Product::findOrFail($id);

        return view('checkout', compact('product'));
    }
}
