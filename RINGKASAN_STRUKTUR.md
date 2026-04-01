# RINGKASAN STRUKTUR PROYEK
## Sistem Pengaduan Sarana Sekolah - UKK SMK 2025/2026

---

## 📦 STRUKTUR FOLDER LENGKAP

### 📂 Folder: `config/`
**Tujuan**: File konfigurasi dan fungsi helper database

| File | Deskripsi |
|------|-----------|
| `koneksi.php` | Koneksi MySQLi + helper functions (sanitize, validate, generate nomor) |

**Fungsi Utama yang Tersedia**:
- `prepare_query()` - Buat prepared statement
- `generate_nomor_pengaduan()` - Generate nomor tracking unik (ADU-YYYYMMDD-XXXX)
- `sanitize_input()` - Sanitasi input untuk XSS prevention
- `is_empty()` - Validasi field kosong
- `execute_query()` - Execute dengan error handling
- `get_result_array()` - Ambil hasil sebagai array
- `get_single_row()` - Ambil single row
- `get_row_count()` - Count rows

---

### 📂 Folder: `auth/`
**Tujuan**: Autentikasi dan manajemen session admin

| File | Deskripsi |
|------|-----------|
| `login.php` | Form login admin dengan verifikasi password |
| `logout.php` | Script logout dan hapus session |

**Flow Login**:
1. GET: Tampil form login
2. POST: Validasi input → Query DB → Verifikasi password → Set SESSION → Redirect dashboard

**Session yang Dibuat**:
```php
$_SESSION['id_admin']
$_SESSION['username']
$_SESSION['nama_admin']
```

---

### 📂 Folder: `siswa/`
**Tujuan**: Module pengaduan untuk siswa

| File | Deskripsi |
|------|-----------|
| `form.php` | Form pengaduan dengan validasi dan submit |

**Input Form**:
- Nama Siswa (required)
- Kelas (required)
- Kategori Pengaduan (required) - dropdown
- Deskripsi Pengaduan (required)

**Proses**:
1. Validasi input (semua field harus terisi)
2. Generate nomor pengaduan unik
3. Insert ke database (status: 'Baru', tanggal otomatis)
4. Tampil nomor tracking di halaman sukses

---

### 📂 Folder: `admin/`
**Tujuan**: Module dashboard dan manajemen pengaduan untuk admin

| File | Deskripsi |
|------|-----------|
| `dashboard.php` | Dashboard admin dengan statistik dan filter |
| `aspirasi.php` | Detail pengaduan, feedback, dan update status |

#### File: `dashboard.php`

**Fitur**:
- Statistik pengaduan (Total, Baru, Diproses, Selesai) dalam stat cards
- Tabel daftar pengaduan
- Filter & Pencarian:
  - Filter tanggal (dari - sampai)
  - Filter bulan/tahun
  - Filter nama siswa
  - Filter kategori pengaduan
  - Search nomor/deskripsi
  - Tombol Reset

**Query Building**: Dinamis berdasarkan filter yang dipilih

**Aksi**: View detail, Feedback link

#### File: `aspirasi.php`

**Fitur**:
- Detail pengaduan lengkap
- Timeline pengaduan (dibuat, diproses, selesai)
- Tampil feedback sebelumnya
- Form ubah status & tambah feedback

**Input Form**:
- Status Baru (dropdown)
- Deskripsi Tindakan (required)
- Estimasi Tanggal Selesai (optional)
- Catatan Progress (optional)

**Update Logic**:
- Update pengaduan: status, id_admin, tanggal_diproses, tanggal_selesai
- Insert feedback baru
- Tampil timeline terupdate

---

### 📂 Folder: `assets/`
**Tujuan**: File static (CSS, JavaScript)

| File | Deskripsi |
|------|-----------|
| `css/style.css` | Stylesheet utama (landing, form, dashboard) |
| `js/script.js` | (Optional) JavaScript utility functions |

**Style Elements**:
- Header & Navigation
- Form styling
- Table styling
- Status badges
- Alert messages
- Responsive design (mobile-friendly)
- Button hover effects
- Grid layouts

---

### 📂 Folder: `database/`
**Tujuan**: Database schema dan sample data

| File | Deskripsi |
|------|-----------|
| `pengaduan.sql` | Schema lengkap dengan 3 tabel (admin, pengaduan, feedback) |

**Tabel yang Dibuat**:
1. **admin** - Data administrator
   - id_admin, username, password, nama_admin, email, tanggal_dibuat

2. **pengaduan** - Data pengaduan
   - id_pengaduan, no_pengaduan, nama_siswa, kelas, kategori, deskripsi
   - status, tanggal_pengaduan, tanggal_diproses, tanggal_selesai, id_admin

3. **feedback** - Data feedback admin
   - id_feedback, id_pengaduan, id_admin, deskripsi_tindakan
   - estimasi_selesai, catatan_progress, tanggal_feedback

**Relasi**:
- ADMIN 1 ← Many PENGADUAN (Foreign Key)
- ADMIN 1 ← Many FEEDBACK (Foreign Key)
- PENGADUAN 1 ← Many FEEDBACK (Foreign Key + Cascade Delete)

**Data Dummy**: Admin dan pengaduan sample untuk testing

---

### 📄 File: `index.php`
**Tujuan**: Landing page / halaman utama

**Konten**:
- Hero section dengan deskripsi aplikasi
- 6 Feature cards
- Kategori pengaduan
- Cara menggunakan (untuk siswa & admin)
- Info akun demo
- Footer

**Navigation**:
- Tombol "Ajukan Pengaduan" → siswa/form.php
- Tombol "Login Admin" → auth/login.php

---

### 📄 Dokumentasi File

| File | Deskripsi | Kegunaan |
|------|-----------|----------|
| `README.md` | Overview singkat & quick start | Pengenalan project |
| `ANALISIS_KEBUTUHAN_SISTEM.md` | Analisis requirements lengkap | Reference development |
| `DESAIN_SISTEM.md` | ERD, flowchart, database queries | Reference design |
| `DOKUMENTASI.md` | Dokumentasi lengkap (lengkap!) | Reference implementasi |
| `LAPORAN_UKK.md` | Laporan evaluasi untuk UKK | Bukti pencapaian kriteria |

---

## 🔄 ALUR PROGRAM

### A. Alur Siswa - Submit Pengaduan

```
SISWA
  ↓
Buka index.php
  ↓
Klik "Ajukan Pengaduan"
  ↓
Buka siswa/form.php
  ↓
Isi form (nama, kelas, kategori, deskripsi)
  ↓
Klik Submit
  ↓
[Validasi]
  ├─ Kosong? → Error
  └─ Valid? ↓
  ↓
[Generate Nomor] → ADU-20260128-0001
  ↓
[Insert ke Database]
  ├─ Status: 'Baru'
  ├─ Tanggal: NOW()
  └─ id_admin: NULL
  ↓
Tampil Nomor Tracking
  ↓
END
```

### B. Alur Admin - Login & Dashboard

```
ADMIN
  ↓
Buka auth/login.php
  ↓
Masukkan username & password
  ↓
Klik Login
  ↓
[Validasi]
  ├─ Kosong? → Error
  └─ Valid? ↓
  ↓
[Query Database]
  ├─ User ada? → Lanjut
  └─ Tidak ada? → Error "Username tidak ditemukan"
  ↓
[Verifikasi Password]
  ├─ Benar? → Lanjut
  └─ Salah? → Error "Password salah"
  ↓
[Set SESSION]
  ├─ id_admin
  ├─ username
  └─ nama_admin
  ↓
Redirect ke admin/dashboard.php
  ↓
[Dashboard Admin]
  ├─ Statistik pengaduan
  ├─ Filter & pencarian
  ├─ Tabel daftar pengaduan
  └─ Aksi view/feedback
  ↓
END
```

### C. Alur Admin - Update Status & Feedback

```
ADMIN
  ↓
Di dashboard: Klik "View" atau "Feedback"
  ↓
Buka admin/aspirasi.php?id=X
  ↓
[Cek SESSION]
  └─ Sah? → Lanjut
  ↓
Tampil detail pengaduan
  ├─ Info siswa & pengaduan
  ├─ Status saat ini
  ├─ Timeline
  └─ Feedback sebelumnya
  ↓
Isi form ubah status & feedback
  ├─ Status baru
  ├─ Deskripsi tindakan
  ├─ Estimasi selesai
  └─ Catatan progress
  ↓
Klik "Simpan Feedback"
  ↓
[Validasi]
  ├─ Status & deskripsi kosong? → Error
  └─ Valid? ↓
  ↓
[Update Pengaduan]
  ├─ status = ?
  ├─ id_admin = SESSION['id_admin']
  ├─ tanggal_diproses = NOW() (jika Diproses)
  └─ tanggal_selesai = NOW() (jika Selesai)
  ↓
[Insert Feedback Baru]
  ├─ id_pengaduan = ?
  ├─ id_admin = SESSION['id_admin']
  ├─ deskripsi_tindakan = ?
  ├─ estimasi_selesai = ?
  ├─ catatan_progress = ?
  └─ tanggal_feedback = NOW()
  ↓
Tampil success message
  ↓
Refresh detail pengaduan
  ↓
END
```

---

## 🎯 KRITERIA KETENTUAN UKK

### ✓ Menggunakan PHP Native (Tanpa Framework)
- Menggunakan MySQLi Object-Oriented
- Prepared statement untuk SQL Injection prevention
- Helper functions di config/koneksi.php
- Tidak menggunakan Laravel, CodeIgniter, Symfony, dll

### ✓ Menggunakan MySQL dengan Struktur Jelas
- 3 tabel dengan Primary Key & Foreign Key
- Relasi antar tabel (1:Many)
- Tipe data sesuai (INT, VARCHAR, TEXT, ENUM, DATETIME)
- Index pada kolom yang sering di-query
- File .sql untuk import

### ✓ Struktur Proyek Jelas (WAJIB)
- Folder: config/, auth/, admin/, siswa/, assets/, database/
- Pisahkan logic (PHP) dan tampilan (HTML)
- File organisasi yang rapi dan terstruktur

### ✓ Menggunakan Fungsi & Prosedur
- Helper functions: prepare_query, generate_nomor, sanitize_input, dll
- Prosedur/Alur jelas di setiap modul
- DRY principle (Don't Repeat Yourself)

### ✓ Menggunakan Array
- Array untuk menampung hasil query ($data_aspirasi)
- Array untuk parameter binding
- Array untuk statistik

### ✓ Query Efisien
- Prepared statement (tidak concatenate query)
- Filter & index untuk performance
- DISTINCT & GROUP BY untuk aggregate
- JOIN untuk relasi tabel

### ✓ Session untuk Login
- session_start() di setiap halaman admin
- Check $_SESSION untuk validasi login
- session_destroy() di logout
- Redirect jika belum login

### ✓ Pisahkan Logic & Tampilan
- PHP untuk business logic (di bagian atas)
- HTML/CSS untuk tampilan (di bagian bawah)
- Fungsi-fungsi di config/koneksi.php

### ✓ Best Practice PHP Dasar
- Input validation
- Output sanitization (htmlspecialchars)
- Error handling
- Meaningful variable names
- Code comments
- Proper indentation

---

## 📊 STATISTIK PROYEK

| Aspek | Jumlah |
|-------|--------|
| Total File PHP | 7 files |
| Total File HTML/CSS | 8 files (included) |
| Total Dokumentasi | 5 files |
| Baris Kode (approx.) | 2000+ lines |
| Tabel Database | 3 tables |
| Relasi Database | 3 relationships |
| Helper Functions | 8 functions |
| Security Features | 4 features |
| Responsive Breakpoints | 1 breakpoint |

---

## ✅ CHECKLIST IMPLEMENTASI

- [x] Database schema lengkap
- [x] Koneksi database dengan error handling
- [x] Form pengaduan siswa dengan validasi
- [x] Login admin dengan password hashing
- [x] Dashboard admin dengan statistik
- [x] Filter & pencarian pengaduan
- [x] Update status pengaduan
- [x] Tambah feedback
- [x] Timeline tracking
- [x] Session management
- [x] SQL Injection prevention (prepared statement)
- [x] XSS prevention (output sanitization)
- [x] Responsive design
- [x] Landing page
- [x] Error handling
- [x] Dokumentasi lengkap
- [x] Laporan UKK

---

## 🚀 CARA MENJALANKAN

1. **Setup Database**
   ```sql
   Import database/pengaduan.sql ke MySQL
   ```

2. **Configure koneksi.php**
   ```php
   DB_HOST = localhost
   DB_USER = root
   DB_PASS = (kosong)
   DB_NAME = pengaduan_sekolah
   ```

3. **Akses aplikasi**
   ```
   http://localhost/pengaduan/
   ```

4. **Demo Login**
   ```
   Username: admin_sekolah
   Password: admin123
   ```

---

**Selesai! Aplikasi siap digunakan untuk UKK SMK 2025/2026**

✨ **Good luck dengan presentasi UKK Anda!** ✨
