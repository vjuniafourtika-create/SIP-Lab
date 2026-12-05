@extends('layouts.app')

@section('title', 'Data Komputer - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Komputer</h2>
            <p class="text-muted mb-0">
                Kelola inventaris komputer di laboratorium.
            </p>
        </div>

        <a href="{{ route('komputer.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Komputer
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pencarian dan Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('komputer.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label for="search" class="form-label fw-semibold">
                            Cari Komputer
                        </label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Kode, nama, processor, atau ruangan..."
                            value="{{ $search ?? '' }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">
                            Filter Status
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="baik" {{ ($status ?? '') == 'baik' ? 'selected' : '' }}>
                                Baik
                            </option>
                            <option value="rusak" {{ ($status ?? '') == 'rusak' ? 'selected' : '' }}>
                                Rusak
                            </option>
                            <option value="dalam_perbaikan" {{ ($status ?? '') == 'dalam_perbaikan' ? 'selected' : '' }}>
                                Dalam Perbaikan
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('komputer.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data Komputer --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Komputer</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Kode Komputer</th>
                            <th>Nama Komputer</th>
                            <th>Processor</th>
                            <th>RAM</th>
                            <th>Ruangan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($komputers as $komputer)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>{{ $komputer->kode_komputer }}</strong>
                                </td>

                                <td>{{ $komputer->nama_komputer }}</td>

                                <td>{{ $komputer->processor ?? '-' }}</td>

                                <td>{{ $komputer->ram ?? '-' }}</td>

                                <td>
                                    {{ $komputer->ruangan->nama_ruangan ?? '-' }}
                                </td>

                                <td>
                                    @if($komputer->status == 'baik')
                                        <span class="badge bg-success">Baik</span>
                                    @elseif($komputer->status == 'rusak')
                                        <span class="badge bg-danger">Rusak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Dalam Perbaikan
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('komputer.show', $komputer->id) }}"
                                           class="btn btn-sm btn-info text-white"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('komputer.edit', $komputer->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('komputer.destroy', $komputer->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus data komputer ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                    @if(!empty($search) || !empty($status))
                                        Data komputer tidak ditemukan.
                                        <br>
                                        Silakan ubah pencarian atau filter status.
                                    @else
                                        Belum ada data komputer.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <span class="text-muted">
                    Menampilkan {{ $komputers->count() }} data komputer
                </span>
            </div>

        </div>
    </div>

</div>
@endsection
