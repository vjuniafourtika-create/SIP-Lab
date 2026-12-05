@extends('layouts.app')

@section('content')

<style>
    .pemeliharaan-page {
        min-height: 100vh;
        padding: 35px 20px;
        background: linear-gradient(135deg, #eaf2ff, #f5f8ff);
    }

    .pemeliharaan-card {
        max-width: 950px;
        margin: auto;
        padding: 30px;
        background: white;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(30, 80, 140, 0.10);
    }

    .pemeliharaan-title {
        color: #164b8c;
        font-weight: 700;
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

<div class="pemeliharaan-page">
    <div class="pemeliharaan-card">

        <h3 class="pemeliharaan-title">Tambah Pemeliharaan Komputer</h3>
        <p class="text-muted mb-4">
            Masukkan informasi kegiatan perawatan atau perbaikan komputer.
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

        <form action="{{ route('pemeliharaan.store') }}" method="POST">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Komputer</label>
                    <select name="komputer_id" class="form-select" required>
                        <option value="">-- Pilih Komputer --</option>
                        @foreach ($komputers as $komputer)
                            <option value="{{ $komputer->id }}"
                                {{ old('komputer_id') == $komputer->id ? 'selected' : '' }}>
                                {{ $komputer->kode_komputer }} - {{ $komputer->nama_komputer }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Laporan Kerusakan (Opsional)</label>
                    <select name="laporan_kerusakan_id" class="form-select">
                        <option value="">-- Tidak terkait laporan --</option>
                        @foreach ($laporans as $laporan)
                            <option value="{{ $laporan->id }}"
                                {{ old('laporan_kerusakan_id') == $laporan->id ? 'selected' : '' }}>
                                {{ $laporan->komputer->kode_komputer ?? '-' }}
                                - {{ $laporan->nama_pelapor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pemeliharaan</label>
                    <input type="date" name="tanggal_pemeliharaan"
                        class="form-control"
                        value="{{ old('tanggal_pemeliharaan', date('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Pemeliharaan</label>
                    <select name="jenis_pemeliharaan" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="perawatan" {{ old('jenis_pemeliharaan') == 'perawatan' ? 'selected' : '' }}>
                            Perawatan
                        </option>
                        <option value="perbaikan" {{ old('jenis_pemeliharaan') == 'perbaikan' ? 'selected' : '' }}>
                            Perbaikan
                        </option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Petugas</label>
                    <input type="text" name="nama_petugas"
                        class="form-control"
                        value="{{ old('nama_petugas') }}"
                        placeholder="Masukkan nama petugas" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Biaya Pemeliharaan (Rp)</label>
                    <input type="number" name="biaya"
                        class="form-control"
                        value="{{ old('biaya', 0) }}"
                        min="0" step="0.01" required>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi Tindakan</label>
                    <textarea name="deskripsi_tindakan"
                        class="form-control" rows="4"
                        placeholder="Jelaskan tindakan yang dilakukan..."
                        required>{{ old('deskripsi_tindakan') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Hasil Pemeliharaan</label>
                    <select name="hasil" class="form-select" required>
                        <option value="">-- Pilih Hasil --</option>
                        <option value="selesai" {{ old('hasil') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="belum_selesai" {{ old('hasil') == 'belum_selesai' ? 'selected' : '' }}>
                            Belum Selesai
                        </option>
                    </select>
                </div>

                <div class="col-12 mb-4">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="catatan"
                        class="form-control" rows="3"
                        placeholder="Masukkan catatan tambahan jika ada...">{{ old('catatan') }}</textarea>
                </div>

            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Pemeliharaan
                </button>

                <a href="{{ route('pemeliharaan.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
