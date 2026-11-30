<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Perpustakaan - Simulasi Error Handling & Debugging Sirkulasi</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #2980b9; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
        .btn-debug { background: #8e44ad; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #eef2f7; color: #333; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Panel Pengujian &amp; Error Handling Sirkulasi E-Perpustakaan</h2>
        <p>Silakan pilih skenario pengujian transaksi peminjaman buku untuk menguji validasi, Try-Catch, dan Debugging:</p>
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Lama Pinjam</th>
                    <th>Aksi Pengujian</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi as $id => $item)
                <tr>
                    <td><b>{{ $id }}</b></td>
                    <td>{{ $item['nama_anggota'] }}</td>
                    <td>{{ $item['judul_buku'] }} <br><span class="badge">{{ $item['kode_buku'] }}</span></td>
                    <td>{{ $item['lama_pinjam_hari'] }} Hari</td>
                    <td>
                        <a href="{{ url('/perpus/peminjaman/hitung/' . $id) }}" class="btn">Hitung Denda</a>
                        <a href="{{ url('/perpus/peminjaman/hitung/' . $id . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b> <a href="{{ url('/perpus/peminjaman/hitung/TRX-99999') }}">Klik di sini untuk menguji ID Transaksi yang tidak terdaftar (TRX-99999)</a>
        </p>
    </div>
</body>
</html>
