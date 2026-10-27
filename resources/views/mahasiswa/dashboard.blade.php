@extends('layouts.app')
@section('judul', 'Beranda Mahasiswa - Kantin FILKOM')

@section('header-kanan')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="tombol-kecil">Keluar</button>
    </form>
@endsection

@section('isi')
<div class="kartu lebar">
    <div class="lencana-lingkar"><span>@include('partials.ikon', ['nama' => 'garpu'])</span></div>
    <div class="pil"><i></i>Mahasiswa</div>
    <h1 class="judul">Halo, {{ $mahasiswa?->nama ?? $akun->email }}</h1>

    @include('partials.alert')

    <table class="info">
        <tr><td>Email</td><td>{{ $akun->email }}</td></tr>
        <tr><td>Nomor HP</td><td>{{ $mahasiswa?->nomorHp ?? '-' }}</td></tr>
        <tr><td>Peran</td><td>{{ $akun->peran }}</td></tr>
    </table>

    <div class="catatan" style="margin-top:18px">
        <span>Fitur pemilihan kantin dan pemesanan menyusul.</span>
    </div>
</div>
@endsection
