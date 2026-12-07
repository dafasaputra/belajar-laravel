<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusPeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerpusLaporanController;
use App\Http\Controllers\KeamananController;
use App\Http\Controllers\PerpusKeamananController;
use App\Http\Controllers\LabKeamananLemahController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

Route::get('/', function () {
    return view('welcome');
});

// Route Praktik Sebelumnya
Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "Portal Akademik Kampus - Selamat datang di kampus!";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, " . $nama . " selamat datang di portal akademik kampus!";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: " . $matkul . " | Nilai Akhir: " . $skor;
});

// =========================================================================
// Pertemuan 13: Latihan & Tugas (MVC)
// =========================================================================
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::prefix('latihan_pertemuan13')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

Route::prefix('tugas_pertemuan13')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

// =========================================================================
// Pertemuan 14: Latihan Sistem Portal Akademik Multi-Role (Auth & Otorisasi)
// =========================================================================
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');

    // Alias root untuk pengujian akses langsung
    Route::get('/kelola-buku', function () {
        return "<h1>Panel Kelola Koleksi Buku</h1><p>Halo Pustakawan! Anda memiliki wewenang untuk mengelola katalog dan inventaris buku.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:pustakawan');

    Route::get('/pinjam-buku', function () {
        return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota Perpustakaan! Silakan pilih buku yang ingin Anda pinjam dari perpustakaan.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:anggota');
});

// Alias URL Latihan Pertemuan 14
Route::prefix('latihan_pertemuan14')->group(function () {
    Route::get('/register', [AuthController::class, 'tampilRegister']);
    Route::post('/register', [AuthController::class, 'prosesRegister']);
    Route::get('/login', [AuthController::class, 'tampilLogin']);
    Route::post('/login', [AuthController::class, 'prosesLogin']);
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// =========================================================================
// Pertemuan 14: Tugas Sistem Autentikasi & Hak Akses Portal E-Perpustakaan
// =========================================================================
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return "<h1>Panel Kelola Koleksi Buku</h1><p>Halo Pustakawan! Anda memiliki wewenang untuk mengelola katalog dan inventaris buku.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota Perpustakaan! Silakan pilih buku yang ingin Anda pinjam dari perpustakaan.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});

//Pertemuan 14
Route::prefix('tugas_pertemuan14')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);
        Route::get('/kelola-buku', function () {
            return "<h1>Panel Kelola Koleksi Buku</h1><p>Halo Pustakawan! Anda memiliki wewenang untuk mengelola katalog dan inventaris buku.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');
        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota Perpustakaan! Silakan pilih buku yang ingin Anda pinjam dari perpustakaan.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});

// Pertemuan 15
Route::get('/client-mahasiswa', function () {
    return view('latihan_pertemuan15.index');
});
Route::get('/latihan_pertemuan15', function () {
    return view('latihan_pertemuan15.index');
});

// =========================================================================
// Pertemuan 15: Tugas RESTful API Client Katalog Buku E-Perpustakaan
// =========================================================================
Route::get('/perpus/katalog-api', function () {
    return view('tugas_pertemuan15.index');
});
Route::get('/tugas_pertemuan15', function () {
    return view('tugas_pertemuan15.index');
});

// =========================================================================
// Pertemuan 16: Latihan Simulasi Error Handling & Debugging (Kalkulator IP)
// =========================================================================
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// Alias URL Latihan Pertemuan 16
Route::prefix('latihan_pertemuan16')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// =========================================================================
// Pertemuan 16: Tugas Mandiri Error Handling & Debugging Sirkulasi Perpustakaan
// =========================================================================
Route::prefix('perpus/peminjaman')->group(function () {
    Route::get('/', [PerpusPeminjamanController::class, 'index']);
    Route::get('/hitung/{id}', [PerpusPeminjamanController::class, 'hitungDenda']);
});

// Alias URL Tugas Pertemuan 16
Route::prefix('tugas_pertemuan16')->group(function () {
    Route::get('/', [PerpusPeminjamanController::class, 'index']);
    Route::get('/hitung/{id}', [PerpusPeminjamanController::class, 'hitungDenda']);
});

// =========================================================================
// Pertemuan 17: Latihan Modul Laporan Kas (Filter, Print, Export PDF & Excel)
// =========================================================================
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// Alias URL Latihan Pertemuan 17
Route::prefix('latihan_pertemuan17')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// =========================================================================
// Pertemuan 17: Tugas Mandiri Laporan Sirkulasi & Denda E-Perpustakaan
// =========================================================================
Route::prefix('perpus/laporan')->group(function () {
    Route::get('/', [PerpusLaporanController::class, 'index']);
    Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
});

// Alias URL Tugas Pertemuan 17
Route::prefix('tugas_pertemuan17')->group(function () {
    Route::get('/', [PerpusLaporanController::class, 'index']);
    Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
});

// =========================================================================
// Pertemuan 19: Latihan Laboratorium Uji Keamanan Web (Anti-XSS & Anti-SQLi)
// =========================================================================
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});

// Alias URL Latihan Pertemuan 19
Route::prefix('latihan_pertemuan19')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});

// =========================================================================
// Pertemuan 19: Tugas Audit Keamanan & Pengujian Mitigasi E-Perpustakaan
// =========================================================================
Route::prefix('perpus/keamanan')->group(function () {
    Route::get('/', [PerpusKeamananController::class, 'index']);
    Route::post('/ulasan', [PerpusKeamananController::class, 'simpanUlasan']);
});

// Alias URL Tugas Pertemuan 19
Route::prefix('tugas_pertemuan19')->group(function () {
    Route::get('/', [PerpusKeamananController::class, 'index']);
    Route::post('/ulasan', [PerpusKeamananController::class, 'simpanUlasan']);
});

// =========================================================================
// Pertemuan 19: Simulasi Mode Rentan / Tanpa Keamanan (Lab Pembelajaran)
// =========================================================================
Route::prefix('lab-keamanan-lemah')
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->group(function () {
        Route::get('/', [LabKeamananLemahController::class, 'index']);
        Route::post('/komentar', [LabKeamananLemahController::class, 'simpanKomentar']);
        Route::post('/reset', [LabKeamananLemahController::class, 'resetKomentar']);
    });


