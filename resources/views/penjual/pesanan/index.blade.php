@extends('layouts.app')
@section('judul', 'Pesanan Masuk - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-penjual')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-pesanan')
<div class="halaman-menu">
    <h1 class="judul-halaman">Pesanan Masuk</h1>

    @include('partials.alert', ['semua' => true])

    {{-- Notifikasi pesanan baru: tampil selama ada pesanan yang belum diverifikasi --}}
    <div class="banner penuh" id="notif-baru" role="status" @if ($baru === 0) hidden @endif>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>
        </svg>
        <span id="notif-teks">{{ $baru }} Pesanan Baru Diterima! Silakan verifikasi ketersediaan menu.</span>
    </div>

    <div class="dua-panel pesanan-grid">
        <div id="daftar-pesanan"
             data-url="{{ route('penjual.pesanan.daftar') }}"
             data-tanda="{{ $tanda }}">
            @include('penjual.pesanan._daftar')
        </div>

        <section class="panel">
            <h2 class="judul-terlaris">Menu Terlaris</h2>
            @if ($terlaris->isEmpty())
                <div class="kosong">Belum ada data penjualan.</div>
            @else
                <ul class="terlaris-daftar">
                    @foreach ($terlaris as $i => $baris)
                        <li>{{ $i + 1 }}. {{ $baris->nama }} ({{ $baris->terjual }} terjual)</li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>

<script>
    // Cek pesanan baru tiap 4 detik (syarat modul: tampil paling lambat 5 detik)
    (function () {
        var kotak = document.getElementById('daftar-pesanan');
        var notif = document.getElementById('notif-baru');
        var teks = document.getElementById('notif-teks');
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
                teks.textContent = d.baru + ' Pesanan Baru Diterima! Silakan verifikasi ketersediaan menu.';
                notif.hidden = d.baru === 0;
            })
            .catch(function () { /* abaikan; coba lagi di putaran berikutnya */ });
        }

        setInterval(cek, 4000);
        document.addEventListener('visibilitychange', cek);
    })();
</script>
@endsection
