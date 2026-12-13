<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = session('data_mahasiswa', []);
        return view('mahasiswa', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
        ]);

        $mahasiswa = session('data_mahasiswa', []);
        $mahasiswa[] = [
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
        ];

        session(['data_mahasiswa' => $mahasiswa]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Berhasil ditambah');
    }
}