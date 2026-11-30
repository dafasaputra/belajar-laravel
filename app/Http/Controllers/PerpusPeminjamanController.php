<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusPeminjamanController extends Controller
{
    private $data_transaksi = [
        'TRX-001' => [
            'nama_anggota' => 'Muhammad Rahadian Dafa Saputra',
            'judul_buku' => 'Belajar RESTful API Laravel Modern',
            'kode_buku' => 'BK-101',
            'lama_pinjam_hari' => 5,
            'tarif_denda_per_hari' => 2000
        ],
        'TRX-002' => [
            'nama_anggota' => 'Rizky Pratama',
            'judul_buku' => 'Pemrograman Web dengan Laravel 11',
            'kode_buku' => 'BK-102',
            'lama_pinjam_hari' => 10,
            'tarif_denda_per_hari' => 2000
        ],
        'TRX-003' => [
            'nama_anggota' => 'Budi Hartono (Kasus Error)',
            'judul_buku' => 'Basis Data Lanjutan MySQL',
            'kode_buku' => 'BK-103',
            'lama_pinjam_hari' => 95, // Melebihi batas toleransi maksimal sistem (60 hari)
            'tarif_denda_per_hari' => 2000
        ]
    ];

    public function index()
    {
        return view('tugas_pertemuan16.index', [
            'transaksi' => $this->data_transaksi
        ]);
    }

    public function hitungDenda(Request $request, $id)
    {
        if (!isset($this->data_transaksi[$id])) {
            Log::warning("Percobaan akses transaksi perpustakaan tidak terdaftar: " . $id);
            abort(404, "Data transaksi peminjaman buku dengan ID {$id} tidak ditemukan di sistem perpustakaan.");
        }

        $trx = $this->data_transaksi[$id];

        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa isi data transaksi peminjaman buku sebelum kalkulasi',
                'id_transaksi' => $id,
                'data_transaksi' => $trx
            ]);
        }

        $batas_maksimal_hari = 7;

        try {
            if ($trx['lama_pinjam_hari'] <= 0) {
                throw new \Exception("Durasi hari pinjam tidak valid (kurang dari atau sama dengan 0 hari).");
            }

            if ($trx['lama_pinjam_hari'] > 60) {
                throw new \Exception("Durasi peminjaman ekstrem ({$trx['lama_pinjam_hari']} hari) melebihi batas maksimal toleransi sistem perpustakaan (60 hari). Buku diduga hilang/rusak.");
            }

            $hari_keterlambatan = max(0, $trx['lama_pinjam_hari'] - $batas_maksimal_hari);
            $total_denda = $hari_keterlambatan * $trx['tarif_denda_per_hari'];

            Log::info("Perhitungan denda peminjaman ID {$id} berhasil diproses.", [
                'hari_terlambat' => $hari_keterlambatan,
                'total_denda' => $total_denda
            ]);

            return view('tugas_pertemuan16.hasil', [
                'id' => $id,
                'trx' => $trx,
                'hari_keterlambatan' => $hari_keterlambatan,
                'total_denda' => $total_denda,
                'pesan_error' => null
            ]);
        } catch (\Throwable $e) {
            Log::error("Error Perhitungan Denda Peminjaman ID {$id}: " . $e->getMessage());

            return view('tugas_pertemuan16.hasil', [
                'id' => $id,
                'trx' => $trx,
                'hari_keterlambatan' => 0,
                'total_denda' => 0,
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}
