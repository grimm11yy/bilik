<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('idPembayaran');
            $table->unsignedBigInteger('idPenyewaan');
            $table->date('tanggalBayar');
            $table->string('periodeBulan', 7); // format YYYY-MM
            $table->decimal('jumlahBayar', 12, 2);
            $table->enum('metodeBayar', ['tunai', 'transfer']);
            $table->enum('status', ['lunas', 'belum lunas'])->default('lunas');
            $table->timestamps();

            $table->unique(['idPenyewaan', 'periodeBulan']);
            $table->foreign('idPenyewaan')->references('idPenyewaan')->on('penyewaan')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
