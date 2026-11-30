<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Halaman utama direktori laboratorium (Tugas Pertemuan 13)
    public function index()
    {
        $daftar_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('tugas_pertemuan13.index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'daftar_lab' => $daftar_lab,
            'total_pc' => $total_pc,
            'status_aktif' => 'semua'
        ]);
    }

    // Halaman detail laboratorium
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode ' . $kode . ' tidak ditemukan.');
        }

        return view('tugas_pertemuan13.detail', [
            'lab' => $lab
        ]);
    }

    // Filter laboratorium berdasarkan status
    public function statusLab($status = 'Tersedia')
    {
        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('tugas_pertemuan13.index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucfirst($status),
            'daftar_lab' => $daftar_lab,
            'total_pc' => $total_pc,
            'status_aktif' => strtolower($status)
        ]);
    }
}
