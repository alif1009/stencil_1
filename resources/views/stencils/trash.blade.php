@extends('layouts.app')

@section('title', 'Stencil Terhapus')

@section('content')
<main class="halaman-biasa">
    <h1 class="judul">STENCIL TERHAPUS</h1>

    <div class="kartu">
        <p class="info" style="margin-bottom: 14px;">Stencil yang dihapus tidak langsung hilang. Dari sini bisa dipulihkan lagi dengan data yang sama.</p>

        @if ($daftar->isEmpty())
            <p class="info">Tidak ada stencil yang terhapus.</p>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-kecil">
                    <thead><tr><th>Stencil No</th><th>Customer</th><th>Model</th><th>Dihapus</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($daftar as $s)
                            <tr>
                                <td>{{ $s->stencil_no }}</td>
                                <td>{{ $s->customer }}</td>
                                <td>{{ $s->model }}</td>
                                <td>{{ $s->deleted_at?->format('d-M-Y H:i') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('stencils.restore', $s->id) }}">
                                        @csrf
                                        <button type="submit" class="tombol utama" style="min-width: 120px; height: 38px;">PULIHKAN</button>
                                    </form>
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
