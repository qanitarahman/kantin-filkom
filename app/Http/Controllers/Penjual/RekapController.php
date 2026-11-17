<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Rekap;
use App\Models\RincianRekap;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class RekapController extends Controller
{
    // UC-08 / UI-08: Rekap Transaksi Harian
    public function index(Request $request): View
    {
        $kantin = $this->kantin();
        $hariIni = now()->startOfDay();

        // Tanggal yang dipilih (bawaan: hari ini). Tidak boleh melebihi hari ini.
        $tanggal = $hariIni->copy();
        $galat = null;

        if ($request->filled('tanggal')) {
            $cek = Validator::make($request->only('tanggal'), ['tanggal' => ['date_format:Y-m-d']]);

            if ($cek->fails()) {
                $galat = 'Format tanggal tidak valid. Menampilkan rekap hari ini.';
            } else {
                $tanggal = Carbon::createFromFormat('Y-m-d', $request->query('tanggal'))->startOfDay();
            }
        }

        if ($tanggal->gt($hariIni)) {
            $galat = 'Tanggal tidak boleh melebihi hari ini. Menampilkan rekap hari ini.';
            $tanggal = $hariIni->copy();
        }

        // Rekap final bila jam operasional hari itu sudah berakhir
        $jamTutup = Carbon::parse($tanggal->toDateString() . ' ' . $kantin->jamTutup);
        $final = $tanggal->lt($hariIni) || now()->gte($jamTutup);

        $rekap = $this->hitung($kantin, $tanggal);

        if ($final) {
            $this->simpan($kantin, $tanggal, $rekap);
        }

        return view('penjual.rekap.index', [
            'kantin' => $kantin,
            'tanggal' => $tanggal,
            'hariIni' => $hariIni,
            'rekap' => $rekap,
            'final' => $final,
            'jamTutup' => substr($kantin->jamTutup, 0, 5),
            'galat' => $galat,
        ]);
    }

    // Hanya pesanan "Telah Diambil" pada tanggal pengambilan tsb
    private function hitung(Kantin $kantin, Carbon $tanggal): array
    {
        $pesanans = $kantin->pesanans()
            ->where('status', Pesanan::TELAH_DIAMBIL)
            ->whereDate('waktuPengambilan', $tanggal->toDateString())
            ->with(['items.menu', 'pembayaran'])
            ->get();

        $perMenu = $pesanans
            ->flatMap(fn ($p) => $p->items)
            ->groupBy('idMenu')
            ->map(function ($items) {
                $jumlah = (int) $items->sum('jumlah');
                $pemasukan = (int) $items->sum(fn ($i) => $i->jumlah * $i->hargaSatuan);

                return [
                    'idMenu' => $items->first()->idMenu,
                    'nama' => $items->first()->menu->nama,
                    'jumlah' => $jumlah,
                    'harga' => $jumlah > 0 ? (int) round($pemasukan / $jumlah) : 0,   // harga satuan rata-rata
                    'pemasukan' => $pemasukan,
                ];
            })
            ->sortByDesc('pemasukan')
            ->values();

        $cash = (int) $pesanans->filter(fn ($p) => $p->pembayaran?->metode === Pembayaran::CASH)->sum('totalHarga');
        $qris = (int) $pesanans->filter(fn ($p) => $p->pembayaran?->metode === Pembayaran::QRIS)->sum('totalHarga');

        return [
            'totalPesanan' => $pesanans->count(),
            'totalPemasukan' => (int) $pesanans->sum('totalHarga'),
            'pemasukanCash' => $cash,
            'pemasukanQris' => $qris,
            'perMenu' => $perMenu,
        ];
    }

    // Menyimpan rekap (satu baris per kantin per tanggal) beserta rinciannya.
    // Dihitung ulang tiap halaman dibuka, jadi pengambilan yang terlambat dikonfirmasi tetap tercatat.
    private function simpan(Kantin $kantin, Carbon $tanggal, array $r): void
    {
        $sudahAda = Rekap::where('idKantin', $kantin->idKantin)
            ->whereDate('tanggal', $tanggal->toDateString())
            ->exists();

        // Hari tanpa transaksi tidak perlu menyimpan baris kosong baru
        if ($r['totalPesanan'] === 0 && ! $sudahAda) {
            return;
        }

        DB::transaction(function () use ($kantin, $tanggal, $r) {
            $rekap = Rekap::updateOrCreate(
                ['idKantin' => $kantin->idKantin, 'tanggal' => $tanggal->toDateString()],
                [
                    'totalPesanan' => $r['totalPesanan'],
                    'totalPemasukan' => $r['totalPemasukan'],
                    'pemasukanCash' => $r['pemasukanCash'],
                    'pemasukanQris' => $r['pemasukanQris'],
                ]
            );

            $rekap->rincian()->delete();

            foreach ($r['perMenu'] as $baris) {
                RincianRekap::create([
                    'idRekap' => $rekap->idRekap,
                    'idMenu' => $baris['idMenu'],
                    'jumlahTerjual' => $baris['jumlah'],
                    'pemasukan' => $baris['pemasukan'],
                ]);
            }
        });
    }

    private function kantin(): Kantin
    {
        $kantin = Auth::user()->penjualKantin?->kantin;
        abort_if(! $kantin, 403, 'Kantin tidak ditemukan untuk akun ini.');

        return $kantin;
    }
}
