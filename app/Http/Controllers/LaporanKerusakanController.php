<?php

namespace App\Http\Controllers;

use App\Models\Komputer;
use App\Models\LaporanKerusakan;
use Illuminate\Http\Request;

class LaporanKerusakanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $laporanQuery = LaporanKerusakan::with('komputer');

        // Pencarian laporan kerusakan
        if ($search) {
            $laporanQuery->where(function ($query) use ($search) {
                $query->where('nama_pelapor', 'like', "%{$search}%")
                    ->orWhere('deskripsi_kerusakan', 'like', "%{$search}%")
                    ->orWhereHas('komputer', function ($komputerQuery) use ($search) {
                        $komputerQuery->where('kode_komputer', 'like', "%{$search}%")
                            ->orWhere('nama_komputer', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status laporan
        if (in_array($status, ['menunggu', 'diproses', 'selesai', 'ditolak'])) {
            $laporanQuery->where('status', $status);
        }

        $laporans = $laporanQuery->latest()->get();

        return view('laporan.index', compact('laporans', 'search', 'status'));
    }

    public function create()
    {
        $komputers = Komputer::orderBy('nama_komputer')->get();

        return view('laporan.create', compact('komputers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'komputer_id' => 'required|exists:komputers,id',
            'nama_pelapor' => 'required|string|max:255',
            'kontak_pelapor' => 'nullable|string|max:255',
            'tanggal_lapor' => 'required|date',
            'deskripsi_kerusakan' => 'required|string',
            'tingkat_kerusakan' => 'required|in:ringan,sedang,berat',
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan_petugas' => 'nullable|string',
        ]);

        LaporanKerusakan::create($validated);

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan kerusakan berhasil ditambahkan.');
    }

    public function show(LaporanKerusakan $laporan)
    {
        $laporan->load('komputer');

        return view('laporan.show', compact('laporan'));
    }

    public function edit(LaporanKerusakan $laporan)
    {
        $komputers = Komputer::orderBy('nama_komputer')->get();

        return view('laporan.edit', compact('laporan', 'komputers'));
    }

    public function update(Request $request, LaporanKerusakan $laporan)
    {
        $validated = $request->validate([
            'komputer_id' => 'required|exists:komputers,id',
            'nama_pelapor' => 'required|string|max:255',
            'kontak_pelapor' => 'nullable|string|max:255',
            'tanggal_lapor' => 'required|date',
            'deskripsi_kerusakan' => 'required|string',
            'tingkat_kerusakan' => 'required|in:ringan,sedang,berat',
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'catatan_petugas' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan kerusakan berhasil diperbarui.');
    }

    public function destroy(LaporanKerusakan $laporan)
    {
        if ($laporan->pemeliharaans()->exists()) {
            return redirect()
                ->route('laporan.index')
                ->with('error', 'Laporan tidak dapat dihapus karena sudah terhubung dengan riwayat pemeliharaan.');
        }

        $laporan->delete();

        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan kerusakan berhasil dihapus.');
    }
}
