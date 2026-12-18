<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\LaporanKerusakan;
use App\Models\Pembayaran;
use App\Models\Kamar;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $role = Auth::user()->role;
        $bookings = Booking::latest()->get();
        $laporans = LaporanKerusakan::latest()->get();
        $kamars = Kamar::orderBy('nomor_kamar')->get();

        $statLaporanBaru = $laporans->where('status', 'Baru')->count();
        $kamarTersedia = $kamars->where('status', 'Tersedia')->count();
        $kamarTerisi = $kamars->where('status', 'Terisi')->count();

        $pembayarans = collect();
        $totalPemasukan = 0;
        $tahunAktif = (int) ($request->get('tahun', date('Y')));
        $daftarTahun = [(int) date('Y')];
        $rekapBulanan = [];
        $rekapTahunan = [];
        $totalTahunAktif = 0;
        $countTahunAktif = 0;
        $rataBulanan = 0;

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        if ($role === 'pemilik') {
            $pembayarans = Pembayaran::latest()->get();
            $lunas = $pembayarans->where('status', 'Lunas');
            $totalPemasukan = $lunas->sum('jumlah');

            $tahunDariDb = $pembayarans->pluck('tahun')->unique()->toArray();
            $daftarTahun = array_unique(array_merge($daftarTahun, $tahunDariDb));
            rsort($daftarTahun);

            for ($b = 1; $b <= 12; $b++) {
                $items = $lunas->where('tahun', $tahunAktif)->where('bulan', $b);
                $rekapBulanan[$b] = [
                    'nama' => $namaBulan[$b],
                    'count' => $items->count(),
                    'total' => $items->sum('jumlah'),
                ];
            }

            foreach ($daftarTahun as $thn) {
                $items = $lunas->where('tahun', $thn);
                $rekapTahunan[$thn] = [
                    'count' => $items->count(),
                    'total' => $items->sum('jumlah'),
                ];
            }

            $totalTahunAktif = $rekapTahunan[$tahunAktif]['total'] ?? 0;
            $countTahunAktif = $rekapTahunan[$tahunAktif]['count'] ?? 0;
            $bulanAda = collect($rekapBulanan)->where('total', '>', 0)->count();
            $rataBulanan = $bulanAda > 0 ? round($totalTahunAktif / $bulanAda) : 0;
        }

        return view('admin.dashboard', compact(
            'role', 'bookings', 'laporans', 'kamars',
            'statLaporanBaru', 'kamarTersedia', 'kamarTerisi',
            'pembayarans', 'totalPemasukan', 'tahunAktif', 'daftarTahun',
            'rekapBulanan', 'rekapTahunan', 'totalTahunAktif', 'countTahunAktif', 'rataBulanan'
        ));
    }
}
