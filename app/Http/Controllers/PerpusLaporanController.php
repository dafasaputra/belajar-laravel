<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusLaporanController extends Controller
{
    // Data simulasi sirkulasi transaksi peminjaman & pengembalian buku perpustakaan
    private function ambilDataSirkulasi($status = 'Semua')
    {
        $semua_data = [
            [
                'id' => 'TRX-001',
                'nim' => '231011402048',
                'nama_anggota' => 'Muhammad Rahadian Dafa Saputra',
                'kode_buku' => 'BK-101',
                'judul_buku' => 'Belajar RESTful API Laravel Modern',
                'tgl_pinjam' => '2026-11-01',
                'tgl_kembali' => '2026-11-06',
                'lama_hari' => 5,
                'status' => 'Tepat Waktu',
                'denda' => 0
            ],
            [
                'id' => 'TRX-002',
                'nim' => '2410114001',
                'nama_anggota' => 'Rizky Pratama',
                'kode_buku' => 'BK-102',
                'judul_buku' => 'Pemrograman Web dengan Laravel 11',
                'tgl_pinjam' => '2026-11-03',
                'tgl_kembali' => '2026-11-13',
                'lama_hari' => 10,
                'status' => 'Terlambat',
                'denda' => 6000
            ],
            [
                'id' => 'TRX-003',
                'nim' => '2410114002',
                'nama_anggota' => 'Siti Nabila',
                'kode_buku' => 'BK-103',
                'judul_buku' => 'Manajemen Basis Data MySQL Modern',
                'tgl_pinjam' => '2026-11-05',
                'tgl_kembali' => '2026-11-17',
                'lama_hari' => 12,
                'status' => 'Terlambat',
                'denda' => 10000
            ],
            [
                'id' => 'TRX-004',
                'nim' => '2410114004',
                'nama_anggota' => 'Dimas Anggara',
                'kode_buku' => 'BK-104',
                'judul_buku' => 'Algoritma & Struktur Data Lanjutan',
                'tgl_pinjam' => '2026-11-10',
                'tgl_kembali' => '2026-11-16',
                'lama_hari' => 6,
                'status' => 'Tepat Waktu',
                'denda' => 0
            ],
            [
                'id' => 'TRX-005',
                'nim' => '2410114003',
                'nama_anggota' => 'Budi Hartono',
                'kode_buku' => 'BK-105',
                'judul_buku' => 'Desain Interaksi UI/UX Aplikasi Web',
                'tgl_pinjam' => '2026-11-15',
                'tgl_kembali' => '2026-11-24',
                'lama_hari' => 9,
                'status' => 'Terlambat',
                'denda' => 4000
            ]
        ];

        if ($status !== 'Semua') {
            return array_values(array_filter($semua_data, function ($item) use ($status) {
                return $item['status'] === $status;
            }));
        }

        return $semua_data;
    }

    private function hitungRekapSirkulasi($transaksi)
    {
        $total_denda = 0;
        $total_terlambat = 0;
        $total_tepat_waktu = 0;

        foreach ($transaksi as $item) {
            $total_denda += $item['denda'];
            if ($item['status'] === 'Terlambat') {
                $total_terlambat++;
            } else {
                $total_tepat_waktu++;
            }
        }

        return [
            'total_transaksi' => count($transaksi),
            'total_denda' => $total_denda,
            'total_terlambat' => $total_terlambat,
            'total_tepat_waktu' => $total_tepat_waktu
        ];
    }

    // 1. Halaman Utama Laporan Sirkulasi Perpustakaan
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $transaksi = $this->ambilDataSirkulasi($status);
        $rekap = $this->hitungRekapSirkulasi($transaksi);

        return view('tugas_pertemuan17.index', [
            'transaksi' => $transaksi,
            'status_aktif' => $status,
            'rekap' => $rekap
        ]);
    }

    // 2. Export ke Format PDF Dokumen Resmi Perpustakaan
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');
        $transaksi = $this->ambilDataSirkulasi($status);
        $rekap = $this->hitungRekapSirkulasi($transaksi);

        $pdf = Pdf::loadView('tugas_pertemuan17.pdf', [
            'transaksi' => $transaksi,
            'status_aktif' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Sirkulasi-Perpus-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export ke Format Excel (CSV UTF-8 BOM)
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $transaksi = $this->ambilDataSirkulasi($status);
        $rekap = $this->hitungRekapSirkulasi($transaksi);

        $nama_file = 'Laporan-Sirkulasi-Perpus-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($transaksi, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($handle, ['No', 'ID Transaksi', 'NIM', 'Nama Anggota', 'Kode Buku', 'Judul Buku', 'Tgl Pinjam', 'Tgl Kembali', 'Durasi (Hari)', 'Status', 'Denda (Rp)'], ';');

            // Baris Data
            $no = 1;
            foreach ($transaksi as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['id'],
                    $row['nim'],
                    $row['nama_anggota'],
                    $row['kode_buku'],
                    $row['judul_buku'],
                    $row['tgl_pinjam'],
                    $row['tgl_kembali'],
                    $row['lama_hari'],
                    $row['status'],
                    $row['denda']
                ], ';');
            }

            // Rekapitulasi di bawah tabel
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', '', '', '', '', '', 'TOTAL TRANSAKSI', $rekap['total_transaksi']], ';');
            fputcsv($handle, ['', '', '', '', '', '', '', '', '', 'TOTAL BUKU TERLAMBAT', $rekap['total_terlambat']], ';');
            fputcsv($handle, ['', '', '', '', '', '', '', '', '', 'TOTAL BUKU TEPAT WAKTU', $rekap['total_tepat_waktu']], ';');
            fputcsv($handle, ['', '', '', '', '', '', '', '', '', 'TOTAL PENERIMAAN DENDA (Rp)', $rekap['total_denda']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
