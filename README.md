# Portal Pendaftaran Mahasiswa Baru (PMB)

Aplikasi web sederhana untuk portal penerimaan mahasiswa baru yang mengimplementasikan 4 fitur utama:
1. **Halaman Statis Pengumuman** (`pengumuman.php`)
2. **Endpoint Pencarian dengan Query Database** (`search.php`)
3. **Form Login Dummy / Petugas** (`login.php`)
4. **RESTful API JSON Data Pendaftaran** (`api/pendaftaran.php`)

---

## 📁 Struktur Proyek

```text
PORTAL-PENDAFTARAN/
│
├── index.php                 # Halaman utama (dashboard & ringkasan portal)
├── pengumuman.php            # Fitur 1: Halaman statis pengumuman kelulusan & jadwal PMB
├── search.php                # Fitur 2: Pencarian data dengan query SQL (PDO prepared statements)
├── login.php                 # Fitur 3: Form login dummy/petugas dengan validasi session
├── api/
│   └── pendaftaran.php       # Fitur 4: RESTful API format JSON (mendukung filter & pencarian)
├── config/
│   └── database.php          # Konfigurasi koneksi database MySQL & fallback mock data
├── database/
│   └── pendaftaran.sql       # Script skema DDL & data awal (calon_mahasiswa & users)
├── includes/
│   ├── header.php            # Header dan navigasi utama (Bootstrap 5)
│   └── footer.php            # Footer dan status koneksi sistem
└── README.md                 # Dokumentasi panduan penggunaan & pengujian
```

---

## 🚀 Cara Menjalankan Aplikasi

Aplikasi ini dapat dijalankan menggunakan **Laragon**, **XAMPP**, atau **Built-in PHP Web Server**.

### Opsi A: Menggunakan Laragon / XAMPP (Direkomendasikan)
1. Salin folder proyek ini ke direktori web server:
   - **Laragon**: `C:\laragon\www\portal-pendaftaran`
   - **XAMPP**: `C:\xampp\htdocs\portal-pendaftaran`
2. Jalankan Apache dan MySQL melalui control panel Laragon / XAMPP.
3. Buka browser dan akses:
   - Laragon: `http://localhost/portal-pendaftaran` atau `http://portal-pendaftaran.test`
   - XAMPP: `http://localhost/portal-pendaftaran`

### Opsi B: Menggunakan PHP Built-in Server
Buka Terminal / PowerShell di folder proyek ini (`e:\Aplikasi pengujian`), lalu jalankan:
```bash
php -S localhost:8000
```
Buka browser dan akses: `http://localhost:8000`

---

## 🗄️ Menyiapkan Database MySQL

1. Buka tool database Anda (**phpMyAdmin** atau **HeidiSQL**).
2. Buat database baru atau langsung import file `database/pendaftaran.sql`.
3. Script SQL akan membuat:
   - Database: `portal_pendaftaran`
   - Tabel `calon_mahasiswa` (berisi 8 data sampel pendaftar)
   - Tabel `users` (berisi data akun login)

> **Catatan Fitur Unggulan (Zero Breakdown):**  
> Jika MySQL belum diimport atau sedang dimatikan, aplikasi telah dilengkapi **Fallback Mock Data System** di `config/database.php`. Semua fitur (pencarian, login, dan API) tetap dapat didemokan secara interaktif tanpa menghasilkan fatal error.

---

## 🔍 Detail 4 Fitur Utama

### 1. Halaman Statis Pengumuman (`pengumuman.php`)
- Menyajikan informasi resmi hasil seleksi Gelombang 1.
- Kalender akademik dan jadwal penting PMB (Gelombang 1 & 2).
- Persyaratan umum, berkas unggahan, dan kontak helpdesk pendaftaran.

### 2. Endpoint Pencarian dengan Query Database (`search.php`)
- Form pencarian interaktif untuk calon mahasiswa.
- Parameter:
  - Kata kunci (`q`): Mencari pada kolom `nomor_pendaftaran` dan `nama_lengkap`.
  - Filter `prodi`: Menyaring berdasarkan Program Studi.
  - Filter `status`: Menyaring berdasarkan Status Seleksi (*Lulus Seleksi*, *Dalam Proses*, dll.).
- Menggunakan **PDO Prepared Statements** untuk mencegah SQL Injection.
- Dilengkapi fitur expand *"Lihat Rincian Query SQL yang Dijalankan"* untuk memverifikasi query database secara langsung.

### 3. Form Login (`login.php`)
- Form autentikasi dummy/petugas dengan antarmuka yang bersih.
- Menangani validasi form, memulai sesi (`session_start()`), dan menyimpan status login.
- Tersedia tombol cepat **1-Click Auto Fill** untuk mengisi akun pengujian:
  - **Akun Admin:** Username `admin`, Password `admin123`
  - **Akun Panitia:** Username `panitia`, Password `admin123`
- Setelah login, menampilkan panel profil terautentikasi dan tombol **Logout** (`?action=logout`).

### 4. RESTful API Data Pendaftaran (`api/pendaftaran.php`)
Endpoint API yang menghasilkan data berformat **JSON** dengan HTTP status code yang sesuai.

#### Contoh Request API:
| Kebutuhan | URL Endpoint |
|---|---|
| Ambil semua data | `GET api/pendaftaran.php` |
| Pencarian nama / no daftar | `GET api/pendaftaran.php?search=ahmad` |
| Filter berdasarkan prodi | `GET api/pendaftaran.php?prodi=Teknik%20Informatika` |
| Filter berdasarkan status | `GET api/pendaftaran.php?status=Lulus%20Seleksi` |
| Ambil detail ID tertentu | `GET api/pendaftaran.php?id=1` |
| Ambil detail No Pendaftaran | `GET api/pendaftaran.php?no=PMB-2026-001` |
| Batasi jumlah data | `GET api/pendaftaran.php?limit=5` |

#### Contoh Respon JSON:
```json
{
  "status": "success",
  "code": 200,
  "message": "Data pendaftaran berhasil diambil",
  "source": "mysql",
  "timestamp": "2026-10-30T15:15:00+07:00",
  "filters": {
    "search": "ahmad",
    "prodi": null,
    "status": null,
    "limit": 50
  },
  "total": 1,
  "data": [
    {
      "id": 1,
      "nomor_pendaftaran": "PMB-2026-001",
      "nama_lengkap": "Ahmad Rizky Pratama",
      "nik": "3201234567890001",
      "jenis_kelamin": "Laki-laki",
      "program_studi": "Teknik Informatika",
      "jalur_pendaftaran": "Prestasi Akademik",
      "asal_sekolah": "SMA Negeri 1 Jakarta",
      "status_pendaftaran": "Lulus Seleksi",
      "tanggal_daftar": "2026-01-10"
    }
  ]
}
```
