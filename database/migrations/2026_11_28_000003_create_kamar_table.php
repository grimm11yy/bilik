<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->string('noKamar', 10)->primary();
            $table->string('tipeKamar', 50);
            $table->decimal('hargaPerBulan', 12, 2);
            $table->enum('statusKamar', ['tersedia', 'terisi'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
