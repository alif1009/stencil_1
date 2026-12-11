@extends('layouts.app')

@section('title', 'Import Excel')

@section('content')
<main class="halaman-biasa">
    <h1 class="judul">IMPORT EXCEL</h1>

    @if (session('laporan'))
        @php $l = session('laporan'); @endphp
        <div class="angka">
            <div><span>Baris dibaca</span><strong>{{ $l['dibaca'] }}</strong></div>
            <div><span>Berhasil disimpan</span><strong>{{ $l['berhasil'] }}</strong></div>
            <div><span>Tidak valid</span><strong>{{ $l['gagal'] }}</strong></div>
            <div><span>Duplikat dilewati</span><strong>{{ $l['dilewati'] }}</strong></div>
        </div>
        @if (count($l['invalid']) || count($l['duplikat']))
            <div class="kartu">
                <h2>Baris yang tidak masuk</h2>
                <table class="tabel-kecil">
                    <thead><tr><th>Baris</th><th>Item</th><th>Stencil No</th><th>Alasan</th></tr></thead>
                    <tbody>
                        @foreach (array_merge($l['invalid'], $l['duplikat']) as $r)
                            <tr><td>{{ $r['baris'] }}</td><td>{{ $r['item'] }}</td><td>{{ $r['stencil_no'] }}</td><td>{{ $r['alasan'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    <div class="kartu">
        <h2>Unggah file</h2>
        <form method="POST" action="{{ route('stencils.import.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="kisi">
                <div class="lebar">
                    <label for="file">File Excel (.xlsx, maksimal 10 MB)</label>
                    <input type="file" id="file" name="file" accept=".xlsx" class="@error('file') salah-input @enderror">
                    @error('file')<p class="salah">{{ $message }}</p>@enderror
                </div>
            </div>
            <p class="info" style="margin-top:16px">
                Kolom wajib: ITEM, CUSTOMER, MODEL, REF, THK(MILS), STENCIL NO. Kolom lain: MODEL / PART NO (jadi LABEL), DATE, REV, SIDE, REMARK(S).
                Data yang sudah ada tidak akan ditimpa; baris dengan STENCIL NO atau MODEL + REF yang sama dilewati.
                Sebelum disimpan, kamu akan melihat pratinjau dulu. File tidak disimpan permanen.
            </p>
            <div class="baris-tombol">
                <button type="submit" class="tombol utama">LANJUT</button>
                <a href="{{ route('stencils.index') }}" class="tombol">KEMBALI</a>
            </div>
        </form>
    </div>
</main>
@endsection
