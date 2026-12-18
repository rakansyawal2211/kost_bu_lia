<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Pembayaran;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_wa' => 'required|string|max:20',
            'kamar' => 'required|string',
            'tanggal_masuk' => 'required|date|after_or_equal:today',
            'pesan' => 'nullable|string',
        ]);

        $harga = str_contains($validated['kamar'], '1.600.000') ? 1600000 : 1400000;

        Booking::create([
            'user_id' => Auth::id(),
            'nama' => $validated['nama'],
            'nomor_wa' => $validated['nomor_wa'],
            'kamar' => $validated['kamar'],
            'harga' => $harga,
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'pesan' => $validated['pesan'] ?? null,
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('home')
            ->with('success', 'Booking berhasil dikirim! Silakan tunggu konfirmasi dari pengelola kost.');
    }

    public function terima(Booking $booking)
    {
        $booking->update(['status' => 'Diterima']);
        return back()->with('success', 'Booking berhasil diterima. Penyewa kini dapat melanjutkan pembayaran.');
    }

    public function tolak(Booking $booking)
    {
        $booking->update(['status' => 'Ditolak']);
        return back()->with('success', 'Booking berhasil ditolak.');
    }

    public function reset()
    {
        Booking::truncate();
        return back()->with('success', 'Seluruh daftar booking kamar berhasil di-reset.');
    }

    public function bayar(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'metode_bayar' => 'required|in:Bank,QRIS',
        ]);

        $booking->update([
            'status' => 'Lunas',
            'metode_bayar' => $validated['metode_bayar'],
        ]);

        $tanggal = Carbon::parse($booking->tanggal_masuk);
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periode = $bulanIndo[(int) $tanggal->format('n')] . ' ' . $tanggal->format('Y');

        Pembayaran::create([
            'booking_id' => $booking->id,
            'nama_penyewa' => $booking->nama,
            'kamar' => $booking->kamar . ' (' . $validated['metode_bayar'] . ')',
            'periode' => $periode,
            'tahun' => (int) $tanggal->format('Y'),
            'bulan' => (int) $tanggal->format('n'),
            'jumlah' => $booking->harga,
            'status' => 'Lunas',
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Data pembayaran otomatis masuk ke Dashboard Admin.');
    }
}
