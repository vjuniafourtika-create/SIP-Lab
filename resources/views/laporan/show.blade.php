@extends('layouts.app')

@section('content')

<style>
    .detail-page {
        min-height: 100vh;
        padding: 35px 20px;
        background: linear-gradient(135deg, #eaf2ff, #f5f8ff);
    }

    .detail-card {
        max-width: 950px;
        margin: auto;
        padding: 30px;
        background: white;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(30, 80, 140, 0.10);
    }

    .detail-title {
        color: #164b8c;
        font-weight: 700;
    }

    .detail-item {
        padding: 15px;
        margin-bottom: 12px;
        background: #f5f8ff;
        border-radius: 10px;
    }

    .detail-label {
        color: #66809c;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #164b8c;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .btn-primary {
        background: linear-gradient(135deg, #164b8c, #287bc1);
        border: none;
        border-radius: 9px;
        padding: 10px 22px;
    }

    .btn-warning {
        border-radius: 9px;
        padding: 10px 22px;
    }
</style>

<div class="detail-page">
    <div class="detail-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h3 class="detail-title">Detail Laporan Kerusakan</h3>
                <p class="text-muted mb-0">
                    Informasi lengkap laporan kerusakan komputer.
                </p>
            </div>

            <span class="badge bg-primary">
                {{ ucfirst($laporan->status) }}
            </span>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Komputer</div>
                    <div class="detail-value">
                        {{ $laporan->komputer->kode_komputer ?? '-' }}
                        - {{ $laporan->komputer->nama_komputer ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Nama Pelapor</div>
                    <div class="detail-value">
                        {{ $laporan->nama_pelapor }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Kontak Pelapor</div>
                    <div class="detail-value">
                        {{ $laporan->kontak_pelapor ?: '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Tanggal Lapor</div>
                    <div class="detail-value">
                        {{ $laporan->tanggal_lapor?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Tingkat Kerusakan</div>
                    <div class="detail-value">
                        {{ ucfirst($laporan->tingkat_kerusakan) }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Status Laporan</div>
                    <div class="detail-value">
                        {{ ucfirst($laporan->status) }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <div class="detail-label">Deskripsi Kerusakan</div>
                    <div class="detail-value">
                        {{ $laporan->deskripsi_kerusakan }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <div class="detail-label">Catatan Petugas</div>
                    <div class="detail-value">
                        {{ $laporan->catatan_petugas ?: '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap mt-3">
            <a href="{{ route('laporan.edit', $laporan->id) }}"
               class="btn btn-warning">
                Edit Laporan
            </a>

            <a href="{{ route('laporan.index') }}"
               class="btn btn-primary">
                Kembali ke Daftar
            </a>
        </div>

    </div>
</div>

@endsection
