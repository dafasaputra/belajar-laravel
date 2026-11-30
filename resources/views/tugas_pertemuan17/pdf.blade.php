<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Sirkulasi &amp; Denda E-Perpustakaan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.4; }
        .kop-surat { text-align: center; border-bottom: 3px double #0f172a; padding-bottom: 10px; margin-bottom: 18px; }
        .kop-surat h2 { margin: 0; font-size: 16px; text-transform: uppercase; color: #0f172a; }
        .kop-surat h4 { margin: 3px 0; font-size: 12px; font-weight: normal; color: #334155; }
        .kop-surat p { margin: 2px 0; font-size: 9px; color: #64748b; }
        .meta-info { width: 100%; margin-bottom: 12px; font-size: 10.5px; }
        .meta-info td { padding: 2px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #475569; padding: 6px 8px; text-align: left; font-size: 10px; }
        .data-table th { background-color: #1e3a8a; color: #ffffff; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f1f5f9; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 35px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; font-size: 10.5px; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
<!-- KOP SURAT RESMI INSTANSI -->
<div class="kop-surat">
    <h2>Unit Pelaksana Teknis (UPT) Perpustakaan Digital</h2>
    <h4>Laporan Rekapitulasi Sirkulasi Peminjaman &amp; Denda Keterlambatan</h4>
    <p>Gedung Perpustakaan Pusat Lt. 1-3 | Website: perpus.kampus.ac.id | Email: sirkulasi@perpus.kampus.ac.id</p>
</div>

<!-- INFORMASI LAPORAN -->
<table class="meta-info">
    <tr>
        <td style="width: 22%;"><b>Filter Status</b></td>
        <td style="width: 28%;">: {{ $status_aktif }}</td>
        <td style="width: 22%;"><b>Tanggal Cetak</b></td>
        <td style="width: 28%;">: {{ $tanggal_cetak }}</td>
    </tr>
    <tr>
        <td><b>Jumlah Data</b></td>
        <td>: {{ count($transaksi) }} Peminjaman</td>
        <td><b>Status Dokumen</b></td>
        <td>: Resmi (Tervalidasi Sistem)</td>
    </tr>
</table>

<!-- TABEL DATA SIRKULASI UTAMA -->
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 12%;">ID Trx</th>
            <th style="width: 23%;">Peminjam (NIM)</th>
            <th style="width: 28%;">Judul Buku</th>
            <th style="width: 10%;">Tgl Pinjam</th>
            <th style="width: 10%;">Tgl Kembali</th>
            <th style="width: 12%;">Denda (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transaksi as $item)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $item['id'] }}</td>
            <td>{{ $item['nama_anggota'] }} ({{ $item['nim'] }})</td>
            <td>{{ $item['judul_buku'] }} [{{ $item['kode_buku'] }}]</td>
            <td class="text-center">{{ $item['tgl_pinjam'] }}</td>
            <td class="text-center">{{ $item['tgl_kembali'] }}</td>
            <td class="text-right">Rp {{ number_format($item['denda'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="6" class="text-right">Total Transaksi Diproses</td>
            <td class="text-right">{{ $rekap['total_transaksi'] }} Transaksi</td>
        </tr>
        <tr class="total-row">
            <td colspan="6" class="text-right">Total Buku Terlambat</td>
            <td class="text-right">{{ $rekap['total_terlambat'] }} Buku</td>
        </tr>
        <tr class="total-row" style="background-color: #dbeafe;">
            <td colspan="6" class="text-right">TOTAL PENERIMAAN DENDA</td>
            <td class="text-right">Rp {{ number_format($rekap['total_denda'], 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<!-- BLOK TANDA TANGAN PENGESAHAN -->
<table class="ttd-table">
    <tr>
        <td>
            Mengetahui,<br>
            <b>Kepala UPT Perpustakaan</b>
            <div class="ruang-ttd"></div>
            <u><b>( Dr. Hendra Wijaya, M.Hum. )</b></u><br>
            NIP. 19780512 200501 1 002
        </td>
        <td>
            Tangerang Selatan, {{ $tanggal_cetak }}<br>
            <b>Petugas Layanan Sirkulasi</b>
            <div class="ruang-ttd"></div>
            <u><b>( Siti Rahmawati, S.I.Pust. )</b></u><br>
            NIP. 19890214 201402 2 001
        </td>
    </tr>
</table>
</body>
</html>
