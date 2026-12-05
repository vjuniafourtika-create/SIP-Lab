@extends('layouts.app')

@section('title', 'Data Ruangan - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Ruangan</h2>
            <p class="text-muted mb-0">
                Kelola data ruangan laboratorium komputer.
            </p>
        </div>

        <a href="{{ route('ruangan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Ruangan
        </a>
    </div>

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

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            {{-- Form Pencarian --}}
            <form action="{{ route('ruangan.index') }}" method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-search text-primary"></i>
                            </span>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Cari kode, nama, atau lokasi ruangan..."
                                value="{{ $search ?? '' }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('ruangan.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Kode Ruangan</th>
                            <th>Nama Ruangan</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Jumlah Komputer</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ruangans as $ruangan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $ruangan->kode_ruangan }}
                                </td>

                                <td>{{ $ruangan->nama_ruangan }}</td>

                                <td>{{ $ruangan->lokasi ?? '-' }}</td>

                                <td>{{ $ruangan->kapasitas }} orang</td>

                                <td>{{ $ruangan->komputers_count }}</td>

                                <td>
                                    @if($ruangan->status == 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('ruangan.show', $ruangan->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            Detail
                                        </a>

                                        <a href="{{ route('ruangan.edit', $ruangan->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('ruangan.destroy', $ruangan->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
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
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                    @if(!empty($search))
                                        Data ruangan dengan kata kunci
                                        <strong>{{ $search }}</strong>
                                        tidak ditemukan.
                                    @else
                                        Belum ada data ruangan.
                                        <br>
                                        Silakan klik tombol Tambah Ruangan.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-muted small mt-3">
                Total ruangan ditemukan:
                <strong>{{ $ruangans->count() }}</strong>
            </div>

        </div>
    </div>
</div>
@endsection
