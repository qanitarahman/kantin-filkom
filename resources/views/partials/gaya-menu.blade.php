<style>
    .panggung { padding-top: 48px; }
    .halaman-menu { width: 100%; max-width: 1224px; }
    .judul-halaman { margin: 0 0 20px; font-family: var(--judul); font-weight: 800; font-size: 44px; line-height: 1.1; color: var(--lime);
        text-shadow: -2px -2px 0 var(--hitam), 2px -2px 0 var(--hitam), -2px 2px 0 var(--hitam), 2px 2px 0 var(--hitam), 4px 4px 0 var(--hitam); }
    .halaman-menu .banner { max-width: 640px; }

    .dua-panel { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: start; }
    .panel { padding: 24px; background: #FAF8F2; border: 2.5px solid var(--hitam); border-radius: 18px; box-shadow: 6px 6px 0 var(--hitam); }
    .panel h2 { margin: 0 0 14px; font: 800 18px var(--teks); }
    .panel .mode { margin: -6px 0 14px; font-size: 13px; color: var(--abu); }
    .panel .mode a { font-weight: 800; color: var(--hitam); }
    .panel .petunjuk { margin: -8px 0 14px; font-size: 12px; color: var(--abu); }

    .panel label.judul-isian { display: block; margin: 12px 0 5px; font-size: 13px; font-weight: 800; }
    .panel input[type="text"], .panel input[type="number"], .panel textarea { width: 100%; padding: 8px 12px; background: var(--putih); border: 1.5px solid var(--hitam); border-radius: 8px; font: 500 14px var(--teks); color: var(--hitam); }
    .panel input[type="text"], .panel input[type="number"] { height: 36px; }
    .panel textarea { min-height: 78px; resize: vertical; }
    .panel input:focus, .panel textarea:focus { outline: none; box-shadow: 2px 2px 0 var(--hitam); }

    .dropzone { display: block; padding: 14px; background: var(--putih); border: 1.5px dashed var(--hitam); border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; cursor: pointer; }
    .dropzone:hover { background: var(--krem); }
    .foto-info { margin: 6px 0 0; font-size: 12px; color: var(--abu); }
    #foto { display: none; }

    .segmen { display: inline-flex; padding: 2px; background: var(--putih); border: 1.5px solid var(--hitam); border-radius: 999px; }
    .segmen label { position: relative; cursor: pointer; }
    .segmen input { position: absolute; width: 0; height: 0; opacity: 0; }
    .segmen span { display: block; padding: 3px 14px; border: 2px solid transparent; border-radius: 999px; font-size: 12px; font-weight: 800; color: #3B4252; }
    .segmen input:checked + span { background: var(--lime); border-color: var(--hitam); color: var(--hitam); }
    .segmen input:focus-visible + span { outline: 2px solid var(--biru); outline-offset: 2px; }

    .tiga-tombol { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 22px; }
    .tiga-tombol button { height: 38px; border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font: 800 13px var(--teks); color: var(--hitam); cursor: pointer; transition: transform .08s, box-shadow .08s; }
    .tiga-tombol button:hover:not(:disabled) { transform: translate(1px, 1px); box-shadow: 2px 2px 0 var(--hitam); }
    .tiga-tombol button:disabled { opacity: .5; cursor: not-allowed; }
    .t-lime { background: var(--lime); }
    .t-biru { background: #6AB0FF; }
    .t-abu { background: #B7BAC3; }

    .item-menu { display: block; margin-bottom: 12px; padding: 12px; background: var(--putih); border: 1.5px solid var(--hitam); border-radius: 10px; color: var(--hitam); text-decoration: none; }
    .item-menu:last-child { margin-bottom: 0; }
    .item-menu:hover { box-shadow: 3px 3px 0 var(--hitam); }
    .item-menu.dipilih { box-shadow: 3px 3px 0 var(--hitam); border-width: 2.5px; }
    .item-menu.habis { background: #ECECEC; }
    .item-baris { display: flex; gap: 12px; align-items: flex-start; }
    .thumb { flex: none; display: grid; place-items: center; width: 48px; height: 48px; overflow: hidden; background: #6AB0FF; border: 1.5px solid var(--hitam); border-radius: 8px; font-size: 11px; font-weight: 800; text-align: center; }
    .thumb img { width: 100%; height: 100%; object-fit: cover; }
    .item-menu.habis .thumb { background: #B7BAC3; }
    .item-teks { flex: 1; min-width: 0; }
    .item-atas { display: flex; justify-content: space-between; gap: 8px; align-items: flex-start; }
    .item-nama { font-size: 15px; font-weight: 800; }
    .item-harga { font-size: 13px; font-weight: 800; color: #2F3A5A; }
    .item-desk { margin-top: 8px; font-size: 12px; color: #4B5563; }
    .status { flex: none; padding: 1px 10px; border: 1.5px solid var(--hitam); border-radius: 999px; font-size: 10px; font-weight: 800; }
    .status.tersedia { background: var(--lime); }
    .status.habis { background: #B7BAC3; }
    .kosong { padding: 24px; border: 2px dashed var(--hitam); border-radius: 12px; font-size: 14px; text-align: center; }

    @media (max-width: 900px) {
        .dua-panel { grid-template-columns: 1fr; }
        .judul-halaman { font-size: 34px; }
    }
</style>
