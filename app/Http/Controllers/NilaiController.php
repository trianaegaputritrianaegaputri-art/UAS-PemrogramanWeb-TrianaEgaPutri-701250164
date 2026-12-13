<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $mahasiswa = session('data_mahasiswa', []);
        $daftarNilai = session('data_nilai', []);

        return view('nilai', compact('mahasiswa', 'daftarNilai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mahasiswa' => 'required|string',
            'mata_kuliah' => 'required|string',
            'tugas' => 'required|numeric|min:0|max:100',
            'uts' => 'required|numeric|min:0|max:100',
            'uas' => 'required|numeric|min:0|max:100',
        ]);

        // Hitung nilai akhir (20% Tugas, 30% UTS, 50% UAS)
        $nilaiAkhir = ($request->tugas * 0.2) + ($request->uts * 0.3) + ($request->uas * 0.5);

        // Tentukan Grade & Predikat
        if ($nilaiAkhir >= 85) {
            $grade = 'A';
            $predikat = 'Sangat Baik';
        } elseif ($nilaiAkhir >= 75) {
            $grade = 'B';
            $predikat = 'Baik';
        } elseif ($nilaiAkhir >= 65) {
            $grade = 'C';
            $predikat = 'Cukup';
        } elseif ($nilaiAkhir >= 50) {
            $grade = 'D';
            $predikat = 'Kurang';
        } else {
            $grade = 'E';
            $predikat = 'Sangat Kurang';
        }

        // Tentukan Status Kelulusan
        $status = $nilaiAkhir >= 65 ? 'Lulus' : 'Tidak Lulus';

        // Simpan ke dalam session
        $daftarNilai = session('data_nilai', []);
        $daftarNilai[] = [
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'mata_kuliah' => $request->mata_kuliah,
            'nilai_akhir' => round($nilaiAkhir, 2),
            'grade' => $grade,
            'predikat' => $predikat,
            'status' => $status,
        ];

        session(['data_nilai' => $daftarNilai]);

        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil dihitung dan disimpan!');
    }
}