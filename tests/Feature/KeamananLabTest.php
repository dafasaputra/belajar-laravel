<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class KeamananLabTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Memastikan halaman utama Lab Keamanan dapat diakses dan menampilkan data awal anggota.
     */
    public function test_halaman_lab_keamanan_dapat_diakses(): void
    {
        $response = $this->get('/lab-keamanan');

        $response->assertStatus(200);
        $response->assertSee('Laboratorium Pengujian Keamanan Web Laravel');
        $response->assertSee('AGT-001');
        $response->assertSee('Rizky Pratama');
    }

    /**
     * Uji Anti-SQL Injection dengan payload ' OR '1'='1 dan ' UNION SELECT 1,2,3 --
     */
    public function test_pencarian_menangkal_payload_sql_injection(): void
    {
        $payload1 = $this->get('/lab-keamanan?q=' . urlencode("' OR '1'='1"));
        $payload1->assertStatus(200);
        $payload1->assertSee('Data tidak ditemukan (Payload SQLi berhasil ditangkal).');
        $payload1->assertDontSee('rizky@kampus.ac.id');

        $payload2 = $this->get('/lab-keamanan?q=' . urlencode("' UNION SELECT 1,2,3 -- "));
        $payload2->assertStatus(200);
        $payload2->assertSee('Data tidak ditemukan (Payload SQLi berhasil ditangkal).');
    }

    /**
     * Uji Whitelist Kolom Pengurutan (mencegah injeksi pada parameter sort).
     */
    public function test_parameter_sort_tidak_valid_dikembalikan_ke_whitelist(): void
    {
        $response = $this->get('/lab-keamanan?sort=' . urlencode('id;DROP TABLE anggotas'));

        $response->assertStatus(200);
        $response->assertSee('AGT-001');
    }

    /**
     * Uji Anti-XSS pada papan komentar: payload script harus di-escape menjadi entitas HTML.
     */
    public function test_komentar_melakukan_html_escaping_untuk_payload_xss(): void
    {
        $payloadScript = "<script>alert('XSS_TEST_19')</script>";
        $payloadImg = "<img src=x onerror=alert('IMG_XSS_19')>";

        $post1 = $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'Penguji Keamanan',
            'isi_komentar' => $payloadScript,
        ]);
        $post1->assertRedirect('/lab-keamanan');

        $post2 = $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'Auditor',
            'isi_komentar' => $payloadImg,
        ]);
        $post2->assertRedirect('/lab-keamanan');

        $view = $this->get('/lab-keamanan');
        $view->assertStatus(200);
        $view->assertSee('&lt;script&gt;alert(&#039;XSS_TEST_19&#039;)&lt;/script&gt;', false);
        $view->assertSee('&lt;img src=x onerror=alert(&#039;IMG_XSS_19&#039;)&gt;', false);
        $view->assertDontSee($payloadScript, false);
        $view->assertDontSee($payloadImg, false);
    }
}
