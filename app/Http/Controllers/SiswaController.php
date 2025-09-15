<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    
    //tampilkan semua data
    public function index()
    {
        $siswas =  Siswa::all();
        return view('siswa.index', compact('siswas'));
    }

    
    //form tambah data
    public function create()
    {
        return view ('siswa.create');
    }

   //simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas',
            'kelas' => 'required',
        ]);

        Siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success','Data berhasil ditambahkan');
    }

    //tampilkan detail
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }

    // edit data
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

   // update data
    public function update(Request $request, Siswa $siswa)
    {
         $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis,'.$siswa->id,
            'kelas' => 'required',
        ]);
        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success','Data berhasil diupdate!');
    }

    // hapus data
    public function destroy(Siswa $siswa)
    {
         $siswa->delete();
        return redirect()->route('siswa.index')->with('success','Data berhasil dihapus!');
    }
}
