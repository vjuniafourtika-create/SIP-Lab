@extends('layouts.app')

@section('title', 'Tambah Laporan Kerusakan - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Laporan Kerusakan</h2>
        <p class="text-muted mb-0">
            Catat kerusakan komputer yang terjadi di laboratorium.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            @if($komputers->isEmpty())
                <div class="alert alert-warning">
                    Belum ada data komputer. Tambahkan komputer terlebih dahulu.
                    <a href="{{ route('komputer.create') }}" class="alert-link">
                        Tambah Komputer
                    </a>
                </div>
            @endif

            <form action="{{ route('laporan.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Komputer</label>
                        <select name="komputer_id"
                                class="form-select @error('komputer_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Komputer --</option>
                            @foreach($komputers as $komputer)
                                <option value="{{ $komputer->id }}"
                                    {{ old('komputer_id') == $komputer->id ? 'selected' : '' }}>
                                    {{ $komputer->kode_komputer }} - {{ $komputer->nama_komputer }}
                                </option>
                            @endforeach
                        </select>
                        @error('komputer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Pelapor</label>
                        <input type="text" name="nama_pelapor"
                               class="form-control @error('nama_pelapor') is-invalid @enderror"
                               value="{{ old('nama_pelapor') }}"
                               placeholder="Masukkan nama pelapor" required>
                        @error('nama_pelapor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kontak Pelapor</label>
                        <input type="text" name="kontak_pelapor"
                               class="form-control @error('kontak_pelapor') is-invalid @enderror"
                               value="{{ old('kontak_pelapor') }}"
                               placeholder="Nomor HP atau email">
                        @error('kontak_pelapor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Lapor</label>
                        <input type="date" name="tanggal_lapor"
                               class="form-control @error('tanggal_lapor') is-invalid @enderror"
                               value="{{ old('tanggal_lapor', date('Y-m-d')) }}" required>
                        @error('tanggal_lapor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tingkat Kerusakan</label>
                        <select name="tingkat_kerusakan"
                                class="form-select @error('tingkat_kerusakan') is-invalid @enderror"
                                required>
                            <option value="ringan" {{ old('tingkat_kerusakan') == 'ringan' ? 'selected' : '' }}>Ringan</option>
                            <option value="sedang" {{ old('tingkat_kerusakan') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="berat" {{ old('tingkat_kerusakan') == 'berat' ? 'selected' : '' }}>Berat</option>
                        </select>
                        @error('tingkat_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Laporan</label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>
                            <option value="menunggu" {{ old('status', 'menunggu') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi Kerusakan</label>
                        <textarea name="deskripsi_kerusakan"
                                  class="form-control @error('deskripsi_kerusakan') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Jelaskan kerusakan komputer secara lengkap..."
                                  required>{{ old('deskripsi_kerusakan') }}</textarea>
                        @error('deskripsi_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan Petugas</label>
                        <textarea name="catatan_petugas"
                                  class="form-control @error('catatan_petugas') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Catatan tambahan dari petugas...">{{ old('catatan_petugas') }}</textarea>
                        @error('catatan_petugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('laporan.index') }}" class="btn btn-light border">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary px-4"
                            {{ $komputers->isEmpty() ? 'disabled' : '' }}>
                        Simpan Laporan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
