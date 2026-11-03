<style>
    .panggung { padding-top: 32px; }
    .halaman-antrean { width: 100%; max-width: 1285px; }
    .halaman-antrean .banner { max-width: 720px; }
    .baris-judul { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
    .baris-judul .judul-halaman { margin: 0; text-transform: uppercase; }
    .btn-muat { padding: 8px 20px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font: 800 13px var(--teks); color: var(--hitam); text-decoration: none; }

    /* Breadcrumb di atas panel (halaman kelola dan konfirmasi) */
    .remah { margin: 0 0 16px; font: 800 22px var(--judul); letter-spacing: -.3px; color: var(--lime);
        text-shadow: -1.5px -1.5px 0 var(--hitam), 1.5px -1.5px 0 var(--hitam), -1.5px 1.5px 0 var(--hitam), 1.5px 1.5px 0 var(--hitam), 3px 3px 0 var(--hitam); }
    .remah a { color: var(--lime); text-decoration: none; }

    .panel-besar { padding: 24px; background: #FFFCF2; border: 3px solid var(--hitam); border-radius: 22px; box-shadow: 7px 7px 0 var(--hitam); }
    .panel-besar h2 { margin: 0 0 18px; font: 800 18px var(--teks); }
    .panel-besar h2.tengah { text-align: center; font-size: 20px; }

    /* Antrean: grid kartu */
    .grid-antrean { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .ka { display: flex; flex-direction: column; padding: 18px; background: #FFFDF5; border: 2.5px solid var(--hitam); border-radius: 16px; box-shadow: 4px 4px 0 var(--hitam); }
    .ka-atas { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .ka-no { font: 800 18px var(--judul); }
    .ka-jam { margin-top: 6px; font-size: 12px; color: var(--abu); }
    .ka-item { margin-top: 12px; font-size: 13px; font-weight: 800; }
    .ka-pemesan { margin: 6px 0 14px; font-size: 11px; color: var(--abu); flex: 1; }
    .btn-aksi { display: block; padding: 8px; background: #DDF55C; border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font: 800 13px var(--teks); color: var(--hitam); text-align: center; text-decoration: none; }
    .btn-aksi:hover { transform: translate(1px, 1px); box-shadow: 2px 2px 0 var(--hitam); }

    /* Pil status */
    .pill { padding: 2px 12px; border: 1.5px solid var(--hitam); border-radius: 999px; font-size: 11px; font-weight: 800; white-space: nowrap; }
    .pill-verifikasi { background: var(--lime); }
    .pill-diterima { background: #6AB0FF; }
    .pill-diproses { background: #FF6B3D; }
    .pill-selesai { background: #000; color: #fff; }

    /* Detail pesanan (halaman kelola dan konfirmasi) */
    .detail { padding: 16px 16px 14px; background: #FFFDF5; border: 1.5px solid var(--hitam); border-radius: 14px; }
    .detail-atas { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .detail-no { font: 800 20px var(--judul); }
    .detail-judul { margin: 14px 0 4px; font-size: 13px; font-weight: 800; }
    .detail ul { margin: 0; padding: 0; list-style: none; font-size: 13px; line-height: 1.7; }
    .detail-total { margin-top: 12px; padding-top: 12px; border-top: 1px solid #E5DFCC; font-size: 13px; font-weight: 800; }
    .detail-total.oranye { margin: 4px 0 0; padding: 0; border: 0; color: #FF5A2B; }
    .detail p { margin: 8px 0 0; font-size: 13px; }
    .bayar-menunggu { color: #FF5A2B; }
    .bayar-lunas { color: #15803D; font-weight: 800; }

    .aksi-lebar { display: block; width: 100%; margin-top: 12px; padding: 11px; border: 1.5px solid var(--hitam); border-radius: 999px; font: 800 13px var(--teks); color: var(--hitam); text-align: center; text-decoration: none; cursor: pointer; }
    .aksi-lebar:disabled { opacity: .5; cursor: not-allowed; }
    .aksi-oranye { background: #F05A28; color: #fff; }
    .aksi-biru { background: #62A5F9; }
    .aksi-lime { background: #D7F263; }
    form.satu { margin: 0; }

    /* Bukti pembayaran */
    .bukti { margin: 18px auto 0; text-align: center; }
    .bukti h3 { margin: 0 0 8px; font-size: 13px; font-weight: 800; }
    .bukti-kotak { display: inline-block; padding: 10px; background: var(--putih); border: 1.5px solid var(--hitam); border-radius: 14px; }
    .bukti-kotak img { display: block; max-width: 260px; height: auto; border: 1.5px solid var(--hitam); border-radius: 10px; }
    .bukti-kosong { font-size: 13px; color: var(--abu); }

    @media (max-width: 1000px) { .grid-antrean { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .grid-antrean { grid-template-columns: 1fr; } .remah { font-size: 17px; } }
</style>
