<?php
/**
 * ========================================
 * FILE: siswa/cek_status.php
 * ========================================
 * Deskripsi: Halaman untuk cek status pengaduan siswa
 *            Berdasarkan NISN
 * ========================================
 */

// Include koneksi database
include '../config/koneksi.php';

$nisn = '';
$data_pengaduan = [];
$searched = false;
$error = '';

// Proses pencarian
if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['nisn'])) {
    $nisn = sanitize_input($_POST['nisn'] ?? $_GET['nisn'] ?? '');
    
    if (!is_empty($nisn)) {
        $searched = true;
        
        // Query untuk mendapatkan data pengaduan berdasarkan NISN
        $query = "SELECT 
                    p.id_pengaduan,
                    p.no_pengaduan,
                    p.nisn,
                    p.nama_siswa,
                    p.kelas,
                    p.kategori,
                    p.deskripsi,
                    p.status,
                    p.tanggal_pengaduan,
                    p.tanggal_diproses,
                    p.tanggal_selesai,
                    f.id_feedback,
                    f.deskripsi_tindakan,
                    f.estimasi_selesai,
                    f.catatan_progress,
                    a.nama_admin
                  FROM pengaduan p
                  LEFT JOIN feedback f ON p.id_pengaduan = f.id_pengaduan
                  LEFT JOIN admin a ON f.id_admin = a.id_admin
                  WHERE p.nisn = ?
                  ORDER BY p.tanggal_pengaduan DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $nisn);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $data_pengaduan = $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $error = 'Tidak ada pengaduan yang ditemukan untuk NISN: ' . htmlspecialchars($nisn);
        }
        
        $stmt->close();
    }
}

// Fungsi untuk menampilkan badge status
function get_status_badge($status) {
    $badges = [
        'Baru' => ['color' => '#fbbf24', 'bg' => '#fef3c7', 'text' => '#92400e'],
        'Diproses' => ['color' => '#60a5fa', 'bg' => '#dbeafe', 'text' => '#1e40af'],
        'Selesai' => ['color' => '#34d399', 'bg' => '#d1fae5', 'text' => '#065f46']
    ];
    
    $style = isset($badges[$status]) ? $badges[$status] : ['color' => '#9ca3af', 'bg' => '#f3f4f6', 'text' => '#374151'];
    
    return $style;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pengaduan - Sistem Pengaduan Sarana Sekolah</title>
    <style>
        :root {
            --primary: #0f766e;
            --primary-light: #14b8a6;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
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

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(15, 118, 110, 0.15);
            border: 1px solid var(--gray-200);
            margin-bottom: 24px;
        }

        .card-title {
            color: var(--gray-900);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--gray-700);
            font-size: 14px;
        }

        .search-box {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
        }

        .btn-search {
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            height: 44px;
            align-self: flex-end;
        }

        .btn-search:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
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

        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }

        .no-data .icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .pengaduan-list {
            display: grid;
            gap: 20px;
        }

        .pengaduan-card {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .pengaduan-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .pengaduan-header {
            background-color: var(--gray-50);
            padding: 16px;
            border-bottom: 1px solid var(--gray-200);
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: center;
        }

        .pengaduan-info {
            display: grid;
            gap: 8px;
        }

        .pengaduan-no {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 16px;
        }

        .pengaduan-meta {
            display: flex;
            gap: 16px;
            font-size: 12px;
            color: #6b7280;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .pengaduan-body {
            padding: 16px;
        }

        .pengaduan-kategori {
            display: inline-block;
            padding: 4px 8px;
            background-color: var(--gray-100);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 12px;
        }

        .pengaduan-deskripsi {
            color: var(--gray-800);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .divider {
            border-top: 1px solid var(--gray-200);
            margin: 16px 0;
        }

        .feedback-section {
            background-color: #f0f9ff;
            padding: 16px;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }

        .feedback-title {
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .feedback-item {
            margin-bottom: 12px;
            font-size: 13px;
            color: #1e3a8a;
            line-height: 1.6;
        }

        .feedback-item strong {
            color: #1e3a8a;
        }

        .info-box {
            background-color: #fef3c7;
            border-left: 4px solid #fbbf24;
            padding: 16px;
            border-radius: 8px;
            color: #92400e;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .card {
                padding: 24px;
            }

            .pengaduan-header {
                grid-template-columns: 1fr;
            }

            .search-box {
                grid-template-columns: 1fr;
            }

            .btn-search {
                width: 100%;
                align-self: auto;
            }

            body {
                padding: 20px 10px;
            }
        }
    </style>
</head>
<body>
    <a href="../index.php" class="btn-back">← Kembali</a>
    
    <div class="container">
        <!-- Search Card -->
        <div class="card">
            <h1 class="card-title">Cek Status Pengaduan</h1>
            <p class="card-subtitle">Masukkan NISN Anda untuk melihat status pengaduan yang telah diajukan</p>

            <form method="POST">
                <div class="search-box">
                    <div class="form-group">
                        <label for="nisn">NISN Siswa</label>
                        <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN Anda" 
                               value="<?php echo htmlspecialchars($nisn ?? ''); ?>"
                               maxlength="15">
                    </div>
                    <button type="submit" class="btn-search">Cari</button>
                </div>
            </form>
        </div>

        <!-- Results Card -->
        <?php if ($searched): ?>
            <?php if (!empty($error)): ?>
                <div class="card">
                    <div class="error-message">
                        ⚠ <?php echo $error; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <h2 class="card-title">Hasil Pencarian</h2>
                    <p class="card-subtitle">Ditemukan <?php echo count($data_pengaduan); ?> pengaduan untuk NISN <?php echo htmlspecialchars($nisn); ?></p>

                    <?php if (count($data_pengaduan) > 0): ?>
                        <div class="info-box">
                            <strong>ⓘ Informasi:</strong>
                            Berikut adalah daftar pengaduan Anda. Klik untuk melihat detail dan feedback dari admin.
                        </div>

                        <div class="pengaduan-list">
                            <?php foreach ($data_pengaduan as $item): 
                                $status_badge = get_status_badge($item['status']);
                                $tgl_pengaduan = date('d/m/Y H:i', strtotime($item['tanggal_pengaduan']));
                            ?>
                                <div class="pengaduan-card">
                                    <div class="pengaduan-header">
                                        <div class="pengaduan-info">
                                            <div class="pengaduan-no">
                                                <?php echo htmlspecialchars($item['no_pengaduan']); ?>
                                            </div>
                                            <div class="pengaduan-meta">
                                                <span>📅 <?php echo $tgl_pengaduan; ?></span>
                                                <span><?php echo htmlspecialchars($item['kategori']); ?></span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="status-badge" style="background-color: <?php echo $status_badge['bg']; ?>; color: <?php echo $status_badge['text']; ?>;">
                                                <?php echo htmlspecialchars($item['status']); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pengaduan-body">
                                        <div class="pengaduan-kategori">
                                            📌 <?php echo htmlspecialchars($item['kategori']); ?>
                                        </div>

                                        <div class="pengaduan-deskripsi">
                                            <strong>Uraian Pengaduan:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($item['deskripsi'])); ?>
                                        </div>

                                        <!-- Feedback Section -->
                                        <?php if (!empty($item['deskripsi_tindakan'])): ?>
                                            <div class="divider"></div>
                                            <div class="feedback-section">
                                                <div class="feedback-title">💬 Respons Admin</div>
                                                
                                                <div class="feedback-item">
                                                    <strong>Tindakan:</strong><br>
                                                    <?php echo nl2br(htmlspecialchars($item['deskripsi_tindakan'])); ?>
                                                </div>

                                                <?php if (!empty($item['estimasi_selesai'])): ?>
                                                    <div class="feedback-item">
                                                        <strong>Estimasi Selesai:</strong><br>
                                                        <?php echo date('d/m/Y', strtotime($item['estimasi_selesai'])); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($item['catatan_progress'])): ?>
                                                    <div class="feedback-item">
                                                        <strong>Catatan Progress:</strong><br>
                                                        <?php echo nl2br(htmlspecialchars($item['catatan_progress'])); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (!empty($item['nama_admin'])): ?>
                                                    <div class="feedback-item" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #93c5fd;">
                                                        <strong>Dari:</strong> <?php echo htmlspecialchars($item['nama_admin']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="divider"></div>
                                            <div style="padding: 12px; background-color: #fef3c7; border-radius: 6px; border-left: 3px solid #fbbf24; color: #92400e; font-size: 13px;">
                                                ⏳ Pengaduan Anda sedang ditinjau oleh admin. Mohon menunggu respons.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-data">
                            <div class="icon">📋</div>
                            <p>Tidak ada pengaduan ditemukan</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card">
                <div class="no-data">
                    <div class="icon">🔍</div>
                    <p>Masukkan NISN Anda untuk melihat status pengaduan</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
