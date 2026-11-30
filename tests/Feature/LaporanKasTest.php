<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaporanKasTest extends TestCase
{
    /**
     * Memastikan halaman web laporan kas utama dapat diakses dengan normal
     */
    public function test_halaman_utama_laporan_kas_dapat_diakses(): void
    {
        $response = $this->get('/laporan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan Kas Himpunan Mahasiswa');
        $response->assertSee('TRX-001');
        $response->assertSee('Iuran Kas Anggota Bulan November');
    }

    /**
     * Memastikan fitur filter kategori Pengeluaran berfungsi menyaring data
     */
    public function test_filter_kategori_pengeluaran(): void
    {
        $response = $this->get('/laporan?kategori=Pengeluaran');

        $response->assertStatus(200);
        $response->assertSee('TRX-002');
        $response->assertSee('Pembelian Spanduk & ATK Workshop Laravel');
        $response->assertDontSee('TRX-001'); // TRX-001 adalah Pemasukan
    }

    /**
     * Memastikan fitur Export PDF menghasilkan response file PDF yang valid
     */
    public function test_export_pdf_berhasil(): void
    {
        $response = $this->get('/laporan/pdf?mode=stream');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    /**
     * Memastikan fitur Export Excel (CSV UTF-8 BOM) menghasilkan response file CSV
     */
    public function test_export_excel_csv_berhasil(): void
    {
        $response = $this->get('/laporan/excel');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=', $response->headers->get('Content-Disposition'));
    }
}
