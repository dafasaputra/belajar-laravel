# Materi Penjelasan & Panduan Testing — Pertemuan 13, 14 & 15

---

## BAGIAN A: MATERI PENJELASAN

---

### Pertemuan 13 — Arsitektur MVC pada Framework Laravel

**Apa itu MVC?**
MVC adalah pola arsitektur perangkat lunak yang membagi kode aplikasi menjadi 3 komponen utama agar lebih terstruktur, mudah dikelola, dan tidak berantakan.

| Komponen | Lokasi di Laravel | Peran / Analogi |
|---|---|---|
| **Model** | `app/Models/` | **Gudang Data** — Mengelola dan menyediakan data. Tidak tahu apa-apa tentang tampilan. |
| **View** | `resources/views/` | **Tampilan / Piring Saji** — Menampilkan data dalam bentuk HTML ke pengguna. Tidak boleh mengolah data. |
| **Controller** | `app/Http/Controllers/` | **Pelayan (Waiter)** — Menerima permintaan dari Route, mengambil data dari Model, lalu mengirimkannya ke View. |
| **Route** | `routes/web.php` | **Resepsionis** — Menerima URL dari browser dan meneruskannya ke Controller yang tepat. |

**Alur kerja MVC di proyek ini:**
```
Browser → Route (web.php) → Controller → Model (ambil data) → Controller (kirim data) → View (tampilkan HTML) → Browser
```

**Apa yang dikerjakan di Latihan Pertemuan 13 (Katalog Mata Kuliah):**
- **Model `MataKuliah.php`** menyimpan data statis 4 mata kuliah dalam array PHP dan menyediakan 2 method: `semuaData()` untuk mengambil semua data, dan `cariKode($kode)` untuk mencari satu mata kuliah berdasarkan kodenya.
- **Controller `MataKuliahController.php`** mengambil data dari Model, menghitung akumulasi total SKS, lalu mengirimkannya ke View.
- **View `latihan_pertemuan13/index.blade.php`** menampilkan tabel mata kuliah menggunakan directive Blade `@foreach` untuk perulangan dan `@if` untuk percabangan badge Wajib/Peminatan.

**Apa yang dikerjakan di Tugas Pertemuan 13 (Direktori & Inventaris Laboratorium):**
- **Model `Laboratorium.php`** menyimpan data 5 ruang lab komputer dengan 3 method wajib: `ambilSemuaLab()`, `cariKodeLab($kode)`, dan `filterBerdasarkanStatus($status)`.
- **Controller `LaboratoriumController.php`** memiliki 3 fungsi: `index()` untuk semua lab, `detail($kode)` untuk rincian satu lab, dan `statusLab($status)` untuk memfilter lab berdasarkan status (Tersedia / Maintenance).
- **View** menggunakan badge berwarna hijau untuk status "Tersedia" dan badge merah untuk "Sedang Maintenance".

---

### Pertemuan 14 — Autentikasi dan Otorisasi pada Aplikasi Web

**Apa perbedaan Autentikasi dan Otorisasi?**

| Aspek | Autentikasi | Otorisasi |
|---|---|---|
| Pertanyaan | "Siapa kamu?" | "Boleh akses fitur ini?" |
| Proses | Verifikasi identitas (Login) | Pembatasan hak akses (Role) |
| Kapan dijalankan | Saat pengguna memasukkan email dan password | Setelah login berhasil, saat mengakses halaman tertentu |
| Contoh di proyek | Form Register & Login, `Auth::attempt()` | Middleware `CekRole`, `->middleware('role:admin')` |

**Komponen-komponen utama Pertemuan 14:**

1. **Kolom `role` di tabel `users`** — Ditambahkan pada file migrasi `create_users_table.php` dengan nilai default `'mahasiswa'`. Didaftarkan di `$fillable` pada Model `User.php`.
2. **Password Hashing (`Hash::make()`)** — Password pengguna tidak disimpan dalam bentuk teks biasa di database, melainkan di-hash satu arah. Saat login, `Auth::attempt()` otomatis membandingkan input password dengan hash yang tersimpan.
3. **Session Regeneration (`$request->session()->regenerate()`)** — Setelah login berhasil, ID sesi di-regenerasi untuk mencegah serangan Session Fixation.
4. **Middleware Custom `CekRole.php`** — Bertindak sebagai "satpam pintu masuk" pada Route:
   - Jika pengguna **belum login** → redirect ke `/login`.
   - Jika sudah login tapi **rolenya tidak sesuai** → akses diblokir dengan **403 Forbidden (AKSES DITOLAK)**.

---

### Pertemuan 15 — RESTful API pada Aplikasi Web

**Apa itu RESTful API dan Mengapa Kita Membutuhkannya?**
Pada web biasa (monolitik), server selalu mengembalikan halaman HTML utuh (`return view()`). Namun jika data ingin diakses oleh aplikasi Mobile (Android/iOS), Mesin IoT, atau Frontend modern (Vue/React), mereka tidak membutuhkan tampilan HTML/CSS, melainkan hanya membutuhkan **data murni berformat JSON**.

| Aspek | Aplikasi Web Monolitik (Blade) | Layanan RESTful API |
|---|---|---|
| **Format Output** | Halaman HTML + CSS (`return view()`) | Data murni JSON (`return response()->json()`) |
| **Pengguna (Client)** | Manusia via Web Browser | Aplikasi Android/iOS, Frontend SPA, Server lain |
| **Lokasi File Route** | `routes/web.php` (dengan proteksi CSRF) | `routes/api.php` (awalan otomatis `/api/...`) |
| **Sifat Sesi** | Stateful (Session tersimpan di server) | Stateless (Setiap request berdiri sendiri) |

**Metode HTTP (HTTP Verbs) & Status Code Standar RESTful:**
- `GET /api/...` : Mengambil data (Status **200 OK**)
- `POST /api/...` : Menyimpan data baru (Status **201 Created** jika sukses, **422 Unprocessable Content** jika validasi gagal)
- `GET /api/.../{id}` : Mengambil 1 data spesifik (Status **200 OK**, atau **404 Not Found** jika ID salah)
- `PUT /api/.../{id}` : Memperbarui data yang ada (Status **200 OK**)
- `DELETE /api/.../{id}` : Menghapus data (Status **200 OK**)

**Struktur Standar JSON di Controller:**
```json
{
  "status": true,
  "pesan": "Keterangan aksi berhasil",
  "data": [...]
}
```

**Dua Bagian yang Dibangun di Pertemuan 15:**
1. **Latihan 15 (Layanan API Data Mahasiswa & Client Konsumen):**
   - **Penyedia API:** `app/Http/Controllers/Api/MahasiswaApiController.php` dengan 5 method CRUD lengkap di endpoint `/api/mahasiswa`.
   - **Konsumen API:** Halaman `resources/views/latihan_pertemuan15/index.blade.php` (diakses via `/client-mahasiswa` atau `/latihan_pertemuan15`) yang memanggil API menggunakan JavaScript **Fetch API** secara asynchronous tanpa reload halaman.
2. **Tugas 15 (RESTful API Katalog Buku E-Perpustakaan & Client Konsumen):**
   - **Penyedia API:** Model `Buku.php`, tabel `bukus`, dan Controller `app/Http/Controllers/Api/BukuApiController.php` di endpoint `/api/buku`.
   - **Konsumen API:** Halaman `resources/views/tugas_pertemuan15/index.blade.php` (diakses via `/perpus/katalog-api` atau `/tugas_pertemuan15`) menggunakan Fetch API untuk memuat buku, menambah buku, dan menghapus buku secara real-time.

---

## BAGIAN B: LANGKAH-LANGKAH PENGERJAAN TEST DI BROWSER

---

### Persiapan Awal

Buka Terminal / PowerShell, jalankan:
```
cd d:\Laragon\www\belajar-laravel
php artisan serve
```
Server akan berjalan di `http://127.0.0.1:8000`.

---

### TEST 1: Latihan Pertemuan 13 (Katalog Mata Kuliah)

| Langkah | URL yang Dibuka | Hasil yang Diharapkan |
|---|---|---|
| 1 | `http://127.0.0.1:8000/latihan_pertemuan13` | Muncul tabel 4 mata kuliah, info total **12 SKS**, badge hijau (Wajib) dan oranye (Peminatan) |
| 2 | Klik tombol **"Lihat Silabus"** pada baris IF201 | Menampilkan rincian silabus "Pemrograman Web Lanjut" |
| 3 | `http://127.0.0.1:8000/latihan_pertemuan13/IF305` | Muncul detail silabus "Pengembangan Game & AR/VR" |
| 4 | `http://127.0.0.1:8000/latihan_pertemuan13/IF999` | Muncul halaman error **404 Not Found** |

---

### TEST 2: Tugas Pertemuan 13 (Direktori & Inventaris Laboratorium)

| Langkah | URL yang Dibuka | Hasil yang Diharapkan |
|---|---|---|
| 1 | `http://127.0.0.1:8000/tugas_pertemuan13` | Muncul tabel 5 laboratorium, info total **158 Unit PC** |
| 2 | Klik link **"Tersedia"** di navigasi filter | Hanya menampilkan lab berstatus *Tersedia* (badge hijau) |
| 3 | Klik link **"Maintenance"** di navigasi filter | Hanya menampilkan lab berstatus *Sedang Maintenance* (badge merah) |
| 4 | Klik tombol **"Lihat Detail"** pada LAB-01 | Muncul rincian fasilitas lengkap |
| 5 | `http://127.0.0.1:8000/tugas_pertemuan13/detail/LAB-99` | Muncul halaman error **404 Not Found** |

---

### TEST 3: Latihan Pertemuan 14 (Portal Akademik Multi-Role)

| Langkah | Aksi / URL | Hasil yang Diharapkan |
|---|---|---|
| 1 | `http://127.0.0.1:8000/register` | Daftar akun dengan role **Mahasiswa** |
| 2 | `http://127.0.0.1:8000/login` | Login akun mahasiswa |
| 3 | Klik **"Buka Halaman KRS Mahasiswa"** | **Berhasil terbuka (200 OK)** ✅ |
| 4 | Klik **"Buka Halaman Khusus Admin"** | **403 AKSES DITOLAK: Halaman ini khusus untuk Role ADMIN!** ❌ |
| 5 | Logout, lalu register akun kedua dengan role **Admin** | Login akun admin |
| 6 | Klik **"Buka Halaman Khusus Admin"** | **Berhasil terbuka (200 OK)** ✅ |
| 7 | Klik **"Buka Halaman KRS Mahasiswa"** | **403 AKSES DITOLAK: Halaman ini khusus untuk Role MAHASISWA!** ❌ |

---

### TEST 4: Tugas Pertemuan 14 (Portal E-Perpustakaan Multi-Role)

| Langkah | Aksi / URL | Hasil yang Diharapkan |
|---|---|---|
| 1 | `http://127.0.0.1:8000/perpus/register` | Daftar akun dengan role **Pustakawan** |
| 2 | `http://127.0.0.1:8000/perpus/login` | Login akun pustakawan |
| 3 | `http://127.0.0.1:8000/kelola-buku` *(atau tombol Kelola Buku)* | **Berhasil terbuka (200 OK)** ✅ |
| 4 | `http://127.0.0.1:8000/pinjam-buku` | **403 AKSES DITOLAK: Khusus Role ANGGOTA!** ❌ |
| 5 | Logout, daftar akun kedua dengan role **Anggota** | Login akun anggota |
| 6 | `http://127.0.0.1:8000/pinjam-buku` *(atau tombol Pinjam Buku)* | **Berhasil terbuka (200 OK)** ✅ |
| 7 | `http://127.0.0.1:8000/kelola-buku` | **403 AKSES DITOLAK: Khusus Role PUSTAKAWAN!** ❌ |

---

### TEST 5: Latihan Pertemuan 15 (RESTful API Data Mahasiswa)

#### A. Uji Coba Endpoint JSON Langsung di Browser
1. Buka tab baru di browser dan ketik:
   `http://127.0.0.1:8000/api/mahasiswa`
2. **Hasil:** Muncul data murni berformat JSON:
   ```json
   {
     "status": true,
     "pesan": "Daftar data mahasiswa berhasil diambil",
     "jumlah_data": 0,
     "data": []
   }
   ```

#### B. Uji Coba Portal Konsumen Web Client
1. Buka di browser:
   `http://127.0.0.1:8000/client-mahasiswa` *(atau `http://127.0.0.1:8000/latihan_pertemuan15`)*
2. **Tambah Data Mahasiswa Baru:**
   - Masukkan NIM: `2210114001`
   - Nama: `Budi Santoso`
   - Jurusan: `Teknik Informatika`
   - IPK: `3.85`
   - Klik **"+ Simpan ke API"**
   - **Hasil:** Muncul alert hijau *"✓ Berhasil menambahkan data mahasiswa baru via POST /api/mahasiswa (201 Created)!"* dan tabel langsung terisi otomatis di bawahnya tanpa reload halaman!
3. **Uji Validasi Error (422 Unprocessable Content):**
   - Coba klik lagi **"+ Simpan ke API"** dengan NIM yang sama (`2210114001`).
   - **Hasil:** Muncul alert merah *"✗ Validasi gagal! Periksa kembali data yang dikirim. The nim has already been taken."*
4. **Hapus Data via API (DELETE):**
   - Klik tombol merah **"Hapus (DELETE)"** pada baris data.
   - Konfirmasi dialog *"OK"*.
   - **Hasil:** Data langsung terhapus dari tabel dan server database via `DELETE /api/mahasiswa/{id}`!

---

### TEST 6: Tugas Pertemuan 15 (RESTful API Katalog Buku E-Perpustakaan)

#### A. Uji Coba Endpoint JSON Langsung di Browser
1. Buka di browser:
   `http://127.0.0.1:8000/api/buku`
2. **Hasil:** Muncul respon JSON data koleksi buku:
   ```json
   {
     "status": true,
     "pesan": "Daftar koleksi buku berhasil diambil",
     "jumlah_data": 0,
     "data": []
   }
   ```

#### B. Uji Coba Portal Konsumen Katalog Buku
1. Buka di browser:
   `http://127.0.0.1:8000/perpus/katalog-api` *(atau `http://127.0.0.1:8000/tugas_pertemuan15`)*
2. **Tambah Data Buku Baru:**
   - Kode Buku: `BK-01`
   - Judul Buku: `Pemrograman Web Lanjut Laravel`
   - Penulis: `Septa, M.Kom.`
   - Stok: `25`
   - Klik **"+ Simpan Buku ke API"**
   - **Hasil:** Muncul pesan hijau *"✓ Berhasil menambahkan data buku baru via POST /api/buku (201 Created)!"* dan data muncul di tabel katalog.
3. **Uji Validasi Duplikat / Stok Negatif:**
   - Masukkan Kode Buku yang sama (`BK-01`) atau stok negatif (`-5`).
   - Klik **"+ Simpan Buku ke API"**
   - **Hasil:** Alert merah validasi error 422 muncul.
4. **Hapus Buku via API:**
   - Klik tombol **"Hapus (DELETE)"** pada baris buku.
   - **Hasil:** Buku langsung terhapus dari katalog secara real-time.

---

## BAGIAN C: PERTANYAAN YANG MUNGKIN DITANYAKAN DOSEN

**Q1: "Apa perbedaan Controller web biasa dan API Controller?"**
> Controller web biasa mengembalikan tampilan HTML (`return view()`) atau pengalihan rute (`return redirect()`). Sedangkan API Controller selalu mengembalikan data murni berformat JSON (`return response()->json([...], $statusCode)`).

**Q2: "Kenapa di routes/api.php cukup menggunakan Route::apiResource()?"**
> `Route::apiResource()` secara otomatis membuat 5 rute CRUD standar RESTful: `GET /` (index), `POST /` (store), `GET /{id}` (show), `PUT /{id}` (update), dan `DELETE /{id}` (destroy) tanpa menyertakan rute form HTML (`create` dan `edit`).

**Q3: "Apa fungsi header Accept: application/json saat memanggil API?"**
> Memberitahu server Laravel bahwa Client meminta respon dalam format JSON. Jika terjadi validasi gagal, Laravel tidak akan me-redirect ke halaman web sebelumnya, melainkan mengirimkan respon error JSON 422.

**Q4: "Bagaimana cara kerja Fetch API di JavaScript mengonsumsi RESTful API?"**
> Fetch API mengirimkan HTTP Request di latar belakang secara asynchronous (`async/await`) ke endpoint `/api/...`, menerima respon JSON, lalu memanipulasi DOM HTML secara dinamis tanpa perlu me-refresh halaman web.

**Q5: "Apa arti status code 200, 201, 404, dan 422?"**
- **200 OK:** Permintaan berhasil (GET, PUT, DELETE).
- **201 Created:** Data baru berhasil dibuat/disimpan (POST).
- **404 Not Found:** Data/ID yang dicari tidak ada di database.
- **422 Unprocessable Content:** Data gagal divalidasi (misal NIM kembar atau kolom kosong).

---

## BAGIAN D: DAFTAR LENGKAP URL SELURUH PERTEMUAN (13, 14, 15)

| Pertemuan | Kategori | Fitur / Halaman | URL Browser / Endpoint |
|---|---|---|---|
| **13** | Latihan | Katalog Mata Kuliah (Tabel) | `http://127.0.0.1:8000/latihan_pertemuan13` *(atau `/matakuliah`)* |
| **13** | Latihan | Detail Silabus Matkul | `http://127.0.0.1:8000/latihan_pertemuan13/IF305` |
| **13** | Tugas | Direktori Laboratorium (Tabel) | `http://127.0.0.1:8000/tugas_pertemuan13` *(atau `/laboratorium`)* |
| **13** | Tugas | Filter Status Lab | `http://127.0.0.1:8000/tugas_pertemuan13/status/Tersedia` |
| **13** | Tugas | Detail Laboratorium | `http://127.0.0.1:8000/tugas_pertemuan13/detail/LAB-01` |
| **14** | Latihan | Registrasi Akun Kampus | `http://127.0.0.1:8000/register` |
| **14** | Latihan | Login Portal Akademik | `http://127.0.0.1:8000/login` |
| **14** | Latihan | Dashboard Portal | `http://127.0.0.1:8000/dashboard` *(wajib login)* |
| **14** | Latihan | Panel Server Admin | `http://127.0.0.1:8000/panel-admin` *(khusus role admin)* |
| **14** | Latihan | KRS Mahasiswa | `http://127.0.0.1:8000/krs-mahasiswa` *(khusus role mahasiswa)* |
| **14** | Tugas | Registrasi Perpustakaan | `http://127.0.0.1:8000/perpus/register` |
| **14** | Tugas | Login Perpustakaan | `http://127.0.0.1:8000/perpus/login` |
| **14** | Tugas | Dashboard Perpustakaan | `http://127.0.0.1:8000/perpus/dashboard` *(wajib login)* |
| **14** | Tugas | Kelola Buku | `http://127.0.0.1:8000/kelola-buku` *(khusus pustakawan)* |
| **14** | Tugas | Pinjam Buku | `http://127.0.0.1:8000/pinjam-buku` *(khusus anggota)* |
| **15** | Latihan | **RESTful API Data Mahasiswa (JSON)** | `http://127.0.0.1:8000/api/mahasiswa` |
| **15** | Latihan | **Portal Konsumen API Mahasiswa (Web)** | `http://127.0.0.1:8000/client-mahasiswa` *(atau `/latihan_pertemuan15`)* |
| **15** | Tugas | **RESTful API Katalog Buku (JSON)** | `http://127.0.0.1:8000/api/buku` |
| **15** | Tugas | **Portal Konsumen API Katalog Buku (Web)** | `http://127.0.0.1:8000/perpus/katalog-api` *(atau `/tugas_pertemuan15`)* |
