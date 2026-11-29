<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id('idPenyewaan');
            $table->string('nik', 16);
            $table->string('noKamar', 10);
            // null selama pengajuan belum dikonfirmasi pemilik
            $table->unsignedBigInteger('idPemilik')->nullable();
            $table->date('tanggalSewa');
            $table->date('tanggalMasuk');
            $table->unsignedTinyInteger('lamaSewa'); // dalam bulan
            $table->date('tanggalKeluar');
            $table->decimal('totalBiaya', 12, 2);
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'ditolak', 'selesai'])->default('menunggu');
            $table->timestamps();

            $table->foreign('nik')->references('nik')->on('penyewa')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('noKamar')->references('noKamar')->on('kamar')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('idPemilik')->references('idPemilik')->on('pemilik')
                ->cascadeOnUpdate()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
