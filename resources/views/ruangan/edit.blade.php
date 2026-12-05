@extends('layouts.app')

@section('title', 'Edit Ruangan - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Ruangan</h2>
        <p class="text-muted mb-0">
            Perbarui informasi ruangan laboratorium komputer.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Ruangan</label>
                        <input type="text" name="kode_ruangan"
                               class="form-control @error('kode_ruangan') is-invalid @enderror"
                               value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}" required>
                        @error('kode_ruangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Ruangan</label>
                        <input type="text" name="nama_ruangan"
                               class="form-control @error('nama_ruangan') is-invalid @enderror"
                               value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
                        @error('nama_ruangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="lokasi"
                               class="form-control @error('lokasi') is-invalid @enderror"
                               value="{{ old('lokasi', $ruangan->lokasi) }}">
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kapasitas Ruangan</label>
                        <input type="number" name="kapasitas"
                               class="form-control @error('kapasitas') is-invalid @enderror"
                               value="{{ old('kapasitas', $ruangan->kapasitas) }}"
                               min="0" required>
                        @error('kapasitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Ruangan</label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>
                            <option value="aktif"
                                {{ old('status', $ruangan->status) == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="tidak_aktif"
                                {{ old('status', $ruangan->status) == 'tidak_aktif' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  rows="4">{{ old('keterangan', $ruangan->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('ruangan.index') }}" class="btn btn-light border">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
