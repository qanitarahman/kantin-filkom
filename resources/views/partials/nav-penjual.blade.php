@php
    // Menu yang belum dibuat tampil nonaktif; otomatis jadi link saat route-nya ada.
    $navPenjual = [
        ['Pesanan Masuk', 'penjual.pesanan.index', 'penjual.pesanan.*'],
        ['Antrean', 'penjual.antrean.index', 'penjual.antrean.*'],
        ['Kelola Menu', 'penjual.menu.index', 'penjual.menu.*'],
        ['Rekap', 'penjual.rekap.index', 'penjual.rekap.*'],
    ];
@endphp
<style>
    .topbar { flex-wrap: wrap; }
    .peran-pil { margin-right: auto; padding: 3px 12px; background: var(--lime); border: 2px solid var(--hitam); border-radius: 999px; font-size: 12px; font-weight: 800; }
    .nav-penjual { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .nav-penjual a, .nav-penjual span.nav-item, .nav-penjual .tombol-keluar { display: inline-block; padding: 7px 18px; background: var(--krem); border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font: 800 13px var(--teks); color: var(--hitam); text-decoration: none; cursor: pointer; }
    .nav-penjual a.aktif { background: var(--lime); }
    .nav-penjual span.nav-item { opacity: .45; box-shadow: none; cursor: not-allowed; }
    .nav-penjual form { margin: 0; }
</style>
<div style="display: contents">
    <span class="peran-pil">Penjual Kantin</span>
    <nav class="nav-penjual" aria-label="Menu penjual">
        @foreach ($navPenjual as [$nama, $rute, $pola])
            @if (Route::has($rute))
                <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $nama }}</a>
            @else
                <span class="nav-item" title="Segera hadir">{{ $nama }}</span>
            @endif
        @endforeach
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="tombol-keluar">Keluar</button>
        </form>
    </nav>
</div>
