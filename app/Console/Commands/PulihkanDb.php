<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PulihkanDb extends Command
{
    protected $signature = 'backup:pulihkan {file : File .sql hasil backup:db} {--yes : Lewati pertanyaan konfirmasi}';

    protected $description = 'Kembalikan database dari file backup (SEMUA data sekarang akan diganti)';

    public function handle(): int
    {
        $file = $this->argument('file');
        if (! is_file($file)) {
            $this->error("File tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        $isi = file_get_contents($file, false, null, max(0, filesize($file) - 200));
        if (! str_contains($isi, '-- SELESAI')) {
            $this->error('File backup ini tidak lengkap (tidak ada penanda SELESAI). Pulihkan dibatalkan.');

            return self::FAILURE;
        }

        $this->warn('Semua data yang ada sekarang akan DIGANTI dengan isi file ini.');
        if (! $this->option('yes') && ! $this->confirm('Lanjutkan?', false)) {
            $this->line('Dibatalkan.');

            return self::SUCCESS;
        }

        // simpan kondisi sekarang dulu, supaya bisa dibatalkan
        $this->call('backup:db', ['--awalan' => 'sebelum-pulih', '--simpan' => 5]);

        $fh = fopen($file, 'rb');
        $jumlah = 0;
        try {
            while (($baris = fgets($fh)) !== false) {
                $baris = trim($baris);
                if ($baris === '' || str_starts_with($baris, '--')) {
                    continue;
                }
                DB::unprepared($baris);
                $jumlah++;
            }
        } catch (\Throwable $e) {
            fclose($fh);
            $this->error('Pemulihan berhenti karena error: '.$e->getMessage());
            $this->line('Kondisi sebelum pulih tersimpan di storage/app/backups (awalan "sebelum-pulih").');

            return self::FAILURE;
        }
        fclose($fh);

        $this->info("Pemulihan selesai ({$jumlah} perintah dijalankan).");

        return self::SUCCESS;
    }
}
