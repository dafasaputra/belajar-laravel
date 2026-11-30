<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber laboratorium komputer disimpan di dalam Model
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB-01',
            'nama_lab' => 'Laboratorium Pemrograman Dasar',
            'penanggung_jawab' => 'Ahmad Fauzi, S.Kom., M.Cs.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 PC Core i7-12700, RAM 16GB, SSD 512GB, Proyektor Full HD, AC Split 2 PK, Whiteboard, Switch Gigabit 48-port'
        ],
        [
            'kode_lab' => 'LAB-02',
            'nama_lab' => 'Laboratorium Jaringan & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '30 PC Core i7, Cisco Router & Switch Layer 3, Rack Server, Crimping Tool Kit, Cable Tester, Proyektor, AC Split 2 PK'
        ],
        [
            'kode_lab' => 'LAB-03',
            'nama_lab' => 'Laboratorium Rekayasa Perangkat Lunak',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => '40 PC Core i9-13900, RAM 32GB, Dual Monitor, Smart Board Interaktif, Sound System, AC Central, Fiber Optic 1 Gbps'
        ],
        [
            'kode_lab' => 'LAB-04',
            'nama_lab' => 'Laboratorium Kecerdasan Buatan & Sains Data',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => '28 Workstation GPU NVIDIA RTX 4080 16GB, RAM 64GB, Akses High-Performance Computing Cluster, Proyektor 4K, Smart TV 65 Inch'
        ],
        [
            'kode_lab' => 'LAB-05',
            'nama_lab' => 'Laboratorium Multimedia & Pengembangan Game',
            'penanggung_jawab' => 'Dian Kusuma, M.Sn., M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '25 PC Gaming Rig RTX 4070, VR Headset Oculus Quest 2 & HTC Vive, Wacom Cintiq Pen Display, Sound Recording Booth, Studio Lighting'
        ]
    ];

    // Method Wajib 1: Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method Wajib 2: Mengembalikan satu data lab spesifik berdasarkan kode_lab
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            // Case-insensitive comparison
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method Wajib 3: Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        $statusClean = strtolower(trim($status));

        foreach (self::$daftar_lab as $lab) {
            $labStatus = strtolower($lab['status']);
            // Cocokkan persis atau kata kunci (misal: 'maintenance' cocok dengan 'sedang maintenance')
            if ($labStatus === $statusClean || (strpos($statusClean, 'maintenance') !== false && strpos($labStatus, 'maintenance') !== false) || (strpos($statusClean, 'tersedia') !== false && strpos($labStatus, 'tersedia') !== false)) {
                $hasil[] = $lab;
            }
        }

        return $hasil;
    }
}
