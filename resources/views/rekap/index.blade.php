@extends('layouts.app')

@section('title', 'Rekap Laporan - SIP-Lab')

@section('content')

<style>
    .rekap-page {
        min-height: 100vh;
        padding: 30px 20px;
        background: linear-gradient(135deg, #eaf2ff, #f5f8ff);
    }

    .rekap-container {
        max-width: 1250px;
        margin: auto;
    }

    .rekap-header {
        background: linear-gradient(135deg, #164b8c, #287bc1);
        color: white;
        padding: 25px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 20px rgba(22, 75, 140, 0.15);
    }

    .rekap-card {
        background: white;
        border: none;
        border-radius: 16px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(22, 75, 140, 0.08);
    }

    .rekap-card h6 {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .rekap-card h3 {
        color: #164b8c;
        font-weight: 800;
        margin: 0;
    }

    .rekap-section {
        background: white;
        padding: 25px;
        border-radius: 16px;
        margin-top: 25px;
        box-shadow: 0 5px 18px rgba(22, 75, 140, 0.08);
    }

    .rekap-section h5 {
        color: #164b8c;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .table thead th {
        background: #eaf2ff;
        color: #164b8c;
        white-space: nowrap;
    }

    .btn-rekap {
        background: white;
        color: #164b8c;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
    }

    .btn-rekap:hover {
        background: #eaf2ff;
        color: #164b8c;
    }

    @media print {
        body {
            background: white !important;
        }

        .rekap-page {
            background: white !important;
            padding: 0;
        }

        .rekap-header {
            background: #164b8c !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .rekap-card,
        .rekap-section {
            box-shadow: none;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        .no-print,
        .sidebar,
        .topbar,
        nav {
            display: none !important;
        }
    }
</style>

<div class="rekap-page">
    <div class="rekap-container">

        <div class="rekap-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-2">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Rekap Laporan SIP-Lab
                </h3>

                <p class="mb-0">
                    Ringkasan data komputer, kerusakan, dan pemeliharaan laboratorium.
                </p>
            </div>

            <button onclick="window.print()" class="btn btn-rekap no-print">
                <i class="bi bi-printer"></i> Cetak Rekap
            </button>
        </div>


        <!-- REKAP KOMPUTER -->
        <h5 class="fw-bold text-primary mb-3">Rekap Data Komputer</h5>

        <div class="row g-3">

            <div class="col-md-3 col-6">
                <div class="rekap-card">
                    <h6>Total Komputer</h6>
                    <h3>{{ $jumlahKomputer }}</h3>
                    <small class="text-muted">Seluruh komputer</small>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="rekap-card">
                    <h6>Komputer Baik</h6>
                    <h3 class="text-success">{{ $komputerBaik }}</h3>
                    <small class="text-muted">Kondisi baik</small>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="rekap-card">
                    <h6>Komputer Rusak</h6>
                    <h3 class="text-danger">{{ $komputerRusak }}</h3>
                    <small class="text-muted">Mengalami kerusakan</small>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="rekap-card">
                    <h6>Dalam Perbaikan</h6>
                    <h3 class="text-warning">{{ $komputerDalamPerbaikan }}</h3>
                    <small class="text-muted">Sedang diperbaiki</small>
                </div>
            </div>

        </div>


        <!-- REKAP LAPORAN -->
        <div class="rekap-section">
            <h5>
                <i class="bi bi-clipboard-data"></i>
                Rekap Laporan Kerusakan
            </h5>

            <div class="row g-3">

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Total Laporan</h6>
                        <h3>{{ $jumlahLaporan }}</h3>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Menunggu</h6>
                        <h3 class="text-warning">{{ $laporanMenunggu }}</h3>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Diproses</h6>
                        <h3 class="text-info">{{ $laporanDiproses }}</h3>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Selesai</h6>
                        <h3 class="text-success">{{ $laporanSelesai }}</h3>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Ditolak</h6>
                        <h3 class="text-danger">{{ $laporanDitolak }}</h3>
                    </div>
                </div>

            </div>
        </div>


        <!-- REKAP PEMELIHARAAN -->
        <div class="rekap-section">
            <h5>
                <i class="bi bi-tools"></i>
                Rekap Pemeliharaan
            </h5>

            <div class="row g-3">

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Total Pemeliharaan</h6>
                        <h3>{{ $jumlahPemeliharaan }}</h3>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Pemeliharaan Selesai</h6>
                        <h3 class="text-success">{{ $pemeliharaanSelesai }}</h3>
                    </div>
                </div>

                <div class="col-md-4 col-6">
                    <div class="rekap-card">
                        <h6>Belum Selesai</h6>
                        <h3 class="text-warning">{{ $pemeliharaanBelumSelesai }}</h3>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="rekap-card">
                        <h6>Total Biaya Pemeliharaan</h6>
                        <h3>
                            Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                        </h3>
                    </div>
                </div>

            </div>
        </div>


        <!-- RIWAYAT PEMELIHARAAN -->
        <div class="rekap-section">
            <h5>
                <i class="bi bi-clock-history"></i>
                Riwayat Pemeliharaan
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Komputer</th>
                            <th>Jenis</th>
                            <th>Petugas</th>
                            <th>Biaya</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayatPemeliharaan as $pemeliharaan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $pemeliharaan->tanggal_pemeliharaan
                                        ? $pemeliharaan->tanggal_pemeliharaan->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $pemeliharaan->komputer->nama_komputer ?? '-' }}
                                </td>

                                <td>
                                    {{ ucfirst($pemeliharaan->jenis_pemeliharaan) }}
                                </td>

                                <td>{{ $pemeliharaan->nama_petugas }}</td>

                                <td>
                                    Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($pemeliharaan->hasil == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada riwayat pemeliharaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>


        <div class="text-center text-muted mt-4 mb-3">
            <small>
                SIP-Lab - Sistem Informasi Pengelolaan Laboratorium Komputer
            </small>
        </div>

    </div>
</div>

@endsection
