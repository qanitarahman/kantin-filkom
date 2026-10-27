<nav class="toggle" aria-label="Pilih peran">
    <a href="{{ route($jenis . '.mahasiswa') }}" class="{{ $aktif === 'mahasiswa' ? 'aktif' : '' }}">Mahasiswa</a>
    <a href="{{ route($jenis . '.penjual') }}" class="{{ $aktif === 'penjual' ? 'aktif' : '' }}">Penjual Kantin</a>
</nav>
