@extends('layouts.app')

@section('title', 'Tambah Komputer - SIP-Lab')

@section('content')
<div class="container-fluid py-3">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Komputer</h2>
        <p class="text-muted mb-0">
            Masukkan data inventaris komputer laboratorium.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            @if($ruangans->isEmpty())
                <div class="alert alert-warning">
                    Belum ada ruangan aktif. Tambahkan ruangan terlebih dahulu
                    sebelum mendaftarkan komputer.
                    <a href="{{ route('ruangan.create') }}" class="alert-link">
                        Tambah Ruangan
                    </a>
                </div>
            @endif

            <form action="{{ route('komputer.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Komputer</label>
                        <input type="text" name="kode_komputer"
                               class="form-control @error('kode_komputer') is-invalid @enderror"
                               value="{{ old('kode_komputer') }}"
                               placeholder="Contoh: KOM-001" required>
                        @error('kode_komputer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Komputer</label>
                        <input type="text" name="nama_komputer"
                               class="form-control @error('nama_komputer') is-invalid @enderror"
                               value="{{ old('nama_komputer') }}"
                               placeholder="Contoh: Komputer Laboratorium 1" required>
                        @error('nama_komputer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Processor</label>
                        <input type="text" name="processor"
                               class="form-control @error('processor') is-invalid @enderror"
                               value="{{ old('processor') }}"
                               placeholder="Contoh: Intel Core i5">
                        @error('processor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">RAM</label>
                        <input type="text" name="ram"
                               class="form-control @error('ram') is-invalid @enderror"
                               value="{{ old('ram') }}"
                               placeholder="Contoh: 8 GB">
                        @error('ram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Penyimpanan</label>
                        <input type="text" name="penyimpanan"
                               class="form-control @error('penyimpanan') is-invalid @enderror"
                               value="{{ old('penyimpanan') }}"
                               placeholder="Contoh: SSD 512 GB">
                        @error('penyimpanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ruangan</label>
                        <select name="ruangan_id"
                                class="form-select @error('ruangan_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Ruangan --</option>

                            @foreach($ruangans as $ruangan)
                                <option value="{{ $ruangan->id }}"
                                    {{ old('ruangan_id') == $ruangan->id ? 'selected' : '' }}>
                                    {{ $ruangan->kode_ruangan }} - {{ $ruangan->nama_ruangan }}
                                </option>
                            @endforeach
                        </select>
                        @error('ruangan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Komputer</label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>
                            <option value="baik" {{ old('status', 'baik') == 'baik' ? 'selected' : '' }}>
                                Baik
                            </option>
                            <option value="rusak" {{ old('status') == 'rusak' ? 'selected' : '' }}>
                                Rusak
                            </option>
                            <option value="dalam_perbaikan" {{ old('status') == 'dalam_perbaikan' ? 'selected' : '' }}>
                                Dalam Perbaikan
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
                                  rows="4"
                                  placeholder="Tambahkan keterangan komputer...">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('komputer.index') }}" class="btn btn-light border">
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4"
                            {{ $ruangans->isEmpty() ? 'disabled' : '' }}>
                        Simpan Komputer
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
