<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Buat akun baru, atau ganti password kalau username sudah ada
Artisan::command('akun:buat', function () {
    $username = trim((string) $this->ask('Username'));
    $nama = trim((string) $this->ask('Nama lengkap'));
    $password = (string) $this->secret('Password (minimal 8 karakter, tidak tampil saat diketik)');

    if ($username === '' || $nama === '' || strlen($password) < 8) {
        $this->error('Gagal: username dan nama wajib diisi, password minimal 8 karakter.');

        return 1;
    }

    if ($password !== (string) $this->secret('Ulangi password')) {
        $this->error('Gagal: password tidak sama.');

        return 1;
    }

    // password otomatis di-hash oleh model User
    User::updateOrCreate(['username' => $username], ['name' => $nama, 'password' => $password]);

    $this->info("Akun '{$username}' tersimpan.");
})->purpose('Buat akun login');
