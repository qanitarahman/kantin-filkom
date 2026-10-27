<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use App\Models\Kantin;
use App\Models\Mahasiswa;
use App\Models\PenjualKantin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class RegisterController extends Controller
{
    public function tampilFormMahasiswa(): View
    {
        return view('auth.register-mahasiswa');
    }

    public function simpanMahasiswa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:akuns,email'],
            'nomorHp' => ['required', 'regex:/^[0-9]{10,13}$/'],
            'kataSandi' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->pesan(), $this->atribut());

        DB::transaction(function () use ($data) {
            $akun = Akun::create([
                'email' => $data['email'],
                'kataSandiHash' => $data['kataSandi'],   // di-hash otomatis oleh cast 'hashed'
                'peran' => Akun::PERAN_MAHASISWA,
            ]);

            Mahasiswa::create([
                'idAkun' => $akun->idAkun,
                'nama' => $data['nama'],
                'nomorHp' => $data['nomorHp'],
            ]);
        });

        return redirect()->route('login')->with('status', 'Registrasi berhasil. Silakan login.');
    }

    public function tampilFormPenjual(): View
    {
        return view('auth.register-penjual');
    }

    public function simpanPenjual(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'namaPemilik' => ['required', 'string', 'max:100'],
            'namaKantin' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:akuns,email'],
            'nomorHp' => ['required', 'regex:/^[0-9]{10,13}$/'],
            'jamBuka' => ['required', 'date_format:H:i'],
            'jamTutup' => ['required', 'date_format:H:i', 'after:jamBuka'],
            'gambarQris' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'kataSandi' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->pesan(), $this->atribut());

        $pathQris = $request->file('gambarQris')->store('uploads/qris', 'public');

        try {
            DB::transaction(function () use ($data, $pathQris) {
                $akun = Akun::create([
                    'email' => $data['email'],
                    'kataSandiHash' => $data['kataSandi'],
                    'peran' => Akun::PERAN_PENJUAL,
                ]);

                $penjual = PenjualKantin::create([
                    'idAkun' => $akun->idAkun,
                    'namaPemilik' => $data['namaPemilik'],
                    'nomorHp' => $data['nomorHp'],
                ]);

                // Kantin langsung aktif tanpa verifikasi admin
                Kantin::create([
                    'idPenjual' => $penjual->idPenjual,
                    'namaKantin' => $data['namaKantin'],
                    'jamBuka' => $data['jamBuka'],
                    'jamTutup' => $data['jamTutup'],
                    'gambarQris' => $pathQris,
                ]);
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($pathQris);   // jangan tinggalkan berkas yatim
            throw $e;
        }

        return redirect()->route('login')->with('status', 'Registrasi kantin berhasil. Silakan login.');
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.string' => ':attribute maksimal :max karakter.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'regex' => ':attribute harus berupa angka 10-13 digit.',
            'mimes' => ':attribute harus berformat JPG atau PNG.',
            'max.file' => ':attribute maksimal 2 MB.',
            'date_format' => 'Format :attribute tidak valid.',
            'jamTutup.after' => 'Jam tutup harus lebih besar dari jam buka.',
        ];
    }

    private function atribut(): array
    {
        return [
            'nama' => 'Nama',
            'namaPemilik' => 'Nama pemilik',
            'namaKantin' => 'Nama kantin',
            'email' => 'Email',
            'nomorHp' => 'Nomor HP',
            'jamBuka' => 'Jam buka',
            'jamTutup' => 'Jam tutup',
            'gambarQris' => 'Gambar QRIS',
            'kataSandi' => 'Kata sandi',
        ];
    }
}
