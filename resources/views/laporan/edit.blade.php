@extends('layouts.app')

@section('content')

<style>
    .laporan-page {
        min-height: 100vh;
        padding: 35px 20px;
        background: linear-gradient(135deg, #eaf2ff, #f5f8ff);
    }

    .laporan-card {
        max-width: 950px;
        margin: auto;
        padding: 30px;
        background: white;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(30, 80, 140, 0.10);
    }

    .laporan-title {
        color: #164b8c;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-label {
        color: #24476d;
        font-weight: 600;
    }

    .form-control, .form-select {
        border-radius: 9px;
        padding: 11px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #164b8c, #287bc1);
        border: none;
        border-radius: 9px;
        padding: 10px 22px;
    }

    .btn-secondary {
        border-radius: 9px;
        padding: 10px 22px;
    }
</style>

<div class="laporan-page">
    <div class="laporan-card">

        <h3 class="laporan-title">Edit Laporan Kerusakan</h3>
        <p class="text-muted mb-4">
            Perbarui informasi laporan kerusakan komputer.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('laporan.update', $laporan->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Komputer</label>
                    <select name="komputer_id" class="form-select" required>
                        <option value="">-- Pilih Komputer --</option>
                        @foreach ($komputers as $komputer)
                            <option value="{{ $komputer->id }}"
                                {{ old('komputer_id', $laporan->komputer_id) == $komputer->id ? 'selected' : '' }}>
                                {{ $komputer->kode_komputer }} - {{ $komputer->nama_komputer }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pelapor</label>
                    <input type="text" name="nama_pelapor"
                        class="form-control"
                        value="{{ old('nama_pelapor', $laporan->nama_pelapor) }}"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kontak Pelapor</label>
                    <input type="text" name="kontak_pelapor"
                        class="form-control"
                        value="{{ old('kontak_pelapor', $laporan->kontak_pelapor) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lapor</label>
                    <input type="date" name="tanggal_lapor"
                        class="form-control"
                        value="{{ old('tanggal_lapor', $laporan->tanggal_lapor?->format('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tingkat Kerusakan</label>
                    <select name="tingkat_kerusakan" class="form-select" required>
                        @foreach (['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat'] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('tingkat_kerusakan', $laporan->tingkat_kerusakan) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Laporan</label>
                    <select name="status" class="form-select" required>
                        @foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('status', $laporan->status) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi Kerusakan</label>
                    <textarea name="deskripsi_kerusakan"
                        class="form-control" rows="4" required>{{ old('deskripsi_kerusakan', $laporan->deskripsi_kerusakan) }}</textarea>
                </div>

                <div class="col-12 mb-4">
                    <label class="form-label">Catatan Petugas</label>
                    <textarea name="catatan_petugas"
                        class="form-control" rows="3">{{ old('catatan_petugas', $laporan->catatan_petugas) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('laporan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
