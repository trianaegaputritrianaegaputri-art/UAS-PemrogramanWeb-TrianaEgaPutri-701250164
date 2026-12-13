<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = count(session('data_mahasiswa',[]));
        $totalNilai = count(session('data_nilai', []));

        return view('dasboard', compect('totalMahasiswa', 'totalNilai'));

    }
}
