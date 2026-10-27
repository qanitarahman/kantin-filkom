<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const NAMA_PERAN = [
        Akun::PERAN_MAHASISWA => 'Mahasiswa',
        Akun::PERAN_PENJUAL => 'Penjual Kantin',
    ];

    public function tampilFormMahasiswa(): View
    {
        return view('auth.login', ['peran' => 'mahasiswa']);
    }

    public function tampilFormPenjual(): View
    {
        return view('auth.login', ['peran' => 'penjual']);
    }

    public function loginMahasiswa(Request $request): RedirectResponse
    {
        return $this->proses($request, Akun::PERAN_MAHASISWA);
    }

    public function loginPenjual(Request $request): RedirectResponse
    {
        return $this->proses($request, Akun::PERAN_PENJUAL);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda sudah keluar.');
    }

    private function proses(Request $request, string $peranHalaman): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'kataSandi' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'kataSandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $akun = Akun::where('email', $data['email'])->first();

        if ($akun) {
            // Masa kunci sudah lewat: mulai hitungan gagal dari 0 lagi
            if ($akun->waktuKunci && ! $akun->apakahTerkunci()) {
                $akun->resetGagalLogin();
            }

            if ($akun->apakahTerkunci()) {
                return $this->gagal($request, $this->pesanTerkunci($akun));
            }
        }

        if (Auth::attempt(['email' => $data['email'], 'password' => $data['kataSandi']])) {
            // Kredensial benar, tapi masuk lewat halaman peran yang salah
            if (Auth::user()->peran !== $peranHalaman) {
                $nama = self::NAMA_PERAN[Auth::user()->peran] ?? Auth::user()->peran;
                Auth::logout();

                return $this->gagal($request, "Akun ini terdaftar sebagai {$nama}. Silakan masuk lewat halaman {$nama}.");
            }

            $request->session()->regenerate();
            Auth::user()->resetGagalLogin();

            return redirect('/');   // diarahkan sesuai peran oleh route '/'
        }

        if ($akun) {
            $akun->catatGagalLogin();

            if ($akun->apakahTerkunci()) {
                return $this->gagal($request, $this->pesanTerkunci($akun));
            }
        }

        return $this->gagal($request, 'Email atau kata sandi salah.');
    }

    private function gagal(Request $request, string $pesan): RedirectResponse
    {
        return back()->withInput($request->only('email'))->withErrors(['email' => $pesan]);
    }

    private function pesanTerkunci(Akun $akun): string
    {
        $sampai = $akun->waktuKunci->copy()->addMinutes(Akun::DURASI_KUNCI_MENIT);
        $sisa = max(1, (int) ceil(now()->diffInSeconds($sampai, false) / 60));

        return "Akun dikunci sementara. Coba lagi dalam {$sisa} menit.";
    }
}
