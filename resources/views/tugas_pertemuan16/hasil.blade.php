<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Evaluasi Peminjaman - {{ $id }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 580px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-top: 15px; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
        .info-row { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px dashed #eee; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Hasil Evaluasi Denda &amp; Peminjaman Buku</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        <div class="info-row"><span><b>ID Transaksi:</b></span> <span>{{ $id }}</span></div>
        <div class="info-row"><span><b>Nama Anggota:</b></span> <span>{{ $trx['nama_anggota'] }}</span></div>
        <div class="info-row"><span><b>Judul Buku:</b></span> <span>{{ $trx['judul_buku'] }} ({{ $trx['kode_buku'] }})</span></div>
        <div class="info-row"><span><b>Lama Pinjam:</b></span> <span>{{ $trx['lama_pinjam_hari'] }} Hari</span></div>
        <div class="info-row"><span><b>Batas Normal:</b></span> <span>7 Hari</span></div>

        @if (!$pesan_error)
            <div class="alert-sukses">
                <b>Status: Berhasil Diproses</b><br>
                Keterlambatan: <b>{{ $hari_keterlambatan }} Hari</b><br>
                Total Denda: <b>Rp {{ number_format($total_denda, 0, ',', '.') }}</b>
            </div>
        @endif

        <a href="{{ url('/perpus/peminjaman') }}" class="btn">&laquo; Kembali ke Daftar Transaksi</a>
    </div>
</body>
</html>
