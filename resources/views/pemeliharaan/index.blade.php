@extends('layouts.app')

@section('title', 'Data Pemeliharaan - SIP-Lab')

@section('content')

<style>
    .pemeliharaan-page {
        min-height: 100vh;
        padding: 35px 20px;
        background: linear-gradient(135deg, #eaf2ff, #f5f8ff);
    }

    .pemeliharaan-card {
        background: white;
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(30, 80, 140, 0.10);
    }

    .pemeliharaan-title {
        color: #164b8c;
        font-weight: 700;
    }

    .table thead th {
        background: #164b8c;
        color: white;
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }

    .btn-primary {
        background: linear-gradient(135deg, #164b8c, #287bc1);
        border: none;
        border-radius: 8px;
    }
</style>

<div class="pemeliharaan-page">
    <div class="pemeliharaan-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h3 class="pemeliharaan-title">Data Pemeliharaan Komputer</h3>
                <p class="text-muted mb-0">
                    Daftar kegiatan perawatan dan perbaikan komputer laboratorium.
                </p>
            </div>

            <a href="{{ route('pemeliharaan.create') }}"
               class="btn btn-primary px-3 py-2">
                + Tambah Pemeliharaan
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
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body">
                <form action="{{ route('pemeliharaan.index') }}" method="GET">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-4">
                            <label for="search" class="form-label fw-semibold">
                                Cari Pemeliharaan
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="search"
                                class="form-control"
                                placeholder="Kode, nama komputer, petugas..."
                                value="{{ $search ?? '' }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <label for="jenis" class="form-label fw-semibold">
                                Jenis Pemeliharaan
                            </label>

                            <select name="jenis" id="jenis" class="form-select">
                                <option value="">Semua Jenis</option>

                                <option value="perawatan"
                                    {{ ($jenis ?? '') == 'perawatan' ? 'selected' : '' }}>
                                    Perawatan
                                </option>

                                <option value="perbaikan"
                                    {{ ($jenis ?? '') == 'perbaikan' ? 'selected' : '' }}>
                                    Perbaikan
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="hasil" class="form-label fw-semibold">
                                Hasil Pemeliharaan
                            </label>

                            <select name="hasil" id="hasil" class="form-select">
                                <option value="">Semua Hasil</option>

                                <option value="selesai"
                                    {{ ($hasil ?? '') == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                                <option value="belum_selesai"
                                    {{ ($hasil ?? '') == 'belum_selesai' ? 'selected' : '' }}>
                                    Belum Selesai
                                </option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="bi bi-search"></i>
                                Cari
                            </button>

                            <a href="{{ route('pemeliharaan.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Data Pemeliharaan --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Komputer</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Petugas</th>
                        <th>Biaya</th>
                        <th>Hasil</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pemeliharaans as $pemeliharaan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $pemeliharaan->komputer->kode_komputer ?? '-' }}
                                <br>
                                <small>
                                    {{ $pemeliharaan->komputer->nama_komputer ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $pemeliharaan->tanggal_pemeliharaan->format('d-m-Y') }}
                            </td>

                            <td>
                                @if($pemeliharaan->jenis_pemeliharaan == 'perawatan')
                                    <span class="badge bg-info text-dark">Perawatan</span>
                                @else
                                    <span class="badge bg-primary">Perbaikan</span>
                                @endif
                            </td>

                            <td>{{ $pemeliharaan->nama_petugas }}</td>

                            <td>
                                Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($pemeliharaan->hasil == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Belum Selesai
                                    </span>
                                @endif
                            </td>

                            <td class="text-nowrap">
                                <a href="{{ route('pemeliharaan.show', $pemeliharaan->id) }}"
                                   class="btn btn-info btn-sm text-white">
                                    Detail
                                </a>

                                <a href="{{ route('pemeliharaan.edit', $pemeliharaan->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('pemeliharaan.destroy', $pemeliharaan->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data pemeliharaan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                @if(!empty($search) || !empty($jenis) || !empty($hasil))
                                    Data pemeliharaan tidak ditemukan.
                                    <br>
                                    Silakan ubah pencarian atau filter.
                                @else
                                    Belum ada data pemeliharaan komputer.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-3">
            Total pemeliharaan:
            <strong>{{ $pemeliharaans->count() }}</strong>
        </div>

    </div>
</div>

@endsection
