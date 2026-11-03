@php use App\Models\ItemPesanan; @endphp

@forelse ($pesanans as $pesanan)
    @php
        $semuaTersedia = $pesanan->items->isNotEmpty()
            && $pesanan->items->every(fn ($i) => $i->statusItem === ItemPesanan::TERSEDIA);
        $adaTidakTersedia = $pesanan->items->contains('statusItem', ItemPesanan::TIDAK_TERSEDIA);
    @endphp
    <article class="pesanan" id="pesanan-{{ $pesanan->idPesanan }}">
        <div class="pesanan-kepala">
            <div>
                <span class="pesanan-no">#{{ $pesanan->nomorPesanan }}</span>
                <span class="pesanan-jam">{{ $pesanan->waktuPesan->format('H:i') }} WIB</span>
            </div>
            <span class="pil-status">{{ $pesanan->status }}</span>
        </div>

        <div class="kotak-item">
            @foreach ($pesanan->items as $item)
                <div class="item-pesan">
                    <div>
                        <div class="item-nama">{{ $item->jumlah }}&times; {{ $item->menu->nama }}</div>
                        <div class="item-harga">Rp {{ number_format($item->hitungSubtotal(), 0, ',', '.') }}</div>
                    </div>

                    <div class="segmen-ket" role="group" aria-label="Ketersediaan {{ $item->menu->nama }}">
                        <form method="POST" action="{{ route('penjual.pesanan.item', $item->idItem) }}">
                            @csrf
                            <input type="hidden" name="status" value="{{ ItemPesanan::TERSEDIA }}">
                            <button type="submit" class="{{ $item->statusItem === ItemPesanan::TERSEDIA ? 'aktif' : '' }}"
                                    aria-pressed="{{ $item->statusItem === ItemPesanan::TERSEDIA ? 'true' : 'false' }}">Tersedia</button>
                        </form>
                        <form method="POST" action="{{ route('penjual.pesanan.item', $item->idItem) }}">
                            @csrf
                            <input type="hidden" name="status" value="{{ ItemPesanan::TIDAK_TERSEDIA }}">
                            <button type="submit" class="{{ $item->statusItem === ItemPesanan::TIDAK_TERSEDIA ? 'aktif' : '' }}"
                                    aria-pressed="{{ $item->statusItem === ItemPesanan::TIDAK_TERSEDIA ? 'true' : 'false' }}">Tidak Tersedia</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="total-baris">
                <span>Total:</span>
                <span class="total-nilai">Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('penjual.pesanan.terima', $pesanan->idPesanan) }}">
            @csrf
            <button type="submit" class="btn-terima" @disabled(! $semuaTersedia)
                    @if ($adaTidakTersedia) title="Ada item tidak tersedia. Mahasiswa diberi tahu dan akan memilih pesan ulang atau batal." @elseif (! $semuaTersedia) title="Tandai semua item sebagai Tersedia terlebih dahulu." @endif>Terima Pesanan</button>
        </form>
    </article>
@empty
    <div class="panel"><div class="kosong">Belum ada pesanan masuk. Pesanan baru akan muncul di sini otomatis.</div></div>
@endforelse
