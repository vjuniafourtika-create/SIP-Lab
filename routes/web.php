<?php

use Illuminate\Support\Facades\Route;

use App\Models\Ruangan;
use App\Models\Komputer;
use App\Models\LaporanKerusakan;
use App\Models\Pemeliharaan;

use App\Http\Controllers\RuanganController;
use App\Http\Controllers\KomputerController;
use App\Http\Controllers\LaporanKerusakanController;
use App\Http\Controllers\PemeliharaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RekapController;

/*
|--------------------------------------------------------------------------
| Login dan Logout
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Halaman yang Harus Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | Dashboard - Admin dan Petugas
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,petugas')->group(function () {

        Route::get('/', function () {

            $jumlahRuangan = Ruangan::count();

            $jumlahKomputer = Komputer::count();

            $jumlahKomputerBaik = Komputer::where('status', 'baik')->count();

            $jumlahKomputerRusak = Komputer::where('status', 'rusak')->count();

            $jumlahLaporan = LaporanKerusakan::count();

            $jumlahLaporanMenunggu = LaporanKerusakan::where('status', 'menunggu')->count();

            $jumlahPemeliharaan = Pemeliharaan::count();

            return view('dashboard', compact(
                'jumlahRuangan',
                'jumlahKomputer',
                'jumlahKomputerBaik',
                'jumlahKomputerRusak',
                'jumlahLaporan',
                'jumlahLaporanMenunggu',
                'jumlahPemeliharaan'
            ));

        })->name('dashboard');

    });


    /*
    |--------------------------------------------------------------------------
    | Khusus Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // Data Ruangan
        Route::resource('ruangan', RuanganController::class);

        // Rekap Laporan
        Route::get('/rekap', [RekapController::class, 'index'])
            ->name('rekap.index');

    });


    /*
    |--------------------------------------------------------------------------
    | Admin dan Petugas
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,petugas')->group(function () {

        // Data Komputer
        Route::resource('komputer', KomputerController::class);

        // Laporan Kerusakan
        Route::resource('laporan', LaporanKerusakanController::class);

        // Pemeliharaan
        Route::resource('pemeliharaan', PemeliharaanController::class);

    });

});
