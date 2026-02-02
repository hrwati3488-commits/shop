<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ripot;
use Illuminate\Http\Request;

class RipotController extends Controller
{
    public function index()
    {
        $ripots = Ripot::latest()->get();
        return view('admin.ripot', compact('ripots'));
    }

    public function balas(Request $request, $id)
    {
        $request->validate([
            'balasan' => 'required|string'
        ]);

        $ripot = Ripot::findOrFail($id);
        $ripot->balasan = $request->balasan;
        $ripot->status = 'dibalas';
        $ripot->save();

        return back()->with('success', 'Balasan berhasil dikirim');
    }

    public function destroy($id)
    {
        Ripot::findOrFail($id)->delete();
        return back()->with('success', 'Keluhan berhasil dihapus');
    }
}
