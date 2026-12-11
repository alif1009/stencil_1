<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stencil Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Vollkorn:wght@700&display=swap" rel="stylesheet">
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
        #username { margin-top: calc(135 * var(--u)); }
        #password { margin-top: calc(85 * var(--u)); }

        button {
            width: calc(331 * var(--u)); height: calc(80 * var(--u));
            margin-top: calc(85 * var(--u));
            background: #ededed; color: var(--biru); cursor: pointer;
        }
        button:hover { background: #f7f7f7; }
        input:focus-visible, button:focus-visible { outline: 2px solid var(--biru); }

        .lupa { margin-top: calc(26 * var(--u)); font-size: calc(24 * var(--u)); color: var(--biru); text-decoration: none; }
        .lupa:hover { text-decoration: underline; }
        .status {
            height: 0; position: relative; top: calc(62 * var(--u)); width: calc(472 * var(--u)); text-align: center;
            color: #1b7a34; font-size: calc(21 * var(--u)); line-height: 1.15; font-weight: 500;
        }

        .error {
            height: 0; position: relative; top: calc(75 * var(--u));
            color: #b00020; font-size: calc(22 * var(--u));
        }
    </style>
</head>
<body>
    <header>
        <img src="{{ asset('images/logo-spm.png') }}" alt="Logo PT SPM">
    </header>

    <main>
        <form class="card" method="POST" action="{{ route('login') }}">
            @csrf
            <img class="logo" src="{{ asset('images/logo-spm.png') }}" alt="SPM">

            @if (session('status'))
                <p class="status">{{ session('status') }}</p>
            @endif

            @error('username')
                <p class="error">{{ $message }}</p>
            @enderror

            <input type="text" id="username" name="username" placeholder="USERNAME" aria-label="Username" value="{{ old('username') }}" autocomplete="username" required>
            <input type="password" id="password" name="password" placeholder="PASSWORD" aria-label="Password" autocomplete="current-password" required>

            <button type="submit">LOGIN</button>
            <a class="lupa" href="{{ route('password.request') }}">Lupa password?</a>
        </form>
    </main>
</body>
</html>
