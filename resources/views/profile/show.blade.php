@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<main class="halaman-biasa">
    <h1 class="judul">PROFIL</h1>

    <div class="kartu">
        <h2>Akun</h2>
        <dl class="detail">
            <dt>USERNAME</dt><dd>{{ $user->username }}</dd>
            <dt>NAMA</dt><dd>{{ $user->name }}</dd>
            <dt>EMAIL</dt><dd>{{ $user->email ?: 'belum diisi' }}</dd>
        </dl>
    </div>

    <form method="POST" action="{{ route('profile.name') }}" class="kartu" novalidate>
        @csrf
        @method('PUT')
        <h2>Ganti nama</h2>
        <div class="kisi">
            <div class="lebar">
                <label for="name">NAMA BARU</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" class="@error('name') salah-input @enderror">
                @error('name')<p class="salah">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="baris-tombol"><button type="submit" class="tombol utama">SIMPAN NAMA</button></div>
    </form>

    <form method="POST" action="{{ route('profile.email') }}" class="kartu" novalidate>
        @csrf
        @method('PUT')
        <h2>Email (untuk lupa password)</h2>
        <div class="kisi">
            <div class="lebar">
                <label for="email">EMAIL</label>
                <input type="text" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" inputmode="email" class="@error('email') salah-input @enderror">
                @error('email')<p class="salah">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="baris-tombol"><button type="submit" class="tombol utama">SIMPAN EMAIL</button></div>
    </form>

    <form method="POST" action="{{ route('profile.password') }}" class="kartu" novalidate>
        @csrf
        @method('PUT')
        <h2>Ganti password</h2>
        <div class="kisi">
            <div class="lebar">
                <label for="current_password">PASSWORD LAMA</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password" class="@error('current_password') salah-input @enderror">
                @error('current_password')<p class="salah">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password">PASSWORD BARU (minimal 8 karakter)</label>
                <input type="password" id="password" name="password" autocomplete="new-password" class="@error('password') salah-input @enderror">
                @error('password')<p class="salah">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation">ULANGI PASSWORD BARU</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
        </div>
        <div class="baris-tombol"><button type="submit" class="tombol utama">SIMPAN PASSWORD</button></div>
    </form>

    <div class="kartu">
        <h2>Lupa password?</h2>
        <p class="info">
            Kalau suatu saat lupa password, klik <b>Lupa password?</b> di halaman login. Link untuk membuat password baru dikirim ke email di atas,
            jadi pastikan email kamu sudah diisi dan benar.
        </p>
    </div>

    <div class="baris-tombol">
        <a href="{{ route('dashboard') }}" class="tombol">KEMBALI</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="tombol keluar">LOGOUT</button>
        </form>
    </div>
</main>
@endsection
