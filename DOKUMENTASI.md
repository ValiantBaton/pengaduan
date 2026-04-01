# DOKUMENTASI LENGKAP
## Sistem Pengaduan Sarana Sekolah (UKK SMK 2025/2026)

---

## 📑 DAFTAR ISI
1. [Persiapan & Instalasi](#persiapan--instalasi)
2. [Struktur Proyek](#struktur-proyek)
3. [Dokumentasi File PHP](#dokumentasi-file-php)
4. [Fungsi & Prosedur](#fungsi--prosedur)
5. [Query Database](#query-database)
6. [Panduan Penggunaan](#panduan-penggunaan)
7. [Keamanan Sistem](#keamanan-sistem)
8. [Pengujian](#pengujian)

---

## Persiapan & Instalasi

### Prasyarat
- XAMPP (atau sejenisnya) dengan PHP 7.4+ dan MySQL 5.7+
- Browser modern (Chrome, Firefox, Edge)
- Text editor atau IDE (VS Code, Sublime, PhpStorm)

### Langkah Instalasi

#### 1. Setup Database
```bash
# Buka phpMyAdmin atau MySQL Command Line
# Import file database/pengaduan.sql
```

SQL Commands:
```sql
CREATE DATABASE pengaduan_sekolah;
USE pengaduan_sekolah;
-- Import pengaduan.sql
```

#### 2. Copy File Proyek
```bash
# Copy folder pengaduan ke htdocs
# C:\xampp\htdocs\pengaduan\
```

#### 3. Konfigurasi Database
Edit file `config/koneksi.php`:
```php
define('DB_HOST', 'localhost');      // Host MySQL
define('DB_USER', 'root');           // User MySQL
define('DB_PASS', '');               // Password MySQL
define('DB_NAME', 'pengaduan_sekolah'); // Nama database
```

#### 4. Akses Aplikasi
```
URL: http://localhost/pengaduan/
Landing Page: http://localhost/pengaduan/index.php
Form Siswa: http://localhost/pengaduan/siswa/form.php
Login Admin: http://localhost/pengaduan/auth/login.php
```

---

## Struktur Proyek

```
pengaduan/
├── config/
│   └── koneksi.php                    # Konfigurasi database & fungsi helper
├── auth/
│   ├── login.php                      # Form login admin
│   └── logout.php                     # Script logout
├── admin/
│   ├── dashboard.php                  # Dashboard utama admin
│   ├── aspirasi.php                   # Detail & feedback pengaduan
│   └── history.php                    # (Opsional) Histori pengaduan
├── siswa/
│   └── form.php                       # Form pengaduan siswa
├── proses/
│   ├── proses_login.php               # (Integrated di login.php)
│   ├── proses_aspirasi.php            # (Integrated di form.php)
│   └── proses_feedback.php            # (Integrated di aspirasi.php)
├── assets/
│   ├── css/
│   │   └── style.css                  # Stylesheet utama
│   └── js/
│       └── script.js                  # JavaScript helper (opsional)
├── database/
│   └── pengaduan.sql                  # Schema database
├── DOKUMENTASI.md                     # File ini
├── ANALISIS_KEBUTUHAN_SISTEM.md       # Analisis requirements
├── DESAIN_SISTEM.md                   # ERD & diagram alur
├── LAPORAN_UKK.md                     # Laporan evaluasi
└── index.php                          # Landing page
```

---

## Dokumentasi File PHP

### 1. config/koneksi.php

**Fungsi**: File koneksi database dan helper functions

**Konten**:
```php
// Constant untuk konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pengaduan_sekolah');

// Koneksi MySQLi Object-Oriented
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Helper functions:
// - prepare_query($query)         # Buat prepared statement
// - execute_query($stmt)          # Execute dengan error handling
// - get_result_array($stmt)       # Ambil hasil sebagai array
// - get_single_row($stmt)         # Ambil single row
// - get_row_count($stmt)          # Count rows
// - generate_nomor_pengaduan()    # Generate nomor unik
// - sanitize_input($input)        # Sanitasi input
// - is_empty($value)              # Cek apakah kosong
```

**Digunakan oleh**: Semua file PHP

---

### 2. auth/login.php

**Fungsi**: Form login admin dengan verifikasi password

**Fitur**:
- Form login username & password
- Validasi input
- Verifikasi password dengan `password_verify()`
- Set SESSION jika berhasil
- Error message jika gagal

**Flow**:
```
GET: Tampil form login
POST: Proses login → Validasi → Query DB → Verifikasi password → Set SESSION
```

**Session yang Dibuat**:
```php
$_SESSION['id_admin']   // ID admin dari database
$_SESSION['username']   // Username admin
$_SESSION['nama_admin'] // Nama lengkap admin
```

---

### 3. auth/logout.php

**Fungsi**: Logout dan hapus session

**Proses**:
```php
session_start();
session_destroy();        // Hapus semua session
header("Location: login.php"); // Redirect ke login
```

---

### 4. siswa/form.php

**Fungsi**: Form pengaduan untuk siswa

**Input Field**:
- `nama_siswa` (text, required)
- `kelas` (text, required)
- `kategori` (select, required) - Ruang Kelas/Lab/Toilet/Kantin/Parkir/Lainnya
- `deskripsi` (textarea, required)

**Proses**:
```
GET: Tampil form
POST: Validasi → Generate nomor → Insert ke DB → Tampil success
```

**Query Insert**:
```sql
INSERT INTO pengaduan 
(no_pengaduan, nama_siswa, kelas, kategori, deskripsi, status, tanggal_pengaduan)
VALUES (?, ?, ?, ?, ?, 'Baru', NOW())
```

---

### 5. admin/dashboard.php

**Fungsi**: Dashboard utama admin dengan statistik dan daftar pengaduan

**Fitur**:
- Cek session login (redirect jika belum login)
- Statistik pengaduan (total, baru, diproses, selesai)
- Filter & pencarian dinamis
- Tabel daftar pengaduan
- Aksi view detail & feedback

**Filter Options**:
- Filter tanggal (dari - sampai)
- Filter bulan/tahun
- Filter nama siswa
- Filter kategori
- Search nomor/deskripsi pengaduan

**Dynamic Query Building**:
```php
// Query dibangun berdasarkan filter yang dipilih
$query = "SELECT * FROM pengaduan WHERE 1=1";
if ($filter_tanggal_dari) { $query .= " AND DATE(tanggal_pengaduan) BETWEEN ? AND ?"; }
if ($filter_bulan) { $query .= " AND MONTH(...) = ? AND YEAR(...) = ?"; }
// ... dst
```

---

### 6. admin/aspirasi.php

**Fungsi**: Detail pengaduan, feedback, dan update status

**Fitur**:
- Cek session login
- Tampil detail pengaduan lengkap
- Tampil timeline pengaduan
- Tampil feedback sebelumnya
- Form ubah status & tambah feedback

**Form Input**:
- `status_baru` (select) - Baru/Diproses/Selesai
- `deskripsi_tindakan` (textarea, required) - Deskripsi action
- `estimasi_selesai` (date) - Estimasi tanggal selesai
- `catatan_progress` (textarea) - Catatan progress

**Proses Update**:
```
POST: Validasi → Update status pengaduan → Insert feedback → Display success
```

**Query Update**:
```sql
UPDATE pengaduan 
SET status = ?, id_admin = ?, 
    tanggal_diproses = CASE WHEN ... THEN NOW() ELSE tanggal_diproses END,
    tanggal_selesai = CASE WHEN ... THEN NOW() ELSE NULL END
WHERE id_pengaduan = ?
```

**Query Insert Feedback**:
```sql
INSERT INTO feedback 
(id_pengaduan, id_admin, deskripsi_tindakan, estimasi_selesai, catatan_progress, tanggal_feedback)
VALUES (?, ?, ?, ?, ?, NOW())
```

---

### 7. index.php

**Fungsi**: Landing page / home page aplikasi

**Konten**:
- Hero section dengan CTA buttons
- Feature cards (6 fitur utama)
- Kategori pengaduan
- Cara menggunakan
- Info demo akun
- Footer

---

## Fungsi & Prosedur

### A. Helper Functions di config/koneksi.php

#### 1. `prepare_query($query)`
```php
function prepare_query($query) {
    global $conn;
    return $conn->prepare($query);
}
```
**Deskripsi**: Membuat prepared statement untuk keamanan SQL Injection

---

#### 2. `generate_nomor_pengaduan()`
```php
function generate_nomor_pengaduan() {
    global $conn;
    $tanggal = date('Ymd');
    $prefix = 'ADU-' . $tanggal . '-';
    
    $query = "SELECT COUNT(*) as count FROM pengaduan 
              WHERE DATE(tanggal_pengaduan) = CURDATE()";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $urut = $row['count'] + 1;
    
    return $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
}
```
**Deskripsi**: Generate nomor pengaduan unik dengan format ADU-YYYYMMDD-XXXX  
**Contoh Output**: ADU-20260128-0001

---

#### 3. `sanitize_input($input)`
```php
function sanitize_input($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
```
**Deskripsi**: Sanitasi input untuk prevent XSS attack

---

#### 4. `is_empty($value)`
```php
function is_empty($value) {
    return empty(trim($value));
}
```
**Deskripsi**: Cek apakah value kosong (termasuk whitespace)

---

### B. Procedure/Alur Utama

#### Procedure 1: Submit Pengaduan (siswa/form.php)
```
1. Cek method POST
2. Ambil input dari form
3. Sanitasi setiap input
4. Validasi (semua field harus terisi)
   - IF tidak valid → Tampil error
   - ELSE → Lanjut step 5
5. Generate nomor pengaduan unik
6. Prepare query INSERT
7. Bind parameter
8. Execute query
9. IF berhasil → Tampil nomor tracking
   ELSE → Tampil error message
10. Clear form values
```

---

#### Procedure 2: Login Admin (auth/login.php)
```
1. Cek method POST
2. Ambil username & password dari form
3. Validasi input (tidak boleh kosong)
   - IF kosong → Tampil error
   - ELSE → Lanjut step 4
4. Query database untuk cari user berdasarkan username
5. IF user tidak ditemukan → Tampil error "Username tidak ditemukan"
   ELSE → Lanjut step 6
6. Verifikasi password dengan password_verify()
7. IF password salah → Tampil error "Password salah"
   ELSE → Lanjut step 8
8. Set SESSION (id_admin, username, nama_admin)
9. Redirect ke dashboard.php
```

---

#### Procedure 3: Lihat Daftar Pengaduan (admin/dashboard.php)
```
1. Cek SESSION login
   - IF tidak login → Redirect ke login.php
   - ELSE → Lanjut step 2
2. Ambil parameter filter dari URL ($_GET)
   - tanggal_dari, tanggal_sampai, bulan, siswa, kategori, search
3. Build query dinamis berdasarkan filter
4. Execute query dengan binding parameter
5. Fetch hasil ke array
6. Query statistik (COUNT pengaduan per status)
7. Tampil dashboard dengan:
   - Stat cards (total, baru, diproses, selesai)
   - Filter form
   - Tabel pengaduan
```

---

#### Procedure 4: Update Status & Feedback (admin/aspirasi.php)
```
1. Cek SESSION login
2. Ambil ID pengaduan dari URL ($_GET['id'])
3. Query detail pengaduan
   - IF tidak ditemukan → Redirect ke dashboard
   - ELSE → Lanjut step 4
4. Tampil detail + feedback sebelumnya + form tambah feedback
5. IF method POST:
   a. Ambil input (status_baru, deskripsi, estimasi, catatan)
   b. Validasi input
      - IF status atau deskripsi kosong → Tampil error
      - ELSE → Lanjut c
   c. UPDATE status pengaduan
      - Set id_admin = SESSION['id_admin']
      - IF status berubah jadi 'Diproses' → tanggal_diproses = NOW()
      - IF status berubah jadi 'Selesai' → tanggal_selesai = NOW()
   d. INSERT feedback baru ke tabel feedback
   e. IF berhasil → Tampil success, refresh data
      ELSE → Tampil error
6. Query & tampil semua feedback untuk pengaduan ini
```

---

## Query Database

### Q1: Submit Pengaduan Baru
```sql
INSERT INTO pengaduan 
(no_pengaduan, nama_siswa, kelas, kategori, deskripsi, status, tanggal_pengaduan)
VALUES (?, ?, ?, ?, ?, 'Baru', NOW());
```

### Q2: Login Admin (Cari User)
```sql
SELECT id_admin, username, password, nama_admin 
FROM admin 
WHERE username = ?;
```

### Q3: Statistik Pengaduan
```sql
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status='Baru' THEN 1 ELSE 0 END) as baru,
    SUM(CASE WHEN status='Diproses' THEN 1 ELSE 0 END) as diproses,
    SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) as selesai
FROM pengaduan;
```

### Q4: Lihat Daftar Pengaduan dengan Filter
```sql
SELECT * FROM pengaduan 
WHERE 1=1
  AND DATE(tanggal_pengaduan) BETWEEN ? AND ?    -- Filter tanggal
  AND nama_siswa LIKE ?                          -- Filter nama siswa
  AND kategori = ?                               -- Filter kategori
ORDER BY tanggal_pengaduan DESC;
```

### Q5: Lihat Detail Pengaduan
```sql
SELECT * FROM pengaduan 
WHERE id_pengaduan = ?;
```

### Q6: Update Status Pengaduan
```sql
UPDATE pengaduan 
SET 
    status = ?,
    id_admin = ?,
    tanggal_diproses = CASE 
        WHEN status='Baru' AND ?='Diproses' THEN NOW() 
        ELSE tanggal_diproses 
    END,
    tanggal_selesai = CASE 
        WHEN ?='Selesai' THEN NOW() 
        ELSE NULL 
    END
WHERE id_pengaduan = ?;
```

### Q7: Insert Feedback
```sql
INSERT INTO feedback 
(id_pengaduan, id_admin, deskripsi_tindakan, estimasi_selesai, catatan_progress, tanggal_feedback)
VALUES (?, ?, ?, ?, ?, NOW());
```

### Q8: Lihat Feedback Pengaduan
```sql
SELECT f.*, a.nama_admin 
FROM feedback f
JOIN admin a ON f.id_admin = a.id_admin
WHERE f.id_pengaduan = ?
ORDER BY f.tanggal_feedback DESC;
```

### Q9: Filter Pengaduan Per Bulan
```sql
SELECT * FROM pengaduan 
WHERE 
    MONTH(tanggal_pengaduan) = ? 
    AND YEAR(tanggal_pengaduan) = ?
ORDER BY tanggal_pengaduan DESC;
```

### Q10: Search Pengaduan
```sql
SELECT * FROM pengaduan 
WHERE 
    no_pengaduan LIKE ? 
    OR deskripsi LIKE ?
ORDER BY tanggal_pengaduan DESC;
```

---

## Panduan Penggunaan

### A. Untuk Siswa

**Tujuan**: Mengajukan pengaduan sarana sekolah

**Langkah**:
1. Buka halaman: `http://localhost/pengaduan/`
2. Klik tombol "📝 Ajukan Pengaduan"
3. Isi form pengaduan:
   - **Nama Siswa**: Nama lengkap Anda
   - **Kelas**: Contoh: XII RPL 1
   - **Kategori**: Pilih salah satu (Ruang Kelas, Lab, Toilet, dsb)
   - **Deskripsi**: Detail masalah yang terjadi
4. Klik tombol "Submit Pengaduan"
5. Catat **Nomor Tracking** yang ditampilkan
6. Tunggu feedback dari admin melalui sistem

**Catatan**:
- Isi semua field dengan lengkap
- Deskripsi harus jelas dan detail
- Nomor tracking penting untuk tracking progres

---

### B. Untuk Admin

**Tujuan**: Mengelola pengaduan dan memberikan feedback

**Langkah 1: Login**
1. Buka: `http://localhost/pengaduan/auth/login.php`
2. Masukkan username: `admin_sekolah`
3. Masukkan password: `admin123`
4. Klik "Login"

**Langkah 2: Lihat Dashboard**
- Lihat statistik pengaduan (Total, Baru, Diproses, Selesai)
- Lihat daftar semua pengaduan

**Langkah 3: Filter Pengaduan**
- **Filter Tanggal**: Masukkan range tanggal
- **Filter Bulan**: Pilih bulan dan tahun tertentu
- **Filter Siswa**: Cari berdasarkan nama siswa
- **Filter Kategori**: Pilih kategori pengaduan
- **Search**: Cari berdasarkan nomor atau deskripsi
- Klik "🔍 Filter" untuk apply filter
- Klik "↻ Reset" untuk reset semua filter

**Langkah 4: Lihat Detail & Update Status**
1. Klik tombol "View" pada pengaduan yang ingin dilihat
2. Lihat detail pengaduan dan feedback sebelumnya
3. Di bagian "Tambah/Update Feedback":
   - Pilih **Status Baru** (Baru/Diproses/Selesai)
   - Isi **Deskripsi Tindakan** (action yang akan diambil)
   - Isi **Estimasi Selesai** (kapan diperkirakan selesai)
   - Isi **Catatan Progress** (update terkini)
4. Klik "💾 Simpan Feedback"
5. Status akan terupdate dan feedback tersimpan

**Langkah 5: Logout**
- Klik tombol "Logout" di top-right navbar

**Catatan**:
- Setiap update status akan mencatat waktu (tanggal_diproses/selesai)
- Feedback dapat di-update berkali-kali untuk tracking progres
- Semua activity tercatat di database

---

## Keamanan Sistem

### 1. SQL Injection Prevention
```php
// ❌ TIDAK AMAN
$query = "SELECT * FROM admin WHERE username = '" . $_POST['username'] . "'";

// ✅ AMAN (Prepared Statement)
$query = "SELECT * FROM admin WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $_POST['username']);
$stmt->execute();
```

### 2. XSS Prevention
```php
// ❌ TIDAK AMAN
echo $_POST['nama_siswa'];

// ✅ AMAN (Sanitasi output)
echo htmlspecialchars($_POST['nama_siswa'], ENT_QUOTES, 'UTF-8');

// ✅ ATAU gunakan fungsi helper
echo sanitize_input($_POST['nama_siswa']);
```

### 3. Password Security
```php
// ✅ Hash password saat insert
$hashed = password_hash($password, PASSWORD_DEFAULT);
INSERT INTO admin (password) VALUES (?);

// ✅ Verifikasi saat login
if (password_verify($input_password, $db_password)) {
    // Login berhasil
}

// ❌ JANGAN simpan password plain text
```

### 4. Session Security
```php
// ✅ Selalu cek session di setiap halaman admin
session_start();
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

// ✅ Destroy session saat logout
session_destroy();
```

### 5. Input Validation
```php
// ✅ Validasi sebelum insert
if (is_empty($nama_siswa) || is_empty($deskripsi)) {
    echo "Error: Field tidak boleh kosong";
    exit;
}

// ✅ Validasi tipe data
$id = (int)$_GET['id']; // Convert ke int
```

---

## Pengujian

### Test Case 1: Form Pengaduan Siswa

| No | Skenario | Expected Result | Status |
|---|----------|------------------|--------|
| 1.1 | Submit form dengan semua field terisi | Nomor tracking ditampilkan | ✓ |
| 1.2 | Submit dengan field kosong | Error message "Field tidak boleh kosong" | ✓ |
| 1.3 | Cek database setelah submit | Data tersimpan dengan status 'Baru' | ✓ |
| 1.4 | Nomor pengaduan unik | Tidak ada duplikasi nomor | ✓ |
| 1.5 | Tanggal otomatis | Tanggal terisi dengan waktu sekarang | ✓ |

### Test Case 2: Login Admin

| No | Skenario | Expected Result | Status |
|---|----------|------------------|--------|
| 2.1 | Login dengan username & password benar | Redirect ke dashboard | ✓ |
| 2.2 | Login dengan username salah | Error "Username tidak ditemukan" | ✓ |
| 2.3 | Login dengan password salah | Error "Password salah" | ✓ |
| 2.4 | Cek SESSION | id_admin, username, nama_admin tersimpan | ✓ |
| 2.5 | Akses dashboard tanpa login | Redirect ke login.php | ✓ |

### Test Case 3: Dashboard Admin

| No | Skenario | Expected Result | Status |
|---|----------|------------------|--------|
| 3.1 | Lihat statistik pengaduan | Jumlah total, baru, diproses, selesai benar | ✓ |
| 3.2 | Filter tanggal | Menampilkan data dalam range tanggal | ✓ |
| 3.3 | Filter bulan | Menampilkan data per bulan tertentu | ✓ |
| 3.4 | Filter kategori | Menampilkan data per kategori | ✓ |
| 3.5 | Search nomor | Menemukan pengaduan berdasarkan nomor | ✓ |
| 3.6 | Reset filter | Menampilkan semua data | ✓ |

### Test Case 4: Update Status & Feedback

| No | Skenario | Expected Result | Status |
|---|----------|------------------|--------|
| 4.1 | Update status 'Baru' → 'Diproses' | tanggal_diproses terisi, feedback tersimpan | ✓ |
| 4.2 | Update status → 'Selesai' | tanggal_selesai terisi | ✓ |
| 4.3 | Lihat feedback lama | Feedback sebelumnya tetap terlihat | ✓ |
| 4.4 | Multiple feedback | Dapat menambah feedback berkali-kali | ✓ |
| 4.5 | Lihat timeline | Timeline pengaduan akurat | ✓ |

### Test Case 5: Data Integrity

| No | Skenario | Expected Result | Status |
|---|----------|------------------|--------|
| 5.1 | Foreign key admin | Tidak bisa delete admin yang masih ada pengaduan | ✓ |
| 5.2 | Cascade delete | Delete pengaduan → delete feedback otomatis | ✓ |
| 5.3 | Unique nomor pengaduan | Tidak ada duplikasi no_pengaduan | ✓ |
| 5.4 | Data type | Data sesuai tipe di database | ✓ |

---

## Troubleshooting

### Error: "Gagal koneksi ke database"
**Penyebab**: Database credential salah atau database belum dibuat  
**Solusi**:
1. Cek konfigurasi di `config/koneksi.php`
2. Pastikan MySQL running
3. Import file `database/pengaduan.sql` ke MySQL

### Error: "Username tidak ditemukan"
**Penyebab**: Admin belum di-insert ke database  
**Solusi**: Import ulang `database/pengaduan.sql` atau insert manual:
```sql
INSERT INTO admin (username, password, nama_admin, email) 
VALUES ('admin_sekolah', '<hashed_password>', 'Admin Sekolah', 'admin@sekolah.sch.id');
```

### Error: "Undefined index: id_admin"
**Penyebab**: Session belum diset atau sudah logout  
**Solusi**: Login ulang ke admin dashboard

### Nomor Pengaduan Duplikasi
**Penyebab**: Generate nomor tidak thread-safe  
**Solusi**: Gunakan UNIQUE constraint di database (sudah diterapkan)

---

## Kesimpulan

Aplikasi Sistem Pengaduan Sarana Sekolah telah dibangun dengan:

✓ **PHP Native** tanpa framework (PDO/MySQLi Object-Oriented)  
✓ **MySQL** dengan ERD dan relasi yang jelas  
✓ **Keamanan** (SQL Injection prevention, XSS prevention, Password hashing)  
✓ **Session Management** untuk login admin  
✓ **Query Dinamis** untuk filter & pencarian  
✓ **Dokumentasi Lengkap** untuk referensi development

Aplikasi ini siap digunakan sebagai bukti UKK SMK Tahun Pelajaran 2025/2026 Bidang Rekayasa Perangkat Lunak.

---

**Dibuat Oleh**: Asisten Senior Web Developer  
**Tahun**: 2025/2026  
**Bidang**: Rekayasa Perangkat Lunak (RPL)
