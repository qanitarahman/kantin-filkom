@extends('layouts.app')
@section('judul', 'Antrean Pesanan - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-penjual')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-antrean')
@php
    $kelasStatus = [
        'Menunggu Verifikasi' => 'verifikasi',
        'Diterima' => 'diterima',
        'Diproses' => 'diproses',
        'Selesai' => 'selesai',
    ];
@endphp
<div class="halaman-antrean">
    <div class="baris-judul">
        <h1 class="judul-halaman">Antrean Pesanan</h1>
        <a href="{{ route('penjual.antrean.index') }}" class="btn-muat">Muat Ulang</a>
    </div>

    @include('partials.alert', ['semua' => true])

    <section class="panel-besar">
        <h2>Daftar Pesanan Aktif</h2>

        @if ($pesanans->isEmpty())
            <div class="kosong">Belum ada pesanan aktif.</div>
        @else
            <div class="grid-antrean">
                @foreach ($pesanans as $pesanan)
                    @php $menunggu = $pesanan->status === \App\Models\Pesanan::MENUNGGU_VERIFIKASI; @endphp
                    <article class="ka">
                        <div class="ka-atas">
                            <span class="ka-no">#{{ $pesanan->nomorPesanan }}</span>
                            <span class="pill pill-{{ $kelasStatus[$pesanan->status] ?? 'verifikasi' }}">{{ $pesanan->status }}</span>
                        </div>
                        <div class="ka-jam">
                            {{ $pesanan->waktuPesan->format('H:i') }} WIB{{ $loop->first && $pesanans->count() > 1 ? ' (Terdahulu)' : '' }}
                        </div>
                        <div class="ka-item">
                            {{ $pesanan->items->map(fn ($i) => $i->jumlah . '× ' . $i->menu->nama)->implode(', ') }}
                        </div>
                        <div class="ka-pemesan">
                            Pemesan: {{ $pesanan->mahasiswa->nama ?? '-' }} ({{ $pesanan->mahasiswa->nomorHp ?? '-' }})
                        </div>

                        @if ($menunggu)
                            <a href="{{ route('penjual.pesanan.index') }}#pesanan-{{ $pesanan->idPesanan }}" class="btn-aksi">Verifikasi Masuk</a>
                        @else
                            <a href="{{ route('penjual.antrean.kelola', $pesanan->idPesanan) }}" class="btn-aksi">Kelola Pesanan</a>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection