<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetAkun extends Command
{
    protected $signature = 'akun:reset {username : Username akun yang lupa password} {--password= : Password baru (kalau kosong akan ditanya)}';

    protected $description = 'Reset password akun yang lupa password';

    public function handle(): int
    {
        $user = User::where('username', $this->argument('username'))->first();
        if (! $user) {
            $this->error('Username tidak ditemukan.');

            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Password baru (minimal 8 karakter)');
        if (! is_string($password) || strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        $user->update(['password' => $password]);
        $this->info("Password {$user->username} berhasil direset.");

        return self::SUCCESS;
    }
}
