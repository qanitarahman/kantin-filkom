@extends('layouts.app')
@section('judul', 'Pembayaran Pesanan - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-mahasiswa')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-mahasiswa')
@php
    $metode = old('metode', $bayar->metode ?? 'QRIS');
    $qrisAda = (bool) $kantin->gambarQris;
@endphp
<div class="halaman-bayar">
    <span class="pil-judul">Transaksi Pembayaran</span>
    <h1 class="judul-halaman">Pembayaran Pesanan</h1>

    @include('partials.alert', ['semua' => true])

    <form method="POST" action="{{ route('mahasiswa.pesanan.pembayaran.simpan', $pesanan->idPesanan) }}" enctype="multipart/form-data">
        @csrf

        {{-- Ringkasan pesanan --}}
        <section class="kartu-putih">
            <div class="ringkas-atas">
                <span class="pil-no">#{{ $pesanan->nomorPesanan }}</span>
                <span class="pil-st">{{ $pesanan->status }}</span>
            </div>
            <div class="nama-kantin">{{ $kantin->namaKantin }}</div>

            <hr class="garis-putus">
            @foreach ($pesanan->items as $item)
                <div class="baris-item">
                    <span><span class="qty">{{ $item->jumlah }}x</span>{{ $item->menu->nama }}</span>
                    <span>Rp {{ number_format($item->hitungSubtotal(), 0, ',', '.') }}</span>
                </div>
            @endforeach
            <hr class="garis-putus">

            <div class="total-tagihan">
                <div>
                    <small>Total Tagihan</small>
                    <strong>Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</strong>
                </div>
                <span class="pil-pas">Pas (tidak ada kembalian)</span>
            </div>
        </section>

        {{-- Pilih metode --}}
        <section class="kartu-putih">
            <h2>Pilih Metode Bayar</h2>

            <div class="dua-opsi">
                <label class="opsi-metode {{ $metode === 'QRIS' ? 'aktif' : '' }}" id="opsi-qris">
                    <input type="radio" name="metode" value="QRIS" @checked($metode === 'QRIS')>
                    <span class="opsi-judul">QRIS</span>
                    <span class="opsi-ket">Bayar lewat QRIS kantin, lalu unggah bukti pembayaran.</span>
                    <span class="radio-tanda"></span>
                </label>

                <label class="opsi-metode {{ $metode === 'Cash' ? 'aktif' : '' }}" id="opsi-cash">
                    <input type="radio" name="metode" value="Cash" @checked($metode === 'Cash')>
                    <span class="opsi-judul">Cash (Bayar Tunai)</span>
                    <span class="opsi-ket">Dibayar saat pengambilan pesanan di stan kantin.</span>
                    <span class="radio-tanda"></span>
                </label>
            </div>

            <div class="panel-qris" id="panel-qris">
                <div class="judul-qris"><span>QRIS KANTIN</span> {{ $kantin->namaKantin }}</div>
                <div class="qris-kotak">
                    @if ($qrisAda)
                        <img src="{{ asset('storage/' . ltrim($kantin->gambarQris, '/')) }}" alt="QRIS {{ $kantin->namaKantin }}"
                             onerror="this.replaceWith(document.createTextNode('Gambar QRIS kantin belum tersedia.'))">
                    @endif
                    <small>Nominal transfer</small>
                    <strong>Rp {{ number_format($pesanan->totalHarga, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="catatan-cash" id="catatan-cash">
                Kamu akan membayar tunai (pas) saat mengambil pesanan di stan kantin. Tidak perlu unggah bukti.
            </div>
        </section>

        {{-- Unggah bukti --}}
        <section class="kartu-putih" id="kartu-bukti">
            <h2>Unggah Bukti Pembayaran <span class="lencana-kecil">Wajib untuk QRIS</span></h2>

            <label class="zona" id="zona" for="berkas-bukti">
                <span class="ikon-zona">+</span>
                <strong>Pilih Berkas atau Tarik ke Sini</strong>
                <small>Mendukung format JPG atau PNG (maksimal ukuran 2 MB)</small>
                <span class="tombol-pilih">Jelajahi Galeri HP / Komputer</span>
            </label>
            <input id="berkas-bukti" name="bukti" type="file" accept=".jpg,.jpeg,.png">

            <div class="chip-berkas" id="chip-berkas" hidden>
                <div class="info"><strong id="chip-nama"></strong><span id="chip-info"></span></div>
                <button type="button" id="chip-hapus" aria-label="Hapus berkas">Hapus</button>
            </div>

            @if ($bayar && $bayar->buktiPembayaran)
                <p class="bukti-lama">Bukti sudah pernah diunggah. Pilih berkas baru hanya jika ingin menggantinya.</p>
            @endif
        </section>

        <button type="submit" class="tombol-simpan">Simpan Pembayaran &rarr;</button>
    </form>

    <a href="{{ route('mahasiswa.pesanan.index') }}" class="tombol-kembali">&larr; Kembali ke Status Pesanan</a>
</div>

<script>
    (function () {
        var radios = document.querySelectorAll('input[name="metode"]');
        var opsiQris = document.getElementById('opsi-qris');
        var opsiCash = document.getElementById('opsi-cash');
        var panelQris = document.getElementById('panel-qris');
        var catatanCash = document.getElementById('catatan-cash');
        var kartuBukti = document.getElementById('kartu-bukti');

        function perbarui() {
            var qris = document.querySelector('input[name="metode"][value="QRIS"]').checked;
            opsiQris.classList.toggle('aktif', qris);
            opsiCash.classList.toggle('aktif', !qris);
            panelQris.hidden = !qris;
            kartuBukti.hidden = !qris;
            catatanCash.hidden = qris;
        }
        radios.forEach(function (r) { r.addEventListener('change', perbarui); });
        perbarui();

        // Pilih / tarik berkas bukti
        var berkas = document.getElementById('berkas-bukti');
        var zona = document.getElementById('zona');
        var chip = document.getElementById('chip-berkas');
        var chipNama = document.getElementById('chip-nama');
        var chipInfo = document.getElementById('chip-info');

        function tampil() {
            var f = berkas.files && berkas.files[0];
            if (!f) { chip.hidden = true; return; }

            var kb = Math.round(f.size / 1024);
            var tipeOk = /\.(jpe?g|png)$/i.test(f.name);
            var ukuranOk = f.size <= 2 * 1024 * 1024;

            chipNama.textContent = f.name;
            chipInfo.textContent = kb + ' KB' + (tipeOk && ukuranOk ? ' \u2022 Siap diunggah' : ' \u2022 Berkas harus JPG/PNG, maksimal 2 MB');
            chipInfo.className = tipeOk && ukuranOk ? '' : 'salah';
            chip.hidden = false;
        }

        berkas.addEventListener('change', tampil);
        document.getElementById('chip-hapus').addEventListener('click', function () { berkas.value = ''; tampil(); });
        zona.addEventListener('dragover', function (e) { e.preventDefault(); zona.classList.add('seret'); });
        zona.addEventListener('dragleave', function () { zona.classList.remove('seret'); });
        zona.addEventListener('drop', function (e) {
            e.preventDefault();
            zona.classList.remove('seret');
            if (e.dataTransfer.files.length) { berkas.files = e.dataTransfer.files; tampil(); }
        });
    })();
</script>
@endsection
