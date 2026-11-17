@extends('layouts.app')
@section('judul', 'Rekap Transaksi Harian - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-penjual')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-rekap')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
<div class="halaman-rekap">
    <h1 class="judul-halaman">Rekap Transaksi Harian</h1>

    @if ($galat)
        <div class="banner" role="alert">
            @include('partials.ikon', ['nama' => 'peringatan'])
            <span>{{ $galat }}</span>
        </div>
    @endif

    <section class="kartu-rekap">
        <form method="GET" action="{{ route('penjual.rekap.index') }}" class="form-tanggal">
            <label for="tanggal">Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ $tanggal->toDateString() }}"
                   max="{{ $hariIni->toDateString() }}" onchange="this.form.submit()">
            @if (! $final)
                <p class="ket-sementara">Sementara: kantin tutup pukul {{ $jamTutup }}, rekap belum disimpan.</p>
            @endif
        </form>

        <div class="grid-stat">
            <div class="stat-kotak">
                <small>Total Pesanan</small>
                <strong>{{ $rekap['totalPesanan'] }}</strong>
            </div>
            <div class="stat-kotak">
                <small>Total Pemasukan</small>
                <strong class="oranye">{{ $rp($rekap['totalPemasukan']) }}</strong>
            </div>
        </div>

        <div class="grid-stat">
            <div class="stat-kotak">
                <small>Pemasukan Cash</small>
                <strong>{{ $rp($rekap['pemasukanCash']) }}</strong>
            </div>
            <div class="stat-kotak">
                <small>Pemasukan QRIS</small>
                <strong class="biru">{{ $rp($rekap['pemasukanQris']) }}</strong>
            </div>
        </div>

        <h2 class="judul-tabel">Pemasukan per Menu</h2>
        <div class="bungkus-tabel">
            <table class="tabel-menu">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Terjual</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap['perMenu'] as $baris)
                        <tr>
                            <td>{{ $baris['nama'] }}</td>
                            <td>{{ $baris['jumlah'] }}</td>
                            <td>{{ $rp($baris['harga']) }}</td>
                            <td class="subtotal">{{ $rp($baris['pemasukan']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="kosong-baris">Belum ada transaksi selesai pada tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
