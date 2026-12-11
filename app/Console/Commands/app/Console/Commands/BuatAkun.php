<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class BuatAkun extends Command
{
    protected $signature = 'akun:buat {username} {email} {--nama= : Nama lengkap (default: sama dengan username)} {--password= : Password (kalau kosong akan ditanya)}';

    protected $description = 'Buat akun login baru';

    public function handle(): int
    {
        $username = trim($this->argument('username'));
        $email = trim($this->argument('email'));

        if (User::where('username', $username)->orWhere('email', $email)->exists()) {
            $this->error('Username atau email sudah dipakai.');

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Password (minimal 8 karakter)');
        if (! is_string($password) || strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        User::create([
            'name' => $this->option('nama') ?: $username,
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ]);

        $this->info("Akun {$username} berhasil dibuat.");

        return self::SUCCESS;
    }
}
