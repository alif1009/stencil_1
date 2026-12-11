<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Stencil Management') - PT SPM</title>
    <link href="https://fonts.googleapis.com/css2?family=Vollkorn:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --biru: #031e9a; --merah: #e00000; --hijau: #1c9e3a; --abu: #d9d9d9; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; overflow-x: hidden; background: #ededed; font-family: 'Vollkorn', Georgia, serif; font-weight: 700; font-variant-numeric: lining-nums; }

        /* ---------- header (menyesuaikan lebar layar) ---------- */
        .header { height: 100px; background: #dff2ff; position: relative; z-index: 40; display: flex; align-items: center; gap: clamp(14px, 2.9vw, 42px); padding-right: clamp(16px, 3.9vw, 56px); }
        .header .brand { align-self: flex-start; margin: 30px 0 0 26px; display: flex; flex-direction: column; gap: 11px; text-decoration: none; flex: none; }
        .header .logo { width: 112px; display: block; }
        .header .tagline { font-size: 15px; letter-spacing: .2px; color: var(--biru); white-space: nowrap; line-height: 1.1; }
        .header nav { display: flex; gap: clamp(12px, 2.6vw, 38px); margin-left: auto; }
        .header nav a {
            height: 60px; display: flex; align-items: center; justify-content: center; padding-bottom: 5px;
            background: #ededed; color: var(--biru); text-decoration: none; white-space: nowrap; letter-spacing: .4px;
            border-radius: 14px; box-shadow: 0 4px 4px rgba(0, 0, 0, .25);
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, color .2s ease;
        }
        .header nav a:nth-child(1) { width: clamp(120px, 18.3vw, 264px); font-size: clamp(14px, 2.43vw, 35px); }
        .header nav a:nth-child(2) { width: clamp(130px, 19.8vw, 285px); font-size: clamp(11px, 1.56vw, 22.5px); padding-bottom: 7px; }
        .header nav a:nth-child(3) { width: clamp(120px, 18.3vw, 264px); font-size: clamp(13px, 2.15vw, 31px); padding-top: 5px; }
        /* efek saat kursor diarahkan ke menu */
        .header nav a:hover, .header nav a:focus-visible {
            background: var(--biru); color: #fff; transform: translateY(-4px); box-shadow: 0 10px 14px rgba(3, 30, 154, .35);
        }
        .header nav a:active { transform: translateY(0); box-shadow: 0 2px 3px rgba(0, 0, 0, .25); }
        .header .profil { flex: none; width: 46px; height: 46px; display: block; border-radius: 50%; transition: transform .2s ease, box-shadow .2s ease; }
        .header .profil svg { display: block; width: 100%; height: 100%; }
        .header .profil:hover, .header .profil:focus-visible { transform: translateY(-3px) scale(1.06); box-shadow: 0 8px 12px rgba(3, 30, 154, .35); }
        .header .burger { display: none; flex: none; width: 44px; height: 44px; border: 0; border-radius: 12px; background: #ededed; color: var(--biru); cursor: pointer; align-items: center; justify-content: center; box-shadow: 0 3px 4px rgba(0, 0, 0, .25); }
        .header .burger svg { width: 24px; height: 24px; }

        /* tagline disembunyikan kalau ruang tidak cukup */
        @media (max-width: 1300px) { .header .tagline { display: none; } .header .brand { margin-top: 31px; } }

        /* layar kecil: menu jadi tombol hamburger */
        @media (max-width: 900px) {
            .header { height: 72px; gap: 10px; padding-right: 14px; }
            .header .brand { align-self: center; margin: 0 0 0 14px; }
            .header .logo { width: 84px; }
            .header .profil { margin-left: auto; width: 40px; height: 40px; }
            .header .burger { display: flex; }
            .header nav {
                display: none; position: absolute; top: 100%; left: 0; right: 0; margin: 0; padding: 12px 14px 16px; gap: 10px;
                flex-direction: column; background: #dff2ff; box-shadow: 0 10px 14px rgba(0, 0, 0, .18);
            }
            .header nav.buka { display: flex; }
            .header nav a { width: auto !important; height: 52px; font-size: 19px !important; padding: 0 !important; }
            .toast { top: 84px; right: 12px; left: 12px; max-width: none; }
        }

        /* ---------- pesan sukses / gagal ---------- */
        .toast { position: fixed; top: 112px; right: 24px; z-index: 50; max-width: 460px; padding: 14px 20px; border-radius: 12px; font-size: 17px; font-weight: 500; color: #fff; box-shadow: 0 6px 16px rgba(0, 0, 0, .25); transition: opacity .4s, transform .4s; }
        .toast.sukses { background: #1c8a2e; }
        .toast.gagal { background: #c62828; }
        .toast.hilang { opacity: 0; transform: translateY(-10px); }

        /* ---------- komponen halaman biasa (form, detail, import) ---------- */
        .halaman-biasa { max-width: 1100px; margin: 0 auto; padding: 36px 24px 60px; }
        .judul { font-size: 40px; letter-spacing: .7px; color: var(--biru); line-height: 1; margin-bottom: 26px; }
        .kartu { background: var(--abu); border-radius: 20px; padding: 28px 30px; box-shadow: inset 0 4px 5px rgba(0, 0, 0, .25); margin-bottom: 22px; }
        .kartu h2 { font-size: 22px; color: var(--biru); margin-bottom: 16px; }
        .kisi { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px 26px; }
        .kisi .lebar { grid-column: 1 / -1; }
        .kisi label { display: block; font-size: 16px; color: #7a7a7a; letter-spacing: .3px; margin-bottom: 6px; }
        .kisi label b { color: var(--merah); }
        .kisi input, .kisi select, .kisi textarea {
            width: 100%; border: 0; border-radius: 12px; background: #ececec; color: #222; padding: 11px 14px;
            font: inherit; font-weight: 500; font-size: 16px; box-shadow: inset 0 3px 4px rgba(0, 0, 0, .2);
        }
        .kisi textarea { min-height: 84px; resize: vertical; }
        .kisi .salah-input { outline: 2px solid var(--merah); }
        .salah { color: var(--merah); font-size: 14px; font-weight: 500; margin-top: 5px; }
        .baris-tombol { display: flex; gap: 14px; margin-top: 24px; flex-wrap: wrap; }
        .tombol { display: inline-flex; align-items: center; justify-content: center; min-width: 150px; height: 44px; padding: 0 22px; border: 0; border-radius: 12px; background: #dff2ff; color: var(--biru); font: inherit; font-size: 17px; text-decoration: none; cursor: pointer; box-shadow: 0 3px 4px rgba(0, 0, 0, .2); transition: transform .15s, box-shadow .15s; }
        .tombol:hover { transform: translateY(-2px); box-shadow: 0 6px 8px rgba(3, 30, 154, .3); }
        .tombol.utama { background: var(--biru); color: #fff; }
        .tombol.keluar { background: #f00000; color: #fff; }
        .tombol.merah { background: #ededed; color: var(--merah); }
        .detail { display: grid; grid-template-columns: 210px 1fr; gap: 10px 20px; font-size: 17px; }
        .detail dt { color: #7a7a7a; }
        .detail dd { font-weight: 500; color: #111; overflow-wrap: anywhere; }
        .info { font-weight: 500; font-size: 16px; line-height: 1.5; color: #444; }
        .angka { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
        .angka div { background: var(--abu); border-radius: 15px; padding: 14px 18px; box-shadow: inset 0 4px 5px rgba(0, 0, 0, .25); }
        .angka span { display: block; font-size: 15px; color: #7a7a7a; }
        .angka strong { font-size: 34px; color: #111; }
        .tabel-kecil { width: 100%; border-collapse: collapse; font-size: 15px; font-weight: 500; }
        .tabel-kecil th { text-align: left; color: var(--biru); padding: 8px 10px; border-bottom: 2px solid #000; }
        .tabel-kecil td { padding: 7px 10px; border-bottom: 1px solid rgba(0, 0, 0, .12); overflow-wrap: anywhere; }
        @media (max-width: 700px) { .kisi, .detail { grid-template-columns: 1fr; } .angka { grid-template-columns: 1fr 1fr; } }
    </style>
    @yield('styles')
</head>
<body>
    <header class="header">
        <a class="brand" href="{{ route('dashboard') }}">
            <img class="logo" src="{{ asset('images/logo-spm.png') }}" alt="Logo PT SPM">
            <span class="tagline">PT SP Manufacturing · PCBA TE Engineering</span>
        </a>
        <nav id="menu">
            <a href="{{ route('dashboard') }}">DASHBOARD</a>
            <a href="{{ route('stencils.index') }}">STENCIL MANAGEMENT</a>
            <a href="{{ route('verification.index') }}">VERIFICATION</a>
        </nav>
        <a class="profil" href="{{ route('profile.show') }}" title="Profil" aria-label="Profil">
            <svg viewBox="0 0 46 46" xmlns="http://www.w3.org/2000/svg">
                <circle cx="23" cy="23" r="23" fill="#031e9a"/>
                <circle cx="23" cy="18" r="7.5" fill="#fff"/>
                <circle cx="23" cy="18" r="3.4" fill="#031e9a"/>
                <path d="M9.5 36.5c1.6-6.2 7-9.3 13.5-9.3s11.9 3.1 13.5 9.3A21.6 21.6 0 0 1 23 44.6a21.6 21.6 0 0 1-13.5-8.1z" fill="#fff"/>
            </svg>
        </a>
        <button class="burger" type="button" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </header>

    @if (session('sukses'))
        <div class="toast sukses" role="status">{{ session('sukses') }}</div>
    @endif
    @if (session('gagal'))
        <div class="toast gagal" role="alert">{{ session('gagal') }}</div>
    @endif

    @yield('content')

    <script>
        (function () {
            var tombol = document.getElementById('burger'), menu = document.getElementById('menu');
            function tutup() { menu.classList.remove('buka'); tombol.setAttribute('aria-expanded', 'false'); }
            tombol.addEventListener('click', function (e) {
                e.stopPropagation();
                var buka = menu.classList.toggle('buka');
                tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
            });
            document.addEventListener('click', function (e) { if (!menu.contains(e.target)) { tutup(); } });
            window.addEventListener('resize', tutup);
        })();
        // form bertanda data-jaga: peringatkan sebelum pindah halaman kalau ada isian yang belum disimpan
        (function () {
            var berubah = false, dikirim = false;
            document.querySelectorAll('form[data-jaga]').forEach(function (f) {
                f.addEventListener('input', function () { berubah = true; });
                f.addEventListener('change', function () { berubah = true; });
                f.addEventListener('submit', function () { dikirim = true; });
            });
            window.addEventListener('beforeunload', function (e) {
                if (berubah && !dikirim) { e.preventDefault(); e.returnValue = ''; }
            });
        })();
        document.querySelectorAll('.toast').forEach(function (t) {
            setTimeout(function () { t.classList.add('hilang'); }, 4500);
            setTimeout(function () { t.remove(); }, 5000);
        });
    </script>
</body>
</html>
