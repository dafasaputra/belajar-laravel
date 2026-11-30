<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerpusLaporanTest extends TestCase
{
    /**
     * Memastikan halaman laporan sirkulasi E-Perpustakaan dapat diakses
     */
    public function test_halaman_utama_laporan_perpus_dapat_diakses(): void
    {
        $response = $this->get('/perpus/laporan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Sirkulasi &amp; Denda E-Perpustakaan', false);
        $response->assertSee('Muhammad Rahadian Dafa Saputra');
        $response->assertSee('Belajar RESTful API Laravel Modern');
    }

    /**
     * Memastikan filter status Terlambat menyaring transaksi denda saja
     */
    public function test_filter_status_terlambat_perpus(): void
    {
        $response = $this->get('/perpus/laporan?status=Terlambat');

        $response->assertStatus(200);
        $response->assertSee('TRX-002');
        $response->assertSee('Rizky Pratama');
        $response->assertDontSee('TRX-001'); // TRX-001 adalah Tepat Waktu
    }

    /**
     * Memastikan fitur Export PDF E-Perpustakaan merender dokumen PDF resmi
     */
    public function test_export_pdf_perpus_berhasil(): void
    {
        $response = $this->get('/perpus/laporan/pdf?mode=stream');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    /**
     * Memastikan fitur Export Excel E-Perpustakaan merender file CSV
     */
    public function test_export_excel_csv_perpus_berhasil(): void
    {
        $response = $this->get('/perpus/laporan/excel');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Laporan-Sirkulasi-Perpus', $response->headers->get('Content-Disposition'));
    }
}
