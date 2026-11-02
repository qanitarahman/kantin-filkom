<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Kantin;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    // Halaman tunggal: form di kiri, daftar menu di kanan.
    // /penjual/menu?ubah=ID -> menu itu dimuat ke form untuk diubah/dihapus.
    public function index(Request $request): View
    {
        $kantin = $this->kantin();
        $menus = $kantin->menuAktif()->orderBy('nama')->get();

        $terpilih = null;
        if ($request->filled('ubah')) {
            // Menu milik kantin lain (atau tidak ada) -> akses ditolak (404)
            $terpilih = $menus->firstWhere('idMenu', (int) $request->query('ubah'));
            abort_if(! $terpilih, 404);
        }

        return view('penjual.menu.index', compact('kantin', 'menus', 'terpilih'));
    }

    public function store(Request $request): RedirectResponse
    {
        $kantin = $this->kantin();
        $data = $request->validate($this->aturan($kantin), $this->pesan(), $this->atribut());

        $foto = $request->hasFile('foto')
            ? $request->file('foto')->store('uploads/menu', 'public')
            : null;

        $kantin->menus()->create([
            'nama' => $data['nama'],
            'harga' => $data['harga'],
            'deskripsi' => $data['deskripsi'],
            'foto' => $foto,
            'statusKetersediaan' => $data['statusKetersediaan'],
            'aktif' => true,
        ]);

        return redirect()->route('penjual.menu.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, int $idMenu): RedirectResponse
    {
        $kantin = $this->kantin();
        $menu = $this->temukanMenu($idMenu);
        $data = $request->validate($this->aturan($kantin, $menu), $this->pesan(), $this->atribut());

        $ubah = [
            'nama' => $data['nama'],
            'harga' => $data['harga'],
            'deskripsi' => $data['deskripsi'],
            'statusKetersediaan' => $data['statusKetersediaan'],
        ];

        if ($request->hasFile('foto')) {
            $fotoLama = $menu->foto;
            $ubah['foto'] = $request->file('foto')->store('uploads/menu', 'public');

            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
        }

        $menu->update($ubah);

        return redirect()->route('penjual.menu.index')->with('status', 'Menu berhasil diperbarui.');
    }

    // "Hapus" = nonaktifkan, supaya riwayat pesanan lama tetap valid
    public function destroy(int $idMenu): RedirectResponse
    {
        $menu = $this->temukanMenu($idMenu);
        $menu->hapus();

        return redirect()->route('penjual.menu.index')->with('status', "Menu \"{$menu->nama}\" dihapus.");
    }

    private function kantin(): Kantin
    {
        $kantin = Auth::user()->penjualKantin?->kantin;
        abort_if(! $kantin, 403, 'Kantin tidak ditemukan untuk akun ini.');

        return $kantin;
    }

    // Hanya menu aktif milik kantin sendiri; menu kantin lain -> 404
    private function temukanMenu(int $idMenu): Menu
    {
        return $this->kantin()->menuAktif()->where('idMenu', $idMenu)->firstOrFail();
    }

    private function aturan(Kantin $kantin, ?Menu $menu = null): array
    {
        $unik = Rule::unique('menus', 'nama')
            ->where('idKantin', $kantin->idKantin)
            ->where('aktif', true);

        if ($menu) {
            $unik->ignore($menu->idMenu, 'idMenu');
        }

        return [
            'nama' => ['required', 'string', 'max:100', $unik],
            'harga' => ['required', 'integer', 'min:1', 'max:1000000'],
            'deskripsi' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'statusKetersediaan' => ['required', Rule::in([Menu::TERSEDIA, Menu::HABIS])],
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'nama.unique' => 'Nama menu sudah ada di kantin Anda.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'max.string' => ':attribute maksimal :max karakter.',
            'mimes' => ':attribute harus berformat JPG atau PNG.',
            'max.file' => ':attribute maksimal 2 MB.',
            'in' => ':attribute tidak valid.',
        ];
    }

    private function atribut(): array
    {
        return [
            'nama' => 'Nama menu',
            'harga' => 'Harga',
            'deskripsi' => 'Deskripsi',
            'foto' => 'Foto',
            'statusKetersediaan' => 'Status menu',
        ];
    }
}
