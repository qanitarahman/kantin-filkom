@extends('layouts.app')
@section('judul', 'Dashboard Penjual - Kantin FILKOM')

@section('header-kanan')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="tombol-kecil">Keluar</button>
    </form>
@endsection

@section('isi')
<div class="kartu lebar">
    <div class="lencana-lingkar"><span>@include('partials.ikon', ['nama' => 'garpu'])</span></div>
    <div class="pil"><i></i>{{ $kantin?->namaKantin ?? 'Penjual Kantin' }}</div>
    <h1 class="judul">Halo, {{ $penjual?->namaPemilik ?? $akun->email }}</h1>

    @include('partials.alert')

    <table class="info">
        <tr><td>Kantin</td><td>{{ $kantin?->namaKantin ?? '-' }}</td></tr>
        <tr>
            <td>Jam operasional</td>
            <td>{{ $kantin ? substr($kantin->jamBuka, 0, 5) . ' - ' . substr($kantin->jamTutup, 0, 5) : '-' }}</td>
        </tr>
        <tr><td>Email</td><td>{{ $akun->email }}</td></tr>
        <tr><td>Nomor HP</td><td>{{ $penjual?->nomorHp ?? '-' }}</td></tr>
        <tr>
            <td>QRIS</td>
            <td>
                @if ($kantin)
                    <img src="{{ asset('storage/' . ltrim($kantin->gambarQris, '/')) }}" alt="QRIS kantin"
                         style="max-width:160px;border:2.5px solid var(--hitam);border-radius:10px"
                         onerror="this.style.display='none'">
                @endif
            </td>
        </tr>
    </table>

    <div class="catatan" style="margin-top:18px">
        <span>Fitur kelola menu dan antrean pesanan menyusul.</span>
    </div>
</div>
@endsection
