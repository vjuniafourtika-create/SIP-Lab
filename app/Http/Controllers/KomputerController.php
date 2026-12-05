<?php

namespace App\Http\Controllers;

use App\Models\Komputer;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KomputerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $komputerQuery = Komputer::with('ruangan');

        // Pencarian komputer
        if ($search) {
            $komputerQuery->where(function ($query) use ($search) {
                $query->where('kode_komputer', 'like', "%{$search}%")
                    ->orWhere('nama_komputer', 'like', "%{$search}%")
                    ->orWhere('processor', 'like', "%{$search}%")
                    ->orWhereHas('ruangan', function ($ruanganQuery) use ($search) {
                        $ruanganQuery->where('nama_ruangan', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status komputer
        if (in_array($status, ['baik', 'rusak', 'dalam_perbaikan'])) {
            $komputerQuery->where('status', $status);
        }

        $komputers = $komputerQuery->latest()->get();

        return view('komputer.index', compact('komputers', 'search', 'status'));
    }

    public function create()
    {
        $ruangans = Ruangan::where('status', 'aktif')
            ->orderBy('nama_ruangan')
            ->get();

        return view('komputer.create', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_komputer' => 'required|string|max:255|unique:komputers,kode_komputer',
            'nama_komputer' => 'required|string|max:255',
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'penyimpanan' => 'nullable|string|max:255',
            'ruangan_id' => 'required|exists:ruangans,id',
            'status' => 'required|in:baik,rusak,dalam_perbaikan',
            'keterangan' => 'nullable|string',
        ]);

        Komputer::create($validated);

        return redirect()
            ->route('komputer.index')
            ->with('success', 'Data komputer berhasil ditambahkan.');
    }

    public function show(Komputer $komputer)
    {
        $komputer->load([
            'ruangan',
            'laporanKerusakans',
            'pemeliharaans'
        ]);

        return view('komputer.show', compact('komputer'));
    }

    public function edit(Komputer $komputer)
    {
        $ruangans = Ruangan::orderBy('nama_ruangan')->get();

        return view('komputer.edit', compact('komputer', 'ruangans'));
    }

    public function update(Request $request, Komputer $komputer)
    {
        $validated = $request->validate([
            'kode_komputer' => [
                'required',
                'string',
                'max:255',
                Rule::unique('komputers', 'kode_komputer')->ignore($komputer->id),
            ],
            'nama_komputer' => 'required|string|max:255',
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'penyimpanan' => 'nullable|string|max:255',
            'ruangan_id' => 'required|exists:ruangans,id',
            'status' => 'required|in:baik,rusak,dalam_perbaikan',
            'keterangan' => 'nullable|string',
        ]);

        $komputer->update($validated);

        return redirect()
            ->route('komputer.index')
            ->with('success', 'Data komputer berhasil diperbarui.');
    }

    public function destroy(Komputer $komputer)
    {
        if (
            $komputer->laporanKerusakans()->exists() ||
            $komputer->pemeliharaans()->exists()
        ) {
            return redirect()
                ->route('komputer.index')
                ->with('error', 'Komputer tidak dapat dihapus karena memiliki riwayat laporan atau pemeliharaan.');
        }

        $komputer->delete();

        return redirect()
            ->route('komputer.index')
            ->with('success', 'Data komputer berhasil dihapus.');
    }
}
