@extends('layouts.app')
@section('judul', 'Kelola Pesanan - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-penjual')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-antrean')
@php
    $kelasStatus = ['Diterima' => 'diterima', 'Diproses' => 'diproses', 'Selesai' => 'selesai'];
@endphp
<div class="halaman-antrean">
    <h1 class="remah"><a href="{{ route('penjual.antrean.index') }}">antrean pesanan</a> &gt; kelola pesanan</h1>

    @include('partials.alert', ['semua' => true])

    <section class="panel-besar">
        <h2 class="tengah">Kelola Status Pesanan</h2>

        <div class="detail">
            <div class="detail-atas">
                <span class="detail-no">#{{ $pesanan->nomorPesanan }}</span>
                <span class="pill pill-{{ $kelasStatus[$pesanan->status] ?? 'diterima' }}">{{ $pesanan->status }}</span>
            </div>

            <div class="detail-judul">Item Pesanan:</div>
            <ul>
                @foreach ($pesanan->items as $item)
                    <li>&bull; {{ $item->jumlah }}&times; {{ $item->menu->nama }} (Rp {{ number_format($item->hitungSubtotal(), 0, ',', '.') }})</li>
                @endforeach
            </ul>

            <div class="detail-total">Total: Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</div>
        </div>

        @if ($pesanan->status === \App\Models\Pesanan::SELESAI)
            <a href="{{ route('penjual.antrean.pengambilan', $pesanan->idPesanan) }}" class="aksi-lebar aksi-lime">Lanjut ke Konfirmasi Pengambilan</a>
        @else
            <form method="POST" action="{{ route('penjual.antrean.status', $pesanan->idPesanan) }}" class="satu">
                @csrf
                <input type="hidden" name="status" value="Diproses">
                <button type="submit" class="aksi-lebar aksi-oranye">Ubah ke Diproses</button>
            </form>

            <form method="POST" action="{{ route('penjual.antrean.status', $pesanan->idPesanan) }}" class="satu">
                @csrf
                <input type="hidden" name="status" value="Selesai">
                <button type="submit" class="aksi-lebar aksi-biru">Ubah ke Selesai</button>
            </form>
        @endif
    </section>
</div>
@endsection
