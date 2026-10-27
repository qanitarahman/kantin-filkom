@extends('layouts.app')

@php
    $mhs = $peran === 'mahasiswa';
    $judul = $mhs ? 'Login Mahasiswa' : 'Login Penjual Kantin';
@endphp

@section('judul', $judul . ' - Kantin FILKOM')

@section('header-kanan')
    @include('partials.toggle', ['jenis' => 'login', 'aktif' => $peran])
@endsection

@section('isi')
<div class="kartu">
    <div class="lencana-lingkar"><span>@include('partials.ikon', ['nama' => 'garpu'])</span></div>
    <div class="pil"><i></i>Kantin FILKOM UB</div>
    <h1 class="judul">{{ $judul }}</h1>

    @include('partials.alert')

    <form method="POST" action="{{ route('login.' . $peran) }}">
        @csrf

        @include('partials.field', [
            'id' => 'email',
            'label' => $mhs ? 'Email Mahasiswa' : 'Email',
            'tipe' => 'email',
            'placeholder' => $mhs ? 'mhs_filkom@student.ub.ac.id' : 'cnth@email.com',
            'hint' => $mhs ? '@student.ub.ac.id' : '@gmail.com',
            'ikon' => 'surat',
            'atribut' => 'autofocus autocomplete="email"',
        ])

        @include('partials.field-sandi', ['id' => 'kataSandi', 'label' => 'Kata Sandi'])

        <div class="catatan">
            @include('partials.ikon', ['nama' => 'gembok'])
            <span>Akun terkunci 15 menit setelah 5 kali gagal.</span>
        </div>

        <button type="submit" class="tombol">Masuk @include('partials.ikon', ['nama' => 'panah'])</button>
    </form>

    <hr class="pemisah">
    <p class="bawah">Belum punya akun? <a href="{{ route('daftar.' . $peran) }}">Daftar</a></p>
</div>
@endsection
