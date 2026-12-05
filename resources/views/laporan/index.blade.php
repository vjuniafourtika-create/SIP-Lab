@extends('layouts.app')

@section('title', 'Laporan Kerusakan - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Laporan Kerusakan</h2>
            <p class="text-muted mb-0">
                Kelola laporan kerusakan komputer laboratorium.
            </p>
        </div>

        <a href="{{ route('laporan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Laporan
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
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label for="search" class="form-label fw-semibold">
                            Cari Laporan
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Nama pelapor, kode, nama komputer, atau kerusakan..."
                            value="{{ $search ?? '' }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label fw-semibold">
                            Filter Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>

                            <option value="menunggu"
                                {{ ($status ?? '') == 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="diproses"
                                {{ ($status ?? '') == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>

                            <option value="selesai"
                                {{ ($status ?? '') == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                            <option value="ditolak"
                                {{ ($status ?? '') == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Laporan --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Lapor</th>
                            <th>Kode Komputer</th>
                            <th>Nama Komputer</th>
                            <th>Pelapor</th>
                            <th>Tingkat Kerusakan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($laporans as $laporan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $laporan->tanggal_lapor->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $laporan->komputer->kode_komputer ?? '-' }}
                                </td>

                                <td>
                                    {{ $laporan->komputer->nama_komputer ?? '-' }}
                                </td>

                                <td>{{ $laporan->nama_pelapor }}</td>

                                <td>
                                    @if($laporan->tingkat_kerusakan == 'ringan')
                                        <span class="badge bg-success">Ringan</span>
                                    @elseif($laporan->tingkat_kerusakan == 'sedang')
                                        <span class="badge bg-warning text-dark">Sedang</span>
                                    @else
                                        <span class="badge bg-danger">Berat</span>
                                    @endif
                                </td>

                                <td>
                                    @if($laporan->status == 'menunggu')
                                        <span class="badge bg-secondary">Menunggu</span>
                                    @elseif($laporan->status == 'diproses')
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif($laporan->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('laporan.show', $laporan->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            Detail
                                        </a>

                                        <a href="{{ route('laporan.edit', $laporan->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('laporan.destroy', $laporan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                    @if(!empty($search) || !empty($status))
                                        Data laporan tidak ditemukan.
                                        <br>
                                        Silakan ubah pencarian atau filter status.
                                    @else
                                        Belum ada laporan kerusakan.
                                        <br>
                                        Silakan klik tombol Tambah Laporan.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-muted small mt-3">
                Total laporan:
                <strong>{{ $laporans->count() }}</strong>
            </div>

        </div>
    </div>

</div>
@endsection
