<?php

namespace App\Http\Controllers;

use App\Models\Responden;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ManageRespondenController extends Controller
{
    public function index()
    {
        $responden = Responden::where('dosen_id', Auth::id())->get();
        return view('dosen.index_responden', compact('responden'));
    }

    public function create()
    {
        return view('dosen.create_responden');
    }

    public function store(Request $req)
    {
        $req->validate([
            'nama'=>'required',
            'berat_badan'=>'required',
            'tinggi_badan'=>'required',
            'alamat'=>'required',
            'no_rekam_medik'=>'required|unique:responden',
        ]);

        Responden::create([
            'dosen_id'=>Auth::id(),
            'nama'=>$req->nama,
            'berat_badan'=>$req->berat_badan,
            'tinggi_badan'=>$req->tinggi_badan,
            'alamat'=>$req->alamat,
            'no_rekam_medik'=>$req->no_rekam_medik,
        ]);

        return redirect()->route('dosen.responden.index')->with('success','Responden Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $responden = Responden::where('dosen_id', Auth::id())->findOrFail($id);
        return view('dosen.edit_responden', compact('responden'));
    }

    public function update(Request $req, $id)
    {
        $responden = Responden::where('dosen_id', Auth::id())->findOrFail($id);

        $req->validate([
            'nama'=>'required',
            'berat_badan'=>'required',
            'tinggi_badan'=>'required',
            'alamat'=>'required',
            'no_rekam_medik'=>'required|unique:responden,no_rekam_medik,'.$responden->id,
        ]);

        $responden->update($req->all());

        return redirect()->route('dosen.responden.index')->with('success','Responden Berhasi; Diupdate');
    }

    public function destroy($id)
    {
        $responden = Responden::where('dosen_id', Auth::id())->findOrFail($id);
        $responden->delete();

        return redirect()->route('dosen.responden.index')->with('success','Responden Berhasil Dihapus');
    }
}
