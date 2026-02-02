<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ProfilController extends Controller
{

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();


        if ($user->role === 'superadmin') {
            return view('superadmin.profil', compact('user'));
        }


        if ($user->role === 'admin') {
            return view('admin.profil', compact('user'));
        }

        return view('user.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'nim'    => 'required|string|max:50|unique:users,nim,' . Auth::id(),
            'no_hp'  => 'required|string|max:20',
            'alamat' => 'required|string',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($request->hasFile('foto')) {

            /** @var UploadedFile $file */
            $file = $request->file('foto');

            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $user->foto = $file->store('fotouser', 'public');
        }

        // Update data profil
        $user->name   = $request->name;
        $user->nim    = $request->nim;
        $user->no_hp  = $request->no_hp;
        $user->alamat = $request->alamat;

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!Hash::check((string) $request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama salah'
            ]);
        }

        $user->password = Hash::make((string) $request->password_baru);
        $user->save();

        return back()->with('success', 'Password berhasil diubah');
    }
}
