<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ManageDosenController extends Controller
{
    public function index()
    {
        $dosen = User::where('role', 'dosen')->orderBy('name')->get();
        return view('superadmin.index_dosen', compact('dosen'));
    }

    public function create()
    {
        return view('superadmin.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'instansi' => 'nullable',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'instansi' => $request->instansi,
            'role' => 'dosen',
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('superadmin.dosen.index')->with('success', 'Dosen Berhasil Ditambahkan.');
    }

    public function edit($id)
    {
        $dosen = User::where('role','dosen')->findOrFail($id);
        return view('superadmin.edit_dosen', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $dosen = User::where('role','dosen')->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$dosen->id,
            'instansi' => 'nullable',
        ]);

        $dosen->update([
            'name' => $request->name,
            'email' => $request->email,
            'instansi' => $request->instansi,
        ]);

        return redirect()->route('superadmin.dosen.index')->with('success', 'Akun Dosen Berhasil Diperbarui.');
    }

    public function destroy($id)
    {
        $dosen = User::where('role','dosen')->findOrFail($id);
        $dosen->delete();

        return redirect()->route('superadmin.dosen.index')->with('success', 'Akun Dosen Berhasil Dihapus.');
    }
}
