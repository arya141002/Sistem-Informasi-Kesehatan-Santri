<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('izin_id')->constrained('izin_kesehatans')->cascadeOnDelete();
            $table->string('nomor_surat', 50)->nullable();
            $table->string('nama_faskes', 100)->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_rekomendasis');
    }
};
