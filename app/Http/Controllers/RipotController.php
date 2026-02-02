<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Ripot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RipotController extends Controller
{
    public function index()
    {
        $ripots = Ripot::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.ripot', compact('ripots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pesan' => 'required|string|min:5',
        ]);

        Ripot::create([
            'user_id' => Auth::id(),
            'pesan' => $validated['pesan'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Keluhan berhasil dikirim');
    }

    public function destroy($id)
    {
        $ripot = Ripot::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($ripot->status !== 'dibalas') {
            return back()->with('error', 'Keluhan belum dibalas admin');
        }

        $ripot->delete();

        return back()->with('success', 'Keluhan berhasil dihapus');
    }
}
