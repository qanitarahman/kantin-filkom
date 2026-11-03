@extends('layouts.app')
@section('judul', 'Pilih Kantin dan Menu - Kantin FILKOM')

@section('header-kanan')
    @include('partials.nav-mahasiswa')
@endsection

@section('isi')
@include('partials.gaya-menu')
@include('partials.gaya-mahasiswa')
<div class="halaman-mhs">
    <div class="baris-atas">
        <h1 class="judul-halaman">Pilih Kantin dan Menu</h1>

        @if ($kantins->isNotEmpty())
            <form method="GET" action="{{ route('mahasiswa.menu') }}" class="pilih-kantin">
                <label for="kantin">Pilih Kantin</label>
                <select id="kantin" name="kantin" onchange="this.form.submit()">
                    @foreach ($kantins as $k)
                        <option value="{{ $k->idKantin }}" @selected($kantin && $kantin->idKantin == $k->idKantin)>{{ $k->namaKantin }} ({{ substr($k->jamBuka, 0, 5) }}-{{ substr($k->jamTutup, 0, 5) }})</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>

    @include('partials.alert')

    @if (! $kantin)
        <div class="panel-mhs"><div class="kosong-mhs">Belum ada kantin yang terdaftar.</div></div>
    @else
        {{-- Menu Favorit (UC-11): hanya tampil bila kantin punya riwayat transaksi --}}
        @if ($favorit->isNotEmpty())
            <section class="panel-mhs">
                <h2>Menu Favorit</h2>
                <div class="grid-favorit">
                    @foreach ($favorit as $fav)
                        <div class="fav">
                            <div class="lencana-menu">
                                @if ($fav->foto)
                                    <img src="{{ asset('storage/' . ltrim($fav->foto, '/')) }}" alt="" onerror="this.style.display='none'">
                                @else
                                    {{ \Illuminate\Support\Str::words($fav->nama, 1, '') }}
                                @endif
                            </div>
                            <div>
                                <div class="fav-nama">{{ $fav->nama }}</div>
                                <div class="fav-harga">Rp {{ number_format($fav->harga, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <form method="POST" action="{{ route('mahasiswa.pesanan.store') }}" novalidate>
            @csrf
            <input type="hidden" name="idKantin" value="{{ $kantin->idKantin }}">

            <section class="panel-mhs">
                <h2>Daftar Menu</h2>

                @if ($menus->isEmpty())
                    <div class="kosong-mhs">Kantin ini belum punya menu.</div>
                @else
                    <div class="grid-menu-mhs">
                        @foreach ($menus as $menu)
                            @php
                                $habis = ! $menu->apakahTersedia();
                                $galat = $errors->first('jumlah.' . $menu->idMenu);
                            @endphp
                            <article class="mm {{ $habis ? 'habis' : '' }}">
                                <div class="mm-atas">
                                    <div class="lencana-menu">
                                        @if ($menu->foto)
                                            <img src="{{ asset('storage/' . ltrim($menu->foto, '/')) }}" alt="" onerror="this.style.display='none'">
                                        @else
                                            {{ \Illuminate\Support\Str::words($menu->nama, 1, '') }}
                                        @endif
                                    </div>
                                    <div class="mm-info">
                                        <div class="mm-nama">{{ $menu->nama }}</div>
                                        <div class="mm-harga">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                    </div>
                                    <span class="pill-ket {{ $habis ? 'habis' : 'tersedia' }}">{{ $habis ? 'Habis' : 'Tersedia' }}</span>
                                </div>

                                <p class="mm-desk">{{ $menu->deskripsi }}</p>

                                <div class="mm-jumlah">
                                    <label for="jumlah-{{ $menu->idMenu }}">Jumlah:</label>
                                    <input id="jumlah-{{ $menu->idMenu }}" type="number" inputmode="numeric" min="0" max="20" step="1"
                                           name="jumlah[{{ $menu->idMenu }}]" value="{{ old('jumlah.' . $menu->idMenu, 0) }}" @disabled($habis)>
                                </div>

                                @if ($galat)
                                    <span class="galat-jumlah">{{ $galat }}</span>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif

                <div class="aksi-bawah">
                    <button type="submit" class="btn-besar btn-oranye" @disabled($menus->isEmpty())>Konfirmasi Pesanan</button>
                    <a href="{{ route('mahasiswa.pesanan.index') }}" class="btn-besar btn-biru">Lihat Status Pesanan</a>
                </div>
            </section>
        </form>
    @endif
</div>
@endsection
