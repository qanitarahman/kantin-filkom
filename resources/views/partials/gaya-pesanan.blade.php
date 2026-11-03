<style>
    [hidden] { display: none !important; }
    .panggung { padding-top: 24px; }
    .halaman-menu { max-width: 1110px; }
    .judul-halaman { text-transform: uppercase; }

    /* Banner notifikasi pesanan baru */
    .halaman-menu .banner.penuh { max-width: none; margin-bottom: 20px; padding: 10px 16px; font-size: 14px; letter-spacing: 0; text-transform: none; }

    .pesanan-grid { grid-template-columns: 2.1fr 1fr; gap: 28px; }

    /* Kartu pesanan (langsung di atas latar oranye) */
    .pesanan { margin-bottom: 26px; padding: 20px; background: #FFFCF2; border: 3px solid var(--hitam); border-radius: 22px; box-shadow: 6px 6px 0 var(--hitam); scroll-margin-top: 16px; }
    .pesanan:last-child { margin-bottom: 0; }
    .pesanan-kepala { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
    .pesanan-no { font: 800 22px var(--judul); }
    .pesanan-jam { margin-left: 6px; font-size: 13px; color: var(--abu); }
    .pil-status { padding: 3px 14px; background: var(--lime); border: 1.5px solid var(--hitam); border-radius: 999px; font-size: 11px; font-weight: 800; }

    .kotak-item { padding: 4px 16px 14px; background: var(--putih); border: 1.5px solid var(--hitam); border-radius: 14px; }
    .item-pesan { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; padding: 12px 0; border-bottom: 1px solid #E5E7EB; }
    .item-nama { font-size: 15px; font-weight: 800; }
    .item-harga { margin-top: 2px; font-size: 12px; color: var(--abu); }

    /* Toggle Tersedia / Tidak Tersedia (satu kapsul) */
    .segmen-ket { display: inline-flex; padding: 2px; background: #C3C6CF; border: 2px solid var(--hitam); border-radius: 999px; }
    .segmen-ket form { margin: 0; }
    .segmen-ket button { padding: 3px 13px; background: transparent; border: 2px solid transparent; border-radius: 999px; font: 800 11px var(--teks); color: #4B5563; cursor: pointer; }
    .segmen-ket button.aktif { background: var(--lime); border-color: var(--hitam); color: var(--hitam); }

    .total-baris { display: flex; justify-content: space-between; align-items: center; margin-top: 4px; padding-top: 14px; border-top: 1.5px solid var(--hitam); font-size: 15px; font-weight: 800; }
    .total-nilai { font-size: 18px; color: #FF5A2B; }

    .pesanan > form { margin: 0; }
    .btn-terima { display: block; width: 100%; height: 44px; margin-top: 10px; background: #5FA0FF; border: 3px solid var(--hitam); border-radius: 14px; box-shadow: 4px 4px 0 var(--hitam); font: 800 14px var(--teks); color: var(--hitam); cursor: pointer; transition: transform .08s, box-shadow .08s; }
    .btn-terima:hover:not(:disabled) { transform: translate(1px, 1px); box-shadow: 3px 3px 0 var(--hitam); }
    .btn-terima:disabled { background: #B7BAC3; color: #5B6070; cursor: not-allowed; }

    /* Menu Terlaris */
    .terlaris-daftar { margin: 0; padding: 0; list-style: none; }
    .terlaris-daftar li { padding: 6px 0; font-size: 15px; }
    .panel h2.judul-terlaris { margin-bottom: 12px; font-size: 20px; }

    @media (max-width: 900px) { .pesanan-grid { grid-template-columns: 1fr; } }
</style>
