@extends('layouts.app')

@section('title', 'Stencil Management')

@section('styles')
<style>
    /* --u = 1px pada desain selebar 2001 */
    :root { --u: calc(100vw / 2001); }

    .atas { position: relative; height: calc(207 * var(--u)); }
    .atas > * { position: absolute; line-height: 1; white-space: nowrap; }
    .atas h1 { left: calc(22 * var(--u)); top: calc(10 * var(--u)); font-size: calc(40 * var(--u)); letter-spacing: calc(0.7 * var(--u)); color: var(--biru); }

    .atas select, .atas input[type=date], .atas input[type=search] {
        background-color: #d9d9d9; border: 0; border-radius: calc(12 * var(--u)); color: #8a8a8a;
        font: inherit; font-size: calc(15 * var(--u));
        box-shadow: inset 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .28), 0 calc(2 * var(--u)) calc(3 * var(--u)) rgba(0, 0, 0, .12);
    }
    .atas input[type=search] { left: calc(22 * var(--u)); top: calc(64 * var(--u)); width: calc(975 * var(--u)); height: calc(41 * var(--u)); padding: 0 calc(12 * var(--u)); }
    .atas input::placeholder { color: #aeaeae; opacity: 1; }

    .atas .tombol { min-width: 0; padding: 0; border-radius: calc(12 * var(--u)); box-shadow: 0 calc(3 * var(--u)) calc(4 * var(--u)) rgba(0, 0, 0, .2); }
    .atas .tombol:hover { transform: translateY(calc(-2 * var(--u))); }
    .ekspor { left: calc(1321 * var(--u)); top: calc(64 * var(--u)); width: calc(199 * var(--u)); height: calc(41 * var(--u)); font-size: calc(19 * var(--u)); }
    .impor { left: calc(1555 * var(--u)); top: calc(64 * var(--u)); width: calc(199 * var(--u)); height: calc(41 * var(--u)); font-size: calc(19 * var(--u)); }
    .tambah { left: calc(1788 * var(--u)); top: calc(64 * var(--u)); width: calc(199 * var(--u)); height: calc(41 * var(--u)); font-size: calc(19 * var(--u)); }

    .lab { display: block; text-align: center; height: calc(20 * var(--u)); margin-bottom: calc(12 * var(--u)); font-size: calc(20 * var(--u)); color: #aeaeae; letter-spacing: calc(0.3 * var(--u)); }
    .atas select, .atas input[type=date] { display: block; height: calc(45 * var(--u)); padding: 0 calc(34 * var(--u)) 0 calc(11 * var(--u)); width: calc(129 * var(--u)); text-overflow: ellipsis; cursor: pointer; }
    .atas select {
        appearance: none; -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20'%3E%3Ccircle cx='10' cy='10' r='10' fill='%23ededed'/%3E%3Cpath d='M5.5 8l4.5 4.5L14.5 8' fill='none' stroke='%23b5b5b5' stroke-width='2'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right calc(9 * var(--u)) center; background-size: calc(20 * var(--u));
    }
    .atas input[type=date] { width: calc(184 * var(--u)); padding-right: calc(8 * var(--u)); }
    .hapus-filter { left: calc(813 * var(--u)); top: calc(148 * var(--u)); width: calc(184 * var(--u)); height: calc(45 * var(--u)); font-size: calc(15 * var(--u)); color: var(--merah) !important; background: #d9d9d9 !important; }

    .tautan-bawah { margin: 14px calc(22 * var(--u)) 0; font-size: 15px; font-weight: 500; color: #6f6f6f; display: flex; gap: 10px; }
    .tautan-bawah a { color: var(--biru); text-decoration: none; }
    .tautan-bawah a:hover { text-decoration: underline; }
    .notis { margin: 14px calc(22 * var(--u)) 0; font-size: 15px; font-weight: 500; color: #7a5d00; background: #fff6d6; border-radius: 10px; padding: 8px 14px; }
    .notis summary { cursor: pointer; }
    .notis ul { margin: 6px 0 0 20px; }

    .tabel {
        margin-left: calc(22 * var(--u)); width: calc(1956 * var(--u)); min-height: calc(701 * var(--u));
        background: #d9d9d9; border-radius: calc(20 * var(--u)); overflow: hidden;
        box-shadow: inset 0 calc(4 * var(--u)) calc(5 * var(--u)) rgba(0, 0, 0, .25);
    }
    table.utama { width: 100%; height: calc(701 * var(--u)); table-layout: fixed; border-collapse: collapse; }
    .utama th, .utama td { border-right: calc(3 * var(--u)) solid #000; vertical-align: top; text-align: left; }
    .utama th:last-child, .utama td:last-child { border-right: 0; }
    .utama th { height: calc(67 * var(--u)); padding: calc(11 * var(--u)) calc(3 * var(--u)) 0 calc(11 * var(--u)); border-bottom: calc(3 * var(--u)) solid #000; font-size: calc(19 * var(--u)); line-height: 1.55; color: var(--biru); }
    .utama th a { color: inherit; text-decoration: none; }
    .utama th a:hover { text-decoration: underline; }
    .utama th.tengah { text-align: center; }
    .panah { color: #f4f4f4; font-size: calc(24 * var(--u)); line-height: 0; }
    /* kolom pendek rata tengah seperti desain, kolom panjang rata kiri */
    .utama th:nth-child(2), .utama th:nth-child(3), .utama th:nth-child(4), .utama th:nth-child(5), .utama th:nth-child(7), .utama th:nth-child(8), .utama th:nth-child(10), .utama th:nth-child(11), .utama th:nth-child(15),
    .utama td:nth-child(2), .utama td:nth-child(3), .utama td:nth-child(4), .utama td:nth-child(5), .utama td:nth-child(7), .utama td:nth-child(8), .utama td:nth-child(10), .utama td:nth-child(11), .utama td:nth-child(15) { text-align: center; }
    .atas input[type=date]:not(.terisi)::-webkit-datetime-edit { color: transparent; }
    .utama td { height: calc(64 * var(--u)); padding: calc(10 * var(--u)) calc(3 * var(--u)) 0 calc(11 * var(--u)); font-size: calc(15 * var(--u)); line-height: 1.25; font-weight: 500; color: #000; }
    .utama tbody tr.data td { border-bottom: 1px solid rgba(0, 0, 0, .08); }
    .utama tr.sisa { height: 100%; }
    .utama tr.sisa td { height: auto; border-bottom: 0; }
    .sel { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .kosong { padding: calc(30 * var(--u)) !important; text-align: center !important; color: #8a8a8a; font-size: calc(20 * var(--u)) !important; }
    .ok { color: var(--hijau); font-weight: 700; font-size: calc(22 * var(--u)); }
    .no { color: #d32f2f; font-weight: 700; font-size: calc(22 * var(--u)); }

    td.aksi { padding: calc(10 * var(--u)) 0 0 calc(8 * var(--u)) !important; white-space: nowrap; }
    td.aksi > * { display: inline-flex; vertical-align: top; margin-right: calc(6 * var(--u)); }
    td.aksi form { margin: 0; }
    td.aksi .tombol { min-width: 0; padding: 0; width: calc(98 * var(--u)); height: calc(44 * var(--u)); font-size: calc(18 * var(--u)); border-radius: calc(12 * var(--u)); }
    td.aksi .tombol.merah { background: #ededed; color: var(--merah); }

    .halaman { display: flex; justify-content: flex-end; align-items: center; gap: 8px; margin: 18px 24px 30px 22px; font-size: 16px; color: #6b6b6b; flex-wrap: wrap; }
    .halaman .info { margin-right: auto; font-weight: 500; }
    .halaman a, .halaman .no-hal { min-width: 34px; height: 34px; padding: 0 10px; display: inline-flex; align-items: center; justify-content: center; border-radius: 9px; text-decoration: none; background: #dff2ff; color: var(--biru); }
    .halaman a:hover { background: #c6e6fb; }
    .halaman .no-hal { background: var(--biru); color: #fff; }
    /* ---------- layar kecil / tablet: kontrol disusun ke bawah, tabel bisa digeser ke samping ---------- */
    @media (max-width: 1100px) {
        :root { --u: 0.85px; }
        .atas { height: auto; display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; padding: 4px 16px 16px; }
        .atas > * { position: static !important; white-space: normal; }
        .atas h1 { flex: 1 1 100%; font-size: 30px; margin-bottom: 2px; }
        .atas input[type=search] { flex: 1 1 100%; width: auto; height: 44px; font-size: 16px; }
        .atas .tombol.ekspor, .atas .tombol.impor, .atas .tombol.tambah { flex: 1 1 140px; width: auto; height: 44px; font-size: 16px; }
        .fl { flex: 1 1 140px; width: auto !important; }
        .fl select, .fl input[type=date] { width: 100% !important; height: 44px; font-size: 15px; }
        .lab { font-size: 15px; height: auto; margin-bottom: 4px; text-align: left; }
        .hapus-filter { flex: 1 1 140px; width: auto; height: 44px; font-size: 15px; }
        .tabel { margin: 0 16px; width: auto; min-height: 0; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table.utama { width: calc(1956 * var(--u)); }
        .notis { margin-left: 16px; margin-right: 16px; }
        .tautan-bawah { margin-left: 16px; margin-right: 16px; }
        .halaman { margin-left: 16px; margin-right: 16px; }
        td.aksi .tombol { font-size: 15px; }
    }
</style>
@endsection

@section('content')
<main>
    <form class="atas" id="filter" method="GET" action="{{ route('stencils.index') }}">
        <h1>STENCIL MANAGEMENT</h1>

        <input type="search" name="q" value="{{ $f['q'] }}" placeholder="cari item, customer, model, label, ref, dll" autocomplete="off">

        <a class="tombol ekspor" href="{{ route('stencils.export', request()->query()) }}">EXPORT EXCEL</a>
        <a class="tombol impor" href="{{ route('stencils.import') }}">+ IMPORT EXCEL</a>
        <a class="tombol tambah" href="{{ route('stencils.create') }}">+ ADD STENCIL</a>


        <div class="fl" style="left: calc(22 * var(--u)); top: calc(116 * var(--u)); width: calc(129 * var(--u));"><span class="lab">CUSTOMER</span>
        <select name="customer" onchange="this.form.submit()">
            <option value="">semua</option>
            @foreach ($customers as $c)
                <option value="{{ $c }}" @selected($f['customer'] === $c)>{{ $c }}</option>
            @endforeach
        </select></div>

        <div class="fl" style="left: calc(193 * var(--u)); top: calc(116 * var(--u)); width: calc(129 * var(--u));"><span class="lab">RESULT</span>
        <select name="result" onchange="this.form.submit()">
            <option value="">semua</option>
            <option value="MATCH" @selected($f['result'] === 'MATCH')>✓ MATCH</option>
            <option value="MISMATCH" @selected($f['result'] === 'MISMATCH')>✗ MISMATCH</option>
            <option value="BELUM" @selected($f['result'] === 'BELUM')>BELUM DI VERIFIKASI</option>
        </select></div>

        <div class="fl" style="left: calc(364 * var(--u)); top: calc(116 * var(--u)); width: calc(129 * var(--u));"><span class="lab" style="position: relative; top: calc(-1 * var(--u));">REMARK</span>
        <select name="remark" onchange="this.form.submit()">
            <option value="">semua</option>
            @foreach ($daftarRemark as $r)
                <option value="{{ $r }}" @selected($f['remark'] === $r)>{{ $r }}</option>
            @endforeach
        </select></div>

        <div class="fl" style="left: calc(535 * var(--u)); top: calc(116 * var(--u)); width: calc(184 * var(--u));"><span class="lab" style="position: relative; top: calc(4 * var(--u));">DATE</span>
        <input type="date" name="date" class="{{ $f['date'] !== '' ? 'terisi' : '' }}" value="{{ $f['date'] }}" onchange="this.form.submit()"></div>

        <a class="tombol hapus-filter" href="{{ route('stencils.index') }}">HAPUS FILTER</a>

        {{-- urutan tetap dipertahankan saat filter diubah --}}
        <input type="hidden" name="sort" value="{{ $urut }}">
        <input type="hidden" name="dir" value="{{ $arah }}">
    </form>


    <div class="tabel">
        <table class="utama">
            <colgroup><col style="width: calc(101 * var(--u))"><col style="width: calc(155 * var(--u))"><col style="width: calc(103 * var(--u))"><col style="width: calc(90 * var(--u))"><col style="width: calc(89 * var(--u))"><col style="width: calc(85 * var(--u))"><col style="width: calc(117 * var(--u))"><col style="width: calc(64 * var(--u))"><col style="width: calc(104 * var(--u))"><col style="width: calc(78 * var(--u))"><col style="width: calc(97 * var(--u))"><col style="width: calc(165 * var(--u))"><col style="width: calc(86 * var(--u))"><col style="width: calc(181 * var(--u))"><col style="width: calc(110 * var(--u))"><col style="width: calc(331 * var(--u))"></colgroup>
            <thead>
                <tr>
                        <th><a href="{{ $urutUrl('item') }}">ITEM @if ($urut === 'item') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th><a href="{{ $urutUrl('customer') }}">CUSTOMER @if ($urut === 'customer') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th><a href="{{ $urutUrl('model') }}">MODEL @if ($urut === 'model') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th>LABEL</th>
                        <th>REF</th>
                        <th>THK (mils)</th>
                        <th><a href="{{ $urutUrl('date') }}">DATE @if ($urut === 'date') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th>REV</th>
                        <th><a href="{{ $urutUrl('stencil_no') }}">STENCIL NO @if ($urut === 'stencil_no') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th>SIDE</th>
                        <th><a href="{{ $urutUrl('result') }}">RESULT @if ($urut === 'result') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th><a href="{{ $urutUrl('verification_date') }}">VERIFICATION DATE @if ($urut === 'verification_date') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th>VERIFY BY</th>
                        <th>ACKNOWLEDGE BY</th>
                        <th><a href="{{ $urutUrl('remark') }}">REMARK @if ($urut === 'remark') <span class="panah">{{ $arah === 'asc' ? '▾' : '▴' }}</span>@endif</a></th>
                        <th class="tengah">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stencils as $s)
                    <tr class="data">
                        <td><div class="sel" title="{{ $s->item }}">{{ $s->item }}</div></td>
                        <td><div class="sel" title="{{ $s->customer }}">{{ $s->customer }}</div></td>
                        <td><div class="sel" title="{{ $s->model }}">{{ $s->model }}</div></td>
                        <td><div class="sel" title="{{ $s->label }}">{{ $s->label ?? '-' }}</div></td>
                        <td><div class="sel" title="{{ $s->ref }}">{{ $s->ref }}</div></td>
                        <td><div class="sel" title="{{ $s->thk }}">{{ $s->thk }}</div></td>
                        <td>{{ $s->date?->format('d-M-Y') ?? '-' }}</td>
                        <td><div class="sel">{{ $s->rev ?? '-' }}</div></td>
                        <td><div class="sel" title="{{ $s->stencil_no }}">{{ $s->stencil_no }}</div></td>
                        <td><div class="sel">{{ $s->side ?? '-' }}</div></td>
                        <td>
                            @if ($s->result === 'MATCH')
                                <span class="ok" title="MATCH">✓</span>
                            @elseif ($s->result === 'MISMATCH')
                                <span class="no" title="MISMATCH">✗</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $s->verification_date?->format('d-M-Y') ?? '-' }}</td>
                        <td><div class="sel">{{ $s->verify_by ?? '-' }}</div></td>
                        <td><div class="sel">{{ $s->acknowledge_by ?? '-' }}</div></td>
                        <td><div class="sel" title="{{ $s->remark_text }}">{{ $s->remark_text ?? '-' }}</div></td>
                        <td class="aksi">
                            <a class="tombol" href="{{ route('stencils.show', $s) }}">VIEW</a>
                            <a class="tombol" href="{{ route('stencils.edit', $s) }}">EDIT</a>
                            <form method="POST" action="{{ route('stencils.destroy', $s) }}" data-no="{{ $s->stencil_no }}" onsubmit="return confirm('Hapus stencil ' + this.dataset.no + '? Datanya masih bisa dipulihkan dari menu Stencil terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tombol merah">DELETE</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="data"><td colspan="16" class="kosong">Tidak ada data stencil yang cocok.</td></tr>
                @endforelse
                <tr class="sisa">
                    <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                    <td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                </tr>
            </tbody>
        </table>
    </div>

    @if (count($notis))
        <details class="notis">
            <summary>Ada {{ count($notis) }} nama CUSTOMER yang mirip, mungkin perlu diseragamkan</summary>
            <ul>
                @foreach ($notis as $n)
                    <li>{{ $n[0] }} &harr; {{ $n[1] }}</li>
                @endforeach
            </ul>
        </details>
    @endif

    <div class="tautan-bawah">
        <a href="{{ route('log.index') }}">Riwayat perubahan</a>
        <span>·</span>
        <a href="{{ route('stencils.trash') }}">Stencil terhapus</a>
    </div>

    <div class="halaman">
        <span class="info">Menampilkan {{ $stencils->firstItem() ?? 0 }}-{{ $stencils->lastItem() ?? 0 }} dari {{ $stencils->total() }} data</span>
        @if ($stencils->lastPage() > 1)
            @if ($stencils->previousPageUrl())
                <a href="{{ $stencils->previousPageUrl() }}">&laquo;</a>
            @endif
            @foreach (range(max(1, $stencils->currentPage() - 2), min($stencils->lastPage(), $stencils->currentPage() + 2)) as $p)
                @if ($p === $stencils->currentPage())
                    <span class="no-hal">{{ $p }}</span>
                @else
                    <a href="{{ $stencils->url($p) }}">{{ $p }}</a>
                @endif
            @endforeach
            @if ($stencils->nextPageUrl())
                <a href="{{ $stencils->nextPageUrl() }}">&raquo;</a>
            @endif
        @endif
    </div>
</main>

<script>
    // cari otomatis setelah berhenti mengetik, atau langsung saat Enter
    (function () {
        var cari = document.querySelector('#filter input[type=search]');
        var waktu;
        cari.addEventListener('input', function () {
            clearTimeout(waktu);
            waktu = setTimeout(function () { cari.form.submit(); }, 600);
        });
        if (cari.value) { cari.focus(); cari.setSelectionRange(cari.value.length, cari.value.length); }
    })();
</script>
@endsection
