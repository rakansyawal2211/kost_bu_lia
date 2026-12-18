<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('nama_penyewa');
            $table->string('kamar');
            $table->string('periode'); // Contoh: Oktober 2026
            $table->unsignedInteger('tahun')->default(2026);
            $table->unsignedTinyInteger('bulan')->default(1);
            $table->unsignedInteger('jumlah');
            $table->enum('status', ['Lunas', 'Belum Bayar'])->default('Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
