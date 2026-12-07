<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Anggota;
use App\Models\Komentar;

class LabKeamananLemahController extends Controller
{
    public function index(Request $request)
    {
        // Mengisi 3 data awal jika tabel anggotas masih kosong
        if (Anggota::count() === 0) {
            $dataAwal = [
                ['kode_anggota' => 'AGT-001', 'nama' => 'Rizky Pratama', 'email' => 'rizky@kampus.ac.id', 'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-002', 'nama' => 'Siti Nabila',   'email' => 'siti@kampus.ac.id',  'status' => 'Aktif'],
                ['kode_anggota' => 'AGT-003', 'nama' => 'Budi Hartono',  'email' => 'budi@kampus.ac.id',  'status' => 'Aktif'],
            ];

            foreach ($dataAwal as $row) {
                Anggota::firstOrCreate(['kode_anggota' => $row['kode_anggota']], $row);
            }
        }

        // [RENTAN SQLi] Mengambil input mentah tanpa validasi & tanpa whitelist kolom sort
        $keyword = $request->query('q', '');
        $sort = $request->query('sort', 'kode_anggota');
        $sqlExecuted = '';
        $sqlError = null;
        $anggota = [];

        try {
            if ($keyword !== null && $keyword !== '') {
                // [BAHAYA - RENTAN SQL INJECTION] Penggabungan variabel langsung ke string SQL!
                $sqlExecuted = "SELECT * FROM anggotas WHERE kode_anggota = '$keyword' OR nama = '$keyword' ORDER BY $sort ASC";
            } else {
                // [BAHAYA - RENTAN SQL INJECTION] Parameter $sort tanpa whitelist
                $sqlExecuted = "SELECT * FROM anggotas ORDER BY $sort ASC";
            }

            $anggota = DB::select($sqlExecuted);
        } catch (\Throwable $e) {
            // Menampilkan pesan error SQL mentah (Information Disclosure)
            $sqlError = $e->getMessage();
        }

        // Mengambil daftar komentar untuk dirender mentah (Stored XSS)
        $komentar = Komentar::latest()->get();

        return view('lab-keamanan-lemah', [
            'anggota'     => $anggota,
            'komentar'    => $komentar,
            'keyword'     => $keyword,
            'sort'        => $sort,
            'sqlExecuted' => $sqlExecuted,
            'sqlError'    => $sqlError,
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        // [RENTAN] Tanpa validasi $request->validate() dan tanpa proteksi CSRF
        $pengirim = $request->input('pengirim') ?: 'Anonim';
        $isiKomentar = $request->input('isi_komentar') ?: '-';

        Komentar::create([
            'pengirim'     => $pengirim,
            'isi_komentar' => $isiKomentar,
        ]);

        return redirect('/lab-keamanan-lemah')
            ->with('peringatan', 'Komentar disimpan TANPA validasi & dirender mentah ({!! !!})!');
    }

    public function resetKomentar()
    {
        Komentar::truncate();

        return redirect('/lab-keamanan-lemah')
            ->with('peringatan', 'Semua komentar uji coba telah dibersihkan.');
    }
}
