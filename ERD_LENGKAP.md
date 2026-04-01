# 📊 ERD Lengkap Sistem Pengaduan Sarana Sekolah

## Entity Relationship Diagram

```mermaid
erDiagram
    ADMIN ||--o{ PENGADUAN : "proses"
    ADMIN ||--o{ FEEDBACK : "buat"
    SISWA ||--o{ PENGADUAN : "buat"
    PENGADUAN ||--o{ FEEDBACK : "terima"

    ADMIN {
        int id_admin PK
        string username UK
        string password
        string nama_admin
        string email UK
        datetime tanggal_dibuat
    }

    SISWA {
        int id_siswa PK
        string nisn UK
        string nama_siswa
        string kelas
        datetime tanggal_dibuat
    }

    PENGADUAN {
        int id_pengaduan PK
        string no_pengaduan UK
        string nisn FK
        string nama_siswa
        string kelas
        string kategori
        text deskripsi
        enum status "Baru/Diproses/Selesai"
        datetime tanggal_pengaduan
        datetime tanggal_diproses
        datetime tanggal_selesai
        int id_admin FK
    }

    FEEDBACK {
        int id_feedback PK
        int id_pengaduan FK
        int id_admin FK
        text deskripsi_tindakan
        date estimasi_selesai
        text catatan_progress
        datetime tanggal_feedback
    }
```

---

## 📋 Detail Tabel

### 1️⃣ TABEL ADMIN
**Deskripsi:** Menyimpan data admin/pengelola sistem

| Field | Tipe | Keterangan |
|-------|------|-----------|
| `id_admin` | INT | Primary Key, Auto Increment |
| `username` | VARCHAR(50) | UNIQUE, Username untuk login |
| `password` | VARCHAR(255) | Hash password bcrypt |
| `nama_admin` | VARCHAR(100) | Nama lengkap admin |
| `email` | VARCHAR(100) | UNIQUE, Email admin |
| `tanggal_dibuat` | TIMESTAMP | Default CURRENT_TIMESTAMP |

**Index:** `idx_username(username)`

---

### 2️⃣ TABEL SISWA
**Deskripsi:** Menyimpan data siswa yang terdaftar

| Field | Tipe | Keterangan |
|-------|------|-----------|
| `id_siswa` | INT | Primary Key, Auto Increment |
| `nisn` | VARCHAR(20) | UNIQUE, Nomor Induk Siswa Nasional |
| `nama_siswa` | VARCHAR(100) | Nama lengkap siswa |
| `kelas` | VARCHAR(20) | Kelas siswa (misal: XII RPL 1) |
| `tanggal_dibuat` | TIMESTAMP | Default CURRENT_TIMESTAMP |

**Index:** `idx_nisn(nisn)`, `idx_nama(nama_siswa)`

---

### 3️⃣ TABEL PENGADUAN
**Deskripsi:** Menyimpan laporan pengaduan/keluhan sarana sekolah

| Field | Tipe | Keterangan |
|-------|------|-----------|
| `id_pengaduan` | INT | Primary Key, Auto Increment |
| `no_pengaduan` | VARCHAR(20) | UNIQUE, Nomor pengaduan otomatis |
| `nisn` | VARCHAR(20) | Foreign Key ke tabel siswa |
| `nama_siswa` | VARCHAR(100) | Nama siswa (denormalisasi untuk laporan) |
| `kelas` | VARCHAR(20) | Kelas siswa |
| `kategori` | VARCHAR(50) | Jenis sarana: Lab, Toilet, Ruang Kelas, Parkir, Kantin, dll |
| `deskripsi` | TEXT | Detail keluhan/pengaduan |
| `status` | ENUM | Baru, Diproses, Selesai |
| `tanggal_pengaduan` | DATETIME | Default CURRENT_TIMESTAMP |
| `tanggal_diproses` | DATETIME | Tanggal mulai diproses |
| `tanggal_selesai` | DATETIME | Tanggal penyelesaian |
| `id_admin` | INT | Foreign Key ke tabel admin (nullable) |

**Foreign Keys:**
- `nisn` → `siswa(nisn)` ON DELETE RESTRICT
- `id_admin` → `admin(id_admin)` ON DELETE SET NULL

**Indexes:** `idx_status`, `idx_tanggal`, `idx_kategori`, `idx_nama_siswa`, `idx_nisn`

---

### 4️⃣ TABEL FEEDBACK
**Deskripsi:** Menyimpan tindakan dan progress pengaduan

| Field | Tipe | Keterangan |
|-------|------|-----------|
| `id_feedback` | INT | Primary Key, Auto Increment |
| `id_pengaduan` | INT | Foreign Key ke tabel pengaduan |
| `id_admin` | INT | Foreign Key ke tabel admin |
| `deskripsi_tindakan` | TEXT | Deskripsi tindakan yang diambil |
| `estimasi_selesai` | DATE | Estimasi tanggal penyelesaian |
| `catatan_progress` | TEXT | Catatan progress/update |
| `tanggal_feedback` | DATETIME | Default CURRENT_TIMESTAMP |

**Foreign Keys:**
- `id_pengaduan` → `pengaduan(id_pengaduan)` ON DELETE CASCADE
- `id_admin` → `admin(id_admin)` ON DELETE RESTRICT

**Indexes:** `idx_pengaduan`, `idx_admin`, `idx_tanggal`

---

## 🔗 Relasi Antar Tabel

| Relasi | Tipe | Deskripsi |
|--------|------|-----------|
| SISWA → PENGADUAN | 1 to Many | 1 siswa bisa membuat banyak pengaduan |
| ADMIN → PENGADUAN | 1 to Many | 1 admin bisa memproses banyak pengaduan |
| ADMIN → FEEDBACK | 1 to Many | 1 admin bisa membuat banyak feedback |
| PENGADUAN → FEEDBACK | 1 to Many | 1 pengaduan bisa menerima banyak feedback |

---

## 📌 Data Contoh

### Admin
```
id_admin: 1
username: admin_sekolah
password: (bcrypt: admin123)
nama_admin: Budi Santoso
email: admin@sekolah.sch.id
```

### Siswa
```
1. NISN: 20241001 | Nama: Ahmad Rizki | Kelas: XII RPL 1
2. NISN: 20241002 | Nama: Siti Aminah | Kelas: XI TKJ 2
3. NISN: 20241003 | Nama: Rina Wijaya | Kelas: X AKL 1
4. NISN: 20241004 | Nama: Roni Hardianto | Kelas: XII RPL 2
5. NISN: 20241005 | Nama: Dwi Putri | Kelas: XI TKJ 1
```

### Pengaduan
```
Nomor: ADU-20260128-0001 | Status: Baru | Kategori: Lab
Nomor: ADU-20260127-0002 | Status: Diproses | Kategori: Toilet
Nomor: ADU-20260126-0003 | Status: Selesai | Kategori: Ruang Kelas
```

---

## 📊 View Database

### v_pengaduan_detail
Menampilkan detail pengaduan dengan informasi admin yang menangani

```sql
SELECT 
    p.id_pengaduan,
    p.no_pengaduan,
    p.nama_siswa,
    p.kelas,
    p.kategori,
    p.deskripsi,
    p.status,
    p.tanggal_pengaduan,
    p.tanggal_diproses,
    p.tanggal_selesai,
    a.nama_admin,
    a.email
FROM pengaduan p
LEFT JOIN admin a ON p.id_admin = a.id_admin;
```

---

## 🔐 Constraint & Rule

✅ **Primary Key:** Setiap tabel memiliki PK unik  
✅ **Foreign Key:** Relasi antar tabel terjaga  
✅ **UNIQUE:** Username dan email admin, NISN siswa, no_pengaduan  
✅ **NOT NULL:** Field penting wajib diisi  
✅ **ON DELETE:** Cascade untuk feedback, Restrict untuk siswa, SET NULL untuk admin  
✅ **Charset:** utf8mb4 untuk support karakter Indonesia  
✅ **Collation:** utf8mb4_unicode_ci untuk sorting yang tepat  

---

## 📱 Fitur Aplikasi

### Untuk Siswa
- ✅ Form pengaduan online
- ✅ Cek status pengaduan real-time
- ✅ Lihat feedback dari admin

### Untuk Admin
- ✅ Dashboard statistik pengaduan
- ✅ View semua pengaduan
- ✅ Proses pengaduan (Baru → Diproses → Selesai)
- ✅ Tambah feedback untuk setiap pengaduan
- ✅ Lihat riwayat pengaduan lengkap

---

**Database:** pengaduan_sekolah  
**Engine:** InnoDB  
**Version:** 5.7+  
**Created:** 2026-02-09

