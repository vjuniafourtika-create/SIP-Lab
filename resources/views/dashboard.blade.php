@extends('layouts.app')

@section('title', 'Dashboard - SIP-Lab')

@section('content')

<div class="mb-4">
    <h3 class="page-title">Dashboard</h3>
    <p class="text-secondary">
        Ringkasan informasi pengelolaan laboratorium komputer.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-building"></i>
            </div>
            <h3>{{ $jumlahRuangan }}</h3>
            <p>Total Ruangan</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-pc-display"></i>
            </div>
            <h3>{{ $jumlahKomputer }}</h3>
            <p>Total Komputer</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <h3>{{ $jumlahKomputerBaik }}</h3>
            <p>Komputer Kondisi Baik</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h3>{{ $jumlahKomputerRusak }}</h3>
            <p>Komputer Rusak</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>
            <h3>{{ $jumlahLaporan }}</h3>
            <p>Total Laporan Kerusakan</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <h3>{{ $jumlahLaporanMenunggu }}</h3>
            <p>Laporan Menunggu</p>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-tools"></i>
            </div>
            <h3>{{ $jumlahPemeliharaan }}</h3>
            <p>Total Pemeliharaan</p>
        </div>
    </div>

</div>

<div class="content-card mt-4">
    <h5 class="fw-bold page-title mb-3">
        <i class="bi bi-info-circle"></i>
        Informasi Sistem
    </h5>

    <p class="text-secondary">
        SIP-Lab merupakan aplikasi berbasis web yang digunakan
        untuk membantu pengelolaan laboratorium komputer.
        Aplikasi ini menyediakan pengelolaan data ruangan,
        inventaris komputer, laporan kerusakan, serta riwayat
        pemeliharaan dan perbaikan komputer.
    </p>

    <div class="row g-3 mt-2">

        <div class="col-md-6">
            <a href="{{ route('ruangan.index') }}"
               class="btn btn-primary w-100 py-3">
                <i class="bi bi-building"></i>
                Kelola Data Ruangan
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('komputer.index') }}"
               class="btn btn-primary w-100 py-3">
                <i class="bi bi-pc-display"></i>
                Kelola Data Komputer
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('laporan.index') }}"
               class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-clipboard2-pulse"></i>
                Lihat Laporan Kerusakan
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('pemeliharaan.index') }}"
               class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-tools"></i>
                Lihat Pemeliharaan
            </a>
        </div>

    </div>
</div>

@endsection
