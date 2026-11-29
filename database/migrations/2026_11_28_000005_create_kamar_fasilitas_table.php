<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tabel penghubung relasi M:N antara kamar dan fasilitas
    public function up(): void
    {
        Schema::create('kamar_fasilitas', function (Blueprint $table) {
            $table->string('noKamar', 10);
            $table->string('kodeFasilitas', 10);
            $table->primary(['noKamar', 'kodeFasilitas']);

            $table->foreign('noKamar')->references('noKamar')->on('kamar')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('kodeFasilitas')->references('kodeFasilitas')->on('fasilitas')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar_fasilitas');
    }
};
