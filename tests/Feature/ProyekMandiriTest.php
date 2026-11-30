<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProyekMandiriTest extends TestCase
{
    /**
     * Skenario 1: Uji Skenario Normal (Positive Test)
     * Memastikan halaman utama sirkulasi peminjaman dapat diakses dengan HTTP 200
     * dan menampilkan judul serta data transaksi anggota.
     */
    public function test_halaman_utama_peminjaman_perpus_dapat_diakses(): void
    {
        $response = $this->get('/perpus/peminjaman');

        $response->assertStatus(200);
        $response->assertSee('Panel Pengujian & Error Handling Sirkulasi E-Perpustakaan');
        $response->assertSee('Muhammad Rahadian Dafa Saputra');
        $response->assertSee('Belajar RESTful API Laravel Modern');
    }

    /**
     * Skenario 1B: Uji Kalkulasi Denda Normal (Positive Test)
     * Memastikan perhitungan denda berjalan akurat saat peminjaman telat 3 hari.
     */
    public function test_perhitungan_denda_transaksi_normal_akurat(): void
    {
        $response = $this->get('/perpus/peminjaman/hitung/TRX-002');

        $response->assertStatus(200);
        $response->assertSee('Hasil Evaluasi Denda & Peminjaman Buku');
        $response->assertSee('3 Hari');
        $response->assertSee('Rp 6.000');
    }

    /**
     * Skenario 2: Uji Skenario Penanganan Error (Exception Test)
     * Memastikan aplikasi tidak crash saat menerima durasi pinjam ekstrem (> 60 hari)
     * dan pesan error berhasil ditangkap oleh blok try-catch.
     */
    public function test_error_handling_keterlambatan_ekstrem_tertangkap_try_catch(): void
    {
        $response = $this->get('/perpus/peminjaman/hitung/TRX-003');

        $response->assertStatus(200);
        $response->assertSee('Peringatan Sistem (Tertangkap Blok Try-Catch)');
        $response->assertSee('melebihi batas maksimal toleransi sistem');
    }

    /**
     * Skenario 3: Uji Skenario Data Tidak Ditemukan (Negative Test)
     * Memastikan sistem mengembalikan status HTTP 404 ketika ID transaksi tidak terdaftar.
     */
    public function test_transaksi_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/perpus/peminjaman/hitung/TRX-99999');

        $response->assertStatus(404);
    }
}
