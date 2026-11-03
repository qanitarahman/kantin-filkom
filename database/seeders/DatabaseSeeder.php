<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\ItemPesanan;
use App\Models\Kantin;
use App\Models\Mahasiswa;
use App\Models\Menu;
use App\Models\Pembayaran;
use App\Models\PenjualKantin;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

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

        // --- Pesanan contoh di berbagai tahap (untuk tes Pesanan Masuk, Antrean, Pengambilan) ---
        $bukti = $this->siapkanBukti();
        $tgl = now()->format('Ymd');

        // 1) Menunggu Verifikasi (item belum diperiksa) -> halaman Pesanan Masuk
        $this->buatPesanan("PSN-{$tgl}-0001", $mahasiswa, $kantin, Pesanan::MENUNGGU_VERIFIKASI,
            [[$menus['Nasi Ayam Geprek'], 2], [$menus['Es Teh Manis'], 1]],
            ItemPesanan::BELUM_DIPERIKSA, Pembayaran::CASH, null, 5);

        // 2) Diterima, Cash -> bisa "Ubah ke Diproses"
        $this->buatPesanan("PSN-{$tgl}-0002", $mahasiswa, $kantin, Pesanan::DITERIMA,
            [[$menus['Mie Goreng'], 1], [$menus['Es Teh Manis'], 1]],
            ItemPesanan::TERSEDIA, Pembayaran::CASH, null, 25);

        // 3) Diproses, QRIS dengan bukti -> bisa "Ubah ke Selesai"
        $this->buatPesanan("PSN-{$tgl}-0003", $mahasiswa, $kantin, Pesanan::DIPROSES,
            [[$menus['Nasi Ayam Geprek'], 1]],
            ItemPesanan::TERSEDIA, Pembayaran::QRIS, $bukti, 35);

        // 4) Selesai, QRIS dengan bukti -> tes Konfirmasi Pembayaran lalu Pengambilan
        $this->buatPesanan("PSN-{$tgl}-0004", $mahasiswa, $kantin, Pesanan::SELESAI,
            [[$menus['Mie Goreng'], 2]],
            ItemPesanan::TERSEDIA, Pembayaran::QRIS, $bukti, 50);

        // 5) Selesai, Cash -> tes Konfirmasi Pembayaran tunai lalu Pengambilan
        $this->buatPesanan("PSN-{$tgl}-0005", $mahasiswa, $kantin, Pesanan::SELESAI,
            [[$menus['Es Teh Manis'], 2], [$menus['Nasi Ayam Geprek'], 1]],
            ItemPesanan::TERSEDIA, Pembayaran::CASH, null, 45);
    }

    /**
     * Membuat pesanan beserta item dan pembayaran bila belum ada (berdasarkan nomor pesanan).
     *
     * @param  array<int, array{0: Menu, 1: int}>  $item
     */
    private function buatPesanan(
        string $nomor,
        Mahasiswa $mahasiswa,
        Kantin $kantin,
        string $status,
        array $item,
        string $statusItem,
        ?string $metode,
        ?string $bukti,
        int $menitLalu,
    ): Pesanan {
        $pesanan = Pesanan::where('nomorPesanan', $nomor)->first();

        if (! $pesanan) {
            $pesanan = Pesanan::create([
                'nomorPesanan' => $nomor,
                'idMahasiswa' => $mahasiswa->idMahasiswa,
                'idKantin' => $kantin->idKantin,
                'waktuPesan' => now()->subMinutes($menitLalu),
                'status' => $status,
                'totalHarga' => 0,
            ]);

            foreach ($item as [$menu, $jumlah]) {
                ItemPesanan::create([
                    'idPesanan' => $pesanan->idPesanan,
                    'idMenu' => $menu->idMenu,
                    'jumlah' => $jumlah,
                    'hargaSatuan' => $menu->harga,
                    'statusItem' => $statusItem,
                ]);
            }

            $pesanan->update(['totalHarga' => $pesanan->hitungTotal()]);
        }

        if ($metode) {
            Pembayaran::firstOrCreate(
                ['idPesanan' => $pesanan->idPesanan],
                [
                    'metode' => $metode,
                    'statusPembayaran' => Pembayaran::BELUM_DIBAYAR,
                    'buktiPembayaran' => $metode === Pembayaran::QRIS ? $bukti : null,
                    'waktuUnggah' => $metode === Pembayaran::QRIS ? now() : null,
                ]
            );
        }

        return $pesanan;
    }

    // Salin gambar contoh bukti bayar ke storage publik
    private function siapkanBukti(): string
    {
        $tujuan = 'uploads/bukti/contoh-bukti.png';
        $sumber = database_path('seeders/assets/contoh-bukti.png');

        if (is_file($sumber) && ! Storage::disk('public')->exists($tujuan)) {
            Storage::disk('public')->put($tujuan, file_get_contents($sumber));
        }

        return $tujuan;
    }
}
