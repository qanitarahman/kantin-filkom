<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\ItemPesanan;
use App\Models\Kantin;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PesananMasukController extends Controller
{
    // UI-02: daftar pesanan "Menunggu Verifikasi" + panel Menu Terlaris (UC-12)
    public function index(): View
    {
        $kantin = $this->kantin();
        $pesanans = $this->pesananBaru($kantin);

        return view('penjual.pesanan.index', [
            'kantin' => $kantin,
            'pesanans' => $pesanans,
            'tanda' => $this->tanda($pesanans),
            'baru' => $this->jumlahBaru($pesanans),
            'terlaris' => $this->menuTerlaris($kantin),
        ]);
    }

    // Dipanggil JavaScript tiap beberapa detik agar pesanan baru muncul <= 5 detik
    public function daftar(): JsonResponse
    {
        $pesanans = $this->pesananBaru($this->kantin());

        return response()->json([
            'tanda' => $this->tanda($pesanans),
            'jumlah' => $pesanans->count(),
            'baru' => $this->jumlahBaru($pesanans),
            'html' => view('penjual.pesanan._daftar', ['pesanans' => $pesanans])->render(),
        ]);
    }

    // PSC-05 updateStatusItem: tandai satu item Tersedia / Tidak Tersedia
    public function tandaiItem(Request $request, int $idItem): RedirectResponse
    {
        $kantin = $this->kantin();

        $data = $request->validate([
            'status' => ['required', Rule::in([ItemPesanan::TERSEDIA, ItemPesanan::TIDAK_TERSEDIA])],
        ], [
            'status.in' => 'Status item tidak valid.',
        ]);

        // Item dari kantin lain tidak ditemukan -> akses ditolak (404)
        $item = ItemPesanan::where('idItem', $idItem)
            ->whereHas('pesanan', fn ($q) => $q->where('idKantin', $kantin->idKantin))
            ->with('pesanan')
            ->firstOrFail();

        if ($item->pesanan->status !== Pesanan::MENUNGGU_VERIFIKASI) {
            return redirect()->route('penjual.pesanan.index')
                ->withErrors(['status' => 'Pesanan ini sudah tidak bisa diverifikasi.']);
        }

        $item->update(['statusItem' => $data['status']]);

        return redirect(route('penjual.pesanan.index') . '#pesanan-' . $item->idPesanan);
    }

    // PSC-06 konfirmasiPesanan: "Terima Pesanan"
    public function terima(int $idPesanan): RedirectResponse
    {
        $kantin = $this->kantin();

        $pesanan = $kantin->pesanans()
            ->with('items.menu')
            ->where('idPesanan', $idPesanan)
            ->firstOrFail();

        $kembali = redirect()->route('penjual.pesanan.index');

        if ($pesanan->status !== Pesanan::MENUNGGU_VERIFIKASI) {
            return $kembali->withErrors(['status' => 'Pesanan ini sudah tidak menunggu verifikasi.']);
        }

        if ($pesanan->items->contains('statusItem', ItemPesanan::BELUM_DIPERIKSA)) {
            return $kembali->withErrors(['status' => 'Periksa semua item terlebih dahulu.']);
        }

        $tidakTersedia = $pesanan->items->where('statusItem', ItemPesanan::TIDAK_TERSEDIA);

        if ($tidakTersedia->isNotEmpty()) {
            // Status tetap "Menunggu Verifikasi"; "Dibatalkan" baru ditetapkan (UC-03)
            // setelah mahasiswa memilih Pesan Ulang / Batalkan.
            $nama = $tidakTersedia->map(fn ($i) => $i->menu->nama)->implode(', ');

            return $kembali->withErrors([
                'status' => "Pesanan belum bisa diterima karena tidak tersedia: {$nama}. "
                    . 'Mahasiswa diberi tahu dan akan memilih pesan ulang atau batal.',
            ]);
        }

        $pesanan->ubahStatus(Pesanan::DITERIMA);

        return $kembali->with('status', "Pesanan {$pesanan->nomorPesanan} diterima.");
    }

    private function kantin(): Kantin
    {
        $kantin = Auth::user()->penjualKantin?->kantin;
        abort_if(! $kantin, 403, 'Kantin tidak ditemukan untuk akun ini.');

        return $kantin;
    }

    // Pesanan terlama di atas
    private function pesananBaru(Kantin $kantin): Collection
    {
        return $kantin->pesanans()
            ->where('status', Pesanan::MENUNGGU_VERIFIKASI)
            ->with(['mahasiswa', 'items.menu'])
            ->orderBy('waktuPesan')
            ->orderBy('idPesanan')
            ->get();
    }

    // Pesanan yang masih punya item "Belum Diperiksa" = pesanan baru yang perlu diverifikasi
    private function jumlahBaru(Collection $pesanans): int
    {
        return $pesanans
            ->filter(fn ($p) => $p->items->contains('statusItem', ItemPesanan::BELUM_DIPERIKSA))
            ->count();
    }

    // Sidik jari daftar: berubah jika ada pesanan baru/hilang atau status item berubah
    private function tanda(Collection $pesanans): string
    {
        return md5($pesanans->map(
            fn ($p) => $p->idPesanan . ':' . $p->items->pluck('statusItem')->implode('|')
        )->implode(';'));
    }

    // UC-12 / PSC getMenuTerlaris: maks. 5, hanya dari pesanan "Telah Diambil"
    private function menuTerlaris(Kantin $kantin): Collection
    {
        return DB::table('item_pesanans')
            ->join('pesanans', 'pesanans.idPesanan', '=', 'item_pesanans.idPesanan')
            ->join('menus', 'menus.idMenu', '=', 'item_pesanans.idMenu')
            ->where('pesanans.idKantin', $kantin->idKantin)
            ->where('pesanans.status', Pesanan::TELAH_DIAMBIL)
            ->groupBy('menus.idMenu', 'menus.nama')
            ->orderByDesc('terjual')
            ->orderBy('menus.nama')
            ->limit(5)
            ->selectRaw('menus.nama, SUM(item_pesanans.jumlah) as terjual')
            ->get();
    }
}
