<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ItemPesanan;
use App\Models\Mahasiswa;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananSayaController extends Controller
{
    private const AKTIF = [
        Pesanan::MENUNGGU_VERIFIKASI,
        Pesanan::DITERIMA,
        Pesanan::DIPROSES,
        Pesanan::SELESAI,
    ];

    // Tahap saat metode bayar boleh dipilih.
    // Catatan: UC-06 / PSC-12 hanya menyebut "Diterima". Diperluas sampai "Selesai"
    // supaya mahasiswa yang terlambat memilih tidak membuntukan konfirmasi penjual.
    // Untuk kembali ke aturan modul, isi dengan [Pesanan::DITERIMA] saja.
    private const STATUS_BAYAR = [Pesanan::DITERIMA, Pesanan::DIPROSES, Pesanan::SELESAI];

    // ---------- UC-05 / UI-05: Status Pesanan Saya ----------
    public function index(): View
    {
        return view('mahasiswa.pesanan.index', $this->dataDaftar());
    }

    // Dipanggil JavaScript tiap beberapa detik (notifikasi <= 5 detik)
    public function daftar(): JsonResponse
    {
        $data = $this->dataDaftar();

        return response()->json([
            'tanda' => $data['tanda'],
            'html' => view('mahasiswa.pesanan._daftar', $data)->render(),
        ]);
    }

    // ---------- UC-03 / UI-03: tindak lanjut item tidak tersedia ----------
    public function batalkan(int $idPesanan): RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);

        if (! $this->perluTindakLanjut($pesanan)) {
            return redirect()->route('mahasiswa.pesanan.index')
                ->withErrors(['umum' => 'Pesanan ini tidak dapat dibatalkan.']);
        }

        $pesanan->batalkan();

        return redirect()->route('mahasiswa.pesanan.index')
            ->with('status', "Pesanan #{$pesanan->nomorPesanan} dibatalkan.");
    }

    // "Pesan Ulang": pesanan lama dibatalkan, lalu buka menu kantin yang sama
    public function pesanUlang(int $idPesanan): RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);

        if (! $this->perluTindakLanjut($pesanan)) {
            return redirect()->route('mahasiswa.pesanan.index')
                ->withErrors(['umum' => 'Pesanan ini tidak dapat dipesan ulang.']);
        }

        $pesanan->batalkan();

        return redirect()->route('mahasiswa.menu', ['kantin' => $pesanan->idKantin])
            ->with('status', "Pesanan #{$pesanan->nomorPesanan} dibatalkan. Silakan pilih menu lagi.");
    }

    // ---------- UC-06 / UI-06: Pembayaran Pesanan ----------
    public function pembayaran(int $idPesanan): View|RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);

        if (! in_array($pesanan->status, self::STATUS_BAYAR, true)) {
            return redirect()->route('mahasiswa.pesanan.index')
                ->withErrors(['umum' => 'Pesanan belum diterima penjual, pembayaran belum bisa dipilih.']);
        }

        return view('mahasiswa.pesanan.pembayaran', [
            'pesanan' => $pesanan,
            'kantin' => $pesanan->kantin,
            'bayar' => $pesanan->pembayaran,
        ]);
    }

    // PSC-12 simpanMetode + PSC-13 simpanBukti
    public function simpanPembayaran(Request $request, int $idPesanan): RedirectResponse
    {
        $pesanan = $this->temukan($idPesanan);

        if (! in_array($pesanan->status, self::STATUS_BAYAR, true)) {
            return redirect()->route('mahasiswa.pesanan.index')
                ->withErrors(['umum' => 'Pesanan belum diterima penjual.']);
        }

        $kembali = redirect()->route('mahasiswa.pesanan.pembayaran', $pesanan->idPesanan);
        $bayar = $pesanan->pembayaran;

        if ($bayar && $bayar->apakahDibayar()) {
            return $kembali->withErrors(['umum' => 'Pembayaran sudah dikonfirmasi penjual dan tidak dapat diubah.']);
        }

        $pesanFile = 'Berkas bukti harus berformat JPG/PNG dengan ukuran maksimal 2 MB.';

        $data = $request->validate([
            'metode' => ['required', Rule::in([Pembayaran::CASH, Pembayaran::QRIS])],
            'bukti' => [
                Rule::requiredIf(fn () => $request->input('metode') === Pembayaran::QRIS && empty($bayar?->buktiPembayaran)),
                'nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048',
            ],
        ], [
            'metode.required' => 'Pilih metode pembayaran.',
            'metode.in' => 'Metode pembayaran tidak valid.',
            'bukti.required' => 'Unggah bukti pembayaran QRIS. ' . $pesanFile,
            'bukti.file' => $pesanFile,
            'bukti.uploaded' => $pesanFile,
            'bukti.mimes' => $pesanFile,
            'bukti.max' => $pesanFile,
        ]);

        if ($data['metode'] === Pembayaran::CASH) {
            Pembayaran::updateOrCreate(
                ['idPesanan' => $pesanan->idPesanan],
                [
                    'metode' => Pembayaran::CASH,
                    'statusPembayaran' => Pembayaran::BELUM_DIBAYAR,
                    'buktiPembayaran' => null,
                    'waktuUnggah' => null,
                ]
            );

            return redirect()->route('mahasiswa.pesanan.index')
                ->with('status', 'Metode Cash disimpan. Bayar tunai saat mengambil pesanan.');
        }

        // QRIS: metode baru tersimpan setelah bukti berhasil diunggah.
        // Berkas lama tidak dihapus (tetap menjadi arsip).
        $path = $bayar?->buktiPembayaran;
        $waktuUnggah = $bayar?->waktuUnggah;

        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('uploads/bukti', 'public');
            $waktuUnggah = now();
        }

        Pembayaran::updateOrCreate(
            ['idPesanan' => $pesanan->idPesanan],
            [
                'metode' => Pembayaran::QRIS,
                'statusPembayaran' => Pembayaran::BELUM_DIBAYAR,
                'buktiPembayaran' => $path,
                'waktuUnggah' => $waktuUnggah ?? now(),
            ]
        );

        return redirect()->route('mahasiswa.pesanan.index')
            ->with('status', 'Bukti pembayaran QRIS tersimpan. Menunggu konfirmasi penjual.');
    }

    // ---------- Pembantu ----------
    private function mahasiswa(): Mahasiswa
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_if(! $mahasiswa, 403, 'Data mahasiswa tidak ditemukan untuk akun ini.');

        return $mahasiswa;
    }

    // Pesanan milik akun lain -> tidak ditemukan (akses ditolak)
    private function temukan(int $idPesanan): Pesanan
    {
        return $this->mahasiswa()->pesanans()
            ->with(['kantin', 'items.menu', 'pembayaran'])
            ->where('idPesanan', $idPesanan)
            ->firstOrFail();
    }

    // Tindak lanjut hanya jika penjual sudah menandai ada item tidak tersedia
    private function perluTindakLanjut(Pesanan $pesanan): bool
    {
        return $pesanan->status === Pesanan::MENUNGGU_VERIFIKASI
            && $pesanan->items->contains('statusItem', ItemPesanan::TIDAK_TERSEDIA);
    }

    private function dataDaftar(): array
    {
        $mahasiswa = $this->mahasiswa();

        $aktif = $mahasiswa->pesanans()
            ->whereIn('status', self::AKTIF)
            ->with(['kantin', 'items.menu', 'pembayaran'])
            ->orderByDesc('waktuPesan')->orderByDesc('idPesanan')
            ->get();

        $riwayat = $mahasiswa->pesanans()
            ->whereIn('status', [Pesanan::TELAH_DIAMBIL, Pesanan::DIBATALKAN])
            ->with('kantin')
            ->orderByDesc('waktuPesan')->orderByDesc('idPesanan')
            ->limit(10)
            ->get();

        // Berubah bila status/ketersediaan/pembayaran berubah -> JavaScript memperbarui daftar
        $tanda = md5(
            $aktif->map(fn ($p) => implode(':', [
                $p->idPesanan,
                $p->status,
                $p->items->pluck('statusItem')->implode('|'),
                $p->pembayaran?->metode ?? '-',
                $p->pembayaran?->statusPembayaran ?? '-',
            ]))->implode(';')
            . '#' . $riwayat->map(fn ($p) => $p->idPesanan . ':' . $p->status)->implode(';')
        );

        return compact('aktif', 'riwayat', 'tanda');
    }
}
