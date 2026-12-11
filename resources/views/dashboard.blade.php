@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    /* --u = 1px pada desain selebar 1440 */
    :root { --u: calc(100vw / 1440); }
    main { position: relative; height: calc(925 * var(--u)); }
        .logout {
            position: absolute; left: calc(1210 * var(--u)); top: calc(851 * var(--u)); width: calc(205 * var(--u)); height: calc(59 * var(--u)); border: 0; border-radius: calc(15 * var(--u));
            background: #f00000; color: #fff; font: inherit; font-size: calc(24 * var(--u)); letter-spacing: calc(0.5 * var(--u)); cursor: pointer;
            box-shadow: 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(0, 0, 0, .25); transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
        }
        .logout:hover { background: #c40000; transform: translateY(calc(-3 * var(--u))); box-shadow: 0 calc(9 * var(--u)) calc(12 * var(--u)) rgba(200, 0, 0, .4); }
        h1, h2, .card, .card span, .card strong { position: absolute; line-height: 1; white-space: nowrap; }
        h1 { letter-spacing: calc(0.7 * var(--u)); left: calc(26 * var(--u)); top: calc(41 * var(--u)); font-size: calc(40 * var(--u)); color: var(--biru); }
        h2 { letter-spacing: calc(0.2 * var(--u)); left: calc(41 * var(--u)); font-size: calc(20 * var(--u)); color: #acacac; }

        .card {
            height: calc(103 * var(--u)); background: #d9d9d9; border-radius: calc(15 * var(--u));
            box-shadow: inset 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(0, 0, 0, .28);
        }
        a.card { display: block; text-decoration: none; color: inherit; cursor: pointer; transition: transform .2s ease, box-shadow .2s ease; }
        a.card:hover { transform: translateY(calc(-3 * var(--u))); box-shadow: inset 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(0, 0, 0, .28), 0 calc(8 * var(--u)) calc(12 * var(--u)) rgba(3, 30, 154, .3); }
        a.card:focus-visible { outline: 3px solid var(--biru); outline-offset: 2px; }
        .card span { left: calc(9 * var(--u)); top: calc(5 * var(--u)); font-size: calc(17 * var(--u)); }
        .card strong { transform: translate(-50%, -50%); font-size: calc(40 * var(--u)); color: #000; }

        .hijau { color: #77ea7b; }
        .merah { color: #ea7777; }
        .kuning { color: #eabe77; }
        .putih { color: #ededed; }

        /* ---------- layar kecil: kartu disusun ke bawah, bukan posisi tetap ---------- */
        @media (max-width: 760px) {
            main { height: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; padding: 22px 16px 28px; }
            h1, h2, .card, .card span, .card strong { position: static; }
            h1 { grid-column: 1 / -1; font-size: 32px; margin-bottom: 4px; }
            h2 { grid-column: 1 / -1; font-size: 17px; margin-top: 10px; }
            .card { position: relative !important; left: auto !important; top: auto !important; width: auto !important; height: 96px; }
            .card.k-lebar { grid-column: 1 / -1; }
            .card span { position: absolute !important; left: 12px !important; top: 8px !important; font-size: 15px !important; letter-spacing: .3px !important; }
            .card strong { position: absolute !important; left: 50% !important; top: 58% !important; transform: translate(-50%, -50%) !important; font-size: 38px !important; }
            main > form { grid-column: 1 / -1; position: static; }
            .logout { position: static; width: 100%; height: 54px; font-size: 20px; margin-top: 14px; border-radius: 14px; }
            .logout:hover { transform: none; }
        }
</style>
@endsection

@section('content')
<main>
        <h1>DASHBOARD</h1>

        <a class="card k-lebar" href="{{ route('stencils.index') }}" title="Lihat semua stencil" style="left: calc(26 * var(--u)); top: calc(125 * var(--u)); width: calc(1240 * var(--u));">
            <span style="left: calc(15 * var(--u)); top: calc(6 * var(--u)); font-size: calc(20 * var(--u)); color: #a3a3a3; letter-spacing: calc(0.8 * var(--u));">TOTAL STENCIL</span>
            <strong style="left: calc(38 * var(--u)); top: calc(71 * var(--u)); transform: translateY(-50%);">{{ $total }}</strong>
        </a>

        <h2 style="top: calc(263 * var(--u));">REMARK</h2>

        {{-- x = posisi kartu, nx & ny = posisi angka di dalam kartu (mengikuti desain) --}}
        @foreach ([
            ['label' => 'RUNNING',   'warna' => 'hijau',  'nilai' => $remark['running'],   'x' => 26,   'nx' => 90,  'ny' => 56],
            ['label' => 'SCRAP',     'warna' => 'merah',  'nilai' => $remark['scrap'],     'x' => 285,  'nx' => 96,  'ny' => 56],
            ['label' => 'OBS',       'warna' => 'kuning', 'nilai' => $remark['obs'],       'x' => 544,  'nx' => 106, 'ny' => 56],
            ['label' => 'PROTOTYPE', 'warna' => 'putih',  'nilai' => $remark['prototype'], 'x' => 803,  'nx' => 94,  'ny' => 56],
            ['label' => 'LAINNYA',   'warna' => 'putih',  'nilai' => $remark['lainnya'],   'x' => 1062, 'nx' => 104, 'ny' => 61],
        ] as $kartu)
            <a class="card" href="{{ route('stencils.index', ['remark' => $kartu['label']]) }}" title="Lihat stencil {{ $kartu['label'] }}" style="left: calc({{ $kartu['x'] }} * var(--u)); top: calc(296 * var(--u)); width: calc(204 * var(--u));">
                <span class="{{ $kartu['warna'] }}" @if ($kartu['label'] === 'LAINNYA') style="left: calc(15 * var(--u));" @endif>{{ $kartu['label'] }}</span>
                <strong style="left: calc({{ $kartu['nx'] }} * var(--u)); top: calc({{ $kartu['ny'] }} * var(--u));">{{ $kartu['nilai'] }}</strong>
            </a>
        @endforeach

        <h2 style="top: calc(432 * var(--u));">VERIFICATION</h2>

        @foreach ([
            ['label' => '✓ MATCH',             'warna' => 'hijau', 'hasil' => 'MATCH', 'nilai' => $verifikasi['match'],    'x' => 22,  'w' => 360, 'lx' => 3,  'nx' => 179, 'ny' => 52],
            ['label' => '✗ MISMATCH',          'warna' => 'merah', 'hasil' => 'MISMATCH', 'nilai' => $verifikasi['mismatch'], 'x' => 435, 'w' => 360, 'lx' => 13, 'nx' => 168, 'ny' => 52],
            ['label' => 'BELUM DI VERIFIKASI', 'warna' => 'putih', 'hasil' => 'BELUM', 'nilai' => $verifikasi['belum'],    'x' => 848, 'w' => 418, 'lx' => 13, 'nx' => 232, 'ny' => 62],
        ] as $kartu)
            <a class="card {{ $kartu['label'] === 'BELUM DI VERIFIKASI' ? 'k-lebar' : '' }}" href="{{ route('stencils.index', ['result' => $kartu['hasil']]) }}" title="Lihat stencil {{ $kartu['label'] }}" style="left: calc({{ $kartu['x'] }} * var(--u)); top: calc(459 * var(--u)); width: calc({{ $kartu['w'] }} * var(--u));">
                <span class="{{ $kartu['warna'] }}" style="left: calc({{ $kartu['lx'] }} * var(--u)); top: calc({{ $kartu['lx'] === 3 ? 5 : 10 }} * var(--u));">{{ $kartu['label'] }}</span>
                <strong style="left: calc({{ $kartu['nx'] }} * var(--u)); top: calc({{ $kartu['ny'] }} * var(--u));">{{ $kartu['nilai'] }}</strong>
            </a>
        @endforeach

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">LOGOUT</button>
        </form>
    </main>
@endsection
