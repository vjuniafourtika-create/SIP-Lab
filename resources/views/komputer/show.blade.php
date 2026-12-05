@extends('layouts.app')

@section('title', 'Detail Komputer - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Detail Komputer</h2>
            <p class="text-muted mb-0">
                Informasi lengkap inventaris komputer laboratorium.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('komputer.index') }}" class="btn btn-light border">
                Kembali
            </a>

            <a href="{{ route('komputer.edit', $komputer->id) }}" class="btn btn-primary">
                Edit Komputer
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Informasi Komputer</h5>

                @if($komputer->status == 'baik')
                    <span class="badge bg-success px-3 py-2">Baik</span>
                @elseif($komputer->status == 'rusak')
                    <span class="badge bg-danger px-3 py-2">Rusak</span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2">
                        Dalam Perbaikan
                    </span>
                @endif
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">Kode Komputer</small>
                    <h6 class="fw-bold mt-1">{{ $komputer->kode_komputer }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nama Komputer</small>
                    <h6 class="fw-bold mt-1">{{ $komputer->nama_komputer }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Processor</small>
                    <h6 class="fw-bold mt-1">{{ $komputer->processor ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">RAM</small>
                    <h6 class="fw-bold mt-1">{{ $komputer->ram ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Penyimpanan</small>
                    <h6 class="fw-bold mt-1">{{ $komputer->penyimpanan ?? '-' }}</h6>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Ruangan</small>
                    <h6 class="fw-bold mt-1">
                        {{ $komputer->ruangan->nama_ruangan ?? '-' }}
                    </h6>
                </div>

                <div class="col-12">
                    <small class="text-muted">Keterangan</small>
                    <p class="mt-1 mb-0">
                        {{ $komputer->keterangan ?? 'Tidak ada keterangan.' }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Riwayat Laporan Kerusakan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Lapor</th>
                            <th>Pelapor</th>
                            <th>Deskripsi Kerusakan</th>
                            <th>Tingkat</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($komputer->laporanKerusakans as $laporan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $laporan->tanggal_lapor->format('d-m-Y') }}</td>
                                <td>{{ $laporan->nama_pelapor }}</td>
                                <td>{{ $laporan->deskripsi_kerusakan }}</td>
                                <td>{{ ucfirst($laporan->tingkat_kerusakan) }}</td>
                                <td>{{ ucfirst($laporan->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada laporan kerusakan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Riwayat Pemeliharaan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Jenis Pemeliharaan</th>
                            <th>Petugas</th>
                            <th>Biaya</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($komputer->pemeliharaans as $pemeliharaan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pemeliharaan->tanggal_pemeliharaan->format('d-m-Y') }}</td>
                                <td>{{ ucfirst($pemeliharaan->jenis_pemeliharaan) }}</td>
                                <td>{{ $pemeliharaan->nama_petugas }}</td>
                                <td>Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($pemeliharaan->hasil)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada riwayat pemeliharaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
