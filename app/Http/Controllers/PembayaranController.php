<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:100',
            'kamar' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'periode' => 'required|string|max:50',
            'status' => 'required|in:Lunas,Belum Bayar',
        ]);

        $tahun = date('Y');
        if (preg_match('/(20\d{2})/', $validated['periode'], $m)) {
            $tahun = (int) $m[1];
        }

        $bulanMap = [
            'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
            'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
            'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
        ];
        $bulan = (int) date('n');
        $lower = strtolower($validated['periode']);
        foreach ($bulanMap as $nama => $num) {
            if (str_contains($lower, $nama)) {
                $bulan = $num;
                break;
            }
        }

        Pembayaran::create([
            'nama_penyewa' => $validated['nama_penyewa'],
            'kamar' => $validated['kamar'],
            'periode' => $validated['periode'],
            'tahun' => $tahun,
            'bulan' => $bulan,
            'jumlah' => $validated['jumlah'],
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Data pembayaran berhasil disimpan!');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
