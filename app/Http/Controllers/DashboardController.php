<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function mahasiswa(): View
    {
        $akun = Auth::user();

        return view('mahasiswa.dashboard', [
            'akun' => $akun,
            'mahasiswa' => $akun->mahasiswa,
        ]);
    }

    public function penjual(): View
    {
        $akun = Auth::user();
        $penjual = $akun->penjualKantin;

        return view('penjual.dashboard', [
            'akun' => $akun,
            'penjual' => $penjual,
            'kantin' => $penjual?->kantin,
        ]);
    }
}
