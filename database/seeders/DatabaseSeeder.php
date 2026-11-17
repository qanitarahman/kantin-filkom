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
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $qris = $this->salinAset('contoh-qris.png', 'uploads/qris/contoh-qris.png');
        $bukti = $this->salinAset('contoh-bukti.png', 'uploads/bukti/contoh-bukti.png');

        $budi = $this->buatMahasiswa('budi@student.ub.ac.id', 'Budi Santoso', '081234567890');
        $sarah = $this->buatMahasiswa('sarah@student.ub.ac.id', 'Sarah Putri', '085611223344');

        $kantin1 = $this->buatPenjual(
            'sari@kantin.ub.ac.id', 'Sari Wulandari', '081345678901',
            'Kantin Bu Sari', '08:00:00', '16:00:00', $qris
        );
        $m1 = $this->buatMenu($kantin1, [
            ['Nasi Ayam Geprek', 15000, 'Nasi, ayam goreng, sambal', Menu::TERSEDIA],
            ['Mie Goreng', 12000, 'Mie goreng telur dan sayur', Menu::TERSEDIA],
            ['Es Teh Manis', 5000, 'Teh manis dingin', Menu::TERSEDIA],
            ['Soto Ayam', 13000, 'Soto ayam kuah bening, nasi', Menu::HABIS],
        ]);

        $kantin2 = $this->buatPenjual(
            'joko@kantin.ub.ac.id', 'Joko Susilo', '081377788899',
            'Kantin Pak Joko', '07:00:00', '15:00:00', $qris
        );
        $m2 = $this->buatMenu($kantin2, [
            ['Nasi Rawon Daging', 18000, 'Rawon rempah kluwek khas Malang', Menu::TERSEDIA],
            ['Mie Ayam', 11000, 'Mie ayam pangsit', Menu::TERSEDIA],
            ['Es Jeruk', 6000, 'Jeruk peras dingin', Menu::TERSEDIA],
        ]);

        $sekarang = now();
        $kemarin = now()->subDay();
        $tgl = $sekarang->format('Ymd');
        $tglK = $kemarin->format('Ymd');
        $belum = ItemPesanan::BELUM_DIPERIKSA;
        $tidak = ItemPesanan::TIDAK_TERSEDIA;

        // =====================================================================
        // Kantin Bu Sari - hari ini
        // =====================================================================

        $this->buatPesanan("PSN-{$tgl}-0001", $budi, $kantin1, Pesanan::MENUNGGU_VERIFIKASI,
            [[$m1['Nasi Ayam Geprek'], 2, $belum], [$m1['Es Teh Manis'], 1, $belum]],
            $sekarang->copy()->subMinutes(5));

        $this->buatPesanan("PSN-{$tgl}-0006", $sarah, $kantin1, Pesanan::MENUNGGU_VERIFIKASI,
            [[$m1['Mie Goreng'], 1, $belum], [$m1['Es Teh Manis'], 2, $belum]],
            $sekarang->copy()->subMinutes(3));

        $this->buatPesanan("PSN-{$tgl}-0007", $budi, $kantin1, Pesanan::MENUNGGU_VERIFIKASI,
            [[$m1['Nasi Ayam Geprek'], 1, ItemPesanan::TERSEDIA], [$m1['Soto Ayam'], 1, $tidak]],
            $sekarang->copy()->subMinutes(2));

        $this->buatPesanan("PSN-{$tgl}-0002", $budi, $kantin1, Pesanan::DITERIMA,
            [[$m1['Mie Goreng'], 1], [$m1['Es Teh Manis'], 1]],
            $sekarang->copy()->subMinutes(25));

        $this->buatPesanan("PSN-{$tgl}-0003", $sarah, $kantin1, Pesanan::DIPROSES,
            [[$m1['Nasi Ayam Geprek'], 1]],
            $sekarang->copy()->subMinutes(35), Pembayaran::QRIS, false, $bukti);

        $this->buatPesanan("PSN-{$tgl}-0004", $budi, $kantin1, Pesanan::SELESAI,
            [[$m1['Mie Goreng'], 2]],
            $sekarang->copy()->subMinutes(50), Pembayaran::QRIS, false, $bukti);

        $this->buatPesanan("PSN-{$tgl}-0005", $sarah, $kantin1, Pesanan::SELESAI,
            [[$m1['Es Teh Manis'], 2], [$m1['Nasi Ayam Geprek'], 1]],
            $sekarang->copy()->subMinutes(45), Pembayaran::CASH);

        $this->buatPesanan("PSN-{$tgl}-0008", $budi, $kantin1, Pesanan::TELAH_DIAMBIL,
            [[$m1['Nasi Ayam Geprek'], 2]],
            $sekarang->copy()->subMinutes(90), Pembayaran::CASH, true, null,
            $sekarang->copy()->subMinutes(60));

        $this->buatPesanan("PSN-{$tgl}-0009", $sarah, $kantin1, Pesanan::TELAH_DIAMBIL,
            [[$m1['Mie Goreng'], 1], [$m1['Es Teh Manis'], 1]],
            $sekarang->copy()->subMinutes(100), Pembayaran::QRIS, true, $bukti,
            $sekarang->copy()->subMinutes(75));

        $this->buatPesanan("PSN-{$tgl}-0010", $budi, $kantin1, Pesanan::DIBATALKAN,
            [[$m1['Soto Ayam'], 1, $tidak]],
            $sekarang->copy()->subMinutes(120));

        $this->buatPesanan("PSN-{$tglK}-0001", $budi, $kantin1, Pesanan::TELAH_DIAMBIL,
            [[$m1['Nasi Ayam Geprek'], 3], [$m1['Es Teh Manis'], 3]],
            $kemarin->copy()->setTime(11, 0), Pembayaran::QRIS, true, $bukti,
            $kemarin->copy()->setTime(11, 20));

        $this->buatPesanan("PSN-{$tglK}-0002", $sarah, $kantin1, Pesanan::TELAH_DIAMBIL,
            [[$m1['Mie Goreng'], 2]],
            $kemarin->copy()->setTime(12, 0), Pembayaran::CASH, true, null,
            $kemarin->copy()->setTime(12, 15));

        $this->buatPesanan("PSN-{$tgl}-0011", $sarah, $kantin2, Pesanan::MENUNGGU_VERIFIKASI,
            [[$m2['Nasi Rawon Daging'], 1, $belum]],
            $sekarang->copy()->subMinutes(4));

        $this->buatPesanan("PSN-{$tgl}-0012", $budi, $kantin2, Pesanan::DIPROSES,
            [[$m2['Mie Ayam'], 2], [$m2['Es Jeruk'], 1]],
            $sekarang->copy()->subMinutes(30), Pembayaran::CASH);
    }

    private function buatMahasiswa(string $email, string $nama, string $hp): Mahasiswa
    {
        $akun = Akun::firstOrCreate(
            ['email' => $email],
            ['kataSandiHash' => 'password123', 'peran' => Akun::PERAN_MAHASISWA]
        );

        return Mahasiswa::firstOrCreate(
            ['idAkun' => $akun->idAkun],
            ['nama' => $nama, 'nomorHp' => $hp]
        );
    }

    private function buatPenjual(
        string $email, string $pemilik, string $hp,
        string $namaKantin, string $buka, string $tutup, string $qris
    ): Kantin {
        $akun = Akun::firstOrCreate(
            ['email' => $email],
            ['kataSandiHash' => 'password123', 'peran' => Akun::PERAN_PENJUAL]
        );

        $penjual = PenjualKantin::firstOrCreate(
            ['idAkun' => $akun->idAkun],
            ['namaPemilik' => $pemilik, 'nomorHp' => $hp]
        );

        $kantin = Kantin::firstOrCreate(
            ['idPenjual' => $penjual->idPenjual],
            ['namaKantin' => $namaKantin, 'jamBuka' => $buka, 'jamTutup' => $tutup, 'gambarQris' => $qris]
        );

        // Ganti gambar QRIS palsu dari seeder lama dengan gambar contoh yang benar-benar ada
        if ($kantin->gambarQris === '/uploads/qris/kantin1.png') {
            $kantin->update(['gambarQris' => $qris]);
        }

        return $kantin;
    }

    private function buatMenu(Kantin $kantin, array $data): array
    {
        $hasil = [];

        foreach ($data as [$nama, $harga, $deskripsi, $status]) {
            $hasil[$nama] = Menu::firstOrCreate(
                ['idKantin' => $kantin->idKantin, 'nama' => $nama],
                ['harga' => $harga, 'deskripsi' => $deskripsi, 'statusKetersediaan' => $status, 'aktif' => true]
            );
        }

        return $hasil;
    }

    private function buatPesanan(
        string $nomor,
        Mahasiswa $mahasiswa,
        Kantin $kantin,
        string $status,
        array $item,
        Carbon $waktu,
        ?string $metode = null,
        bool $dibayar = false,
        ?string $bukti = null,
        ?Carbon $waktuAmbil = null,
    ): Pesanan {
        $pesanan = Pesanan::where('nomorPesanan', $nomor)->first();

        if (! $pesanan) {
            $pesanan = Pesanan::create([
                'nomorPesanan' => $nomor,
                'idMahasiswa' => $mahasiswa->idMahasiswa,
                'idKantin' => $kantin->idKantin,
                'waktuPesan' => $waktu,
                'status' => $status,
                'totalHarga' => 0,
                'waktuPengambilan' => $waktuAmbil,
            ]);

            foreach ($item as $baris) {
                ItemPesanan::create([
                    'idPesanan' => $pesanan->idPesanan,
                    'idMenu' => $baris[0]->idMenu,
                    'jumlah' => $baris[1],
                    'hargaSatuan' => $baris[0]->harga,
                    'statusItem' => $baris[2] ?? ItemPesanan::TERSEDIA,
                ]);
            }

            $pesanan->update(['totalHarga' => $pesanan->hitungTotal()]);
        }

        if ($metode) {
            Pembayaran::firstOrCreate(
                ['idPesanan' => $pesanan->idPesanan],
                [
                    'metode' => $metode,
                    'statusPembayaran' => $dibayar ? Pembayaran::DIBAYAR : Pembayaran::BELUM_DIBAYAR,
                    'buktiPembayaran' => $metode === Pembayaran::QRIS ? $bukti : null,
                    'waktuUnggah' => $metode === Pembayaran::QRIS ? $waktu->copy()->addMinutes(5) : null,
                    'waktuKonfirmasi' => $dibayar ? ($waktuAmbil ?? $waktu->copy()->addMinutes(20)) : null,
                ]
            );
        }

        return $pesanan;
    }

    private function salinAset(string $berkas, string $tujuan): string
    {
        $sumber = database_path('seeders/assets/' . $berkas);

        if (is_file($sumber) && ! Storage::disk('public')->exists($tujuan)) {
            Storage::disk('public')->put($tujuan, file_get_contents($sumber));
        }

        return $tujuan;
    }
}
