<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PerpusKeamananAuditTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Memastikan halaman Audit Keamanan E-Perpustakaan dapat diakses normal.
     */
    public function test_halaman_audit_keamanan_perpus_dapat_diakses(): void
    {
        $response = $this->get('/perpus/keamanan');

        $response->assertStatus(200);
        $response->assertSee('Audit &amp; Laboratorium Keamanan E-Perpustakaan', false);
        $response->assertSee('BK-101');
    }

    /**
     * Uji Anti-SQLi pada pencarian katalog buku E-Perpustakaan.
     */
    public function test_pencarian_buku_menangkal_sql_injection_dan_sort_ilegal(): void
    {
        $res1 = $this->get('/perpus/keamanan?q=' . urlencode("' OR '1'='1"));
        $res1->assertStatus(200);
        $res1->assertSee('Data buku tidak ditemukan');

        $res2 = $this->get('/perpus/keamanan?q=' . urlencode("' UNION SELECT 1,2,3 -- ") . '&sort=id;DROP');
        $res2->assertStatus(200);
        $res2->assertSee('Data buku tidak ditemukan');
    }

    /**
     * Uji Anti-XSS pada form ulasan buku E-Perpustakaan (script & img onerror di-escape)
     * serta penolakan tautan berbahaya javascript:alert(1).
     */
    public function test_ulasan_buku_menolak_url_javascript_dan_escape_xss(): void
    {
        // 1. Uji penolakan skema URL berbahaya (javascript:alert(1))
        $badUrl = $this->post('/perpus/keamanan/ulasan', [
            'kode_buku' => 'BK-101',
            'pengulas' => 'Penyerang',
            'ulasan' => 'Cek URL berbahaya',
            'referensi_url' => 'javascript:alert(1)',
        ]);
        $badUrl->assertSessionHasErrors('referensi_url');

        // 2. Uji penyimpanan payload XSS dengan URL https valid -> harus tampil aman (escaped)
        $payloadXss = "<script>alert('XSS_PERPUS_19')</script>";
        $goodPost = $this->post('/perpus/keamanan/ulasan', [
            'kode_buku' => 'BK-101',
            'pengulas' => 'Dafa Auditor',
            'ulasan' => $payloadXss,
            'referensi_url' => 'https://laravel.com/docs',
        ]);
        $goodPost->assertRedirect('/perpus/keamanan');

        $page = $this->get('/perpus/keamanan');
        $page->assertStatus(200);
        $page->assertSee('&lt;script&gt;alert(&#039;XSS_PERPUS_19&#039;)&lt;/script&gt;', false);
        $page->assertDontSee($payloadXss, false);
        $page->assertSee('https://laravel.com/docs');
    }

    /**
     * Verifikasi perbaikan DOM-based XSS pada view API Client Pertemuan 15
     * (memastikan tidak menggunakan innerHTML untuk merender baris tabel API).
     */
    public function test_view_api_client_pertemuan15_aman_dari_dom_xss(): void
    {
        $latihan15 = $this->get('/client-mahasiswa');
        $latihan15->assertStatus(200);
        $latihan15->assertSee('tdNama.textContent = mhs.nama;', false);
        $latihan15->assertDontSee('tbody.innerHTML +=', false);

        $tugas15 = $this->get('/perpus/katalog-api');
        $tugas15->assertStatus(200);
        $tugas15->assertSee('tdJudul.textContent = buku.judul_buku;', false);
        $tugas15->assertDontSee('tbody.innerHTML +=', false);
    }

    /**
     * Verifikasi konfigurasi Cookie HttpOnly & SameSite aktif sesuai standar keamanan Laravel.
     */
    public function test_konfigurasi_session_cookie_httponly_dan_samesite_aktif(): void
    {
        $this->assertTrue((bool) config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
    }
}
