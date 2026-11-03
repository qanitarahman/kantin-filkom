<style>
    .topbar { flex-wrap: wrap; }
    .peran-pil { margin-right: auto; padding: 3px 12px; background: var(--lime); border: 2px solid var(--hitam); border-radius: 999px; font-size: 12px; font-weight: 800; }
    .nav-mhs { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .nav-mhs a, .nav-mhs .tombol-keluar { display: inline-block; padding: 7px 18px; background: var(--krem); border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font: 800 13px var(--teks); color: var(--hitam); text-decoration: none; cursor: pointer; }
    .nav-mhs a.aktif { background: var(--lime); }
    .nav-mhs form { margin: 0; }
</style>
<div style="display: contents">
    <span class="peran-pil">Mahasiswa</span>
    <nav class="nav-mhs" aria-label="Menu mahasiswa">
        <a href="{{ route('mahasiswa.menu') }}" class="{{ request()->routeIs('mahasiswa.menu') ? 'aktif' : '' }}">Pilih Menu</a>
        <a href="{{ route('mahasiswa.pesanan.index') }}" class="{{ request()->routeIs('mahasiswa.pesanan.*') ? 'aktif' : '' }}">Status Pesanan</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="tombol-keluar">Keluar</button>
        </form>
    </nav>
</div>
