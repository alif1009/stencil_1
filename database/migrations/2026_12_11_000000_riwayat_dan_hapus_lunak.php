<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // hapus bisa dibatalkan: baris tidak benar-benar hilang
        Schema::table('stencils', function (Blueprint $table) {
            $table->softDeletes();
        });

        // siapa mengubah apa dan kapan
        Schema::create('stencil_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->string('aksi', 20)->index(); // tambah, ubah, verifikasi, hapus, pulihkan, impor
            $table->unsignedBigInteger('stencil_id')->nullable()->index();
            $table->string('stencil_no')->nullable()->index();
            $table->string('ringkasan')->nullable();
            $table->json('perubahan')->nullable();
            $table->timestamps();
        });

        // setiap kali verification disimpan, satu baris riwayat
        Schema::create('stencil_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stencil_id')->index();
            $table->string('result', 20);
            $table->text('discrepancy')->nullable();
            $table->date('verification_date')->nullable();
            $table->string('verify_by')->nullable();
            $table->string('acknowledge_by')->nullable();
            $table->string('dicatat_oleh')->nullable();
            $table->timestamps();
        });

        // hasil verification yang sudah ada ikut jadi riwayat pertama
        DB::table('stencils')->whereNotNull('result')->orderBy('id')->chunkById(200, function ($baris) {
            DB::table('stencil_verifications')->insert($baris->map(fn ($s) => [
                'stencil_id' => $s->id,
                'result' => $s->result,
                'discrepancy' => $s->discrepancy,
                'verification_date' => $s->verification_date,
                'verify_by' => $s->verify_by,
                'acknowledge_by' => $s->acknowledge_by,
                'dicatat_oleh' => 'data sebelum fitur riwayat',
                'created_at' => $s->updated_at,
                'updated_at' => $s->updated_at,
            ])->all());
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stencil_verifications');
        Schema::dropIfExists('stencil_logs');
        Schema::table('stencils', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
