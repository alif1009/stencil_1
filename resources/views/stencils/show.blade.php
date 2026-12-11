@extends('layouts.app')

@section('title', 'Detail Stencil')

@section('content')
<main class="halaman-biasa">
    <h1 class="judul">DETAIL STENCIL</h1>

    <div class="kartu">
        <h2>Data Stencil</h2>
        <dl class="detail">
            <dt>ITEM</dt><dd>{{ $stencil->item }}</dd>
            <dt>CUSTOMER</dt><dd>{{ $stencil->customer }}</dd>
            <dt>MODEL</dt><dd>{{ $stencil->model }}</dd>
            <dt>LABEL</dt><dd>{{ $stencil->label ?? '-' }}</dd>
            <dt>REF</dt><dd>{{ $stencil->ref }}</dd>
            <dt>THK (mils)</dt><dd>{{ $stencil->thk }}</dd>
            <dt>DATE</dt><dd>{{ $stencil->date?->format('d-M-Y') ?? '-' }}</dd>
            <dt>REV</dt><dd>{{ $stencil->rev ?? '-' }}</dd>
            <dt>STENCIL NO</dt><dd>{{ $stencil->stencil_no }}</dd>
            <dt>SIDE</dt><dd>{{ $stencil->side ?? '-' }}</dd>
            <dt>REMARK</dt><dd>{{ $stencil->remark_text ?? '-' }}</dd>
        </dl>
    </div>

    <div class="kartu">
        <h2>Verifikasi</h2>
        <dl class="detail">
            <dt>RESULT</dt>
            <dd>
                @if ($stencil->result === 'MATCH') ✓ MATCH
                @elseif ($stencil->result === 'MISMATCH') ✗ MISMATCH
                @else Belum diverifikasi
                @endif
            </dd>
            @if ($stencil->result === 'MISMATCH')
                <dt>DISCREPANCY</dt><dd>{{ $stencil->discrepancy ?? '-' }}</dd>
            @endif
            <dt>VERIFICATION DATE</dt><dd>{{ $stencil->verification_date?->format('d-M-Y') ?? '-' }}</dd>
            <dt>VERIFY BY</dt><dd>{{ $stencil->verify_by ?? '-' }}</dd>
            <dt>ACKNOWLEDGE BY</dt><dd>{{ $stencil->acknowledge_by ?? '-' }}</dd>
        </dl>
    </div>

    <div class="baris-tombol">
        <a href="{{ route('stencils.edit', $stencil) }}" class="tombol utama">EDIT</a>
        <a href="{{ route('stencils.index') }}" class="tombol">KEMBALI</a>
    </div>
</main>
@endsection
