@php
    use App\Models\ItemPesanan;
    use App\Models\Pesanan;

    $kelasStatus = [
        'Menunggu Verifikasi' => 'verifikasi',
        'Diterima' => 'diterima',
        'Diproses' => 'diproses',
        'Selesai' => 'selesai',
        'Telah Diambil' => 'diambil',
        'Dibatalkan' => 'batal',
    ];
@endphp

<section class="panel-status">
    <h2>Daftar Pesanan Aktif</h2>

    @forelse ($aktif as $pesanan)
        @php
            $tidakTersedia = $pesanan->items->where('statusItem', ItemPesanan::TIDAK_TERSEDIA);
            $bayar = $pesanan->pembayaran;
            $dibayar = $bayar?->apakahDibayar() ?? false;
            $bisaBayar = in_array($pesanan->status, [Pesanan::DITERIMA, Pesanan::DIPROSES, Pesanan::SELESAI], true) && ! $dibayar;
        @endphp
        <article class="ps" id="pesanan-{{ $pesanan->idPesanan }}">
            <div class="ps-atas">
                <div>
                    <div class="ps-no">#{{ $pesanan->nomorPesanan }}</div>
                    <div class="ps-meta">{{ $pesanan->kantin->namaKantin }} &middot; {{ $pesanan->waktuPesan->format('H:i') }} WIB</div>
                </div>
                <span class="pill pill-{{ $kelasStatus[$pesanan->status] ?? 'verifikasi' }}">{{ $pesanan->status }}</span>
            </div>

            <ul>
                @foreach ($pesanan->items as $item)
                    <li>&bull; {{ $item->jumlah }}&times; {{ $item->menu->nama }} (Rp {{ number_format($item->hitungSubtotal(), 0, ',', '.') }})</li>
                @endforeach
            </ul>
            <div class="ps-total">Total: Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</div>

            @if ($bayar)
                <p class="ps-bayar">
                    Pembayaran: {{ $bayar->metode }} &mdash;
                    {{ $dibayar ? 'Dibayar' : ($bayar->metode === 'QRIS' ? 'bukti terunggah, menunggu konfirmasi penjual' : 'bayar tunai saat mengambil pesanan') }}
                </p>
            @endif

            {{-- UC-03: item tidak tersedia -> pilih tindak lanjut --}}
            @if ($pesanan->status === Pesanan::MENUNGGU_VERIFIKASI && $tidakTersedia->isNotEmpty())
                <div class="blok blok-peringatan">
                    <strong>Item tidak tersedia: {{ $tidakTersedia->map(fn ($i) => $i->menu->nama)->implode(', ') }}</strong>
                    <p>Penjual menandai item di atas tidak tersedia. Pilih tindak lanjut:</p>
                    <div class="aksi-baris">
                        <form method="POST" action="{{ route('mahasiswa.pesanan.ulang', $pesanan->idPesanan) }}">
                            @csrf
                            <button type="submit" class="btn-kecil oranye">Pesan Ulang</button>
                        </form>
                        <form method="POST" action="{{ route('mahasiswa.pesanan.batal', $pesanan->idPesanan) }}">
                            @csrf
                            <button type="submit" class="btn-kecil abu" onclick="return confirm('Batalkan pesanan ini?')">Batalkan Pesanan</button>
                        </form>
                    </div>
                </div>
            @elseif ($pesanan->status === Pesanan::MENUNGGU_VERIFIKASI)
                <div class="blok">Menunggu penjual memeriksa ketersediaan menu.</div>
            @elseif ($pesanan->status === Pesanan::DITERIMA)
                <div class="blok">Pesanan diterima penjual. {{ $bayar ? '' : 'Silakan pilih metode pembayaran.' }}</div>
            @elseif ($pesanan->status === Pesanan::DIPROSES)
                <div class="blok">Pesanan sedang disiapkan.</div>
            @elseif ($pesanan->status === Pesanan::SELESAI)
                <div class="blok blok-siap">Pesanan siap diambil di {{ $pesanan->kantin->namaKantin }}.</div>
            @endif

            @if ($bisaBayar)
                <div class="aksi-baris">
                    <a href="{{ route('mahasiswa.pesanan.pembayaran', $pesanan->idPesanan) }}" class="btn-kecil biru">{{ $bayar ? 'Ubah Pembayaran' : 'Pilih Metode Pembayaran' }}</a>
                </div>
            @endif
        </article>
    @empty
        <div class="kosong-mhs">Belum ada pesanan aktif.</div>
    @endforelse
</section>

@if ($riwayat->isNotEmpty())
    <section class="panel-status">
        <h2>Riwayat Pesanan</h2>
        @foreach ($riwayat as $pesanan)
            <div class="riwayat-baris">
                <span><strong>#{{ $pesanan->nomorPesanan }}</strong> &middot; {{ $pesanan->kantin->namaKantin }} &middot; Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</span>
                <span class="pill pill-{{ $kelasStatus[$pesanan->status] ?? 'batal' }}">{{ $pesanan->status }}</span>
            </div>
        @endforeach
    </section>
@endif
