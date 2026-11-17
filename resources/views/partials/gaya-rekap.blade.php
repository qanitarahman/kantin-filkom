<style>
    .panggung { padding-top: 40px; }
    .halaman-rekap { width: 100%; max-width: 700px; }
    .halaman-rekap .judul-halaman { margin: 0 0 24px; text-align: center; text-transform: uppercase; }
    .halaman-rekap .banner { max-width: none; margin-bottom: 20px; }

    .kartu-rekap { padding: 24px 26px 28px; background: #FDFBF6; border: 3px solid var(--hitam); border-radius: 22px; box-shadow: 7px 7px 0 var(--hitam); }

    .form-tanggal { margin: 0 0 20px; }
    .form-tanggal label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 800; }
    .form-tanggal input { width: 176px; height: 36px; padding: 0 12px; background: var(--putih); border: 2px solid var(--hitam); border-radius: 10px; font: 600 13px var(--teks); color: var(--hitam); }
    .ket-sementara { margin: 8px 0 0; font-size: 12px; color: var(--abu); }

    .grid-stat { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px; }
    .grid-stat + .grid-stat { margin-bottom: 26px; }
    .stat-kotak { padding: 14px 12px; background: var(--putih); border: 2px solid var(--hitam); border-radius: 14px; text-align: center; }
    .stat-kotak small { display: block; font-size: 10px; font-weight: 800; letter-spacing: .02em; text-transform: uppercase; }
    .stat-kotak strong { display: block; margin-top: 4px; font: 800 24px var(--teks); }
    .stat-kotak .oranye { color: #FF5A2B; }
    .stat-kotak .biru { color: #5B9FE0; }

    .judul-tabel { margin: 0 0 8px; font-size: 13px; font-weight: 800; }
    .bungkus-tabel { overflow: hidden; background: var(--putih); border: 2px solid var(--hitam); border-radius: 14px; }
    .tabel-menu { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 12px; }
    .tabel-menu th { padding: 9px 14px; background: #DFF54E; border-bottom: 2px solid var(--hitam); font-weight: 800; text-align: left; }
    .tabel-menu td { padding: 10px 14px; border-top: 1px solid #E5E7EB; }
    .tabel-menu tbody tr:first-child td { border-top: 0; }
    .tabel-menu th + th, .tabel-menu td + td { border-left: 1.5px solid var(--hitam); }
    .tabel-menu .subtotal { font-weight: 800; }
    .tabel-menu .kosong-baris { padding: 22px 14px; text-align: center; color: var(--abu); }

    @media (max-width: 640px) {
        .grid-stat { grid-template-columns: 1fr; gap: 12px; }
        .tabel-menu th, .tabel-menu td { padding: 8px 8px; }
    }
</style>
