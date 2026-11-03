<style>
    [hidden] { display: none !important; }
    .panggung { padding-top: 40px; }
    .judul-halaman { text-transform: uppercase; }
    .halaman-mhs, .halaman-bayar, .halaman-status { width: 100%; }
    .halaman-mhs { max-width: 1040px; }
    .halaman-bayar { max-width: 700px; }
    .halaman-status { max-width: 860px; }
    .halaman-mhs .banner, .halaman-bayar .banner, .halaman-status .banner { max-width: 720px; }

    /* ===== Pilih Kantin dan Menu ===== */
    .baris-atas { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; flex-wrap: wrap; margin-bottom: 24px; }
    .baris-atas .judul-halaman { margin: 0; padding-left: 8px; border-left: 3px solid var(--hitam); }
    .pilih-kantin { margin: 0; }
    .pilih-kantin label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 800; }
    .pilih-kantin select { min-width: 320px; max-width: 100%; height: 44px; padding: 0 14px; background: var(--putih); border: 2px solid var(--hitam); border-radius: 10px; font: 500 14px var(--teks); color: var(--hitam); }

    .panel-mhs { margin-bottom: 24px; padding: 22px 24px; background: #FFFCF2; border: 3px solid var(--hitam); border-radius: 20px; box-shadow: 6px 6px 0 var(--hitam); }
    .panel-mhs h2 { margin: 0 0 16px; font: 800 16px var(--teks); }
    .lencana-menu { flex: none; display: grid; place-items: center; width: 52px; height: 52px; overflow: hidden; background: #6AB0FF; border: 2px solid var(--hitam); border-radius: 10px; font-size: 11px; font-weight: 800; line-height: 1.1; text-align: center; }
    .lencana-menu img { width: 100%; height: 100%; object-fit: cover; }

    .grid-favorit { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }
    .fav { display: flex; align-items: center; gap: 10px; padding: 10px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 14px; box-shadow: 3px 3px 0 var(--hitam); }
    .fav-nama { font-size: 13px; font-weight: 800; line-height: 1.2; }
    .fav-harga { font-size: 12px; font-weight: 800; color: #FF5A2B; }

    .grid-menu-mhs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .mm { padding: 16px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 16px; box-shadow: 4px 4px 0 var(--hitam); }
    .mm.habis { background: #ECECEC; color: #6B7280; }
    .mm-atas { display: flex; align-items: flex-start; gap: 12px; }
    .mm-info { flex: 1; min-width: 0; }
    .mm-nama { font-size: 15px; font-weight: 800; line-height: 1.2; }
    .mm-harga { margin-top: 4px; font-weight: 800; color: #FF5A2B; }
    .mm.habis .mm-harga { color: #6B7280; }
    .pill-ket { flex: none; padding: 2px 12px; border: 2px solid var(--hitam); border-radius: 999px; font-size: 11px; font-weight: 800; }
    .pill-ket.tersedia { background: var(--lime); }
    .pill-ket.habis { background: #B7BAC3; }
    .mm-desk { margin: 12px 0; padding-bottom: 12px; border-bottom: 1px solid #E5E7EB; font-size: 12px; color: var(--abu); }
    .mm-jumlah { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 800; }
    .mm-jumlah input { width: 72px; height: 34px; padding: 0 8px; background: var(--putih); border: 2px solid var(--hitam); border-radius: 8px; font: 700 14px var(--teks); text-align: center; }
    .mm-jumlah input:disabled { background: #F3F4F6; color: #9CA3AF; }
    .galat-jumlah { display: inline-block; margin-top: 8px; padding: 2px 10px; background: var(--lime); border: 1.5px solid var(--hitam); border-radius: 6px; font-size: 11px; font-weight: 800; }

    .aksi-bawah { display: flex; justify-content: flex-end; gap: 14px; flex-wrap: wrap; margin-top: 24px; padding-top: 22px; border-top: 2.5px solid var(--hitam); }
    .btn-besar { display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 26px; border: 3px solid var(--hitam); border-radius: 999px; box-shadow: 4px 4px 0 var(--hitam); font: 800 14px var(--teks); text-decoration: none; cursor: pointer; transition: transform .08s, box-shadow .08s; }
    .btn-besar:hover { transform: translate(1px, 1px); box-shadow: 3px 3px 0 var(--hitam); }
    .btn-oranye { background: #FF6B3D; color: #fff; }
    .btn-biru { background: #62A5F9; color: var(--hitam); }

    /* ===== Pembayaran ===== */
    .pil-judul { display: inline-flex; align-items: center; margin-bottom: 10px; padding: 2px 12px; background: var(--lime); border: 2px solid var(--hitam); border-radius: 999px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .halaman-bayar .judul-halaman { margin-bottom: 22px; }
    .kartu-putih { margin-bottom: 26px; padding: 24px; background: var(--putih); border: 3px solid var(--hitam); border-radius: 20px; box-shadow: 5px 5px 0 var(--hitam); }
    .kartu-putih h2 { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin: 0 0 16px; font: 800 20px var(--teks); }
    .lencana-kecil { padding: 2px 10px; background: var(--lime); border: 1.5px solid var(--hitam); border-radius: 6px; font-size: 10px; font-weight: 800; text-transform: uppercase; }

    .ringkas-atas { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    .pil-no { padding: 2px 10px; background: #B3300F; border: 2px solid var(--hitam); border-radius: 6px; font-size: 11px; font-weight: 800; color: #fff; }
    .pil-st { padding: 2px 10px; background: var(--lime); border: 2px solid var(--hitam); border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .nama-kantin { margin: 8px 0 14px; font-size: 18px; font-weight: 800; }
    .garis-putus { margin: 0; border: 0; border-top: 2px dashed var(--hitam); }
    .baris-item { display: flex; justify-content: space-between; gap: 10px; margin: 12px 0; font-size: 14px; font-weight: 700; }
    .qty { display: inline-block; margin-right: 6px; padding: 0 6px; background: #F3F4F6; border: 1.5px solid var(--hitam); border-radius: 5px; font-size: 11px; }
    .total-tagihan { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 18px; padding: 16px 18px; background: #E3EB5C; border: 3px solid var(--hitam); border-radius: 14px; box-shadow: 4px 4px 0 var(--hitam); }
    .total-tagihan small { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .total-tagihan strong { font: 800 28px var(--teks); }
    .pil-pas { padding: 3px 12px; background: var(--putih); border: 2px solid var(--hitam); border-radius: 999px; font-size: 11px; font-weight: 800; }

    .dua-opsi { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .opsi-metode { position: relative; display: block; padding: 14px 44px 14px 16px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 14px; cursor: pointer; }
    .opsi-metode.aktif { background: var(--lime); box-shadow: 3px 3px 0 var(--hitam); }
    .opsi-metode input { position: absolute; opacity: 0; width: 0; height: 0; }
    .opsi-judul { display: block; font-size: 16px; font-weight: 800; }
    .opsi-ket { display: block; margin-top: 4px; font-size: 12px; color: #4B5563; }
    .radio-tanda { position: absolute; top: 14px; right: 14px; width: 22px; height: 22px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 50%; }
    .opsi-metode.aktif .radio-tanda { background: radial-gradient(var(--hitam) 38%, var(--putih) 42%); }
    .opsi-metode:focus-within { outline: 3px solid var(--biru); outline-offset: 2px; }

    .panel-qris { margin-top: 20px; padding: 16px; background: #F6F3F0; border: 2px solid var(--hitam); border-radius: 14px; text-align: center; }
    .panel-qris .judul-qris { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 2px solid var(--hitam); font-size: 13px; font-weight: 800; text-align: left; }
    .panel-qris .judul-qris span { padding: 2px 8px; background: var(--hitam); border-radius: 5px; font-size: 10px; color: var(--lime); }
    .qris-kotak { display: inline-block; padding: 14px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 14px; box-shadow: 4px 4px 0 var(--hitam); }
    .qris-kotak img { display: block; max-width: 220px; height: auto; margin: 0 auto 8px; }
    .qris-kotak small { display: block; font-size: 10px; font-weight: 800; text-transform: uppercase; }
    .qris-kotak strong { font-size: 20px; }
    .catatan-cash { margin-top: 20px; padding: 14px; background: #F6F3F0; border: 2px dashed var(--hitam); border-radius: 12px; font-size: 13px; }

    .zona { display: block; padding: 26px 16px; background: #F6F3F0; border: 2px dashed var(--hitam); border-radius: 14px; text-align: center; cursor: pointer; }
    .zona.seret { background: var(--lime); }
    .zona .ikon-zona { display: grid; place-items: center; width: 44px; height: 44px; margin: 0 auto 10px; background: var(--lime); border: 2.5px solid var(--hitam); border-radius: 50%; font: 800 22px var(--teks); }
    .zona strong { display: block; font-size: 16px; }
    .zona small { display: block; margin: 4px 0 12px; font-size: 12px; color: #4B5563; }
    .zona .tombol-pilih { display: inline-block; padding: 6px 18px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 2px 2px 0 var(--hitam); font-size: 12px; font-weight: 800; }
    #berkas-bukti { display: none; }
    .chip-berkas { display: flex; align-items: center; gap: 12px; margin-top: 16px; padding: 12px 14px; background: #F0EDEA; border: 2.5px solid var(--hitam); border-radius: 12px; }
    .chip-berkas .info { flex: 1; min-width: 0; font-size: 13px; }
    .chip-berkas .info strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .chip-berkas .info span { font-size: 11px; color: var(--abu); }
    .chip-berkas .info span.salah { color: #B3300F; font-weight: 800; }
    .chip-berkas button { width: auto; margin: 0; padding: 4px 10px; background: var(--putih); border: 2px solid var(--hitam); border-radius: 8px; font-size: 12px; font-weight: 800; color: var(--hitam); cursor: pointer; }
    .bukti-lama { margin-top: 14px; font-size: 12px; color: var(--abu); }

    .tombol-simpan { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 60px; margin-top: 0; background: #FFF4E0; border: 3px solid var(--hitam); border-radius: 999px; box-shadow: 4px 4px 0 var(--hitam); font: 800 20px var(--judul); color: #7A1F00; cursor: pointer; }
    .tombol-kembali { display: flex; align-items: center; justify-content: center; height: 44px; margin-top: 22px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font: 800 14px var(--teks); color: var(--hitam); text-decoration: none; }

    /* ===== Status Pesanan ===== */
    .panel-status { padding: 24px; background: #FFFCF2; border: 3px solid var(--hitam); border-radius: 22px; box-shadow: 7px 7px 0 var(--hitam); margin-bottom: 26px; }
    .panel-status h2 { margin: 0 0 16px; font: 800 18px var(--teks); }
    .ps { margin-bottom: 18px; padding: 18px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 16px; box-shadow: 4px 4px 0 var(--hitam); scroll-margin-top: 16px; }
    .ps:last-child { margin-bottom: 0; }
    .ps-atas { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap; }
    .ps-no { font: 800 20px var(--judul); }
    .ps-meta { margin-top: 2px; font-size: 12px; color: var(--abu); }
    .pill { padding: 2px 12px; border: 1.5px solid var(--hitam); border-radius: 999px; font-size: 11px; font-weight: 800; white-space: nowrap; }
    .pill-verifikasi { background: var(--lime); }
    .pill-diterima { background: #6AB0FF; }
    .pill-diproses { background: #FF6B3D; }
    .pill-selesai { background: #000; color: #fff; }
    .pill-diambil { background: #B7F0C0; }
    .pill-batal { background: #B7BAC3; }
    .ps ul { margin: 12px 0 0; padding: 0; list-style: none; font-size: 13px; line-height: 1.7; }
    .ps-total { margin-top: 10px; padding-top: 10px; border-top: 1px solid #E5E7EB; font-size: 14px; font-weight: 800; }
    .ps-bayar { margin: 8px 0 0; font-size: 12px; color: #4B5563; }
    .blok { margin-top: 14px; padding: 12px 14px; border: 2px dashed var(--hitam); border-radius: 12px; font-size: 13px; }
    .blok p { margin: 4px 0 0; }
    .blok-peringatan { background: var(--lime); border-style: solid; }
    .blok-siap { background: #B7F0C0; border-style: solid; font-weight: 800; }
    .aksi-baris { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
    .aksi-baris form { margin: 0; }
    .btn-kecil { display: inline-block; padding: 6px 16px; border: 2px solid var(--hitam); border-radius: 999px; font: 800 12px var(--teks); color: var(--hitam); text-decoration: none; cursor: pointer; }
    .btn-kecil.oranye { background: #FF6B3D; color: #fff; }
    .btn-kecil.abu { background: #B7BAC3; }
    .btn-kecil.biru { background: #62A5F9; }
    .riwayat-baris { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; padding: 10px 0; border-bottom: 1.5px dashed #E0D6BE; font-size: 13px; }
    .riwayat-baris:last-child { border-bottom: 0; }
    .kosong-mhs { padding: 24px; border: 2px dashed var(--hitam); border-radius: 12px; font-size: 14px; text-align: center; }

    @media (max-width: 900px) {
        .grid-favorit { grid-template-columns: repeat(2, 1fr); }
        .grid-menu-mhs { grid-template-columns: 1fr; }
        .dua-opsi { grid-template-columns: 1fr; }
        .pilih-kantin select { min-width: 0; width: 100%; }
    }
</style>
