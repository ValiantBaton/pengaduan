<?php
/**
 * ========================================
 * FILE: siswa/form.php
 * ========================================
 * Deskripsi: Form pengaduan aspirasi siswa
 *            Input: NISN, Kategori, Deskripsi
 *            Data nama & kelas auto-fetch dari database
 * ========================================
 */

// Include koneksi database
include '../config/koneksi.php';

$success = '';
$error = '';
$nisn = '';
$kategori = '';
$deskripsi = '';

// Proses submit form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil dan sanitasi input
    $nisn = sanitize_input($_POST['nisn'] ?? '');
    $kategori = sanitize_input($_POST['kategori'] ?? '');
    $deskripsi = sanitize_input($_POST['deskripsi'] ?? '');
    
    // Validasi input (NISN, kategori, dan deskripsi harus terisi)
    if (is_empty($nisn) || is_empty($kategori) || is_empty($deskripsi)) {
        $error = 'Semua field harus diisi!';
    } else {
        // Cari data siswa berdasarkan NISN dari database
        $query_siswa = "SELECT nama_siswa, kelas FROM siswa WHERE nisn = ?";
        $stmt_siswa = $conn->prepare($query_siswa);
        $stmt_siswa->bind_param("s", $nisn);
        $stmt_siswa->execute();
        $result_siswa = $stmt_siswa->get_result();
        
        if ($result_siswa->num_rows > 0) {
            $siswa_data = $result_siswa->fetch_assoc();
            $nama_siswa = $siswa_data['nama_siswa'];
            $kelas = $siswa_data['kelas'];
            
            // Generate nomor pengaduan
            $no_pengaduan = generate_nomor_pengaduan();
            
            // Insert ke database
            $query = "INSERT INTO pengaduan (no_pengaduan, nisn, nama_siswa, kelas, kategori, deskripsi, status, tanggal_pengaduan) 
                      VALUES (?, ?, ?, ?, ?, ?, 'Baru', NOW())";
            $stmt = $conn->prepare($query);
            
            if ($stmt) {
                $stmt->bind_param("ssssss", $no_pengaduan, $nisn, $nama_siswa, $kelas, $kategori, $deskripsi);
                
                if ($stmt->execute()) {
                    $success = "Pengaduan berhasil dikirim! Nomor tracking: <strong>$no_pengaduan</strong>";
                    // Clear form values
                    $nisn = '';
                    $kategori = '';
                    $deskripsi = '';
                } else {
                    // Check if error is foreign key constraint
                    if (strpos($stmt->error, 'foreign key') !== false) {
                        $error = 'NISN tidak terdaftar dalam sistem. Silakan periksa kembali.';
                    } else {
                        $error = 'Gagal menyimpan pengaduan: ' . $stmt->error;
                    }
                }
                $stmt->close();
            } else {
                $error = 'Gagal prepare statement: ' . $conn->error;
            }
        } else {
            $error = 'NISN tidak ditemukan dalam sistem. Silakan periksa kembali NISN Anda.';
        }
        
        $stmt_siswa->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Baru - Sistem Pengaduan Sarana Sekolah</title>
    <style>
        :root {
            --primary: #0f766e;
            --primary-light: #14b8a6;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: linear-gradient(135deg, var(--gray-50) 0%, #e0f2fe 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .btn-back {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .form-container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(15, 118, 110, 0.15);
            border: 1px solid var(--gray-200);
        }
        
        .form-title {
            text-align: center;
            margin-bottom: 12px;
            color: var(--gray-900);
            font-size: 28px;
            font-weight: 700;
        }

        .form-subtitle {
            text-align: center;
            margin-bottom: 32px;
            color: #6b7280;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--gray-700);
            font-size: 14px;
        }

        .required {
            color: #ef4444;
            margin-left: 2px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: white;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
            cursor: pointer;
        }

        .checkbox-group label {
            margin: 0;
            cursor: pointer;
            font-weight: 500;
            color: var(--gray-700);
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 24px;
        }

        .btn-submit,
        .btn-reset {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-reset {
            background-color: var(--gray-200);
            color: var(--gray-700);
        }

        .btn-reset:hover {
            background-color: var(--gray-300);
        }
        
        .success-message {
            background-color: #d1fae5;
            color: #065f46;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            border-left: 4px solid #10b981;
            font-weight: 500;
        }
        
        .error-message {
            background-color: #fee2e2;
            color: #7f1d1d;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            border-left: 4px solid #ef4444;
            font-weight: 500;
        }

        .info-box {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 16px;
            border-radius: 8px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.6;
        }

        .info-box strong {
            display: block;
            margin-bottom: 8px;
            color: #1e3a8a;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 28px 20px;
            }

            .form-title {
                font-size: 24px;
                margin-bottom: 8px;
            }

            .button-group {
                grid-template-columns: 1fr;
            }

            body {
                padding: 20px 10px;
            }
        }
    </style>
</head>
<body>
    <a href="../index.php" class="btn-back">← Kembali</a>
    
    <div class="form-container">
        <h1 class="form-title">Form Pengaduan Baru</h1>
        <p class="form-subtitle">Sampaikan pengaduan atau masukan Anda tentang sarana dan prasarana sekolah</p>
        
        <?php if (!empty($success)): ?>
            <div class="success-message">
                ✓ <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                ⚠ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="formPengaduan">
            <div class="form-group">
                <label for="nisn">NISN <span class="required">*</span></label>
                <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN 15 digit" 
                       value="<?php echo htmlspecialchars($nisn ?? ''); ?>" required
                       maxlength="15"
                       autocomplete="off">
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Pengaduan <span class="required">*</span></label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Ruang Kelas" <?php if (($kategori ?? '') === 'Ruang Kelas') echo 'selected'; ?>>Ruang Kelas</option>
                    <option value="Lab" <?php if (($kategori ?? '') === 'Lab') echo 'selected'; ?>>Lab (Komputer/IPA)</option>
                    <option value="Toilet" <?php if (($kategori ?? '') === 'Toilet') echo 'selected'; ?>>Toilet</option>
                    <option value="Kantin" <?php if (($kategori ?? '') === 'Kantin') echo 'selected'; ?>>Kantin</option>
                    <option value="Parkir" <?php if (($kategori ?? '') === 'Parkir') echo 'selected'; ?>>Parkir</option>
                    <option value="Lainnya" <?php if (($kategori ?? '') === 'Lainnya') echo 'selected'; ?>>Lainnya</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Isi Pengaduan/Aspirasi <span class="required">*</span></label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan secara detail masalah atau aspirasi Anda..." required><?php echo htmlspecialchars($deskripsi ?? ''); ?></textarea>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="anonymous" name="anonymous">
                <label for="anonymous">Ajukan pengaduan secara anonim (membunyi kan nama saya)</label>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit" id="btnSubmit">Kirim Pengaduan</button>
                <button type="reset" class="btn-reset">Bersihkan Form</button>
            </div>

            <div class="info-box">
                <strong>ⓘ Informasi Penting:</strong>
                Pastikan NISN Anda sudah terdaftar dalam sistem. Pengaduan Anda akan ditinjau oleh admin dan ditindaklanjuti sesuai dengan prioritas.
            </div>
        </form>
    </div>
