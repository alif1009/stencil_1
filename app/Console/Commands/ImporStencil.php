<?php

namespace App\Console\Commands;

use App\Models\Stencil;
use App\Services\StencilImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ImporStencil extends Command
{
    protected $signature = 'stencil:impor {file : Lokasi file .xlsx} {--cek : Hanya periksa, tidak menyimpan}';

    protected $description = 'Impor data stencil dari file Excel (Stencil Master List)';

    public function handle(StencilImporter $impor): int
    {
        $file = $this->argument('file');

        if (! is_file($file)) {
            $this->error("File tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        try {
            $hasil = $impor->analyze($file);
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        foreach ($hasil['invalid'] as $r) {
            $this->warn("Baris {$r['baris']} (item {$r['item']}, {$r['stencil_no']}): {$r['alasan']}");
        }
        foreach ($hasil['duplikat'] as $r) {
            $this->warn("Baris {$r['baris']} (item {$r['item']}, {$r['stencil_no']}): duplikat, dilewati - {$r['alasan']}");
        }
        foreach ($hasil['customer'] as [$a, $b]) {
            $this->line("Catatan CUSTOMER: \"{$a}\" dan \"{$b}\" mirip, mungkin penulisannya perlu diseragamkan.");
        }

        $berhasil = count($hasil['valid']);
        if (! $this->option('cek')) {
            DB::transaction(fn () => $impor->simpan($hasil['valid']));
        }

        $status = $this->option('cek') ? 'siap diimpor (BELUM disimpan)' : 'berhasil disimpan';
        $this->info("Dibaca: {$hasil['dibaca']} | {$status}: {$berhasil} | tidak valid: ".count($hasil['invalid']).' | duplikat dilewati: '.count($hasil['duplikat']));

        return self::SUCCESS;
    }
}
