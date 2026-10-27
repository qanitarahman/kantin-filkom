<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\ItemPesanan;
use App\Models\Kantin;
use App\Models\Mahasiswa;
use App\Models\Menu;
use App\Models\PenjualKantin;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;

/**
 * Data contoh. Aman dijalankan berulang kali (tidak membuat data ganda).
 * Kata sandi semua akun contoh: password123
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Mahasiswa ---
        $akunMhs = Akun::firstOrCreate(
            ['email' => 'budi@student.ub.ac.id'],
            ['kataSandiHash' => 'password123', 'peran' => Akun::PERAN_MAHASISWA]
        );

        $mahasiswa = Mahasiswa::firstOrCreate(
            ['idAkun' => $akunMhs->idAkun],
            ['nama' => 'Budi Santoso', 'nomorHp' => '081234567890']
        );

        // --- Penjual + Kantin ---
        $akunPenjual = Akun::firstOrCreate(
            ['email' => 'sari@kantin.ub.ac.id'],
            ['kataSandiHash' => 'password123', 'peran' => Akun::PERAN_PENJUAL]
        );

        $penjual = PenjualKantin::firstOrCreate(
            ['idAkun' => $akunPenjual->idAkun],
            ['namaPemilik' => 'Sari Wulandari', 'nomorHp' => '081345678901']
        );

        $kantin = Kantin::firstOrCreate(
            ['idPenjual' => $penjual->idPenjual],
            [
                'namaKantin' => 'Kantin Bu Sari',
                'jamBuka' => '08:00:00',
                'jamTutup' => '16:00:00',
                'gambarQris' => '/uploads/qris/kantin1.png',
            ]
        );

        // --- Menu (Soto Ayam sengaja "Habis" untuk tes alur stok habis) ---
        $dataMenu = [
            ['Nasi Ayam Geprek', 15000, 'Nasi, ayam goreng, sambal', Menu::TERSEDIA],
            ['Mie Goreng', 12000, 'Mie goreng telur dan sayur', Menu::TERSEDIA],
            ['Es Teh Manis', 5000, 'Teh manis dingin', Menu::TERSEDIA],
            ['Soto Ayam', 13000, 'Soto ayam kuah bening, nasi', Menu::HABIS],
        ];

        $menus = [];
        foreach ($dataMenu as [$nama, $harga, $deskripsi, $status]) {
            $menus[$nama] = Menu::firstOrCreate(
                ['idKantin' => $kantin->idKantin, 'nama' => $nama],
                ['harga' => $harga, 'deskripsi' => $deskripsi, 'statusKetersediaan' => $status, 'aktif' => true]
            );
        }

        // --- Satu pesanan contoh berstatus "Menunggu Verifikasi" ---
        $nomor = 'PSN-' . now()->format('Ymd') . '-0001';

        if (! Pesanan::where('nomorPesanan', $nomor)->exists()) {
            $pesanan = Pesanan::create([
                'nomorPesanan' => $nomor,
                'idMahasiswa' => $mahasiswa->idMahasiswa,
                'idKantin' => $kantin->idKantin,
                'status' => Pesanan::MENUNGGU_VERIFIKASI,
                'totalHarga' => 0,
            ]);

            foreach ([['Nasi Ayam Geprek', 2], ['Es Teh Manis', 1]] as [$nama, $jumlah]) {
                ItemPesanan::create([
                    'idPesanan' => $pesanan->idPesanan,
                    'idMenu' => $menus[$nama]->idMenu,
                    'jumlah' => $jumlah,
                    'hargaSatuan' => $menus[$nama]->harga,
                ]);
            }

            $pesanan->update(['totalHarga' => $pesanan->hitungTotal()]); // 2x15000 + 5000 = 35000
        }
    }
}