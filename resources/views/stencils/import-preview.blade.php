@extends('layouts.app')

@section('title', 'Pratinjau Import')

@section('content')
<main class="halaman-biasa">
    <h1 class="judul">PRATINJAU IMPORT</h1>

    <div class="angka">
        <div><span>Baris dibaca</span><strong>{{ $hasil['dibaca'] }}</strong></div>
        <div><span>Siap diimpor</span><strong>{{ count($hasil['valid']) }}</strong></div>
        <div><span>Tidak valid</span><strong>{{ count($hasil['invalid']) }}</strong></div>
        <div><span>Duplikat (dilewati)</span><strong>{{ count($hasil['duplikat']) }}</strong></div>
    </div>

    @if (count($hasil['customer']))
        <div class="kartu">
            <h2>Nama CUSTOMER yang mirip</h2>
            <p class="info">Hanya pemberitahuan, tidak digabung otomatis. Rapikan di Excel kalau memang salah ketik.</p>
            <ul class="info" style="margin:8px 0 0 20px">
                @foreach ($hasil['customer'] as $c)
                    <li>{{ $c[0] }} &harr; {{ $c[1] }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (count($hasil['invalid']) || count($hasil['duplikat']))
        <div class="kartu">
            <h2>Baris yang akan dilewati</h2>
            <table class="tabel-kecil">
                <thead><tr><th>Baris</th><th>Item</th><th>Stencil No</th><th>Alasan</th></tr></thead>
                <tbody>
                    @foreach (array_merge($hasil['invalid'], $hasil['duplikat']) as $r)
                        <tr><td>{{ $r['baris'] }}</td><td>{{ $r['item'] }}</td><td>{{ $r['stencil_no'] }}</td><td>{{ $r['alasan'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if (count($hasil['valid']))
        <div class="kartu">
            <h2>Contoh data yang akan masuk</h2>
            <table class="tabel-kecil">
                <thead><tr><th>Item</th><th>Customer</th><th>Model</th><th>Ref</th><th>Stencil No</th><th>Remark</th></tr></thead>
                <tbody>
                    @foreach (array_slice($hasil['valid'], 0, 15) as $r)
                        <tr>
                            <td>{{ $r['data']['item'] }}</td><td>{{ $r['data']['customer'] }}</td><td>{{ $r['data']['model'] }}</td>
                            <td>{{ $r['data']['ref'] }}</td><td>{{ $r['data']['stencil_no'] }}</td>
                            <td>{{ $r['data']['remark'] }}{{ $r['data']['remark_other'] ? ': '.$r['data']['remark_other'] : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if (count($hasil['valid']) > 15)
                <p class="info" style="margin-top:10px">... dan {{ count($hasil['valid']) - 15 }} baris lainnya.</p>
            @endif
        </div>
    @endif

    <div class="baris-tombol">
        @if (count($hasil['valid']))
            <form method="POST" action="{{ route('stencils.import.confirm') }}">
                @csrf
                <button type="submit" class="tombol utama">IMPOR {{ count($hasil['valid']) }} DATA</button>
            </form>
        @endif
        <form method="POST" action="{{ route('stencils.import.cancel') }}">
            @csrf
            <button type="submit" class="tombol">BATAL</button>
        </form>
    </div>
</main>
@endsection
