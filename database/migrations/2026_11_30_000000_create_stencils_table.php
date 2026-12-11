<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stencils', function (Blueprint $table) {
            $table->id();
            $table->string('item');
            $table->string('customer')->index();
            $table->string('model');
            $table->text('label')->nullable();
            $table->string('ref');
            $table->string('thk');
            $table->date('date')->nullable();
            $table->string('rev', 100)->nullable();
            $table->string('stencil_no')->index();
            $table->string('side', 20)->nullable();
            $table->string('result', 20)->nullable()->index(); // MATCH / MISMATCH, kosong = belum diverifikasi
            $table->text('discrepancy')->nullable();
            $table->date('verification_date')->nullable();
            $table->string('verify_by')->nullable();
            $table->string('acknowledge_by')->nullable();
            $table->string('remark', 50)->default('RUNNING')->index();
            $table->string('remark_other')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stencils');
    }
};
