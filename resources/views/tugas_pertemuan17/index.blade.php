<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sirkulasi & Denda E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 1050px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3a8a; border-bottom: 3px solid #2563eb; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #cbd5e1; font-weight: 500; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #1e293b; }
        .btn-pdf { background: #dc2626; }
        .btn-preview { background: #ea580c; }
        .btn-excel { background: #16a34a; }
        .btn-print { background: #0284c7; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        th, td { padding: 11px 12px; border: 1px solid #e2e8f0; text-align: left; }
        th { background: #1e3a8a; color: white; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 4px 9px; border-radius: 10px; color: white; font-size: 11px; font-weight: bold; display: inline-block; }
        .bg-sukses { background: #16a34a; }
        .bg-denda { background: #dc2626; }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .summary-card { padding: 15px; background: #eff6ff; border-left: 4px solid #2563eb; border-radius: 6px; }
        .summary-card h4 { margin: 0 0 5px 0; color: #1e40af; font-size: 13px; text-transform: uppercase; }
        .summary-card p { margin: 0; font-size: 18px; font-weight: bold; color: #0f172a; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Laporan Sirkulasi &amp; Denda E-Perpustakaan (Status: {{ $status_aktif }})</h2>

    <!-- Toolbar Filter dan Export (Disembunyikan saat Print) -->
    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/perpus/laporan') }}">
            <label><b>Filter Status:</b></label>
            <select name="status">
                <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="Tepat Waktu" {{ $status_aktif == 'Tepat Waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                <option value="Terlambat" {{ $status_aktif == 'Terlambat' ? 'selected' : '' }}>Terlambat (Denda)</option>
            </select>
            <button type="submit" class="btn btn-filter">Terapkan Filter</button>
        </form>
        <div>
            <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
            <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
            <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
        </div>
    </div>

    <!-- Tabel Data Sirkulasi -->
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 10%;">ID Trx</th>
                <th style="width: 20%;">Peminjam</th>
                <th style="width: 25%;">Judul Buku</th>
                <th style="width: 10%;">Tgl Pinjam</th>
                <th style="width: 10%;">Tgl Kembali</th>
                <th class="text-center" style="width: 10%;">Status</th>
                <th class="text-right" style="width: 10%;">Denda (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td><b>{{ $item['id'] }}</b></td>
                <td>{{ $item['nama_anggota'] }}<br><small style="color: #64748b;">NIM: {{ $item['nim'] }}</small></td>
                <td>{{ $item['judul_buku'] }}<br><small style="color: #64748b;">Kode: {{ $item['kode_buku'] }}</small></td>
                <td>{{ $item['tgl_pinjam'] }}</td>
                <td>{{ $item['tgl_kembali'] }}</td>
                <td class="text-center">
                    @if ($item['status'] === 'Tepat Waktu')
                        <span class="badge bg-sukses">Tepat Waktu</span>
                    @else
                        <span class="badge bg-denda">Terlambat</span>
                    @endif
                </td>
                <td class="text-right">Rp {{ number_format($item['denda'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Ringkasan Rekapitulasi -->
    <div class="summary-grid">
        <div class="summary-card">
            <h4>Total Transaksi</h4>
            <p>{{ $rekap['total_transaksi'] }} Transaksi</p>
        </div>
        <div class="summary-card" style="border-left-color: #16a34a;">
            <h4 style="color: #16a34a;">Tepat Waktu</h4>
            <p>{{ $rekap['total_tepat_waktu'] }} Buku</p>
        </div>
        <div class="summary-card" style="border-left-color: #dc2626;">
            <h4 style="color: #dc2626;">Terlambat</h4>
            <p>{{ $rekap['total_terlambat'] }} Buku</p>
        </div>
        <div class="summary-card" style="border-left-color: #ea580c;">
            <h4 style="color: #ea580c;">Total Penerimaan Denda</h4>
            <p>Rp {{ number_format($rekap['total_denda'], 0, ',', '.') }}</p>
        </div>
    </div>
</div>
</body>
</html>
