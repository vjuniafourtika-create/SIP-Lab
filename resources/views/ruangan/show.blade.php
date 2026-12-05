@extends('layouts.app')

@section('title', 'Detail Ruangan - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detail Ruangan</h2>
            <p class="text-muted mb-0">
                Informasi lengkap ruangan laboratorium komputer.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('ruangan.index') }}" class="btn btn-light border">
                Kembali
            </a>

            <a href="{{ route('ruangan.edit', $ruangan->id) }}" class="btn btn-primary">
                Edit Ruangan
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Informasi Ruangan</h5>

                @if($ruangan->status == 'aktif')
                    <span class="badge bg-success px-3 py-2">Aktif</span>
                @else
                    <span class="badge bg-secondary px-3 py-2">Tidak Aktif</span>
                @endif
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">Kode Ruangan</small>
                    <h6 class="fw-bold mt-1">{{ $ruangan->kode_ruangan }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nama Ruangan</small>
                    <h6 class="fw-bold mt-1">{{ $ruangan->nama_ruangan }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Lokasi</small>
                    <h6 class="fw-bold mt-1">{{ $ruangan->lokasi ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Kapasitas</small>
                    <h6 class="fw-bold mt-1">{{ $ruangan->kapasitas }} orang</h6>
                </div>

                <div class="col-12">
                    <small class="text-muted">Keterangan</small>
                    <p class="mt-1 mb-0">
                        {{ $ruangan->keterangan ?? 'Tidak ada keterangan.' }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Daftar Komputer dalam Ruangan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Kode Komputer</th>
                            <th>Nama Komputer</th>
                            <th>Processor</th>
                            <th>RAM</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ruangan->komputers as $komputer)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $komputer->kode_komputer }}</td>
                                <td>{{ $komputer->nama_komputer }}</td>
                                <td>{{ $komputer->processor ?? '-' }}</td>
                                <td>{{ $komputer->ram ?? '-' }}</td>
                                <td>
                                    @if($komputer->status == 'baik')
                                        <span class="badge bg-success">Baik</span>
                                    @elseif($komputer->status == 'rusak')
                                        <span class="badge bg-danger">Rusak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Dalam Perbaikan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada komputer yang terdaftar di ruangan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-muted small">
                Jumlah komputer: <strong>{{ $ruangan->komputers->count() }}</strong>
            </div>

        </div>
    </div>

</div>
@endsection
