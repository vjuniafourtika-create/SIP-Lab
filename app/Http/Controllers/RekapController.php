<?php

namespace App\Http\Controllers;

use App\Models\Komputer;
use App\Models\LaporanKerusakan;
use App\Models\Pemeliharaan;

class RekapController extends Controller
{
    public function index()
    {
        // Rekap data komputer
        $jumlahKomputer = Komputer::count();

        $komputerBaik = Komputer::where('status', 'baik')->count();

        $komputerRusak = Komputer::where('status', 'rusak')->count();

        $komputerDalamPerbaikan = Komputer::where('status', 'dalam_perbaikan')->count();


        // Rekap laporan kerusakan
        $jumlahLaporan = LaporanKerusakan::count();

        $laporanMenunggu = LaporanKerusakan::where('status', 'menunggu')->count();

        $laporanDiproses = LaporanKerusakan::where('status', 'diproses')->count();

        $laporanSelesai = LaporanKerusakan::where('status', 'selesai')->count();

        $laporanDitolak = LaporanKerusakan::where('status', 'ditolak')->count();


        // Rekap pemeliharaan
        $jumlahPemeliharaan = Pemeliharaan::count();

        $pemeliharaanSelesai = Pemeliharaan::where('hasil', 'selesai')->count();

        $pemeliharaanBelumSelesai = Pemeliharaan::where('hasil', 'belum_selesai')->count();

        $totalBiaya = Pemeliharaan::sum('biaya');


        // Riwayat pemeliharaan
        $riwayatPemeliharaan = Pemeliharaan::with(['komputer', 'laporanKerusakan'])
            ->latest('tanggal_pemeliharaan')
            ->get();


        return view('rekap.index', compact(
            'jumlahKomputer',
            'komputerBaik',
            'komputerRusak',
            'komputerDalamPerbaikan',
            'jumlahLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai',
            'laporanDitolak',
            'jumlahPemeliharaan',
            'pemeliharaanSelesai',
            'pemeliharaanBelumSelesai',
            'totalBiaya',
            'riwayatPemeliharaan'
        ));
    }
}
