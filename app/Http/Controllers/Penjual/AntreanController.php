<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AntreanController extends Controller
{
    // Pesanan yang belum final (belum Telah Diambil / Dibatalkan)
    private const AKTIF = [
        Pesanan::MENUNGGU_VERIFIKASI,
        Pesanan::DITERIMA,
        Pesanan::DIPROSES,
        Pesanan::SELESAI,
    ];

    // Urutan status yang diizinkan (PSC-09 cekUrutanStatus)
    private const URUTAN = [Pesanan::DITERIMA, Pesanan::DIPROSES, Pesanan::SELESAI];

    public function index(): View
    {
        $pesanans = $this->kantin()->pesanans()
            ->whereIn('status', self::AKTIF)
            ->with(['mahasiswa', 'items.menu'])
            ->orderBy('waktuPesan')          // paling awal di atas
            ->orderBy('idPesanan')
            ->get();

        return view('penjual.antrean.index', compact('pesanans'));
    }

    public function kelola(int $idPesanan): View|RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);

        if ($pesanan->status === Pesanan::MENUNGGU_VERIFIKASI) {
            return redirect(route('penjual.pesanan.index') . '#pesanan-' . $pesanan->idPesanan);
        }

        if (! in_array($pesanan->status, self::AKTIF, true)) {
            return redirect()->route('penjual.antrean.index')
                ->withErrors(['status' => 'Pesanan ini sudah selesai diproses.']);
        }

        return view('penjual.antrean.kelola', compact('pesanan'));
    }

    public function ubahStatus(Request $request, int $idPesanan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Pesanan::DIPROSES, Pesanan::SELESAI])],
        ], [
            'status.in' => 'Status tujuan tidak valid.',
        ]);

        $pesanan = $this->temukan($idPesanan);
        $kembali = redirect()->route('penjual.antrean.kelola', $pesanan->idPesanan);

        if (! $this->urutanValid($pesanan->status, $data['status'])) {
            return $kembali->withErrors([
                'status' => "Urutan status tidak sesuai. Status harus berubah Diterima → Diproses → Selesai "
                    . "(status saat ini: {$pesanan->status}).",
            ]);
        }

        $pesanan->ubahStatus($data['status']);

        return $kembali->with('status', "Status pesanan #{$pesanan->nomorPesanan} diubah menjadi {$data['status']}.");
    }

    public function pengambilan(int $idPesanan): View|RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);

        if ($pesanan->status !== Pesanan::SELESAI) {
            return redirect()->route('penjual.antrean.kelola', $pesanan->idPesanan)
                ->withErrors(['status' => 'Pesanan belum selesai disiapkan.']);
        }

        return view('penjual.antrean.pengambilan', [
            'pesanan' => $pesanan,
            'bayar' => $pesanan->pembayaran,
        ]);
    }

    public function konfirmasiPembayaran(int $idPesanan): RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);
        $kembali = redirect()->route('penjual.antrean.pengambilan', $pesanan->idPesanan);

        if ($pesanan->status !== Pesanan::SELESAI) {
            return $kembali->withErrors(['status' => 'Pesanan belum selesai.']);
        }

        $bayar = $pesanan->pembayaran;

        if (! $bayar) {
            return $kembali->withErrors(['status' => 'Mahasiswa belum memilih metode pembayaran.']);
        }

        if ($bayar->metode === Pembayaran::QRIS && empty($bayar->buktiPembayaran)) {
            return $kembali->withErrors(['status' => 'Bukti pembayaran belum diunggah.']);
        }

        $bayar->konfirmasi();

        return $kembali->with('status', 'Pembayaran dikonfirmasi (Dibayar).');
    }

    public function konfirmasiPengambilan(int $idPesanan): RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);
        $kembali = redirect()->route('penjual.antrean.pengambilan', $pesanan->idPesanan);

        if ($pesanan->status !== Pesanan::SELESAI) {
            return $kembali->withErrors(['status' => 'Pesanan belum selesai.']);
        }

        if (! $pesanan->pembayaran?->apakahDibayar()) {
            return $kembali->withErrors(['status' => 'Pembayaran belum dikonfirmasi. Konfirmasi pembayaran terlebih dahulu.']);
        }

        $pesanan->ubahStatus(Pesanan::TELAH_DIAMBIL);   // sekaligus mencatat waktu pengambilan

        return redirect()->route('penjual.antrean.index')
            ->with('status', "Pesanan #{$pesanan->nomorPesanan} telah diambil. Transaksi selesai.");
    }

    private function kantin(): Kantin
    {
        $kantin = Auth::user()->penjualKantin?->kantin;
        abort_if(! $kantin, 403, 'Kantin tidak ditemukan untuk akun ini.');

        return $kantin;
    }

    private function temukan(int $idPesanan): Pesanan
    {
        return $this->kantin()->pesanans()
            ->with(['mahasiswa', 'items.menu', 'pembayaran'])
            ->where('idPesanan', $idPesanan)
            ->firstOrFail();
    }

    private function urutanValid(string $sekarang, string $baru): bool
    {
        $i = array_search($sekarang, self::URUTAN, true);
        $j = array_search($baru, self::URUTAN, true);

        return $i !== false && $j !== false && $j === $i + 1;
    }
}
