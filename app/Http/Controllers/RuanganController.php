<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $ruanganQuery = Ruangan::withCount('komputers');

        if ($search) {
            $ruanganQuery->where(function ($query) use ($search) {
                $query->where('kode_ruangan', 'like', "%{$search}%")
                    ->orWhere('nama_ruangan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $ruangans = $ruanganQuery->latest()->get();

        return view('ruangan.index', compact('ruangans', 'search'));
    }

    public function create()
    {
        return view('ruangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_ruangan' => 'required|string|max:255|unique:ruangans,kode_ruangan',
            'nama_ruangan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'kapasitas' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        Ruangan::create($validated);

        return redirect()
            ->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    public function show(Ruangan $ruangan)
    {
        $ruangan->load('komputers');

        return view('ruangan.show', compact('ruangan'));
    }

    public function edit(Ruangan $ruangan)
    {
        return view('ruangan.edit', compact('ruangan'));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'kode_ruangan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ruangans', 'kode_ruangan')->ignore($ruangan->id),
            ],
            'nama_ruangan' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'kapasitas' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $ruangan->update($validated);

        return redirect()
            ->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan)
    {
        if ($ruangan->komputers()->exists()) {
            return redirect()
                ->route('ruangan.index')
                ->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki komputer.');
        }

        $ruangan->delete();

        return redirect()
            ->route('ruangan.index')
            ->with('success', 'Data ruangan berhasil dihapus.');
    }
}
