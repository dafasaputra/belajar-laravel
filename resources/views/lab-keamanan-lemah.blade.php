<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Keamanan Lemah (Mode Rentan XSS &amp; SQLi)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fef2f2; padding: 24px; color: #1e293b; }
        .banner { max-width: 1080px; margin: 0 auto 20px; background: #991b1b; color: #fff; padding: 16px 22px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .banner a { background: #fff; color: #991b1b; padding: 8px 14px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 13px; }
        .grid { display: flex; gap: 20px; max-width: 1080px; margin: auto; align-items: flex-start; flex-wrap: wrap; }
        .card { flex: 1; min-width: 320px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(153,27,27,0.12); border-top: 4px solid #dc2626; }
        h3 { margin-top: 0; color: #991b1b; border-bottom: 2px solid #fecaca; padding-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 8px; margin: 6px 0 12px; border: 1px solid #fca5a5; border-radius: 5px; box-sizing: border-box; }
        button { background: #dc2626; color: #fff; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-reset { background: #475569; font-size: 12px; padding: 6px 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #fecaca; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #991b1b; color: #fff; }
        .sql-box { background: #1e293b; color: #fde047; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; margin-top: 10px; word-break: break-all; }
        .alert-warn { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 13px; border-left: 4px solid #dc2626; }
        .komen { background: #fff1f2; border: 1px solid #fecaca; padding: 10px; border-radius: 6px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="banner">
        <div>
            <h2 style="margin:0;">MODE RENTAN — Lab Keamanan Lemah (Tanpa Proteksi XSS, SQLi, &amp; CSRF)</h2>
            <small>Khusus simulasi pembelajaran lokal untuk membandingkan celah keamanan sebelum dimitigasi.</small>
        </div>
        <a href="{{ url('/lab-keamanan') }}">Buka Mode Aman (/lab-keamanan) &rarr;</a>
    </div>

    <div class="grid">
        <!-- PANEL 1: PENCARIAN RENTAN SQL INJECTION & REFLECTED XSS -->
        <div class="card">
            <h3>1. Pencarian Anggota (String Concatenation — Rentan SQLi)</h3>
            <form method="GET" action="{{ url('/lab-keamanan-lemah') }}">
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Uji SQLi: ' OR '1'='1 atau ' UNION SELECT 1,2,3,4,5,6,7 -- ">
                <select name="sort">
                    <option value="kode_anggota" {{ $sort === 'kode_anggota' ? 'selected' : '' }}>Urutkan: Kode Anggota</option>
                    <option value="nama" {{ $sort === 'nama' ? 'selected' : '' }}>Urutkan: Nama Anggota</option>
                </select>
                <button type="submit">Cari (Mode Rentan)</button>
            </form>

            @if (!empty($keyword))
                {{-- [BAHAYA - RENTAN REFLECTED XSS] Mencetak input pencarian tanpa escaping --}}
                <p style="font-size: 13px; margin-top: 10px;">
                    Hasil pencarian untuk: <b>{!! $keyword !!}</b>
                </p>
            @endif

            <div class="sql-box">
                <b>Query SQL yang Dieksekusi:</b><br>
                {{ $sqlExecuted }}
            </div>

            @if ($sqlError)
                <div class="alert-warn" style="margin-top: 10px;">
                    <b>SQL Error Mentah (Bocoran Struktur DB):</b><br>
                    {{ $sqlError }}
                </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Anggota</th>
                        <th>Email Kampus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $a)
                        <tr>
                            <td>{{ $a->kode_anggota ?? ($a->{2} ?? '-') }}</td>
                            <td>{{ $a->nama ?? ($a->{3} ?? '-') }}</td>
                            <td>{{ $a->email ?? ($a->{4} ?? '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PANEL 2: PAPAN KOMENTAR RENTAN STORED XSS & TANPA CSRF -->
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3 style="margin:0; border:none; padding:0;">2. Papan Komentar (Tanpa Escaping &amp; Tanpa @csrf)</h3>
                <form method="POST" action="{{ url('/lab-keamanan-lemah/reset') }}" style="margin:0;">
                    <button type="submit" class="btn-reset">Reset Komentar</button>
                </form>
            </div>
            <hr style="border:none; border-top:2px solid #fecaca; margin-bottom:12px;">

            @if (session('peringatan'))
                <div class="alert-warn">{{ session('peringatan') }}</div>
            @endif

            {{-- [BAHAYA - RENTAN CSRF] Tidak menyertakan @csrf --}}
            <form method="POST" action="{{ url('/lab-keamanan-lemah/komentar') }}">
                <input type="text" name="pengirim" placeholder="Nama Pengirim">
                <textarea name="isi_komentar" rows="3" placeholder="Uji XSS: <script>alert('XSS')</script> atau <img src=x onerror=alert(1)>"></textarea>
                <button type="submit">Kirim Komentar (Tanpa Keamanan)</button>
            </form>

            @foreach ($komentar as $k)
                <div class="komen">
                    {{-- [BAHAYA - RENTAN STORED XSS] Mencetak isi komentar mentah dengan {!! !!} --}}
                    <b>{!! $k->pengirim !!}</b><br>
                    {!! $k->isi_komentar !!}
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
