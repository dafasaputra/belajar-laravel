<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\UlasanBuku;

class PerpusKeamananController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan koleksi buku awal tersedia jika tabel masih kosong
        if (Buku::count() === 0) {
            $dataAwal = [
                ['kode_buku' => 'BK-101', 'judul_buku' => 'Belajar RESTful API Laravel Modern', 'penulis' => 'Septa, M.Kom.', 'stok' => 15],
                ['kode_buku' => 'BK-102', 'judul_buku' => 'Keamanan Aplikasi Web & OWASP Top 10', 'penulis' => 'Rizky Pratama', 'stok' => 8],
                ['kode_buku' => 'BK-103', 'judul_buku' => 'Manajemen Basis Data MySQL Modern', 'penulis' => 'Siti Nabila', 'stok' => 12],
            ];

            foreach ($dataAwal as $row) {
                Buku::firstOrCreate(['kode_buku' => $row['kode_buku']], $row);
            }
        }

        // Validasi input filter pencarian secara ketat di sisi server
        $request->validate([
            'q'    => 'nullable|string|max:100',
            'sort' => 'nullable|string|max:30',
        ]);

        // 1. WHITELIST KOLOM PENGURUTAN (Mencegah SQL Injection via orderBy dinamis)
        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'penulis', 'stok'];
        $sortInput = $request->query('sort', 'kode_buku');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_buku';

        // 2. PENCARIAN AMAN ANTI-SQL INJECTION (Eloquent ORM Parameter Binding)
        $keyword = $request->query('q');
        $query = Buku::query();

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_buku', 'like', '%' . $keyword . '%')
                         ->orWhere('judul_buku', 'like', '%' . $keyword . '%')
                         ->orWhere('penulis', 'like', '%' . $keyword . '%');
            });
        }

        $bukus = $query->orderBy($sort, 'asc')->get();

        // 3. Mengambil daftar ulasan buku terbaru
        $ulasans = UlasanBuku::latest()->get();

        return view('tugas_pertemuan19.index', [
            'bukus'   => $bukus,
            'ulasans' => $ulasans,
            'keyword' => $keyword,
            'sort'    => $sort,
        ]);
    }

    public function simpanUlasan(Request $request)
    {
        // Validasi ketat server-side termasuk validasi protokol tautan URL (anti javascript: XSS)
        $validated = $request->validate([
            'kode_buku'     => 'required|string|max:50',
            'pengulas'      => 'required|string|max:80',
            'ulasan'        => 'required|string|max:400',
            'referensi_url' => 'nullable|url:http,https|max:255',
        ]);

        // Menyimpan hanya field tervalidasi (Anti Mass Assignment via $fillable)
        UlasanBuku::create($validated);

        return redirect('/perpus/keamanan')
            ->with('sukses', 'Ulasan buku berhasil disimpan dengan validasi URL & Blade Auto-Escaping!');
    }
}
