<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index()
    {
        $users = User::where('role', 'user')
            ->orderBy('name')
            ->get();

        return view('admin.user.index', compact('users'));
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->status) {

            $request->validate([
                'alasan_nonaktif' => 'required|string|min:5'
            ]);

            $user->status = false;
            $user->alasan_nonaktif = $request->alasan_nonaktif;
        } else {
            $user->status = true;
            $user->alasan_nonaktif = null;
        }

        $user->save();

        return back()->with('success', 'Status user berhasil diperbarui.');
    }
}
