# DESAIN SISTEM
## Aplikasi Pengaduan Sarana Sekolah

---

## 1. ENTITY RELATIONSHIP DIAGRAM (ERD)

### Deskripsi Tabel & Relasi

```
┌─────────────────────┐                ┌──────────────────┐
│      ADMIN          │                │   PENGADUAN      │
├─────────────────────┤                ├──────────────────┤
│ id_admin (PK)       │◄───┐       ┌──►│ id_pengaduan(PK) │
│ username            │    │       │   │ no_pengaduan     │
│ password            │    │       │   │ nama_siswa       │
│ nama_admin          │    │       │   │ kelas            │
│ email               │    │  FK   │   │ kategori         │
│ tanggal_dibuat      │    │       │   │ deskripsi        │
└─────────────────────┘    │       │   │ status           │
                           │       │   │ tanggal_pengaduan│
                           │       │   │ tanggal_diproses │
                           │       │   │ tanggal_selesai  │
                           │       │   │ id_admin (FK)    │
                           │       │   └──────────────────┘
                           │       │
                           │       │   ┌──────────────────┐
                           │       └──►│    FEEDBACK      │
                           │           ├──────────────────┤
                           │           │ id_feedback (PK) │
                           │           │ id_pengaduan(FK) │
                           │           │ id_admin (FK)    │
                           │           │ deskripsi_tindak │
                           └──────────►│ estimasi_selesai │
                                       │ catatan_progress │
                                       │ tanggal_feedback │
                                       └──────────────────┘
```

### Relasi Antar Tabel
1. **ADMIN 1 ← Many PENGADUAN** (One admin can handle many aspirations)
2. **ADMIN 1 ← Many FEEDBACK** (One admin can give many feedbacks)
3. **PENGADUAN 1 ← Many FEEDBACK** (One aspiration can have many feedbacks)

---

## 2. STRUKTUR TABEL DETAIL

### Tabel: `admin`
Menyimpan data administrator yang dapat login dan mengelola pengaduan

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|-----------|
| id_admin | INT | PRIMARY KEY AUTO_INCREMENT | ID unik admin |
| username | VARCHAR(50) | UNIQUE NOT NULL | Username untuk login |
| password | VARCHAR(255) | NOT NULL | Password yang sudah di-hash |
| nama_admin | VARCHAR(100) | NOT NULL | Nama lengkap admin |
| email | VARCHAR(100) | UNIQUE | Email admin |
| tanggal_dibuat | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Tanggal akun dibuat |

**Contoh Data**:
```
id_admin: 1
username: admin_sekolah
password: (hash dari "password123")
nama_admin: Budi Santoso
email: admin@sekolah.sch.id
tanggal_dibuat: 2026-01-28 10:00:00
```

---

### Tabel: `pengaduan`
Menyimpan data pengaduan/aspirasi yang diajukan siswa

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|-----------|
| id_pengaduan | INT | PRIMARY KEY AUTO_INCREMENT | ID unik pengaduan |
| no_pengaduan | VARCHAR(20) | UNIQUE NOT NULL | Nomor tracking (format: ADU-YYYYMMDD-XXXX) |
| nama_siswa | VARCHAR(100) | NOT NULL | Nama siswa pelapor |
| kelas | VARCHAR(20) | NOT NULL | Kelas/Jurusan siswa |
| kategori | VARCHAR(50) | NOT NULL | Kategori: Ruang Kelas, Lab, Toilet, Kantin, Parkir, Lainnya |
| deskripsi | TEXT | NOT NULL | Detail/Uraian pengaduan |
| status | ENUM('Baru','Diproses','Selesai') | DEFAULT 'Baru' | Status pengaduan |
| tanggal_pengaduan | DATETIME | NOT NULL DEFAULT CURRENT_TIMESTAMP | Waktu pengaduan dibuat |
| tanggal_diproses | DATETIME | NULL | Waktu mulai diproses |
| tanggal_selesai | DATETIME | NULL | Waktu pengaduan selesai |
| id_admin | INT | NULL, FOREIGN KEY | Admin yang menangani |

**Contoh Data**:
```
id_pengaduan: 1
no_pengaduan: ADU-20260128-0001
nama_siswa: Ahmad Rizki
kelas: XII RPL 1
kategori: Lab
deskripsi: AC ruang lab komputer rusak, suhu sangat panas
status: Baru
tanggal_pengaduan: 2026-01-28 08:30:00
tanggal_diproses: NULL
tanggal_selesai: NULL
id_admin: NULL
```

---

### Tabel: `feedback`
Menyimpan respons dan feedback dari admin terhadap pengaduan

| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|-----------|
| id_feedback | INT | PRIMARY KEY AUTO_INCREMENT | ID unik feedback |
| id_pengaduan | INT | NOT NULL, FOREIGN KEY | Referensi ke tabel pengaduan |
| id_admin | INT | NOT NULL, FOREIGN KEY | Admin yang memberi feedback |
| deskripsi_tindakan | TEXT | NOT NULL | Deskripsi tindakan yang diambil |
| estimasi_selesai | DATE | NULL | Perkiraan tanggal selesai |
| catatan_progress | TEXT | NULL | Catatan progress/update terbaru |
| tanggal_feedback | DATETIME | NOT NULL DEFAULT CURRENT_TIMESTAMP | Waktu feedback diberikan |

**Contoh Data**:
```
id_feedback: 1
id_pengaduan: 1
id_admin: 1
deskripsi_tindakan: AC akan diperbaiki oleh teknisi eksternal
estimasi_selesai: 2026-02-02
catatan_progress: Sedang menunggu kedatangan teknisi
tanggal_feedback: 2026-01-28 09:15:00
```

---

## 3. DIAGRAM ALUR SISTEM (FLOWCHART)

### A. ALUR SISWA - PENGAJUAN PENGADUAN

```
START
  ↓
Siswa membuka halaman form
  ↓
Tampil form pengaduan
  ├─ Nama siswa
  ├─ Kelas
  ├─ Kategori pengaduan
  ├─ Deskripsi pengaduan
  └─ Tombol Submit
  ↓
Siswa isi semua field
  ↓
Klik tombol "Submit"
  ↓
[Validasi input]
  ├─ Apakah semua field terisi? NO → Tampil pesan error → kembali ke form
  └─ YES ↓
  ↓
Generate nomor pengaduan (ADU-YYYYMMDD-XXXX)
  ↓
Set tanggal_pengaduan = NOW()
  ↓
Set status = "Baru"
  ↓
Insert ke database (tabel pengaduan)
  ↓
Berhasil? NO → Tampil error → Coba lagi
  ↓ YES
Tampil halaman konfirmasi
  ├─ Nomor tracking pengaduan
  ├─ Data yang diajukan
  └─ Pesan terima kasih
  ↓
END
```

---

### B. ALUR ADMIN - LOGIN & DASHBOARD

```
START
  ↓
Admin akses halaman login
  ↓
Tampil form login
  ├─ Username
  ├─ Password
  └─ Tombol Login
  ↓
Admin masukkan username & password
  ↓
Klik tombol "Login"
  ↓
[Validasi kredensial]
  ├─ Query database tabel admin WHERE username = ?
  ├─ Apakah username ditemukan? NO → Tampil pesan error
  └─ YES ↓
  ↓
[Verifikasi password]
  ├─ Apakah password_verify($input_password, $db_password)? NO → Error
  └─ YES ↓
  ↓
Buat SESSION['id_admin']
Buat SESSION['username']
Buat SESSION['nama_admin']
  ↓
Redirect ke dashboard
  ↓
[Dashboard Admin]
Tampilkan:
  ├─ Statistik pengaduan
  │  ├─ Total pengaduan
  │  ├─ Pengaduan baru
  │  ├─ Sedang diproses
  │  └─ Selesai
  ├─ Tabel daftar pengaduan
  ├─ Filter & Search
  ├─ Tombol aksi
  │  ├─ View detail
  │  ├─ Ubah status
  │  └─ Lihat feedback
  └─ Tombol Logout
  ↓
END
```

---

### C. ALUR ADMIN - KELOLA STATUS & FEEDBACK

```
START
  ↓
[Cek SESSION]
  ├─ Apakah sudah login? NO → Redirect ke login
  └─ YES ↓
  ↓
Admin klik pengaduan dari daftar
  ↓
Tampil detail pengaduan
  ├─ Info siswa & pengaduan
  ├─ Status saat ini
  ├─ Feedback sebelumnya (jika ada)
  ├─ Form ubah status
  │  ├─ Pilih status baru (Baru/Diproses/Selesai)
  │  ├─ Deskripsi tindakan
  │  ├─ Estimasi selesai
  │  └─ Catatan progress
  └─ Tombol Simpan
  ↓
Admin isi form & klik "Simpan"
  ↓
[Validasi input]
  ├─ Apakah deskripsi tindakan tidak kosong? NO → Error
  └─ YES ↓
  ↓
[Update status pengaduan]
  ├─ Jika status diubah → Update kolom tanggal_diproses/selesai
  ├─ Set id_admin = SESSION['id_admin']
  └─ Execute UPDATE query
  ↓
[Insert feedback baru]
  ├─ Insert ke tabel feedback
  ├─ Set tanggal_feedback = NOW()
  └─ Execute INSERT query
  ↓
Berhasil? NO → Error
  ↓ YES
Tampil pesan sukses
  ↓
Redirect ke dashboard / detail pengaduan
  ↓
END
```

---

### D. ALUR ADMIN - FILTER & SEARCH

```
START
  ↓
Admin di halaman dashboard
  ↓
Admin pilih filter:
  ├─ Filter tanggal (dari - sampai)
  ├─ Filter bulan
  ├─ Filter siswa (nama)
  ├─ Filter kategori
  └─ Search (nomor / deskripsi)
  ↓
Klik tombol "Filter / Cari"
  ↓
[Build query dinamis]
  ├─ SELECT * FROM pengaduan WHERE 1=1
  ├─ Jika filter tanggal → AND tanggal_pengaduan BETWEEN ? AND ?
  ├─ Jika filter bulan → AND MONTH(tanggal_pengaduan) = ? AND YEAR(...)
  ├─ Jika filter siswa → AND nama_siswa LIKE ?
  ├─ Jika filter kategori → AND kategori = ?
  └─ Jika search → AND (no_pengaduan LIKE ? OR deskripsi LIKE ?)
  ↓
Execute query
  ↓
Tampil hasil filter
  ├─ Jumlah data ditemukan
  ├─ Tabel pengaduan sesuai filter
  └─ Pagination (jika banyak)
  ↓
END
```

---

## 4. DIAGRAM KONTEKS SISTEM

```
                          ┌─────────────────────────────┐
                          │   SISTEM PENGADUAN SARANA   │
                          │        SEKOLAH (UKK)        │
                          └─────────────────────────────┘
                               ↑              ↑
                    ┌──────────┘              └──────────┐
                    │                                    │
           ┌────────────────┐                  ┌────────────────┐
           │     SISWA      │                  │     ADMIN      │
           ├────────────────┤                  ├────────────────┤
           │ - Nama         │                  │ - Username     │
           │ - Kelas        │                  │ - Password     │
           │ - Pengaduan    │                  │ - Mengelola    │
           │ - Tracking     │                  │ - Status       │
           │ - Notifikasi   │                  │ - Feedback     │
           └────────────────┘                  └────────────────┘
```

---

## 5. SIKLUS HIDUP PENGADUAN

```
┌─────────────────────────────────────────────────────────────┐
│              SIKLUS HIDUP PENGADUAN (Lifecycle)             │
└─────────────────────────────────────────────────────────────┘

1. STATUS: "BARU"
   ├─ Siswa mengajukan pengaduan
   ├─ Data disimpan dengan status default "Baru"
   ├─ Tanggal pengaduan: terisi otomatis
   └─ Tanggal diproses: kosong

   ↓ (Admin membaca dan memulai proses)

2. STATUS: "DIPROSES"
   ├─ Admin memberikan feedback awal
   ├─ Deskripsi tindakan: dijelaskan
   ├─ Estimasi selesai: ditentukan
   ├─ Tanggal diproses: terisi
   ├─ Catatan progress: bisa diupdate berkali-kali
   └─ Dapat di-update berkali-kali dengan feedback baru

   ↓ (Admin menyelesaikan pengaduan)

3. STATUS: "SELESAI"
   ├─ Pengaduan sudah ditangani & selesai
   ├─ Tanggal selesai: terisi
   ├─ Feedback akhir diberikan
   └─ Tidak ada update lagi

   ↓

4. ARSIP
   └─ Pengaduan tersimpan untuk histori & laporan
```

---

## 6. USE CASE DIAGRAM (Deskripsi Textual)

### ACTOR: Siswa
| No | Use Case | Deskripsi |
|---|----------|-----------|
| 1 | Buka Form Pengaduan | Siswa membuka halaman form untuk mengajukan pengaduan sarana |
| 2 | Isi Form | Siswa mengisi nama, kelas, kategori, deskripsi pengaduan |
| 3 | Submit Pengaduan | Siswa mengirimkan form pengaduan ke sistem |
| 4 | Lihat Nomor Tracking | Siswa menerima & melihat nomor tracking untuk mengikuti progres |

### ACTOR: Admin
| No | Use Case | Deskripsi |
|---|----------|-----------|
| 1 | Login | Admin melakukan autentikasi dengan username & password |
| 2 | Lihat Dashboard | Admin melihat ringkasan dan daftar pengaduan |
| 3 | Filter Pengaduan | Admin memfilter pengaduan berdasarkan tanggal, siswa, kategori |
| 4 | Lihat Detail | Admin melihat detail lengkap satu pengaduan |
| 5 | Ubah Status | Admin mengubah status pengaduan (Baru → Diproses → Selesai) |
| 6 | Berikan Feedback | Admin memberikan respons, tindakan, dan estimasi selesai |
| 7 | Lihat Histori | Admin melihat timeline & progres perbaikan |
| 8 | Logout | Admin keluar dari sistem |

---

## 7. SPESIFIKASI QUERY DATABASE

### Query Siswa: Submit Pengaduan
```sql
INSERT INTO pengaduan 
(no_pengaduan, nama_siswa, kelas, kategori, deskripsi, status, tanggal_pengaduan)
VALUES (?, ?, ?, ?, ?, 'Baru', NOW());
```

### Query Admin: Lihat Daftar Pengaduan
```sql
SELECT * FROM pengaduan 
ORDER BY tanggal_pengaduan DESC;
```

### Query Admin: Filter Tanggal
```sql
SELECT * FROM pengaduan 
WHERE DATE(tanggal_pengaduan) BETWEEN ? AND ?
ORDER BY tanggal_pengaduan DESC;
```

### Query Admin: Filter Bulan
```sql
SELECT * FROM pengaduan 
WHERE MONTH(tanggal_pengaduan) = ? AND YEAR(tanggal_pengaduan) = ?
ORDER BY tanggal_pengaduan DESC;
```

### Query Admin: Filter Siswa
```sql
SELECT * FROM pengaduan 
WHERE nama_siswa LIKE ?
ORDER BY tanggal_pengaduan DESC;
```

### Query Admin: Filter Kategori
```sql
SELECT * FROM pengaduan 
WHERE kategori = ?
ORDER BY tanggal_pengaduan DESC;
```

### Query Admin: Ubah Status
```sql
UPDATE pengaduan 
SET status = ?, 
    tanggal_diproses = CASE WHEN status='Baru' AND ?='Diproses' THEN NOW() ELSE tanggal_diproses END,
    tanggal_selesai = CASE WHEN ?='Selesai' THEN NOW() ELSE NULL END,
    id_admin = ?
WHERE id_pengaduan = ?;
```

### Query Admin: Insert Feedback
```sql
INSERT INTO feedback 
(id_pengaduan, id_admin, deskripsi_tindakan, estimasi_selesai, catatan_progress, tanggal_feedback)
VALUES (?, ?, ?, ?, ?, NOW());
```

### Query Admin: Lihat Feedback
```sql
SELECT f.*, a.nama_admin 
FROM feedback f
JOIN admin a ON f.id_admin = a.id_admin
WHERE f.id_pengaduan = ?
ORDER BY f.tanggal_feedback DESC;
```

---

**Dokumen desain sistem ini siap digunakan untuk referensi implementasi kode PHP dan database schema.**

