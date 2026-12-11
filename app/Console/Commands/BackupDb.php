<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackupDb extends Command
{
    protected $signature = 'backup:db {--ke= : Folder tujuan (default storage/app/backups)} {--simpan=14 : Jumlah backup terbaru yang disimpan} {--awalan=stencil : Awalan nama file}';

    protected $description = 'Backup seluruh database ke satu file .sql (tidak perlu mysqldump)';

    /** tabel yang tidak perlu di-backup */
    private const LEWATI = ['cache', 'cache_locks', 'sessions', 'jobs', 'job_batches', 'failed_jobs'];

    public function handle(): int
    {
        $folder = rtrim((string) ($this->option('ke') ?: storage_path('app/backups')), '\\/');
        if (! is_dir($folder) && ! @mkdir($folder, 0775, true) && ! is_dir($folder)) {
            $this->error("Folder tidak bisa dibuat: {$folder}");

            return self::FAILURE;
        }

        $nama = $this->option('awalan').'-'.now()->format('Y-m-d-His').'.sql';
        $tujuan = $folder.DIRECTORY_SEPARATOR.$nama;
        $sementara = $tujuan.'.tmp';

        $pdo = DB::connection()->getPdo();
        $fh = fopen($sementara, 'wb');
        if (! $fh) {
            $this->error("File tidak bisa ditulis: {$sementara}");

            return self::FAILURE;
        }

        try {
            fwrite($fh, "-- Backup database ".DB::connection()->getDatabaseName().' - '.now()->toDateTimeString()."\n");
            fwrite($fh, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n");

            $jumlahTabel = 0;
            $jumlahBaris = 0;
            foreach ($pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(\PDO::FETCH_NUM) as [$tabel]) {
                if (in_array($tabel, self::LEWATI, true)) {
                    continue;
                }

                $buat = $pdo->query("SHOW CREATE TABLE `{$tabel}`")->fetch(\PDO::FETCH_NUM)[1];
                fwrite($fh, "DROP TABLE IF EXISTS `{$tabel}`;\n");
                fwrite($fh, preg_replace('/\s*\R\s*/', ' ', $buat).";\n");
                $jumlahTabel++;

                $kolom = null;
                $kumpul = [];
                $tulis = function () use (&$kumpul, &$kolom, $fh, $tabel) {
                    if ($kumpul) {
                        fwrite($fh, "INSERT INTO `{$tabel}` ({$kolom}) VALUES ".implode(',', $kumpul).";\n");
                        $kumpul = [];
                    }
                };

                $stmt = $pdo->query("SELECT * FROM `{$tabel}`", \PDO::FETCH_ASSOC);
                foreach ($stmt as $baris) {
                    $kolom ??= implode(',', array_map(fn ($k) => "`{$k}`", array_keys($baris)));
                    $kumpul[] = '('.implode(',', array_map(
                        fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v),
                        $baris
                    )).')';
                    $jumlahBaris++;
                    if (count($kumpul) >= 200) {
                        $tulis();
                    }
                }
                $tulis();
            }

            fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n-- SELESAI\n");
            fclose($fh);
        } catch (\Throwable $e) {
            @fclose($fh);
            @unlink($sementara);
            $this->error('Backup gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        rename($sementara, $tujuan);

        // hapus backup lama, sisakan yang terbaru
        $awalan = $this->option('awalan');
        $semua = glob($folder.DIRECTORY_SEPARATOR.$awalan.'-*.sql') ?: [];
        rsort($semua);
        foreach (array_slice($semua, max(1, (int) $this->option('simpan'))) as $lama) {
            @unlink($lama);
        }

        $this->info("Backup selesai: {$tujuan} ({$jumlahTabel} tabel, {$jumlahBaris} baris, ".round(filesize($tujuan) / 1024, 1).' KB)');

        return self::SUCCESS;
    }
}
