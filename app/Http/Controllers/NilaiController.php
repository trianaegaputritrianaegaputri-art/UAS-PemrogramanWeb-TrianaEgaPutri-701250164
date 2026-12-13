<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $mahasiswa = session('data_mahasiswa', []);
        $daftarNilai = session('data_nilai', []);

        return view('nilai.index', compact('mahasiswa', 'daftarNilai'));
    }

    public function store(Request $request)
    {
        $tugas = $request->tugas;
        $uts = $request->uts;
        $uas = $request->uas;

        if ($tugas < 0 || $tugas > 100 || $uts < 0 || $uts > 100 || $uas < 0 || $uas > 100) {
            return redirect()->route('nilai.index')->with('error', 'Gagal! Nilai harus berada di antara 0 sampai 100.');
        }

        $nilaiAkhir = (0.2 * $tugas) + (0.3 * $uts) + (0.5 * $uas);

        if ($nilaiAkhir >= 85) {
            $grade = 'A';
            $status = 'Lulus';
        } elseif ($nilaiAkhir >= 75) {
            $grade = 'B';
            $status = 'Lulus';
        } elseif ($nilaiAkhir >= 60) {
            $grade = 'C';
            $status = 'Lulus';
        } else {
            $grade = 'D';
            $status = 'Tidak Lulus';
        }

        switch ($grade) {
            case 'A':
                $predikat = 'Sangat Memuaskan';
                break;
            case 'B':
                $predikat = 'Memuaskan';
                break;
            default:
                $predikat = 'Perlu Perbaikan';
                break;
        }

        $daftarNilai = session('data_nilai', []);
        $daftarNilai[] = [
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'mata_kuliah' => $request->mata_kuliah,
            'nilai_akhir' => number_format($nilaiAkhir, 2),
            'grade' => $grade,
            'predikat' => $predikat,
            'status' => $status,
        ];

        session(['data_nilai' => $daftarNilai]);

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil diproses dan disimpan!');
    }
}