@extends('layouts.app')

@section('title', 'Verification')

@section('styles')
<style>
    /* --u = 1px pada desain selebar 1838 */
    :root { --u: calc(100vw / 1838); }

    .atas { position: relative; height: calc(122 * var(--u)); }
    .atas h1 { position: absolute; left: calc(22 * var(--u)); top: calc(10 * var(--u)); line-height: 1; font-size: calc(40 * var(--u)); letter-spacing: calc(0.7 * var(--u)); color: var(--biru); }
    .atas input[type=search] {
        position: absolute; left: calc(22 * var(--u)); top: calc(64 * var(--u)); width: calc(975 * var(--u)); height: calc(41 * var(--u)); padding: 0 calc(12 * var(--u));
        background: #d9d9d9; border: 0; border-radius: calc(12 * var(--u)); color: #6f6f6f; font: inherit; font-size: calc(15 * var(--u));
        box-shadow: inset 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .28), 0 calc(2 * var(--u)) calc(3 * var(--u)) rgba(0, 0, 0, .12);
    }
    .atas input::placeholder { color: #aeaeae; opacity: 1; }
    .chips { position: absolute; left: calc(1020 * var(--u)); top: calc(64 * var(--u)); height: calc(41 * var(--u)); display: flex; gap: calc(12 * var(--u)); }
    .chip { display: inline-flex; align-items: center; padding: 0 calc(18 * var(--u)); border-radius: calc(12 * var(--u)); background: #dff2ff; color: var(--biru); text-decoration: none; font-size: calc(16 * var(--u)); white-space: nowrap; box-shadow: 0 calc(2 * var(--u)) calc(3 * var(--u)) rgba(0, 0, 0, .15); transition: transform .15s; }
    .chip:hover { transform: translateY(calc(-2 * var(--u))); }
    .chip.aktif { background: var(--biru); color: #fff; }

    .riwayat { margin: calc(-8 * var(--u)) calc(21 * var(--u)) calc(40 * var(--u)) calc(22 * var(--u)); padding: calc(26 * var(--u)) calc(34 * var(--u)) calc(30 * var(--u)); }
    .riwayat h3 { font-size: calc(26 * var(--u)); color: var(--biru); margin-bottom: calc(14 * var(--u)); }
    .riwayat table { width: 100%; border-collapse: collapse; font-size: calc(17 * var(--u)); font-weight: 500; }
    .riwayat th { text-align: left; color: var(--biru); padding: calc(8 * var(--u)) calc(10 * var(--u)); border-bottom: 2px solid #000; white-space: nowrap; }
    .riwayat td { padding: calc(8 * var(--u)) calc(10 * var(--u)); border-bottom: 1px solid rgba(0, 0, 0, .12); overflow-wrap: anywhere; vertical-align: top; }
    .riwayat .ok { color: #0a9a00; } .riwayat .no { color: #d32f2f; }
    .riwayat .terbaru { display: inline-block; margin-left: calc(8 * var(--u)); padding: 1px calc(8 * var(--u)); border-radius: 6px; background: var(--biru); color: #fff; font-size: calc(13 * var(--u)); }
    .riwayat .kosong-riwayat { color: #6f6f6f; font-size: calc(18 * var(--u)); }
    .riwayat .gulir { overflow-x: auto; }
    .riwayat td:nth-child(1), .riwayat td:nth-child(2), .riwayat .terbaru { white-space: nowrap; }

    .baris { display: flex; align-items: stretch; gap: calc(132 * var(--u)); margin: 0 calc(21 * var(--u)) calc(30 * var(--u)) calc(22 * var(--u)); }
    .panel { background: #d9d9d9; border-radius: calc(20 * var(--u)); box-shadow: inset 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(0, 0, 0, .25); position: relative; }

    /* ---------- daftar stencil (kiri) ---------- */
    .kiri { width: calc(711 * var(--u)); min-height: calc(785 * var(--u)); display: flex; flex-direction: column; flex: none; }
    .daftar { flex: 1; overflow-y: auto; max-height: calc(740 * var(--u)); padding: calc(18 * var(--u)) 0 0 calc(96 * var(--u)); }
    .butir {
        display: block; position: relative; width: calc(516 * var(--u)); height: calc(83 * var(--u)); margin-bottom: calc(45 * var(--u)); padding: calc(8 * var(--u)) calc(40 * var(--u)) 0 calc(16 * var(--u));
        background: #dff2ff; border-radius: calc(6 * var(--u)); text-decoration: none; color: #a9b3bd; line-height: 1;
        box-shadow: 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .15); transition: color .15s, box-shadow .15s, transform .15s;
    }
    .butir b { display: block; font-size: calc(24 * var(--u)); }
    .butir span { display: block; margin-top: calc(16 * var(--u)); font-size: calc(22 * var(--u)); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .butir i { font-style: normal; margin: 0 calc(8 * var(--u)); }
    .butir em { position: absolute; right: calc(14 * var(--u)); top: calc(10 * var(--u)); font-style: normal; font-size: calc(24 * var(--u)); }
    .butir em.ok { color: var(--hijau); } .butir em.no { color: #d32f2f; }
    .butir:hover { color: var(--biru); transform: translateY(calc(-2 * var(--u))); }
    .butir.aktif { color: var(--biru); box-shadow: inset 0 0 0 calc(3 * var(--u)) var(--biru), 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .15); }
    .kosong-daftar { padding: calc(30 * var(--u)) calc(30 * var(--u)) 0 calc(30 * var(--u)); font-size: calc(20 * var(--u)); color: #8a8a8a; }
    .pager { display: flex; justify-content: center; gap: 10px; padding: 8px 0 14px; font-size: 15px; }
    .pager a { color: var(--biru); text-decoration: none; background: #dff2ff; padding: 4px 12px; border-radius: 8px; }
    .pager span { color: #6b6b6b; padding: 4px 0; }

    /* ---------- detail & hasil (kanan) ---------- */
    .kanan { width: calc(952 * var(--u)); min-height: calc(785 * var(--u)); flex: none; color: #000; }
    .kanan.mismatch { min-height: calc(915 * var(--u)); }
    .kanan > *, .bawah > * { position: absolute; line-height: 1; white-space: nowrap; }
    .kanan h2 { left: calc(40 * var(--u)); top: calc(30 * var(--u)); font-size: calc(34 * var(--u)); }
    .kanan .sel-label { font-size: calc(22 * var(--u)); letter-spacing: calc(0.3 * var(--u)); }
    .kanan .sel-isi { font-size: calc(22 * var(--u)); width: calc(285 * var(--u)); overflow: hidden; text-overflow: ellipsis; }
    .kanan .hasil { left: calc(40 * var(--u)); top: calc(388 * var(--u)); font-size: calc(34 * var(--u)); }

    .pilih {
        top: calc(438 * var(--u)); width: calc(266 * var(--u)); height: calc(89 * var(--u)); border-radius: calc(8 * var(--u)); color: #fff; cursor: pointer;
        display: flex; align-items: center; justify-content: center; font-size: calc(28 * var(--u)); letter-spacing: calc(1 * var(--u));
        box-shadow: 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .2); transition: opacity .15s, transform .15s, box-shadow .15s;
    }
    .pilih input { position: absolute; opacity: 0; pointer-events: none; }
    .pilih:hover { transform: translateY(calc(-2 * var(--u))); }
    .pilih.match { left: calc(138 * var(--u)); background: #12d600; }
    .pilih.mismatch-btn { left: calc(532 * var(--u)); background: #f00000; }
    .kanan.ada-pilihan .pilih { opacity: .45; }
    .kanan.ada-pilihan .pilih.dipilih { opacity: 1; box-shadow: 0 0 0 calc(4 * var(--u)) #fff, 0 0 0 calc(7 * var(--u)) var(--biru); }

    .discrepancy { display: none; left: calc(40 * var(--u)); top: calc(550 * var(--u)); width: calc(885 * var(--u)); height: calc(112 * var(--u)); }
    .kanan.mismatch .discrepancy { display: block; }
    .discrepancy label { position: absolute; left: 0; top: 0; font-size: calc(20 * var(--u)); }
    .discrepancy textarea { position: absolute; left: 0; top: calc(28 * var(--u)); width: 100%; height: calc(82 * var(--u)); }

    .bawah { position: absolute; left: 0; right: 0; top: calc(540 * var(--u)); }
    .kanan.mismatch .bawah { top: calc(670 * var(--u)); }
    .bawah label.t { font-size: calc(20 * var(--u)); }
    .kanan input[type=text], .kanan input[type=date], .kanan textarea {
        background: #8f8f8f; color: #fff; border: 0; border-radius: calc(8 * var(--u)); font: inherit; font-size: calc(20 * var(--u)); padding: 0 calc(12 * var(--u));
        box-shadow: inset 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .25);
    }
    .kanan textarea { padding: calc(10 * var(--u)) calc(12 * var(--u)); resize: none; line-height: 1.25; white-space: pre-wrap; }
    .kanan input[type=date]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
    .kanan .bawah input { height: calc(45 * var(--u)); }
    .kanan .ada-salah { outline: 2px solid #f00000; }
    .simpan {
        right: calc(27 * var(--u)); top: calc(184 * var(--u)); width: calc(255 * var(--u)); height: calc(52 * var(--u)); border: 0; border-radius: calc(8 * var(--u));
        background: #dff2ff; color: #000; font: inherit; font-size: calc(22 * var(--u)); cursor: pointer; letter-spacing: calc(0.3 * var(--u));
        box-shadow: 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .2); transition: transform .15s, box-shadow .15s;
    }
    .simpan:hover { transform: translateY(calc(-2 * var(--u))); box-shadow: 0 calc(6 * var(--u)) calc(8 * var(--u)) rgba(3, 30, 154, .3); }
    .galat { left: calc(290 * var(--u)); top: calc(140 * var(--u)); width: calc(1000 * var(--u)); max-width: calc(235 * var(--u)); white-space: normal !important; color: #d00000; font-size: calc(14 * var(--u)); line-height: 1.25 !important; font-weight: 500; }
    .kosong-kanan { left: calc(40 * var(--u)); top: calc(40 * var(--u)); font-size: calc(24 * var(--u)); color: #6f6f6f; }

    /* ---------- tablet & HP: panel disusun ke bawah (daftar di atas, detail di bawah) ---------- */
    @media (max-width: 1100px) {
        :root { --u: 1px; }
        .atas { height: auto; display: flex; flex-direction: column; gap: 12px; padding: 6px 16px 16px; }
        .atas h1 { position: static; font-size: 30px; }
        .atas input[type=search] { position: static; width: 100%; height: 44px; font-size: 16px; }
        .chips { position: static; height: auto; flex-wrap: wrap; gap: 8px; }
        .chip { height: 40px; padding: 0 16px; font-size: 15px; border-radius: 10px; }
        .riwayat { margin: 0 16px 28px; padding: 18px 14px 20px; }
        .riwayat h3 { font-size: 20px; margin-bottom: 10px; }
        .riwayat table { font-size: 14px; min-width: 620px; }
        .riwayat th, .riwayat td { padding: 7px 8px; }
        .baris { flex-direction: column; gap: 18px; margin: 0 16px 28px; }
        .kiri { width: auto; min-height: 0; }
        .daftar { max-height: 330px; padding: 14px 14px 2px; }
        .butir { width: auto; height: auto; margin-bottom: 12px; padding: 12px 44px 12px 14px; }
        .butir b { font-size: 20px; }
        .butir span { margin-top: 8px; font-size: 16px; }
        .butir em { font-size: 22px; top: 12px; }

        .kanan, .kanan.mismatch { width: auto; min-height: 0; display: grid; grid-template-columns: minmax(80px, 34%) 1fr; gap: 10px 14px; padding: 20px 18px 22px; align-items: start; }
        .kanan > *, .kanan .bawah > * { position: static !important; left: auto !important; top: auto !important; width: auto !important; max-width: none !important; white-space: normal !important; }
        .kanan h2 { grid-column: 1 / -1; font-size: 24px; line-height: 1.2; }
        .kanan .sel-label { font-size: 14px; color: #555; padding-top: 3px; }
        .kanan .sel-isi { font-size: 18px; line-height: 1.25; overflow: visible; overflow-wrap: anywhere; }
        .kanan .hasil { grid-column: 1 / -1; font-size: 24px; margin-top: 8px; }
        .pilih { grid-column: 1 / -1; height: 68px; font-size: 24px; }
        .kanan .discrepancy { display: none; }
        .kanan.mismatch .discrepancy { display: block; grid-column: 1 / -1; height: auto; }
        .discrepancy label, .discrepancy textarea { position: static !important; display: block; width: 100% !important; }
        .discrepancy label { font-size: 15px; margin-bottom: 6px; }
        .discrepancy textarea { height: 110px; font-size: 16px; }
        .kanan .bawah { position: static; grid-column: 1 / -1; display: flex; flex-direction: column; gap: 6px; }
        .bawah label.t { font-size: 15px; margin-top: 8px; }
        .kanan .bawah input { width: 100% !important; height: 46px; font-size: 17px; }
        .galat { font-size: 14px !important; margin-top: 4px; }
        .simpan { width: 100% !important; height: 52px; font-size: 19px; margin-top: 14px; }
    }
</style>
@endsection

@section('content')
<main>
    <form class="atas" method="GET" action="{{ route('verification.index') }}" id="cari">
        <h1>VERIFICATION</h1>
        <input type="search" name="q" value="{{ $cari }}" placeholder="cari stencil" autocomplete="off">
        @if ($status)
            <input type="hidden" name="status" value="belum">
        @endif
        <div class="chips">
            <a class="chip {{ $status ? '' : 'aktif' }}" href="{{ route('verification.index', array_filter(['q' => $cari])) }}">SEMUA</a>
            <a class="chip {{ $status ? 'aktif' : '' }}" href="{{ route('verification.index', array_filter(['q' => $cari, 'status' => 'belum'])) }}">BELUM DI VERIFIKASI ({{ $belumJumlah }})</a>
        </div>
    </form>

    <div class="baris">
        {{-- ===== kiri: daftar stencil ===== --}}
        <section class="panel kiri">
            <div class="daftar">
                @forelse ($daftar as $s)
                    <a class="butir {{ $dipilih && $dipilih->id === $s->id ? 'aktif' : '' }}" href="{{ route('verification.index', array_filter(['s' => $s->id, 'q' => $cari, 'status' => $status, 'page' => $halaman])) }}">
                        <b>{{ $s->stencil_no }}</b>
                        <span title="{{ $s->model }} · {{ $s->customer }}">{{ $s->model }}<i>·</i>{{ $s->customer }}</span>
                        @if ($s->result === 'MATCH')
                            <em class="ok" title="MATCH">✓</em>
                        @elseif ($s->result === 'MISMATCH')
                            <em class="no" title="MISMATCH">✗</em>
                        @endif
                    </a>
                @empty
                    <p class="kosong-daftar">{{ $status ? 'Semua stencil sudah diverifikasi.' : 'Tidak ada stencil yang cocok.' }}</p>
                @endforelse
            </div>

            @if ($daftar->lastPage() > 1)
                <div class="pager">
                    @if ($daftar->previousPageUrl())
                        <a href="{{ $daftar->previousPageUrl() }}">&laquo;</a>
                    @endif
                    <span>{{ $daftar->currentPage() }} / {{ $daftar->lastPage() }}</span>
                    @if ($daftar->nextPageUrl())
                        <a href="{{ $daftar->nextPageUrl() }}">&raquo;</a>
                    @endif
                </div>
            @endif
        </section>

        {{-- ===== kanan: data list + hasil verification ===== --}}
        @if ($dipilih)
            @php
                $hasilAwal = old('result', $dipilih->result);
                $warnaRemark = ['RUNNING' => '#00c800', 'SCRAP' => '#e00000', 'OBS' => '#d99a00'][$dipilih->remark] ?? '#000';
                $sel = [
                    ['ITEM', $dipilih->item, 40, 81, null],
                    ['CUSTOMER', $dipilih->customer, 357, 81, null],
                    ['MODEL', $dipilih->model, 665, 81, null],
                    ['LABEL', $dipilih->label ?: '-', 40, 171, null],
                    ['THK (mils)', $dipilih->thk, 357, 171, null],
                    ['DATE', $dipilih->date?->format('d-M-Y') ?? '-', 665, 171, null],
                    ['REF', $dipilih->ref, 40, 271, null],
                    ['REV', $dipilih->rev ?? '-', 357, 271, null],
                    ['REMARK', $dipilih->remark_text, 665, 284, $warnaRemark],
                ];
            @endphp
            <form method="POST" action="{{ route('verification.save', $dipilih) }}" class="panel kanan {{ $hasilAwal === 'MISMATCH' ? 'mismatch' : '' }} {{ $hasilAwal ? 'ada-pilihan' : '' }}" id="form-verif" novalidate data-jaga>
                @csrf
                <input type="hidden" name="q" value="{{ $cari }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="page" value="{{ $halaman }}">

                <h2 title="{{ $dipilih->stencil_no }}">{{ $dipilih->stencil_no }} · data pada list</h2>

                @foreach ($sel as [$label, $nilai, $x, $y, $warna])
                    <span class="sel-label" style="left: calc({{ $x }} * var(--u)); top: calc({{ $y }} * var(--u));">{{ $label }}</span>
                    <span class="sel-isi" title="{{ $nilai }}" style="left: calc({{ $x }} * var(--u)); top: calc({{ $y + 38 }} * var(--u));{{ $warna ? ' color: '.$warna.';' : '' }}">{{ $nilai }}</span>
                @endforeach

                <span class="hasil">Hasil</span>

                <label class="pilih match {{ $hasilAwal === 'MATCH' ? 'dipilih' : '' }}">
                    <input type="radio" name="result" value="MATCH" @checked($hasilAwal === 'MATCH')>✓ MATCH
                </label>
                <label class="pilih mismatch-btn {{ $hasilAwal === 'MISMATCH' ? 'dipilih' : '' }}">
                    <input type="radio" name="result" value="MISMATCH" @checked($hasilAwal === 'MISMATCH')>✗ MISMATCH
                </label>

                <div class="discrepancy">
                    <label for="discrepancy">DISCREPANCY</label>
                    <textarea id="discrepancy" name="discrepancy" placeholder="tulis ketidaksesuaian antara data list dan aktual stencil" class="{{ $errors->has('discrepancy') ? 'ada-salah' : '' }}">{{ old('discrepancy', $dipilih->discrepancy) }}</textarea>
                </div>

                <div class="bawah">
                    <label class="t" for="verification_date" style="left: calc(138 * var(--u)); top: calc(4 * var(--u));">VERIFICATION DATE</label>
                    <input type="date" id="verification_date" name="verification_date" value="{{ old('verification_date', $dipilih->verification_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="{{ $errors->has('verification_date') ? 'ada-salah' : '' }}" style="left: calc(135 * var(--u)); top: calc(43 * var(--u)); width: calc(225 * var(--u));">

                    <label class="t" for="verify_by" style="left: calc(532 * var(--u)); top: calc(4 * var(--u));">VERIFY BY</label>
                    <input type="text" id="verify_by" name="verify_by" value="{{ old('verify_by', $dipilih->verify_by) }}" autocomplete="off" class="{{ $errors->has('verify_by') ? 'ada-salah' : '' }}" style="left: calc(531 * var(--u)); top: calc(43 * var(--u)); width: calc(264 * var(--u));">

                    <label class="t" for="acknowledge_by" style="left: calc(40 * var(--u)); top: calc(118 * var(--u));">ACKNOWLEDGE BY</label>
                    <input type="text" id="acknowledge_by" name="acknowledge_by" value="{{ old('acknowledge_by', $dipilih->acknowledge_by) }}" autocomplete="off" style="left: calc(34 * var(--u)); top: calc(149 * var(--u)); width: calc(205 * var(--u));">

                    @if ($errors->any())
                        <div class="galat">
                            @foreach ($errors->all() as $pesan)
                                <div>{{ $pesan }}</div>
                            @endforeach
                        </div>
                    @endif

                    <button type="submit" class="simpan">SAVE VERIFICATION</button>
                </div>
            </form>
        @else
            <section class="panel kanan">
                <p class="kosong-kanan">Belum ada stencil untuk diperiksa.</p>
            </section>
        @endif
    </div>

    @if ($dipilih)
        <section class="panel riwayat">
            <h3>RIWAYAT VERIFICATION · {{ $dipilih->stencil_no }}</h3>
            @if ($riwayat->isEmpty())
                <p class="kosong-riwayat">Belum pernah diverifikasi.</p>
            @else
                <div class="gulir">
                    <table>
                        <thead>
                            <tr><th>TANGGAL</th><th>HASIL</th><th>DISCREPANCY</th><th>VERIFY BY</th><th>ACKNOWLEDGE BY</th><th>DICATAT OLEH</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $r)
                                <tr>
                                    <td>{{ $r->verification_date?->format('d-M-Y') ?? '-' }}@if ($loop->first)<span class="terbaru">TERBARU</span>@endif</td>
                                    <td class="{{ $r->result === 'MATCH' ? 'ok' : 'no' }}">{{ $r->result === 'MATCH' ? '✓ MATCH' : '✗ MISMATCH' }}</td>
                                    <td>{{ $r->discrepancy ?: '-' }}</td>
                                    <td>{{ $r->verify_by ?: '-' }}</td>
                                    <td>{{ $r->acknowledge_by ?: '-' }}</td>
                                    <td>{{ $r->dicatat_oleh ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</main>

<script>
    (function () {
        // pencarian otomatis setelah berhenti mengetik
        var cari = document.querySelector('#cari input[type=search]');
        var waktu;
        cari.addEventListener('input', function () {
            clearTimeout(waktu);
            waktu = setTimeout(function () { cari.form.submit(); }, 600);
        });
        if (cari.value) { cari.focus(); cari.setSelectionRange(cari.value.length, cari.value.length); }

        // MATCH / MISMATCH: kolom DISCREPANCY hanya muncul untuk MISMATCH
        var form = document.getElementById('form-verif');
        if (!form) { return; }
        form.querySelectorAll('input[name=result]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                form.classList.add('ada-pilihan');
                form.classList.toggle('mismatch', radio.value === 'MISMATCH');
                form.querySelectorAll('.pilih').forEach(function (p) {
                    p.classList.toggle('dipilih', p.contains(radio) && radio.checked);
                });
                if (radio.value === 'MISMATCH') { document.getElementById('discrepancy').focus(); }
            });
        });
    })();
</script>
@endsection
