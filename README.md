# README - Sistem Pengaduan Sarana Sekolah

Aplikasi web berbasis PHP Native & MySQL untuk mengelola pengaduan sarana sekolah.

## 🚀 Quick Start

### 1. Setup Database

```bash
# Buka phpMyAdmin atau MySQL CLI
# Import file database/pengaduan.sql

mysql -u root -p < database/pengaduan.sql
```

### 2. Configure Koneksi

Edit file `config/koneksi.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pengaduan_sekolah');
```

### 3. Jalankan Aplikasi

```
URL: http://localhost/pengaduan/
```

---

## 📋 Akun Demo

**Admin Login:**
- Username: `admin_sekolah`
- Password: `admin123`

---

## 📁 Struktur File

```
pengaduan/
├── config/           # Konfigurasi database
├── auth/             # Login/Logout
├── admin/            # Dashboard admin
├── siswa/            # Form pengaduan
├── assets/           # CSS & JS
├── database/         # SQL schema
└── index.php         # Landing page
```

---

## 📖 Dokumentasi

- [ANALISIS_KEBUTUHAN_SISTEM.md](ANALISIS_KEBUTUHAN_SISTEM.md) - Analisis requirements
- [DESAIN_SISTEM.md](DESAIN_SISTEM.md) - ERD & diagram alur
- [DOKUMENTASI.md](DOKUMENTASI.md) - Dokumentasi lengkap
- [LAPORAN_UKK.md](LAPORAN_UKK.md) - Laporan evaluasi

---

## ✨ Fitur

✓ Form pengaduan siswa  
✓ Login admin dengan session  
✓ Dashboard dengan statistik  
✓ Filter & pencarian pengaduan  
✓ Update status pengaduan  
✓ Feedback & tracking progres  

---

## 🔒 Security

- SQL Injection prevention (Prepared statements)
- XSS prevention (Input sanitization)
- Password hashing (password_hash())
- Session management

---

## 📱 Kompatibilitas

- Chrome, Firefox, Edge, Safari
- Desktop & Mobile responsive

---

**UKK SMK 2025/2026 - Rekayasa Perangkat Lunak**
