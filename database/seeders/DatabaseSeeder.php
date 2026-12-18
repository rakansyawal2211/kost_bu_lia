<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Booking;
use App\Models\Pembayaran;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Pemilik & Penjaga (sesuai admin.js)
        User::updateOrCreate(
            ['username' => 'pemilik'],
            [
                'name' => 'Pemilik Kost Ibu Lia',
                'password' => Hash::make('pemilik123'),
                'role' => 'pemilik',
            ]
        );

        User::updateOrCreate(
            ['username' => 'penjaga'],
            [
                'name' => 'Penjaga Kost Ibu Lia',
                'password' => Hash::make('penjaga123'),
                'role' => 'penjaga',
            ]
        );

        // Akun User contoh (sesuai script.js)
        $budi = User::updateOrCreate(
            ['username' => 'budi'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('12345'),
                'role' => 'user',
            ]
        );

        // Data Kamar awal
        $kamars = [
            ['nomor_kamar' => 'Kamar 01', 'tipe' => 'Standard', 'harga' => 1400000, 'fasilitas' => 'Kasur, Lemari, Meja belajar, WiFi, AC, Free Laundry, Kamar Mandi dalam', 'status' => 'Tersedia'],
            ['nomor_kamar' => 'Kamar 02', 'tipe' => 'Premium', 'harga' => 1600000, 'fasilitas' => 'Kasur, Lemari, Meja belajar, WiFi, AC, Water Heater, Free Laundry, Kamar Mandi dalam', 'status' => 'Terisi'],
            ['nomor_kamar' => 'Kamar 03', 'tipe' => 'Standard', 'harga' => 1400000, 'fasilitas' => 'Kasur, Lemari, Meja belajar, WiFi, AC, Free Laundry, Kamar Mandi dalam', 'status' => 'Tersedia'],
            ['nomor_kamar' => 'Kamar 04', 'tipe' => 'Premium', 'harga' => 1600000, 'fasilitas' => 'Kasur, Lemari, Meja belajar, WiFi, AC, Water Heater, Free Laundry, Kamar Mandi dalam', 'status' => 'Tersedia'],
        ];

        foreach ($kamars as $k) {
            Kamar::firstOrCreate(['nomor_kamar' => $k['nomor_kamar']], $k);
        }

        // Data Booking & Pembayaran awal
        if (Booking::count() === 0) {
            Booking::create([
                'user_id' => $budi->id,
                'nama' => 'Budi Santoso',
                'nomor_wa' => '081234567890',
                'kamar' => 'Kamar Standard - Rp1.400.000/bulan',
                'harga' => 1400000,
                'tanggal_masuk' => '2026-10-01',
                'pesan' => 'Booking awal dari seeder',
                'status' => 'Menunggu Konfirmasi',
            ]);
        }

        if (Pembayaran::count() === 0) {
            Pembayaran::create([
                'nama_penyewa' => 'Budi Santoso',
                'kamar' => 'Kamar 05',
                'periode' => 'Oktober 2026',
                'tahun' => 2026,
                'bulan' => 10,
                'jumlah' => 1400000,
                'status' => 'Lunas',
            ]);
        }
    }
}
