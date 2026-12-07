<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit &amp; Uji Keamanan E-Perpustakaan (Anti-XSS &amp; Anti-SQLi)</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; padding: 24px; color: #0f172a; }
        .banner { max-width: 1120px; margin: 0 auto 20px; background: #1e3a8a; color: #fff; padding: 18px 24px; border-radius: 10px; box-shadow: 0 4px 12px rgba(30,58,138,0.18); }
        .banner h2 { margin: 0 0 6px; font-size: 20px; }
        .banner p { margin: 0; font-size: 13px; color: #dbeafe; }
        .grid { display: flex; gap: 20px; max-width: 1120px; margin: auto; align-items: flex-start; flex-wrap: wrap; }
        .card { flex: 1; min-width: 340px; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        h3 { margin-top: 0; color: #1e3a8a; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; font-size: 16px; }
        label { font-size: 13px; font-weight: 600; color: #334155; display: block; margin-top: 4px; }
        input, select, textarea { width: 100%; padding: 8px 10px; margin: 4px 0 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 13px; }
        button { background: #1e3a8a; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 13px; }
        button:hover { background: #1d4ed8; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; font-size: 13px; }
        th { background: #1e3a8a; color: #fff; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px 12px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; border-left: 4px solid #16a34a; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px 12px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; border-left: 4px solid #dc2626; }
        .ulasan-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 12px; border-radius: 8px; margin-top: 10px; font-size: 13px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; background: #dbeafe; color: #1e40af; font-size: 11px; font-weight: bold; }
        .audit-summary { max-width: 1120px; margin: 20px auto 0; background: #fff; padding: 16px 20px; border-radius: 10px; border-left: 5px solid #16a34a; box-shadow: 0 2px 8px rgba(0,0,0,0.05); font-size: 13px; }
    </style>
</head>
<body>
    <div class="banner">
        <h2>Audit &amp; Laboratorium Keamanan E-Perpustakaan (Anti-XSS, Anti-SQLi &amp; Anti-CSRF)</h2>
        <p>Proyek Web Mandiri Pertemuan 19 — Validasi Server-Side, Eloquent Parameter Binding, Whitelist orderBy, Proteksi URL &amp; Blade Escaping</p>
    </div>

    <div class="grid">
        <!-- PANEL 1: PENCARIAN KATALOG BUKU ANTI-SQL INJECTION -->
        <div class="card">
            <h3>1. Pencarian Katalog Buku (Eloquent Parameter Binding)</h3>
            <form method="GET" action="{{ url('/perpus/keamanan') }}">
                <label>Kata Kunci Pencarian (Kode / Judul / Penulis)</label>
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Uji SQLi: ' OR '1'='1 atau ' UNION SELECT 1,2,3 --">

                <label>Urutkan Berdasarkan (Whitelist Kolom)</label>
                <select name="sort">
                    <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Kode Buku</option>
                    <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Judul Buku</option>
                    <option value="penulis" {{ $sort === 'penulis' ? 'selected' : '' }}>Penulis</option>
                    <option value="stok" {{ $sort === 'stok' ? 'selected' : '' }}>Stok</option>
                </select>
                <button type="submit">Cari Katalog Aman</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $b)
                        <tr>
                            <td><b>{{ $b->kode_buku }}</b></td>
                            <td>{{ $b->judul_buku }}</td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->stok }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Data buku tidak ditemukan (Payload SQLi berhasil ditangkal oleh Parameter Binding).</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PANEL 2: ULASAN BUKU ANTI-XSS & VALIDASI URL -->
        <div class="card">
            <h3>2. Ulasan &amp; Referensi Buku (Blade @{{ }} &amp; URL http/https)</h3>

            @if (session('sukses'))
                <div class="alert-ok">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">
                    @foreach ($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ url('/perpus/keamanan/ulasan') }}">
                @csrf
                <label>Kode Buku</label>
                <input type="text" name="kode_buku" value="{{ old('kode_buku', 'BK-101') }}" placeholder="Misal: BK-101" required>

                <label>Nama Pengulas</label>
                <input type="text" name="pengulas" value="{{ old('pengulas') }}" placeholder="Nama Anda" required>

                <label>Tautan Referensi (Opsional — Wajib http:// atau https://)</label>
                <input type="text" name="referensi_url" value="{{ old('referensi_url') }}" placeholder="https://laravel.com/docs (Tolak javascript:alert(1))">

                <label>Isi Ulasan</label>
                <textarea name="ulasan" rows="3" placeholder="Uji XSS: <script>alert('XSS')</script> atau <img src=x onerror=alert(1)>" required>{{ old('ulasan') }}</textarea>

                <button type="submit">Kirim Ulasan Aman</button>
            </form>

            @foreach ($ulasans as $u)
                <div class="ulasan-box">
                    <span class="badge">{{ $u->kode_buku }}</span>
                    <b>{{ $u->pengulas }}</b><br>
                    <div style="margin-top: 6px;">{{ $u->ulasan }}</div>
                    @if (!empty($u->referensi_url))
                        <div style="margin-top: 6px;">
                            Referensi: <a href="{{ $u->referensi_url }}" target="_blank" rel="noopener noreferrer">{{ $u->referensi_url }}</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="audit-summary">
        <b>Status Pertahanan Berlapis E-Perpustakaan:</b>
        Output Escaping Blade <code>@{{ }}</code> Aktif &bull;
        DOM XSS API Client (`innerHTML`) Telah Diperbaiki ke `textContent` &bull;
        Eloquent Parameter Binding &amp; Whitelist <code>orderBy</code> Aktif &bull;
        Validasi Tautan <code>url:http,https</code> Aktif &bull;
        <code>@csrf</code>, <code>$fillable</code>, dan Cookie <code>http_only=true</code> Terverifikasi.
    </div>
</body>
</html>
