<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LabKeamananLemahTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_lab_keamanan_lemah_dapat_diakses(): void
    {
        $response = $this->get('/lab-keamanan-lemah');

        $response->assertStatus(200);
        $response->assertSee('MODE RENTAN');
        $response->assertSee('AGT-001');
    }

    public function test_simulasi_sqli_berhasil_membocorkan_data_pada_mode_lemah(): void
    {
        $response = $this->get('/lab-keamanan-lemah?q=' . urlencode("' OR '1'='1"));

        $response->assertStatus(200);
        // Karena tanpa parameter binding, payload ' OR '1'='1 membocorkan seluruh data anggota
        $response->assertSee('rizky@kampus.ac.id');
        $response->assertSee('siti@kampus.ac.id');
        $response->assertSee('budi@kampus.ac.id');
    }

    public function test_simulasi_xss_tidak_di_escape_pada_mode_lemah(): void
    {
        $payload = "<script>alert('XSS_LEMAH')</script>";

        $post = $this->post('/lab-keamanan-lemah/komentar', [
            'pengirim' => 'Penguji Lemah',
            'isi_komentar' => $payload,
        ]);
        $post->assertRedirect('/lab-keamanan-lemah');

        $view = $this->get('/lab-keamanan-lemah');
        $view->assertStatus(200);
        // Karena menggunakan {!! !!}, tag <script> tampil mentah tanpa escaping
        $view->assertSee($payload, false);
    }
}
