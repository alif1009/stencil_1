@extends('layouts.app')

@section('title', 'Riwayat Perubahan')

@section('styles')
<style>
    .filter-log { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
    .filter-log input, .filter-log select { height: 44px; border: 0; border-radius: 12px; background: #ececec; padding: 0 14px; font: inherit; font-size: 16px; box-shadow: inset 0 3px 4px rgba(0, 0, 0, .2); }
    .filter-log input { flex: 1 1 240px; }
    .aksi-tag { display: inline-block; padding: 2px 10px; border-radius: 8px; background: #dff2ff; color: var(--biru); font-size: 13px; white-space: nowrap; }
    .aksi-tag.hapus { background: #ffe0e0; color: var(--merah); }
    .aksi-tag.verifikasi { background: #dcf5de; color: #1c7a2e; }
    .beda { list-style: none; margin: 0; padding: 0; font-size: 14px; }
    .beda li { margin-bottom: 2px; }
    .beda s { color: #8a8a8a; }
</style>
@endsection

@section('content')
<main class="halaman-biasa" style="max-width: 1300px;">
    <h1 class="judul">RIWAYAT PERUBAHAN</h1>

    <div class="kartu">
        <form method="GET" action="{{ route('log.index') }}" class="filter-log">
            <input type="search" name="q" value="{{ $cari }}" placeholder="cari STENCIL NO atau nama user" autocomplete="off">
            <select name="aksi" onchange="this.form.submit()">
                <option value="">SEMUA KEJADIAN</option>
                @foreach ($daftarAksi as $kode => $nama)
                    <option value="{{ $kode }}" @selected($aksi === $kode)>{{ $nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="tombol utama" style="min-width: 110px;">CARI</button>
        </form>

        @if ($daftar->isEmpty())
            <p class="info">Belum ada catatan.</p>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-kecil">
                    <thead><tr><th>Waktu</th><th>Oleh</th><th>Kejadian</th><th>Stencil</th><th>Detail</th></tr></thead>
                    <tbody>
                        @foreach ($daftar as $l)
                            <tr>
                                <td style="white-space: nowrap;">{{ $l->created_at?->format('d-M-Y H:i') }}</td>
                                <td>{{ $l->user_name ?? '-' }}</td>
                                <td><span class="aksi-tag {{ $l->aksi }}">{{ $daftarAksi[$l->aksi] ?? strtoupper($l->aksi) }}</span></td>
                                <td>{{ $l->stencil_no ?? '-' }}</td>
                                <td>
                                    @if ($l->ringkasan)
                                        {{ $l->ringkasan }}
                                    @endif
                                    @if ($l->perubahan)
                                        <ul class="beda">
                                            @foreach ($l->perubahan as $kolom => $v)
                                                <li><b>{{ strtoupper(str_replace('_', ' ', $kolom)) }}</b>: <s>{{ $v['dari'] ?? '(kosong)' }}</s> &rarr; {{ $v['ke'] ?? '(kosong)' }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($daftar->lastPage() > 1)
                <p class="info" style="margin-top: 14px;">
                    @if ($daftar->previousPageUrl()) <a href="{{ $daftar->previousPageUrl() }}">&laquo; sebelumnya</a> @endif
                    Halaman {{ $daftar->currentPage() }} / {{ $daftar->lastPage() }}
                    @if ($daftar->nextPageUrl()) <a href="{{ $daftar->nextPageUrl() }}">berikutnya &raquo;</a> @endif
                </p>
            @endif
        @endif
    </div>

    <div class="baris-tombol">
        <a href="{{ route('stencils.index') }}" class="tombol">KEMBALI</a>
    </div>
</main>
@endsection
