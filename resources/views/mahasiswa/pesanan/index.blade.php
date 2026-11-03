@extends('layouts.app')
@section('judul', 'Status Pesanan - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-mahasiswa')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-mahasiswa')
<div class="halaman-status">
    <h1 class="judul-halaman">Status Pesanan Saya</h1>

    @include('partials.alert')

    {{-- Notifikasi perubahan status --}}
    <div class="banner ok" id="notif-status" role="status" hidden>
        @include('partials.ikon', ['nama' => 'centang'])
        <span>Status pesanan diperbarui.</span>
    </div>

    <div id="daftar-pesanan-saya" data-url="{{ route('mahasiswa.pesanan.daftar') }}" data-tanda="{{ $tanda }}">
        @include('mahasiswa.pesanan._daftar')
    </div>

    <div class="aksi-baris" style="margin-top: 22px">
        <a href="{{ route('mahasiswa.menu') }}" class="btn-besar btn-oranye">Pesan Lagi</a>
    </div>
</div>

<script>
    // Cek perubahan status tiap 4 detik (syarat modul: notifikasi paling lambat 5 detik)
    (function () {
        var kotak = document.getElementById('daftar-pesanan-saya');
        var notif = document.getElementById('notif-status');
        if (!kotak) return;

        var tanda = kotak.dataset.tanda;

        function cek() {
            if (document.hidden) return;

            fetch(kotak.dataset.url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d || d.tanda === tanda) return;

                kotak.innerHTML = d.html;
                tanda = d.tanda;
                notif.hidden = false;
                setTimeout(function () { notif.hidden = true; }, 6000);
            })
            .catch(function () { /* abaikan; coba lagi di putaran berikutnya */ });
        }

        setInterval(cek, 4000);
        document.addEventListener('visibilitychange', cek);
    })();
</script>
@endsection
