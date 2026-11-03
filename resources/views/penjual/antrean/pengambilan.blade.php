@extends('layouts.app')
@section('judul', 'Konfirmasi Pengambilan - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-penjual')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-antrean')
@php
    $dibayar = $bayar?->apakahDibayar() ?? false;
    $qris = $bayar && $bayar->metode === \App\Models\Pembayaran::QRIS;
@endphp
<div class="halaman-antrean">
    <h1 class="remah">
        <a href="{{ route('penjual.antrean.index') }}">antrean pesanan</a> &gt;
        <a href="{{ route('penjual.antrean.kelola', $pesanan->idPesanan) }}">kelola pesanan</a> &gt;
        konfirmasi pengambilan
    </h1>

    @include('partials.alert', ['semua' => true])

    <section class="panel-besar">
        <h2 class="tengah">Konfirmasi Pengambilan</h2>

        <div class="detail">
            <div class="detail-atas">
                <span class="detail-no">#{{ $pesanan->nomorPesanan }}</span>
                <span class="pill pill-selesai">{{ $pesanan->status }}</span>
            </div>

            <p><strong>Item:</strong>
                {{ $pesanan->items->map(fn ($i) => $i->jumlah . 'x ' . $i->menu->nama . ' (Rp ' . number_format($i->hitungSubtotal(), 0, ',', '.') . ')')->implode(', ') }}
            </p>
            <p class="detail-total oranye">Total: Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</p>
            <p>Metode Pembayaran: {{ $bayar->metode ?? 'Belum dipilih mahasiswa' }}</p>
            <p>Status Pembayaran:
                @if ($dibayar)
                    <span class="bayar-lunas">Dibayar</span>
                @else
                    <span class="bayar-menunggu">Menunggu Konfirmasi</span>
                @endif
            </p>
        </div>

        @if ($qris)
            <div class="bukti">
                <h3>Bukti Pembayaran QRIS</h3>
                @if ($bayar->buktiPembayaran)
                    <div class="bukti-kotak">
                        <img src="{{ asset('storage/' . ltrim($bayar->buktiPembayaran, '/')) }}" alt="Bukti pembayaran QRIS"
                             onerror="this.replaceWith(document.createTextNode('Berkas bukti tidak dapat dimuat.'))">
                    </div>
                @else
                    <div class="bukti-kosong">Mahasiswa belum mengunggah bukti pembayaran.</div>
                @endif
            </div>
        @endif

        <form method="POST" action="{{ route('penjual.antrean.pembayaran', $pesanan->idPesanan) }}" class="satu">
            @csrf
            <button type="submit" class="aksi-lebar aksi-biru" @disabled($dibayar || ! $bayar)>
                {{ $dibayar ? 'Pembayaran Sudah Dikonfirmasi' : 'Konfirmasi Pembayaran' }}
            </button>
        </form>

        <form method="POST" action="{{ route('penjual.antrean.ambil', $pesanan->idPesanan) }}" class="satu">
            @csrf
            <button type="submit" class="aksi-lebar aksi-lime" @disabled(! $dibayar)
                    @if (! $dibayar) title="Konfirmasi pembayaran terlebih dahulu." @endif>Konfirmasi Pengambilan</button>
        </form>
    </section>
</div>
@endsection
