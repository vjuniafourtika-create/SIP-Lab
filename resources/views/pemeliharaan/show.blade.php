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
                <h3 class="detail-title">Detail Pemeliharaan Komputer</h3>
                <p class="text-muted mb-0">
                    Informasi lengkap kegiatan perawatan dan perbaikan komputer.
                </p>
            </div>

            @if($pemeliharaan->hasil == 'selesai')
                <span class="badge bg-success">Selesai</span>
            @else
                <span class="badge bg-warning text-dark">Belum Selesai</span>
            @endif
        </div>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Kode Komputer</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->komputer->kode_komputer ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Nama Komputer</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->komputer->nama_komputer ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Tanggal Pemeliharaan</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->tanggal_pemeliharaan?->format('d-m-Y') ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Jenis Pemeliharaan</div>
                    <div class="detail-value">
                        {{ ucfirst($pemeliharaan->jenis_pemeliharaan) }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Nama Petugas</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->nama_petugas }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Biaya Pemeliharaan</div>
                    <div class="detail-value">
                        Rp {{ number_format($pemeliharaan->biaya, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Hasil Pemeliharaan</div>
                    <div class="detail-value">
                        {{ ucfirst(str_replace('_', ' ', $pemeliharaan->hasil)) }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">ID Laporan Kerusakan Terkait</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->laporan_kerusakan_id ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <div class="detail-label">Deskripsi Tindakan</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->deskripsi_tindakan }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="detail-item">
                    <div class="detail-label">Catatan Tambahan</div>
                    <div class="detail-value">
                        {{ $pemeliharaan->catatan ?: '-' }}
                    </div>
                </div>
            </div>

        </div>

        <div class="d-flex gap-2 flex-wrap mt-3">
            <a href="{{ route('pemeliharaan.edit', $pemeliharaan->id) }}"
               class="btn btn-warning">
                Edit Pemeliharaan
            </a>

            <a href="{{ route('pemeliharaan.index') }}"
               class="btn btn-primary">
                Kembali ke Daftar
            </a>
        </div>

    </div>
</div>

@endsection
