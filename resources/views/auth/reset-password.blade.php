<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Baru - Stencil Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Vollkorn:wght@500;700&display=swap" rel="stylesheet">
    <style>
        /* --u = 1px pada desain 1440 x 1024, ikut mengecil/membesar sesuai layar */
        :root { --u: min(100vw / 1440, 100vh / 1024); --biru: #031f9a; }
        @media (max-aspect-ratio: 4/5) { :root { --u: calc(100vw / 640); } }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; background: #ededed; font-family: 'Vollkorn', Georgia, serif; font-weight: 700; }

        header {
            height: calc(100 * var(--u)); background: #dff2ff;
            display: flex; align-items: center; padding-left: calc(28 * var(--u));
        }
        header img { width: calc(112 * var(--u)); margin-bottom: calc(4 * var(--u)); }

        .card {
            width: calc(576 * var(--u)); height: calc(836 * var(--u));
            margin: calc(47 * var(--u)) auto 0; padding-top: calc(50 * var(--u));
            background: #d9d9d9; border-radius: calc(10 * var(--u));
            box-shadow: 0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .35);
            display: flex; flex-direction: column; align-items: center;
        }
        .logo { width: calc(268 * var(--u)); }

        input, button {
            border: 0; font: inherit; font-size: calc(36 * var(--u)); text-align: center; letter-spacing: calc(1 * var(--u));
            border-radius: calc(20 * var(--u));
            box-shadow: 0 calc(4 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .25);
        }
        input {
            width: calc(472 * var(--u)); height: calc(100 * var(--u));
            padding: 0 calc(20 * var(--u));
            background: #dde8f0; color: var(--biru);
        }
        input::placeholder { color: #fff; opacity: 1; }

        button {
            width: calc(331 * var(--u)); height: calc(80 * var(--u));
            margin-top: calc(85 * var(--u));
            background: #ededed; color: var(--biru); cursor: pointer;
        }
        button:hover { background: #f7f7f7; }
        input:focus-visible, button:focus-visible { outline: 2px solid var(--biru); }

        .card.kecil { height: auto; padding: calc(50 * var(--u)) calc(52 * var(--u)) calc(60 * var(--u)); }
        h1 { margin-top: calc(34 * var(--u)); font-size: calc(46 * var(--u)); color: var(--biru); letter-spacing: calc(1 * var(--u)); text-align: center; }
        .ket { margin-top: calc(18 * var(--u)); font-size: calc(24 * var(--u)); line-height: 1.3; color: #444; font-weight: 500; text-align: center; }
        .kecil input { margin-top: calc(34 * var(--u)); }
        .kecil button { margin-top: calc(40 * var(--u)); width: calc(420 * var(--u)); font-size: calc(30 * var(--u)); }
        .status, .error { margin-top: calc(24 * var(--u)); text-align: center; line-height: 1.25; font-weight: 500; font-size: calc(23 * var(--u)); }
        .status { color: #1b7a34; }
        .error { color: #b00020; }
        .kembali { margin-top: calc(30 * var(--u)); font-size: calc(24 * var(--u)); color: var(--biru); text-decoration: none; }
        .kembali:hover { text-decoration: underline; }
        .email-info { margin-top: calc(24 * var(--u)); font-size: calc(24 * var(--u)); color: var(--biru); word-break: break-all; text-align: center; }
    </style>
</head>
<body>
    <header>
        <img src="{{ asset('images/logo-spm.png') }}" alt="Logo PT SPM">
    </header>

    <main>
        <form class="card kecil" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ old('email', $email) }}">
            <h1>PASSWORD BARU</h1>
            <p class="email-info">{{ old('email', $email) }}</p>

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <input type="password" name="password" placeholder="PASSWORD BARU" aria-label="Password baru" autocomplete="new-password" required>
            <input type="password" name="password_confirmation" placeholder="ULANGI PASSWORD" aria-label="Ulangi password" autocomplete="new-password" required>
            <button type="submit">SIMPAN</button>
            <a class="kembali" href="{{ route('login') }}">&larr; Kembali ke login</a>
        </form>
    </main>
</body>
</html>
