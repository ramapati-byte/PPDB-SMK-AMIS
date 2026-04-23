# PPDB Online SMK IT Amal Islami — Dokumentasi

## Stack Teknologi
- **Backend**: PHP Native (tanpa framework)
- **CSS**: Tailwind CSS (via CDN)
- **Icons**: Font Awesome 6
- **Font**: Plus Jakarta Sans (Google Fonts)
- **Database**: MySQL

---

## Struktur Folder

```
ppdb/
├── index.php                  ← Landing page publik
│
├── auth/
│   ├── login.php              ← Halaman login
│   ├── register.php           ← Registrasi akun siswa
│   └── logout.php             ← Proses logout
│
├── dashboard/                 ← Portal siswa (butuh login)
│   ├── index.php              ← Dashboard siswa
│   ├── pendaftaran.php        ← Formulir pendaftaran lengkap
│   ├── status.php             ← Cek status pendaftaran
│   ├── dokumen.php            ← Upload dokumen
│   ├── pengumuman.php         ← Lihat pengumuman
│   └── profil.php             ← Edit profil & ganti password
│
├── admin/                     ← Panel admin (butuh role admin)
│   ├── index.php              ← Dashboard admin + statistik
│   ├── pendaftar.php          ← Tabel semua pendaftar + filter
│   ├── detail_pendaftar.php   ← Detail + aksi verifikasi
│   ├── verifikasi.php         ← Antrian verifikasi berkas
│   ├── pengumuman.php         ← CRUD pengumuman
│   ├── jurusan.php            ← Kelola jurusan + kuota
│   ├── jadwal.php             ← Kelola jadwal PPDB
│   ├── laporan.php            ← Statistik & export CSV
│   ├── users.php              ← Kelola user + tambah admin
│   └── export.php             ← Export data ke CSV
│
├── includes/
│   ├── header.php             ← HTML head + flash message
│   ├── footer.php             ← Penutup HTML + script
│   ├── sidebar.php            ← Sidebar portal siswa
│   ├── sidebar_admin.php      ← Sidebar panel admin
│   └── topbar.php             ← Topbar (hamburger, user menu)
│
├── config/
│   ├── database.php           ← Koneksi MySQL
│   ├── functions.php          ← Helper functions
│   └── database.sql           ← Schema + data awal
│
└── assets/
    └── uploads/               ← Folder upload dokumen siswa
```

---

## Cara Instalasi

### 1. Setup Database
```sql
-- Import file schema
source /path/to/ppdb/config/database.sql;
```

### 2. Konfigurasi Database
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'ppdb_sekolah');
```

### 3. Konfigurasi Web Server (Apache)
Pastikan `ppdb/` ada di dalam `htdocs` (XAMPP) atau `www` (WAMP).

Akses via: `http://localhost/ppdb/`

### 4. Buat Folder Upload
```bash
mkdir -p ppdb/assets/uploads
chmod 755 ppdb/assets/uploads
```

---

## Akun Default

| Role      | Email                  | Password   | Akses |
|-----------|------------------------|------------|-------|
| Admin     | admin@ppdb.sch.id      | password   | Panel admin penuh |

> **Penting:** Ganti password default segera setelah instalasi!

---

## Hak Akses

| Role   | Akses |
|--------|-------|
| Admin  | Semua fitur: dashboard, kelola pendaftar, verifikasi, pengumuman, jurusan, jadwal, laporan, export, kelola user |
| Siswa  | Dashboard pribadi, formulir pendaftaran, cek status, upload dokumen, pengumuman, profil |

---

## Fitur Lengkap

### Portal Siswa
- [x] Registrasi akun baru
- [x] Login / logout
- [x] Dashboard dengan progress pendaftaran
- [x] Formulir pendaftaran multi-step (data diri, alamat, ortu, akademik)
- [x] Upload dokumen (foto, ijazah, KK, akta kelahiran)
- [x] Cek status pendaftaran secara real-time
- [x] Lihat pengumuman PPDB
- [x] Edit profil & ganti password

### Panel Admin
- [x] Dashboard statistik (total, diterima, ditolak, per jurusan)
- [x] Daftar pendaftar dengan filter & pencarian
- [x] Detail pendaftar + verifikasi berkas
- [x] Ubah status: Pending → Review → Diterima/Ditolak
- [x] Tambah catatan untuk pendaftar
- [x] Antrian verifikasi berkas
- [x] CRUD pengumuman (draft/publish)
- [x] Kelola jurusan + kuota + statistik per jurusan
- [x] Kelola jadwal PPDB dengan timeline visual
- [x] Laporan statistik (gender, asal sekolah, trend pendaftaran)
- [x] Export data ke CSV (semua / yang diterima)
- [x] Kelola user (tambah admin, reset password, hapus)

---

## Keamanan
- Password di-hash menggunakan `password_hash()` (bcrypt)
- Input di-sanitize dengan `htmlspecialchars()` + `strip_tags()`
- Prepared statements untuk semua query database (anti SQL Injection)
- Validasi tipe & ukuran file upload
- Role-based access control (siswa vs admin)
- Session-based authentication
