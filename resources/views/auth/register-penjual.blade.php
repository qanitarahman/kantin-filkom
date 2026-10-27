@extends('layouts.app')
@section('judul', 'Daftar Penjual Kantin - Kantin FILKOM')

@section('header-kanan')
    @include('partials.toggle', ['jenis' => 'daftar', 'aktif' => 'penjual'])
@endsection

@section('isi')
<div class="kartu lebar">
    <div class="lencana-lingkar"><span>@include('partials.ikon', ['nama' => 'garpu'])</span></div>
    <div class="pil"><i></i>Kantin FILKOM UB</div>
    <h1 class="judul">Daftar Penjual Kantin</h1>

    @include('partials.alert', ['semua' => true])

    <form method="POST" action="{{ route('daftar.penjual') }}" enctype="multipart/form-data">
        @csrf

        @include('partials.field', ['id' => 'namaPemilik', 'label' => 'Nama Pemilik', 'placeholder' => 'Sari Wulandari', 'atribut' => 'maxlength="100" autofocus'])
        @include('partials.field', ['id' => 'namaKantin', 'label' => 'Nama Kantin', 'placeholder' => 'Kantin Bu Sari', 'atribut' => 'maxlength="100"'])
        @include('partials.field', ['id' => 'email', 'label' => 'Email', 'tipe' => 'email', 'placeholder' => 'cnth@email.com', 'hint' => '@gmail.com', 'ikon' => 'surat', 'atribut' => 'maxlength="100"'])
        @include('partials.field', ['id' => 'nomorHp', 'label' => 'Nomor HP', 'placeholder' => '081345678901', 'atribut' => 'inputmode="numeric" maxlength="13"'])

        <div class="dua-kolom">
            @include('partials.field', ['id' => 'jamBuka', 'label' => 'Jam Buka', 'tipe' => 'time'])
            @include('partials.field', ['id' => 'jamTutup', 'label' => 'Jam Tutup', 'tipe' => 'time'])
        </div>

        <div class="field">
            <div class="label-baris">
                <label for="gambarQris">Gambar QRIS Kantin</label>
                <span class="hint">JPG/PNG, maks. 2 MB</span>
            </div>
            <input id="gambarQris" name="gambarQris" type="file" accept=".jpg,.jpeg,.png" required>
        </div>

        @include('partials.field-sandi', ['id' => 'kataSandi', 'label' => 'Kata Sandi', 'hint' => 'Minimal 8 karakter', 'auto' => 'new-password'])
        @include('partials.field-sandi', ['id' => 'kataSandi_confirmation', 'label' => 'Ulangi Kata Sandi', 'placeholder' => 'Ulangi kata sandi', 'auto' => 'new-password'])

        <button type="submit" class="tombol">Daftar @include('partials.ikon', ['nama' => 'panah'])</button>
    </form>

    <hr class="pemisah">
    <p class="bawah">Sudah punya akun? <a href="{{ route('login.penjual') }}">Masuk</a></p>
</div>
@endsection
