@extends('layouts.app')

@section('title', $stencil->exists ? 'Edit Stencil' : 'Tambah Stencil')

@section('styles')
<style>
    .peringatan { margin-top: 16px; padding: 12px 14px; border: 1px solid #e0a800; background: #fff8e1; border-radius: 6px; }
    .peringatan p { margin: 0 0 8px; }
    .petunjuk { margin-top: 5px; font-size: 14px; font-weight: 500; color: #7a5d00; }
    .centang { display: inline-flex; gap: 8px; align-items: center; font-weight: 700; cursor: pointer; }
</style>
@endsection

@section('content')
<main class="halaman-biasa">
    <h1 class="judul">{{ $stencil->exists ? 'EDIT STENCIL' : 'ADD STENCIL' }}</h1>

    <form method="POST" action="{{ $stencil->exists ? route('stencils.update', $stencil) : route('stencils.store') }}" novalidate data-jaga>
        @csrf
        @if ($stencil->exists)
            @method('PUT')
        @endif

        <div class="kartu">
            <div class="kisi">
                @foreach ($kolomTeks as [$nama, $label, $wajib])
                    <div>
                        <label for="{{ $nama }}">{{ $label }} @if ($wajib)<b>*</b>@endif</label>
                        <input type="text" id="{{ $nama }}" name="{{ $nama }}" value="{{ old($nama, $stencil->$nama) }}" class="@error($nama) salah-input @enderror" @if ($nama === 'customer') list="daftar-customer" autocomplete="off" @endif>
                        @error($nama)<p class="salah">{{ $message }}</p>@enderror
                        @if ($nama === 'customer')
                            <datalist id="daftar-customer">
                                @foreach ($customers as $c)
                                    <option value="{{ $c }}"></option>
                                @endforeach
                            </datalist>
                            <p class="petunjuk" id="petunjuk-customer" hidden></p>
                        @endif
                    </div>
                @endforeach

                <div class="lebar">
                    <label for="label">LABEL (MODEL / PART NO)</label>
                    <textarea id="label" name="label" class="@error('label') salah-input @enderror">{{ old('label', $stencil->label) }}</textarea>
                    @error('label')<p class="salah">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="date">DATE</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $stencil->date?->format('Y-m-d')) }}" class="@error('date') salah-input @enderror">
                    @error('date')<p class="salah">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="side">SIDE</label>
                    <select id="side" name="side">
                        <option value="">-</option>
                        @foreach ($daftarSide as $s)
                            <option value="{{ $s }}" @selected(old('side', $stencil->side) === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    @error('side')<p class="salah">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="remark">REMARK <b>*</b></label>
                    <select id="remark" name="remark" onchange="toggleLainnya()">
                        @foreach ($daftarRemark as $r)
                            <option value="{{ $r }}" @selected(old('remark', $stencil->remark) === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                    @error('remark')<p class="salah">{{ $message }}</p>@enderror
                </div>

                <div id="kotak-lainnya">
                    <label for="remark_other">KETERANGAN LAINNYA <b>*</b></label>
                    <input type="text" id="remark_other" name="remark_other" value="{{ old('remark_other', $stencil->remark_other) }}" class="@error('remark_other') salah-input @enderror">
                    @error('remark_other')<p class="salah">{{ $message }}</p>@enderror
                </div>
            </div>

            @error('duplikat')
                <div class="peringatan">
                    <p>{{ $message }}</p>
                    <label class="centang"><input type="checkbox" name="abaikan_duplikat" value="1"> Tetap simpan</label>
                </div>
            @enderror

            <div class="baris-tombol">
                <button type="submit" class="tombol utama">SIMPAN</button>
                <a href="{{ route('stencils.index') }}" class="tombol">BATAL</a>
            </div>
        </div>
    </form>
</main>

<script>
    function toggleLainnya() {
        var lain = document.getElementById('remark').value === 'LAINNYA';
        document.getElementById('kotak-lainnya').style.display = lain ? '' : 'none';
    }
    toggleLainnya();

    // saran CUSTOMER: kasih tahu kalau namanya baru atau mirip dengan yang sudah ada
    (function () {
        var kolom = document.getElementById('customer');
        var petunjuk = document.getElementById('petunjuk-customer');
        if (!kolom || !petunjuk) { return; }
        var daftar = Array.prototype.map.call(document.querySelectorAll('#daftar-customer option'), function (o) { return o.value; });

        function jarak(a, b) {
            var d = [], i, j;
            for (i = 0; i <= a.length; i++) { d[i] = [i]; }
            for (j = 1; j <= b.length; j++) { d[0][j] = j; }
            for (i = 1; i <= a.length; i++) {
                for (j = 1; j <= b.length; j++) {
                    d[i][j] = Math.min(d[i - 1][j] + 1, d[i][j - 1] + 1, d[i - 1][j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
                }
            }
            return d[a.length][b.length];
        }

        function cek() {
            var v = kolom.value.replace(/\s+/g, ' ').trim().toUpperCase();
            petunjuk.hidden = true;
            if (!v || daftar.indexOf(v) !== -1) { return; }
            var mirip = daftar.filter(function (n) {
                return n.indexOf(v + ' ') === 0 || v.indexOf(n + ' ') === 0 || (Math.min(n.length, v.length) >= 5 && jarak(n, v) === 1);
            });
            petunjuk.textContent = mirip.length
                ? 'CUSTOMER baru. Mirip dengan: ' + mirip.slice(0, 4).join(', ') + '. Pakai nama itu kalau memang sama.'
                : 'CUSTOMER baru, belum ada di daftar. Pastikan ejaannya benar.';
            petunjuk.hidden = false;
        }
        kolom.addEventListener('change', cek);
        kolom.addEventListener('blur', cek);
    })();
</script>
@endsection
