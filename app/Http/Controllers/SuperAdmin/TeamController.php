<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::latest()->get();

        return view('superadmin.team.index', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'kelas' => 'required',
        ]);

        Team::create($request->all());

        return back()->with('success', 'Tim berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'kelas' => 'required',
        ]);

        Team::findOrFail($id)->update($request->all());

        return back()->with('success', 'Tim berhasil diperbarui');
    }

    public function destroy($id)
    {
        Team::findOrFail($id)->delete();

        return back()->with('success', 'Tim berhasil dihapus');
    }
}
