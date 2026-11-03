<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ItemPesanan;
use App\Models\Kantin;
use App\Models\Mahasiswa;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemesananController extends Controller
{
    // UI-01: Pilih Kantin dan Menu (+ Menu Favorit, UC-11)
    public function pilihMenu(Request $request): View
    {
        $kantins = Kantin::orderBy('namaKantin')->get();

        if ($request->filled('kantin')) {
            $kantin = $kantins->firstWhere('idKantin', (int) $request->query('kantin'));
            abort_if(! $kantin, 404, 'Kantin tidak ditemukan.');
        } else {
            $kantin = $kantins->first();
        }

        return view('mahasiswa.menu', [
            'kantins' => $kantins,
            'kantin' => $kantin,
            'menus' => $kantin ? $kantin->menuAktif()->orderBy('nama')->get() : collect(),
            'favorit' => $kantin ? $this->menuFavorit($kantin) : collect(),
        ]);
    }

    // PSC-04 simpanPesanan
    public function simpan(Request $request): RedirectResponse
    {
        $mahasiswa = $this->mahasiswa();

        $request->validate(['idKantin' => ['required', 'integer']]);
        $kantin = Kantin::findOrFail((int) $request->input('idKantin'));
        $menus = $kantin->menuAktif()->get()->keyBy('idMenu');

        $galat = [];
        $pilihan = [];   // idMenu => jumlah

        foreach ((array) $request->input('jumlah', []) as $idMenu => $nilai) {
            $menu = $menus->get((int) $idMenu);
            if (! $menu) {
                continue;   // menu bukan milik kantin ini / tidak aktif: diabaikan
            }

            $nilai = trim((string) $nilai);
            if ($nilai === '' || $nilai === '0') {
                continue;   // tidak dipesan
            }

            if (! preg_match('/^\d+$/', $nilai) || (int) $nilai < 1 || (int) $nilai > 20) {
                $galat['jumlah.' . $menu->idMenu] = 'Jumlah harus 1 sampai 20';
                continue;
            }

            if (! $menu->apakahTersedia()) {
                $galat['jumlah.' . $menu->idMenu] = 'Menu habis, tidak bisa dipesan';
                continue;
            }

            $pilihan[$menu->idMenu] = (int) $nilai;
        }

        if (! $galat && ! $pilihan) {
            $galat['umum'] = 'Pilih minimal satu menu dan isi jumlahnya.';
        }

        if ($galat) {
            return redirect()->route('mahasiswa.menu', ['kantin' => $kantin->idKantin])
                ->withInput()
                ->withErrors($galat);
        }

        $pesanan = DB::transaction(function () use ($mahasiswa, $kantin, $menus, $pilihan) {
            $pesanan = Pesanan::create([
                'nomorPesanan' => $this->buatNomor(),
                'idMahasiswa' => $mahasiswa->idMahasiswa,
                'idKantin' => $kantin->idKantin,
                'status' => Pesanan::MENUNGGU_VERIFIKASI,
                'totalHarga' => 0,
            ]);

            $total = 0;
            foreach ($pilihan as $idMenu => $jumlah) {
                $menu = $menus->get($idMenu);

                ItemPesanan::create([
                    'idPesanan' => $pesanan->idPesanan,
                    'idMenu' => $menu->idMenu,
                    'jumlah' => $jumlah,
                    'hargaSatuan' => $menu->harga,
                    'statusItem' => ItemPesanan::BELUM_DIPERIKSA,
                ]);

                $total += $jumlah * $menu->harga;
            }

            $pesanan->update(['totalHarga' => $total]);

            return $pesanan;
        });

        // Penjual melihatnya otomatis di Pesanan Masuk (polling <= 5 detik)
        return redirect()->route('mahasiswa.pesanan.index')
            ->with('status', "Pesanan #{$pesanan->nomorPesanan} berhasil dibuat. Menunggu penjual memeriksa ketersediaan menu.");
    }

    // Format PSN-yyyymmdd-0001, urutan naik per hari
    private function buatNomor(): string
    {
        $tgl = now()->format('Ymd');

        $terakhir = Pesanan::where('nomorPesanan', 'like', "PSN-{$tgl}-%")
            ->lockForUpdate()
            ->orderByDesc('nomorPesanan')
            ->value('nomorPesanan');

        $urutan = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return sprintf('PSN-%s-%04d', $tgl, $urutan);
    }

    // UC-11: maks. 5 menu terlaris kantin ini dari pesanan "Telah Diambil"
    private function menuFavorit(Kantin $kantin): Collection
    {
        return DB::table('item_pesanans')
            ->join('pesanans', 'pesanans.idPesanan', '=', 'item_pesanans.idPesanan')
            ->join('menus', 'menus.idMenu', '=', 'item_pesanans.idMenu')
            ->where('pesanans.idKantin', $kantin->idKantin)
            ->where('pesanans.status', Pesanan::TELAH_DIAMBIL)
            ->where('menus.aktif', true)
            ->groupBy('menus.idMenu', 'menus.nama', 'menus.harga', 'menus.foto')
            ->orderByDesc('terjual')
            ->orderBy('menus.nama')
            ->limit(5)
            ->selectRaw('menus.idMenu, menus.nama, menus.harga, menus.foto, SUM(item_pesanans.jumlah) as terjual')
            ->get();
    }

    private function mahasiswa(): Mahasiswa
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Data mahasiswa tidak ditemukan untuk akun ini.');

        return $mahasiswa;
    }
}
