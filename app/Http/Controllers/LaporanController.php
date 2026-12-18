<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LaporanKerusakan;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = LaporanKerusakan::latest()->get();
        $totalLaporan = $laporans->count();
        $totalBaru = $laporans->where('status', 'Baru')->count();
        $totalSelesai = $laporans->where('status', 'Selesai')->count();

        return view('home.laporan', compact('laporans', 'totalLaporan', 'totalBaru', 'totalSelesai'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kamar' => 'required|string|max:50',
            'jenis' => 'required|string|max:100',
            'keterangan' => 'required|string',
        ]);

        LaporanKerusakan::create([
            'user_id' => Auth::id(),
            'nama' => $validated['nama'],
            'kamar' => $validated['kamar'],
            'jenis' => $validated['jenis'],
            'keterangan' => $validated['keterangan'],
            'status' => 'Baru',
        ]);

        return back()->with('success', 'Laporan kerusakan berhasil dikirim ke pengelola!');
    }

    public function ubahStatus(LaporanKerusakan $laporan)
    {
        $urutan = ['Baru' => 'Diproses', 'Diproses' => 'Selesai', 'Selesai' => 'Baru'];
        $nextStatus = $urutan[$laporan->status] ?? 'Baru';
        $laporan->update(['status' => $nextStatus]);

        return back()->with('success', 'Status laporan diperbarui menjadi ' . $nextStatus . '.');
    }

    public function destroy(LaporanKerusakan $laporan)
    {
        $laporan->delete();
        return back()->with('success', 'Laporan kerusakan berhasil dihapus.');
    }
}
