<?php

namespace App\Http\Controllers;

use App\Models\Komputer;
use App\Models\LaporanKerusakan;
use App\Models\Pemeliharaan;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenis = $request->input('jenis');
        $hasil = $request->input('hasil');

        $pemeliharaanQuery = Pemeliharaan::with([
            'komputer',
            'laporanKerusakan'
        ]);

        // Pencarian data pemeliharaan
        if ($search) {
            $pemeliharaanQuery->where(function ($query) use ($search) {
                $query->where('nama_petugas', 'like', "%{$search}%")
                    ->orWhere('deskripsi_tindakan', 'like', "%{$search}%")
                    ->orWhereHas('komputer', function ($komputerQuery) use ($search) {
                        $komputerQuery->where('kode_komputer', 'like', "%{$search}%")
                            ->orWhere('nama_komputer', 'like', "%{$search}%");
                    });
            });
        }

        // Filter jenis pemeliharaan
        if (in_array($jenis, ['perawatan', 'perbaikan'])) {
            $pemeliharaanQuery->where('jenis_pemeliharaan', $jenis);
        }

        // Filter hasil pemeliharaan
        if (in_array($hasil, ['selesai', 'belum_selesai'])) {
            $pemeliharaanQuery->where('hasil', $hasil);
        }

        $pemeliharaans = $pemeliharaanQuery->latest()->get();

        return view('pemeliharaan.index', compact(
            'pemeliharaans',
            'search',
            'jenis',
            'hasil'
        ));
    }

    public function create()
    {
        $komputers = Komputer::orderBy('nama_komputer')->get();

        $laporans = LaporanKerusakan::whereIn('status', [
            'menunggu',
            'diproses'
        ])->latest()->get();

        return view('pemeliharaan.create', compact(
            'komputers',
            'laporans'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'komputer_id' => 'required|exists:komputers,id',
            'laporan_kerusakan_id' => 'nullable|exists:laporan_kerusakans,id',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan' => 'required|in:perawatan,perbaikan',
            'deskripsi_tindakan' => 'required|string',
            'nama_petugas' => 'required|string|max:255',
            'biaya' => 'required|numeric|min:0',
            'hasil' => 'required|in:selesai,belum_selesai',
            'catatan' => 'nullable|string',
        ]);

        Pemeliharaan::create($validated);

        return redirect()
            ->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil ditambahkan.');
    }

    public function show(Pemeliharaan $pemeliharaan)
    {
        $pemeliharaan->load([
            'komputer',
            'laporanKerusakan'
        ]);

        return view('pemeliharaan.show', compact('pemeliharaan'));
    }

    public function edit(Pemeliharaan $pemeliharaan)
    {
        $komputers = Komputer::orderBy('nama_komputer')->get();
        $laporans = LaporanKerusakan::latest()->get();

        return view('pemeliharaan.edit', compact(
            'pemeliharaan',
            'komputers',
            'laporans'
        ));
    }

    public function update(Request $request, Pemeliharaan $pemeliharaan)
    {
        $validated = $request->validate([
            'komputer_id' => 'required|exists:komputers,id',
            'laporan_kerusakan_id' => 'nullable|exists:laporan_kerusakans,id',
            'tanggal_pemeliharaan' => 'required|date',
            'jenis_pemeliharaan' => 'required|in:perawatan,perbaikan',
            'deskripsi_tindakan' => 'required|string',
            'nama_petugas' => 'required|string|max:255',
            'biaya' => 'required|numeric|min:0',
            'hasil' => 'required|in:selesai,belum_selesai',
            'catatan' => 'nullable|string',
        ]);

        $pemeliharaan->update($validated);

        return redirect()
            ->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil diperbarui.');
    }

    public function destroy(Pemeliharaan $pemeliharaan)
    {
        $pemeliharaan->delete();

        return redirect()
            ->route('pemeliharaan.index')
            ->with('success', 'Data pemeliharaan berhasil dihapus.');
    }
}
