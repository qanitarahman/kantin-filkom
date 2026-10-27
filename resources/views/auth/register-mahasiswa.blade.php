@extends('layouts.app')
@section('judul', 'Daftar Mahasiswa - Kantin FILKOM')

@section('header-kanan')
    @include('partials.toggle', ['jenis' => 'daftar', 'aktif' => 'mahasiswa'])
@endsection

@section('isi')
<div class="kartu">
    <div class="lencana-lingkar"><span>@include('partials.ikon', ['nama' => 'garpu'])</span></div>
    <div class="pil"><i></i>Kantin FILKOM UB</div>
    <h1 class="judul">Daftar Mahasiswa</h1>

    @include('partials.alert', ['semua' => true])

    <form method="POST" action="{{ route('daftar.mahasiswa') }}">
        @csrf

        @include('partials.field', ['id' => 'nama', 'label' => 'Nama Lengkap', 'placeholder' => 'Budi Santoso', 'atribut' => 'maxlength="100" autofocus'])
        @include('partials.field', ['id' => 'email', 'label' => 'Email Mahasiswa', 'tipe' => 'email', 'placeholder' => 'mhs_filkom@student.ub.ac.id', 'hint' => '@student.ub.ac.id', 'ikon' => 'surat', 'atribut' => 'maxlength="100"'])
        @include('partials.field', ['id' => 'nomorHp', 'label' => 'Nomor HP', 'placeholder' => '081234567890', 'atribut' => 'inputmode="numeric" maxlength="13"'])
        @include('partials.field-sandi', ['id' => 'kataSandi', 'label' => 'Kata Sandi', 'hint' => 'Minimal 8 karakter', 'auto' => 'new-password'])
        @include('partials.field-sandi', ['id' => 'kataSandi_confirmation', 'label' => 'Ulangi Kata Sandi', 'placeholder' => 'Ulangi kata sandi', 'auto' => 'new-password'])

        <button type="submit" class="tombol">Daftar @include('partials.ikon', ['nama' => 'panah'])</button>
    </form>

    <hr class="pemisah">
    <p class="bawah">Sudah punya akun? <a href="{{ route('login.mahasiswa') }}">Masuk</a></p>
</div>
@endsection
