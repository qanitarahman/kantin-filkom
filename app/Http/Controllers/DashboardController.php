<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Sementara, sampai halaman pemilihan kantin (UC-01) dibuat
    public function mahasiswa(): View
    {
        $akun = Auth::user();

        return view('mahasiswa.dashboard', [
            'akun' => $akun,
            'mahasiswa' => $akun->mahasiswa,
        ]);
    }
}
