# ANALISIS KEBUTUHAN SISTEM
## Aplikasi Pengaduan Sarana Sekolah

---

## 1. PENDAHULUAN
**Nama Aplikasi**: Sistem Informasi Pengaduan Sarana Sekolah  
**Judul UKK**: Pengembangan Aplikasi Pengaduan Sarana Sekolah  
**Tahun Pelajaran**: 2025/2026  
**Platform**: Web-based (Native PHP + MySQL)

---

## 2. DESKRIPSI SINGKAT
Aplikasi ini adalah sistem manajemen pengaduan sarana dan prasarana sekolah yang memungkinkan siswa melaporkan masalah infrastruktur sekolah (ruang kelas, lab, toilet, dsb) dan admin sekolah dapat merespons, memproses, dan menyelesaikan laporan tersebut dengan pemberian feedback.

---

## 3. LATAR BELAKANG MASALAH
- **Masalah**: Belum ada sistem terstruktur untuk pengaduan sarana sekolah
- **Dampak**: 
  - Masalah infrastruktur tidak terdokumentasi dengan baik
  - Sulit melacak progres perbaikan
  - Komunikasi siswa-admin tidak terorganisir
- **Solusi**: Aplikasi berbasis web untuk pengaduan terpusat

---

## 4. TUJUAN SISTEM
1. Menyediakan platform pengaduan yang mudah diakses siswa
2. Meningkatkan efisiensi penanganan masalah infrastruktur
3. Menyediakan transparansi progres perbaikan kepada siswa
4. Memfasilitasi komunikasi dua arah antara siswa dan admin

---

## 5. FUNGSIONALITAS SISTEM

### A. MODUL SISWA (Pengaduan)
**Tujuan**: Siswa dapat mengajukan pengaduan

**Fungsionalitas**:
- ✓ Form pengaduan dengan input:
  - Nama siswa (required)
  - Kelas/Jurusan (required)
  - Kategori pengaduan: [Ruang Kelas, Lab, Toilet, Kantin, Parkir, Lainnya]
  - Deskripsi/Detail pengaduan (required)
  - Foto/Lampiran (optional)
  - Tanggal otomatis terisi saat submit
  
- ✓ Validasi input (semua field required terisi)
- ✓ Simpan ke database
- ✓ Tampilkan konfirmasi berhasil
- ✓ Tampilkan nomor tracking pengaduan

**Alur**:
```
Siswa membuka form → Isi data → Submit → Validasi → Simpan DB → Tampil nomor tracking
```

---

### B. MODUL ADMIN (Umpan Balik & Manajemen)
**Tujuan**: Admin dapat mengelola pengaduan dan memberikan feedback

**Autentikasi**:
- Login dengan username & password
- Menggunakan SESSION untuk verifikasi
- Hash password di database
- Logout functionality

**Fungsionalitas Dashboard**:
- ✓ Menampilkan daftar aspirasi/pengaduan dalam bentuk tabel
- ✓ Menampilkan statistik:
  - Total pengaduan
  - Pengaduan baru
  - Pengaduan sedang diproses
  - Pengaduan selesai

**Filter & Search**:
- Filter per tanggal (dari-sampai)
- Filter per bulan
- Filter per siswa (nama)
- Filter per kategori
- Search pengaduan (berdasarkan nomor atau deskripsi)

**Manajemen Status**:
- Ubah status: Baru → Diproses → Selesai
- Tracking status real-time
- Tampilkan waktu perubahan status

**Feedback & Umpan Balik**:
- Admin dapat memberikan feedback/respons pada pengaduan
- Feedback mencakup:
  - Deskripsi tindakan
  - Estimasi selesai
  - Catatan progress

**Histori & Progres**:
- Tampilkan timeline pengaduan:
  - Tanggal submit
  - Tanggal mulai diproses
  - Tanggal selesai
  - Feedback timeline

---

## 6. DATA REQUIREMENT

### Tabel: admin
| Field | Type | Keterangan |
|-------|------|-----------|
| id_admin | INT (PK) | ID unik admin |
| username | VARCHAR(50) | Username login |
| password | VARCHAR(255) | Password (di-hash) |
| nama_admin | VARCHAR(100) | Nama lengkap admin |
| email | VARCHAR(100) | Email admin |
| tanggal_dibuat | TIMESTAMP | Waktu akun dibuat |

### Tabel: pengaduan
| Field | Type | Keterangan |
|-------|------|-----------|
| id_pengaduan | INT (PK) | ID unik pengaduan |
| no_pengaduan | VARCHAR(20) UNIQUE | Nomor tracking pengaduan |
| nama_siswa | VARCHAR(100) | Nama siswa pelapor |
| kelas | VARCHAR(20) | Kelas siswa |
| kategori | VARCHAR(50) | Kategori pengaduan |
| deskripsi | TEXT | Detail pengaduan |
| status | ENUM('Baru','Diproses','Selesai') | Status pengaduan |
| tanggal_pengaduan | DATETIME | Waktu pengaduan dibuat |
| tanggal_diproses | DATETIME | Waktu mulai diproses |
| tanggal_selesai | DATETIME | Waktu selesai |
| id_admin | INT (FK) | Admin yang menangani |

### Tabel: feedback
| Field | Type | Keterangan |
|-------|------|-----------|
| id_feedback | INT (PK) | ID unik feedback |
| id_pengaduan | INT (FK) | Referensi pengaduan |
| id_admin | INT (FK) | Admin yang memberi feedback |
| deskripsi_tindakan | TEXT | Deskripsi tindakan yg diambil |
| estimasi_selesai | DATE | Perkiraan tanggal selesai |
| catatan_progress | TEXT | Catatan progres |
| tanggal_feedback | DATETIME | Waktu feedback diberikan |

---

## 7. USE CASE DIAGRAM (Deskripsi)

### ACTOR: Siswa
- Use Case 1: Buka Form Pengaduan
- Use Case 2: Isi Data Pengaduan
- Use Case 3: Submit Pengaduan
- Use Case 4: Lihat Nomor Tracking
- Use Case 5: Lihat Status Pengaduan (optional)

### ACTOR: Admin
- Use Case 1: Login
- Use Case 2: Lihat Dashboard
- Use Case 3: Filter Pengaduan
- Use Case 4: Ubah Status Pengaduan
- Use Case 5: Berikan Feedback
- Use Case 6: Lihat Histori Pengaduan
- Use Case 7: Logout

---

## 8. STRUKTUR FOLDER PROYEK

```
pengaduan/
├── config/
│   └── koneksi.php                 # File koneksi database
├── auth/
│   ├── login.php                   # Form login admin
│   ├── proses_login.php            # Proses autentikasi
│   └── logout.php                  # Logout session
├── admin/
│   ├── dashboard.php               # Dashboard admin
│   ├── aspirasi.php                # Kelola aspirasi/pengaduan
│   ├── feedback.php                # Kelola feedback
│   └── history.php                 # Lihat histori
├── siswa/
│   └── form.php                    # Form pengaduan siswa
├── proses/
│   ├── proses_aspirasi.php         # Insert pengaduan baru
│   ├── proses_status.php           # Update status
│   └── proses_feedback.php         # Insert feedback
├── assets/
│   ├── css/
│   │   └── style.css               # Stylesheet utama
│   └── js/
│       └── script.js               # JavaScript utility
├── database/
│   └── pengaduan.sql               # Schema database
├── DOKUMENTASI.md                  # Dokumentasi lengkap
├── ANALISIS_KEBUTUHAN_SISTEM.md    # File ini
├── DESAIN_SISTEM.md                # Desain ERD & diagram
├── LAPORAN_UKK.md                  # Laporan evaluasi
└── index.php                       # Landing page
```

---

## 9. TEKNOLOGI YANG DIGUNAKAN
- **Backend**: PHP 7.4+ (Native, tanpa framework)
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **Server**: Apache (XAMPP)
- **Session Management**: PHP Session
- **Database Connection**: MySQLi (Object-Oriented)

---

## 10. KEAMANAN SISTEM
- ✓ Hash password menggunakan `password_hash()`
- ✓ Session management untuk login
- ✓ Input validation & sanitization
- ✓ SQL Injection prevention (prepared statement)
- ✓ CSRF token (optional)
- ✓ XSS prevention (htmlspecialchars)

---

## 11. BATASAN SISTEM
- Admin akses hanya untuk user terotorisasi
- Siswa dapat submit pengaduan tanpa login (tapi bisa dicatat)
- Database MySQL harus sudah dibuat
- Dijalankan di local server (XAMPP)

---

## 12. KRITERIA KEBERHASILAN
- ✓ Form pengaduan berfungsi dan data tersimpan di database
- ✓ Admin dapat login dengan session
- ✓ Pengaduan dapat difilter dan dikelompokkan
- ✓ Status pengaduan dapat diubah
- ✓ Feedback dapat ditambahkan
- ✓ Tidak ada error fatal saat menggunakan fitur
- ✓ Kode mengikuti standar PHP native

---

**Dokumen ini merupakan analisis awal untuk pembangunan Aplikasi Pengaduan Sarana Sekolah sebagai bukti UKK SMK Tahun Pelajaran 2025/2026.**
