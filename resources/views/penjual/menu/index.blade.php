@extends('layouts.app')
@section('judul', 'Kelola Menu - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-penjual')
@endsection

@section('isi')
@include('partials.gaya-menu')
@php
    use App\Models\Menu;
    $status = old('statusKetersediaan', $terpilih->statusKetersediaan ?? Menu::TERSEDIA);
@endphp
<div class="halaman-menu">
    <h1 class="judul-halaman">Kelola Menu</h1>

    @include('partials.alert', ['semua' => true])

    <div class="dua-panel">
        {{-- ===== Form Menu ===== --}}
        <section class="panel">
            <h2>Form Menu</h2>

            @if ($terpilih)
                <p class="mode">Mengubah: <strong>{{ $terpilih->nama }}</strong> &middot; <a href="{{ route('penjual.menu.index') }}">Kosongkan form</a></p>
            @endif

            <form method="POST" action="{{ route('penjual.menu.store') }}" enctype="multipart/form-data">
                @csrf

                <label class="judul-isian" for="nama">Nama</label>
                <input id="nama" name="nama" type="text" maxlength="100" required
                       value="{{ old('nama', $terpilih->nama ?? '') }}" placeholder="Ayam Geprek Sambal Bawang">

                <label class="judul-isian" for="harga">Harga</label>
                <input id="harga" name="harga" type="number" min="1" max="1000000" step="1" inputmode="numeric" required
                       value="{{ old('harga', $terpilih->harga ?? '') }}" placeholder="12000">

                <label class="judul-isian" for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" maxlength="255" required
                          placeholder="Ayam krispi fillet dengan sambal bawang segar">{{ old('deskripsi', $terpilih->deskripsi ?? '') }}</textarea>

                <label class="judul-isian" for="foto">Foto Menu</label>
                <label class="dropzone" for="foto"><span id="namaFoto">Unggah Foto (JPG/PNG)</span></label>
                <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
                       onchange="document.getElementById('namaFoto').textContent = this.files[0] ? this.files[0].name : 'Unggah Foto (JPG/PNG)'">
                @if ($terpilih && $terpilih->foto)
                    <p class="foto-info">Menu ini sudah punya foto. Pilih berkas baru hanya jika ingin menggantinya.</p>
                @else
                    <p class="foto-info">Opsional. Maks. 2 MB.</p>
                @endif

                <label class="judul-isian">Status Menu</label>
                <div class="segmen" role="radiogroup" aria-label="Status menu">
                    <label><input type="radio" name="statusKetersediaan" value="{{ Menu::TERSEDIA }}" @checked($status === Menu::TERSEDIA)><span>Tersedia</span></label>
                    <label><input type="radio" name="statusKetersediaan" value="{{ Menu::HABIS }}" @checked($status === Menu::HABIS)><span>Habis</span></label>
                </div>

                <div class="tiga-tombol">
                    <button type="submit" class="t-lime">Tambah</button>
                    <button type="submit" class="t-biru"
                            @if ($terpilih) formaction="{{ route('penjual.menu.update', $terpilih->idMenu) }}" @else disabled @endif>Ubah</button>
                    <button type="submit" class="t-abu" formnovalidate
                            @if ($terpilih) formaction="{{ route('penjual.menu.destroy', $terpilih->idMenu) }}" onclick="return confirm('Hapus menu ini?')" @else disabled @endif>Hapus</button>
                </div>
            </form>
        </section>

        {{-- ===== Daftar Menu ===== --}}
        <section class="panel">
            <h2>Daftar Menu</h2>
            @if ($menus->isNotEmpty())
                <p class="petunjuk">Klik menu untuk mengubah atau menghapusnya.</p>
            @endif

            @forelse ($menus as $menu)
                @php
                    $habis = $menu->statusKetersediaan === Menu::HABIS;
                    $dipilih = $terpilih && $terpilih->idMenu == $menu->idMenu;
                @endphp
                <a class="item-menu {{ $habis ? 'habis' : '' }} {{ $dipilih ? 'dipilih' : '' }}"
                   href="{{ route('penjual.menu.index', ['ubah' => $menu->idMenu]) }}">
                    <div class="item-baris">
                        <div class="thumb">
                            @if ($menu->foto)
                                <img src="{{ asset('storage/' . ltrim($menu->foto, '/')) }}" alt="" onerror="this.style.display='none'">
                            @else
                                {{ \Illuminate\Support\Str::words($menu->nama, 1, '') }}
                            @endif
                        </div>
                        <div class="item-teks">
                            <div class="item-atas">
                                <div>
                                    <div class="item-nama">{{ $menu->nama }}</div>
                                    <div class="item-harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                </div>
                                <span class="status {{ $habis ? 'habis' : 'tersedia' }}">{{ $menu->statusKetersediaan }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="item-desk">{{ $menu->deskripsi }}</div>
                </a>
            @empty
                <div class="kosong">Belum ada menu. Isi form di samping lalu klik "Tambah".</div>
            @endforelse
        </section>
    </div>
</div>
@endsection
