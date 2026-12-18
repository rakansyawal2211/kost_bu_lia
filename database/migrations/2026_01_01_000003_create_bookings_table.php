<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama');
            $table->string('nomor_wa');
            $table->string('kamar');
            $table->unsignedInteger('harga')->default(1400000);
            $table->date('tanggal_masuk');
            $table->text('pesan')->nullable();
            $table->enum('status', ['Menunggu Konfirmasi', 'Diterima', 'Lunas', 'Ditolak'])->default('Menunggu Konfirmasi');
            $table->string('metode_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
