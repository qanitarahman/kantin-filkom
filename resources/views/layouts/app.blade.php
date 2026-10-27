<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Kantin FILKOM')</title>

    {{-- Font pengganti. Butuh internet; kalau offline otomatis pakai font sistem. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --oranye: #FF6B3D;
            --krem: #FFF8EA;
            --lime: #E8F060;
            --biru: #6AA9F5;
            --hitam: #14110F;
            --abu: #6B645C;
            --putih: #FFFFFF;
            --judul: 'Bricolage Grotesque', 'Arial Black', system-ui, sans-serif;
            --teks: 'DM Sans', system-ui, Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; }
        body { font-family: var(--teks); color: var(--hitam); background: var(--krem); min-height: 100vh; display: flex; flex-direction: column; }

        /* Header */
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 18px 48px; background: var(--krem); border-bottom: 6px solid var(--hitam); }
        .merek { font-family: var(--judul); font-weight: 800; font-size: 28px; letter-spacing: -.5px; color: var(--hitam); text-decoration: none; }
        .toggle { display: inline-flex; gap: 2px; padding: 3px; border: 2px solid var(--hitam); border-radius: 999px; background: var(--putih); }
        .toggle a { padding: 4px 14px; border: 2px solid transparent; border-radius: 999px; font-size: 13px; font-weight: 700; color: var(--hitam); text-decoration: none; }
        .toggle a.aktif { background: var(--lime); border-color: var(--hitam); }
        .tombol-kecil { padding: 7px 18px; border: 2px solid var(--hitam); border-radius: 999px; background: var(--lime); font: 700 13px var(--teks); color: var(--hitam); cursor: pointer; }

        /* Panggung oranye */
        .panggung { flex: 1; display: flex; justify-content: center; align-items: flex-start; padding: 88px 16px 72px; background: var(--oranye); }

        /* Kartu */
        .kartu { position: relative; width: 100%; max-width: 440px; padding: 64px 32px 28px; background: var(--krem); border: 3px solid var(--hitam); border-radius: 26px; box-shadow: 7px 7px 0 var(--hitam); }
        .kartu.lebar { max-width: 560px; }
        .kartu::before { content: ""; position: absolute; top: -12px; left: -12px; width: 22px; height: 22px; background: var(--biru); border: 2.5px solid var(--hitam); transform: rotate(-12deg); }
        .kartu::after { content: ""; position: absolute; bottom: -14px; right: -14px; width: 24px; height: 24px; background: var(--lime); border: 2.5px solid var(--hitam); transform: rotate(12deg); }
        .lencana-lingkar { position: absolute; top: -48px; left: 50%; transform: translateX(-50%); width: 96px; height: 96px; display: grid; place-items: center; background: var(--lime); border: 3px solid var(--hitam); border-radius: 50%; box-shadow: 4px 4px 0 var(--hitam); }
        .lencana-lingkar span { width: 36px; height: 36px; display: grid; place-items: center; background: var(--biru); border: 2.5px solid var(--hitam); border-radius: 50%; }
        .lencana-lingkar svg { width: 18px; height: 18px; }
        .pil { display: flex; width: max-content; margin: 0 auto 10px; align-items: center; gap: 6px; padding: 4px 12px; background: var(--krem); border: 2.5px solid var(--hitam); border-radius: 999px; box-shadow: 3px 3px 0 var(--hitam); font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
        .pil i { width: 8px; height: 8px; background: var(--oranye); border-radius: 50%; }
        h1.judul { margin: 0 0 20px; font-family: var(--judul); font-weight: 800; font-size: 34px; line-height: 1.1; letter-spacing: -.8px; text-align: center; }

        /* Banner pesan */
        .banner { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding: 12px 14px; background: var(--lime); border: 3px solid var(--hitam); border-radius: 12px; box-shadow: 4px 4px 0 var(--hitam); font-size: 13px; font-weight: 800; letter-spacing: .02em; text-transform: uppercase; }
        .banner svg { flex: none; width: 20px; height: 20px; }
        .banner.ok { background: #BFD9FF; }
        .banner ul { margin: 0; padding-left: 16px; }

        /* Form */
        .field { margin-bottom: 16px; }
        .label-baris { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px; }
        .label-baris label { font-size: 13px; font-weight: 800; }
        .hint { font-size: 11px; font-weight: 700; letter-spacing: .03em; color: var(--abu); }
        .input-bungkus { position: relative; }
        input { width: 100%; height: 48px; padding: 0 46px 0 16px; background: var(--putih); border: 2.5px solid var(--hitam); border-radius: 14px; font: 500 15px var(--teks); color: var(--hitam); }
        input::placeholder { color: #A39D94; }
        input:focus { outline: none; box-shadow: 3px 3px 0 var(--hitam); }
        input[type="file"] { height: auto; padding: 10px 12px; font-size: 13px; }
        input[type="file"]::file-selector-button { margin-right: 12px; padding: 6px 14px; background: var(--lime); border: 2px solid var(--hitam); border-radius: 999px; font: 700 12px var(--teks); cursor: pointer; }
        .dua-kolom { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .dua-kolom input { padding-right: 12px; }
        .ikon-input { position: absolute; top: 50%; right: 14px; transform: translateY(-50%); display: flex; width: 20px; height: 20px; padding: 0; background: none; border: 0; color: var(--abu); pointer-events: none; }
        button.ikon-input { pointer-events: auto; cursor: pointer; }
        .ikon-input svg { width: 20px; height: 20px; }
        .ikon-input .buka { display: none; }
        .ikon-input.terlihat .buka { display: flex; }
        .ikon-input.terlihat .tutup { display: none; }
        .catatan { display: flex; align-items: center; gap: 8px; margin: 4px 0 18px; padding: 10px 12px; border: 2px dashed var(--hitam); border-radius: 12px; font-size: 12px; }
        .catatan svg { flex: none; width: 16px; height: 16px; }
        .catatan.rapat { margin-top: 0; }

        .tombol { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 52px; background: var(--oranye); border: 3px solid var(--hitam); border-radius: 999px; box-shadow: 5px 5px 0 var(--hitam); font: 800 20px var(--judul); color: #fff; cursor: pointer; transition: transform .08s, box-shadow .08s; }
        .tombol:hover { transform: translate(1px, 1px); box-shadow: 4px 4px 0 var(--hitam); }
        .tombol:active { transform: translate(4px, 4px); box-shadow: 1px 1px 0 var(--hitam); }
        .tombol svg { width: 20px; height: 20px; }
        .pemisah { margin: 22px 0 14px; border: 0; border-top: 2px dashed var(--hitam); }
        .bawah { margin: 0; font-size: 14px; text-align: center; }
        .bawah a { font-weight: 800; color: var(--hitam); }

        /* Dashboard */
        .info { width: 100%; border-collapse: collapse; font-size: 14px; }
        .info td { padding: 10px 0; border-bottom: 2px dashed #E6DCC6; vertical-align: top; }
        .info td:first-child { width: 38%; font-weight: 700; color: var(--abu); }
        .kecil { font-size: 13px; color: var(--abu); }

        /* Footer */
        .kaki { padding: 20px 44px; background: var(--krem); border-top: 2px solid var(--hitam); font-size: 13px; font-weight: 700; }

        @media (max-width: 640px) {
            .topbar { padding: 14px 16px; }
            .merek { font-size: 22px; }
            .toggle a { padding: 4px 10px; font-size: 12px; }
            .panggung { padding: 80px 14px 48px; }
            .kartu { padding: 64px 20px 24px; }
            .dua-kolom { grid-template-columns: 1fr; }
            .kaki { padding: 16px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="merek" href="{{ url('/') }}">Kantin FILKOM</a>
        @yield('header-kanan')
    </header>

    <main class="panggung">
        @yield('isi')
    </main>

    <footer class="kaki">
        &copy; {{ date('Y') }} Kantin Fakultas Ilmu Komputer (FILKOM) Universitas Brawijaya
    </footer>

    <script>
        // Tombol tampilkan/sembunyikan kata sandi
        document.querySelectorAll('[data-lihat]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var input = document.getElementById(tombol.dataset.lihat);
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                tombol.classList.toggle('terlihat', tampil);
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>
</body>
</html>
