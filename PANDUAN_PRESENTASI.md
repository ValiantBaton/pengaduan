# 🎓 PANDUAN PRESENTASI UKK
## Sistem Pengaduan Sarana Sekolah - SMK RPL 2025/2026

---

## 📌 RINGKASAN SINGKAT PRESENTASI

### Opening (2-3 menit)
"Assalamu'alaikum, nama saya [NAMA], saya akan mempresentasikan UKK dengan judul **Pengembangan Aplikasi Pengaduan Sarana Sekolah**.

Aplikasi ini dibuat menggunakan **PHP Native tanpa framework, MySQL database, dan HTML/CSS** untuk mengelola pengaduan infrastruktur sekolah secara terstruktur dan transparan."

---

## 🎯 OUTLINE PRESENTASI (15-20 Menit)

### 1. IDENTIFIKASI MASALAH (2 menit)
**Slide**: Masalah yang Dihadapi
- ❌ Tidak ada sistem terstruktur untuk pengaduan sarana sekolah
- ❌ Pengaduan belum terdokumentasi dengan baik
- ❌ Sulit melacak progres perbaikan
- ❌ Komunikasi siswa-admin tidak terorganisir

**Solusi**: Aplikasi web berbasis server untuk pengaduan terpusat

---

### 2. TUJUAN APLIKASI (1 menit)
**Slide**: Tujuan Sistem
- ✓ Menyediakan platform pengaduan yang mudah diakses siswa
- ✓ Meningkatkan efisiensi penanganan masalah infrastruktur
- ✓ Menyediakan transparansi progres perbaikan
- ✓ Memfasilitasi komunikasi dua arah siswa-admin

---

### 3. FITUR APLIKASI (3 menit)
**Slide**: Fitur Utama

#### Modul Siswa:
- ✓ Form pengaduan (nama, kelas, kategori, deskripsi)
- ✓ Validasi input
- ✓ Nomor tracking otomatis
- ✓ Tanggal terisi otomatis

#### Modul Admin:
- ✓ Login dengan session management
- ✓ Dashboard dengan statistik (total, baru, diproses, selesai)
- ✓ Filter pengaduan (tanggal, siswa, kategori)
- ✓ Update status pengaduan
- ✓ Berikan feedback/respons
- ✓ Timeline tracking progres

---

### 4. TEKNOLOGI YANG DIGUNAKAN (1 menit)
**Slide**: Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Backend | PHP Native (MySQLi) |
| Database | MySQL |
| Frontend | HTML5, CSS3, JavaScript |
| Server | Apache (XAMPP) |

**Syarat UKK**: ✓ PHP Native (tanpa framework) ✓ MySQL ✓ Prepared Statement

---

### 5. DESAIN SISTEM (3 menit)
**Slide**: Desain Database & Alur

#### Database Tabel:
- **admin** - Data admin (username, password, nama)
- **pengaduan** - Data pengaduan siswa (nomor, status, tanggal)
- **feedback** - Data respons admin (deskripsi, estimasi, progress)

#### Relasi:
- admin 1 ← Many pengaduan
- admin 1 ← Many feedback
- pengaduan 1 ← Many feedback

#### Alur Program:
- Siswa → Submit form → Validasi → Insert DB → Nomor tracking
- Admin → Login → Dashboard → Filter → Detail → Update status → Insert feedback

---

### 6. IMPLEMENTASI KODE (3-4 menit)
**Demo/Slide**: Struktur Folder & File

```
pengaduan/
├── config/koneksi.php         (Koneksi DB + Helper Functions)
├── auth/login.php             (Form Login)
├── siswa/form.php             (Form Pengaduan)
├── admin/dashboard.php        (Dashboard Admin)
├── admin/aspirasi.php         (Detail & Feedback)
├── assets/css/style.css       (Styling)
├── database/pengaduan.sql     (Schema)
└── index.php                  (Landing Page)
```

**Highlight Best Practice**:
- ✓ Prepared statement (SQL Injection prevention)
- ✓ Password hashing (password_hash)
- ✓ Input sanitization (htmlspecialchars)
- ✓ Session management
- ✓ Separate logic & presentation

---

### 7. DEMO APLIKASI (5-7 menit)
**Live Demo**: Jalankan aplikasi

#### Demo A: Siswa Submit Pengaduan
1. Buka `http://localhost/pengaduan/`
2. Klik "Ajukan Pengaduan"
3. Isi form: nama, kelas, kategori, deskripsi
4. Submit → Tampil nomor tracking
5. **Tunjukkan**: Data masuk ke database

#### Demo B: Admin Dashboard
1. Buka `http://localhost/pengaduan/auth/login.php`
2. Login: username=`admin_sekolah`, password=`admin123`
3. Lihat dashboard:
   - Statistik pengaduan (stat cards)
   - Tabel daftar pengaduan
   - Filter & search bekerja
4. Klik salah satu pengaduan → Detail
5. **Tunjukkan**: Update status & tambah feedback
6. **Tunjukkan**: Timeline terupdate
7. Logout

---

### 8. KEAMANAN SISTEM (1-2 menit)
**Slide**: Security Measures

- ✓ **SQL Injection Prevention** - Prepared statement (`bind_param`)
- ✓ **XSS Prevention** - Output sanitization (`htmlspecialchars`)
- ✓ **Password Security** - Password hashing (`password_hash`, `password_verify`)
- ✓ **Session Security** - Check session di setiap page
- ✓ **Input Validation** - Validasi field & tipe data

---

### 9. TESTING & HASIL (1 menit)
**Slide**: Test Results

| Fitur | Status |
|-------|--------|
| Form pengaduan | ✅ PASS |
| Login admin | ✅ PASS |
| Dashboard statistik | ✅ PASS |
| Filter & search | ✅ PASS |
| Update status | ✅ PASS |
| Feedback | ✅ PASS |
| Security | ✅ PASS |

---

### 10. DOKUMENTASI (1 menit)
**Slide**: Deliverables

✓ Analisis Kebutuhan Sistem (ANALISIS_KEBUTUHAN_SISTEM.md)  
✓ Desain Sistem & ERD (DESAIN_SISTEM.md)  
✓ Dokumentasi Lengkap (DOKUMENTASI.md)  
✓ Laporan Evaluasi UKK (LAPORAN_UKK.md)  
✓ Kode PHP Native  
✓ Database Schema (.sql)  
✓ Panduan Penggunaan  

---

### 11. KESIMPULAN (1 menit)
"Aplikasi ini telah berhasil dibangun dengan:
- ✓ Memenuhi semua kriteria UKK
- ✓ PHP Native & MySQL sesuai ketentuan
- ✓ Keamanan & best practice
- ✓ Dokumentasi lengkap
- ✓ Siap digunakan di sekolah

**Terima kasih**, terbuka untuk pertanyaan."

---

## 🎬 PERSIAPAN DEMO

### Sebelum Presentasi:
1. **Test koneksi database**
   ```bash
   # Pastikan MySQL running
   # Pastikan database sudah di-import
   # Pastikan file koneksi sudah configured
   ```

2. **Buka XAMPP**
   - Start Apache
   - Start MySQL

3. **Test URL**
   - http://localhost/pengaduan/ (harus bisa)
   - http://localhost/pengaduan/siswa/form.php (harus bisa)
   - http://localhost/pengaduan/auth/login.php (harus bisa)

4. **Siapkan data test**
   - Form pengaduan sudah jadi di browser tab 1
   - Login sudah siap di browser tab 2

5. **Cek koneksi internet**
   - Browser harus support localhost
   - Font & styling harus load

---

## ❓ PERTANYAAN YANG MUNGKIN DITANYA & JAWABAN

### Q1: "Mengapa menggunakan PHP Native tanpa framework?"
**A**: Sesuai dengan ketentuan UKK yang meminta PHP Native. Framework akan menyembunyikan logic program, sementara UKK fokus pada pemahaman fundamental PHP.

---

### Q2: "Bagaimana cara prevent SQL Injection?"
**A**: Menggunakan Prepared Statement dengan `bind_param()`. Ini memisahkan SQL code dan data, sehingga input user tidak akan diinterpretasi sebagai SQL command.
```php
$stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
// Input dijadikan string literal, bukan SQL code
```

---

### Q3: "Mengapa harus hash password?"
**A**: Password di-hash agar tidak bisa dibaca langsung dari database meski database kebocoran. Menggunakan `password_hash()` & `password_verify()` untuk security.

---

### Q4: "Bagaimana sistem filter bekerja?"
**A**: Query dibangun dinamis berdasarkan filter yang dipilih user. Jika pilih filter tanggal, tambahkan WHERE clause untuk tanggal. Jika pilih kategori, tambahkan WHERE kategori. Semua parameter di-bind untuk security.

---

### Q5: "Bagaimana tracking status pengaduan?"
**A**: Setiap update status dicatat di database:
- Status 'Baru' → tanggal_diproses = NULL
- Status 'Diproses' → tanggal_diproses = NOW()
- Status 'Selesai' → tanggal_selesai = NOW()

User bisa lihat timeline lengkap pengaduan mereka.

---

### Q6: "Apa bedanya FOREIGN KEY dengan INDEX?"
**A**: 
- **FOREIGN KEY** - Relasi antar tabel, enforce data integrity (tidak boleh delete parent jika ada child)
- **INDEX** - Mempercepat query search, tidak ada relasi

---

### Q7: "Bagaimana jika admin lupa password?"
**A**: (Ini pertanyaan teknis, jawaban bisa): Di production, perlu fitur "forgot password" yang mengirim reset link ke email. Tapi untuk UKK simple ini, admin bisa reset password via phpmyadmin atau SQL query langsung.

---

### Q8: "Berapa banyak user yang bisa di-support?"
**A**: Tergantung server spec. Dengan MySQL & Apache standar XAMPP, bisa support ratusan user concurrent. Untuk optimasi lebih lanjut bisa pakai caching, load balancing, atau database clustering.

---

### Q9: "Apakah aplikasi ini mobile-friendly?"
**A**: **Ya**, desain menggunakan CSS responsive dengan media query. Tapi pengalaman optimal di desktop. Untuk production bisa develop native mobile app atau progressive web app (PWA).

---

### Q10: "Apa rencana pengembangan lebih lanjut?"
**A**: 
- Upload foto/evidence pengaduan
- Email notification
- Export laporan PDF/Excel
- Analytics dashboard
- Rating/survey kepuasan
- Two-factor authentication
- Mobile app version

---

## 📊 SLIDE PRESENTATION TIPS

### Slide Design:
- ✓ Gunakan background putih atau gelap (konsisten)
- ✓ Font minimal size 24pt agar terlihat dari belakang
- ✓ Warna teks kontras dengan background
- ✓ Maksimal 5 point per slide
- ✓ Jangan terlalu banyak teks (gunakan bullet point)

### Voice & Presentation:
- ✓ Berbicara jelas dan confident
- ✓ Jangan baca slide satu-satu, gunakan sebagai guide
- ✓ Lihat audience, bukan slide
- ✓ Gunakan gestur yang natural
- ✓ Pause untuk memberi kesempatan audience mencerna info

### Demo:
- ✓ Demo maksimal 5-7 menit
- ✓ Gerakan mouse lambat agar audience bisa follow
- ✓ Zoom browser jika fonts kecil
- ✓ Siapkan fallback (screenshot) jika demo error

---

## ⏱️ TIME MANAGEMENT

| Bagian | Durasi |
|--------|--------|
| Opening | 2 menit |
| Masalah & Tujuan | 3 menit |
| Fitur & Teknologi | 4 menit |
| Desain & Implementasi | 4 menit |
| **Demo Aplikasi** | **5-7 menit** |
| Testing & Dokumentasi | 2 menit |
| Kesimpulan | 1 menit |
| **TOTAL** | **20-25 menit** |

---

## 📋 CHECKLIST SEBELUM PRESENTASI

- [ ] XAMPP sudah start (Apache + MySQL)
- [ ] Database sudah di-import
- [ ] Koneksi file sudah dikonfigurasi
- [ ] Test semua URL bisa diakses
- [ ] Test form pengaduan bisa submit
- [ ] Test login admin bisa akses
- [ ] Test filter & search bekerja
- [ ] Test update status bekerja
- [ ] Laptop tercharge penuh
- [ ] Pointer/laser ready
- [ ] Slide sudah prepared
- [ ] Dokumentasi sudah printed/copy
- [ ] Wear professional attire

---

## 🎁 BONUS: JAWABAN TEKNIS MENDALAM

### Tentang Query Optimization:
"Kami menggunakan INDEX pada kolom status, tanggal, dan kategori karena kolom-kolom ini paling sering diquery dalam filter. Ini membuat query lebih cepat. Kompleksitas query O(log n) dengan index, vs O(n) tanpa index."

### Tentang Session Management:
"SESSION disimpan di server-side (lebih aman dari cookie). Setiap login generate session unique dengan id_admin. Session timeout bisa di-set di php.ini. Untuk production, bisa gunakan redis atau memcached untuk session storage."

### Tentang Database Normalization:
"Database sudah di-normalize sampai 3NF (Third Normal Form). Setiap tabel punya Primary Key, Foreign Key relasi antar tabel jelas, dan tidak ada data redundancy. Ini memastikan data integrity dan efficiency."

---

## 🏆 MEMORABLE CLOSING

"Aplikasi ini bukan hanya memenuhi syarat UKK, tapi juga solusi nyata yang bisa diimplementasikan di sekolah. Dari tahap analisis, desain, development, testing, hingga dokumentasi, semua dilakukan sesuai best practice professional development. Terima kasih."

---

**Good Luck dengan Presentasi UKK Anda!** 🚀✨

Ingat: **Confidence, clarity, dan competence adalah kunci sukses presentasi.**
