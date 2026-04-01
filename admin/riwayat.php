<?php
/**
 * ========================================
 * FILE: admin/riwayat.php
 * ========================================
 * Deskripsi: Riwayat perubahan status pengaduan
 * ========================================
 */

session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Include koneksi database
include '../config/koneksi.php';

// Ambil ID pengaduan
$id_pengaduan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (empty($id_pengaduan)) {
    header("Location: dashboard.php");
    exit();
}

// Query detail pengaduan
$query = "SELECT * FROM pengaduan WHERE id_pengaduan = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_pengaduan);
$stmt->execute();
$result = $stmt->get_result();
$pengaduan = $result->fetch_assoc();
$stmt->close();

if (!$pengaduan) {
    header("Location: dashboard.php");
    exit();
}

// Query riwayat feedback dengan urutan terbaru
$query_riwayat = "SELECT f.*, a.nama_admin FROM feedback f 
                  JOIN admin a ON f.id_admin = a.id_admin 
                  WHERE f.id_pengaduan = ? 
                  ORDER BY f.tanggal_feedback DESC";
$stmt = $conn->prepare($query_riwayat);
$stmt->bind_param("i", $id_pengaduan);
$stmt->execute();
$result_riwayat = $stmt->get_result();
$riwayat = $result_riwayat->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Reverse untuk timeline dari atas ke bawah (oldest to newest)
$riwayat = array_reverse($riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Status Pengaduan - Sistem Pengaduan Sarana Sekolah</title>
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
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 24px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.15);
            margin-bottom: 30px;
            border-radius: 12px 12px 0 0;
        }
        
        .navbar h1 {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .navbar a {
            background-color: rgba(255,255,255,0.15);
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 13px;
            backdrop-filter: blur(10px);
        }
        
        .navbar a:hover {
            background-color: rgba(255,255,255,0.25);
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        
        .content {
            padding: 40px;
        }
        
        .back-button {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 30px;
            transition: all 0.3s;
            font-weight: 700;
            font-size: 13px;
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.2);
        }
        
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3);
        }
        
        /* Informasi Pengaduan Section */
        .info-section {
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--gray-100) 100%);
            padding: 28px;
            border-left: 4px solid var(--primary);
            margin-bottom: 40px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
        }
        
        .info-section h2 {
            font-size: 18px;
            color: var(--gray-900);
            margin-bottom: 22px;
            font-weight: 700;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-item label {
            font-weight: 700;
            color: var(--gray-700);
            font-size: 12px;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .info-item p {
            color: var(--gray-800);
            font-size: 15px;
            margin: 0;
            font-weight: 500;
        }
        
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            width: fit-content;
            margin-top: 4px;
        }
        
        .badge-anonim {
            background-color: var(--gray-200);
            color: var(--gray-800);
        }
        
        .badge-status {
            background-color: var(--gray-200);
            color: var(--gray-800);
        }
        
        .badge-status.selesai {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .badge-status.diproses {
            background-color: #fed7aa;
            color: #92400e;
        }
        
        /* Riwayat Timeline */
        .riwayat-section {
            margin-top: 40px;
        }
        
        .riwayat-section h2 {
            font-size: 18px;
            color: var(--gray-900);
            margin-bottom: 32px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .timeline {
            position: relative;
            padding: 20px 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 30px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(180deg, var(--primary), var(--primary-light));
        }
        
        .timeline-item {
            margin-bottom: 32px;
            position: relative;
            padding-left: 100px;
        }
        
        .timeline-marker {
            position: absolute;
            left: 0;
            top: 0;
            width: 60px;
            height: 60px;
            background-color: white;
            border: 3px solid var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            font-size: 18px;
            z-index: 10;
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.15);
        }
        
        .timeline-content {
            background: white;
            padding: 20px 24px;
            border-radius: 8px;
            border-left: 3px solid var(--primary);
            transition: all 0.3s;
            border: 1px solid var(--gray-200);
        }
        
        .timeline-content:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-left-color: var(--primary-light);
        }
        
        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        
        .timeline-title {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 15px;
        }
        
        .timeline-date {
            color: var(--gray-500);
            font-size: 12px;
            font-weight: 600;
        }
        
        .timeline-admin {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--gray-700);
            font-size: 13px;
            margin: 12px 0;
            font-weight: 500;
        }
        
        .timeline-detail {
            margin-top: 14px;
        }
        
        .timeline-detail-item {
            display: flex;
            gap: 12px;
            margin-bottom: 10px;
            font-size: 13px;
        }
        
        .timeline-detail-label {
            font-weight: 700;
            color: var(--gray-700);
            min-width: 140px;
        }
        
        .timeline-detail-value {
            color: var(--gray-800);
            flex: 1;
            line-height: 1.5;
        }
        
        .no-riwayat {
            text-align: center;
            padding: 50px;
            color: var(--gray-500);
            background: white;
            border-radius: 8px;
            font-size: 14px;
            border: 1px solid var(--gray-200);
        }
        
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .content {
                padding: 24px;
            }
            
            .navbar {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }
            
            .timeline-item {
                padding-left: 80px;
            }
            
            .timeline-marker {
                width: 50px;
                height: 50px;
                font-size: 16px;
                left: 5px;
            }
            
            .timeline::before {
                left: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📋 Riwayat Status Pengaduan</h1>
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
    
    <div class="container">
        <div class="content">
            <a href="dashboard.php" class="back-button">← Kembali</a>
            
            <!-- Informasi Pengaduan -->
            <div class="info-section">
                <h2>Informasi Pengaduan</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <label>ID Pengaduan:</label>
                        <p><?php echo htmlspecialchars($pengaduan['no_pengaduan']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Dari Siswa:</label>
                        <p>
                            <?php echo htmlspecialchars($pengaduan['nama_siswa']); ?>
                            <span class="badge badge-anonim">Anonim</span>
                        </p>
                    </div>
                    <div class="info-item">
                        <label>Kategori:</label>
                        <p><?php echo htmlspecialchars($pengaduan['kategori']); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Pengaduan:</label>
                        <p><?php echo date('d M Y', strtotime($pengaduan['tanggal_pengaduan'])); ?></p>
                    </div>
                    <div class="info-item">
                        <label>Status Saat Ini:</label>
                        <p>
                            <span class="badge badge-status <?php echo strtolower($pengaduan['status'] === 'Baru' ? 'baru' : ($pengaduan['status'] === 'Diproses' ? 'diproses' : '')); ?>">
                                <?php 
                                $status = $pengaduan['status'];
                                if ($status === 'Baru') echo 'Pending';
                                elseif ($status === 'Diproses') echo 'Proses';
                                else echo $status;
                                ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Riwayat Perubahan Status -->
            <div class="riwayat-section">
                <h2>Riwayat Perubahan Status</h2>
                
                <?php if (empty($riwayat)): ?>
                    <div class="no-riwayat">
                        Belum ada riwayat perubahan status untuk pengaduan ini.
                    </div>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($riwayat as $index => $r): ?>
                            <div class="timeline-item">
                                <div class="timeline-marker"><?php echo $index + 1; ?></div>
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <div class="timeline-title">
                                            <?php 
                                            // Format status
                                            $status_text = '';
                                            if (strpos($r['deskripsi_tindakan'], 'Diproses') !== false) {
                                                $status_text = 'Pending → Proses';
                                            } elseif (strpos($r['deskripsi_tindakan'], 'Selesai') !== false || 
                                                      strpos($r['catatan_progress'], 'selesai') !== false ||
                                                      strpos($r['catatan_progress'], 'Selesai') !== false ||
                                                      $r['estimasi_selesai'] == null) {
                                                $status_text = 'Proses → Selesai';
                                            } else {
                                                $status_text = 'Status Updated';
                                            }
                                            echo htmlspecialchars($status_text);
                                            ?>
                                        </div>
                                        <div class="timeline-date">
                                            <?php echo date('d M Y H:i', strtotime($r['tanggal_feedback'])); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="timeline-admin">
                                        Diubah oleh: <strong><?php echo htmlspecialchars($r['nama_admin']); ?></strong>
                                    </div>
                                    
                                    <div class="timeline-detail">
                                        <div class="timeline-detail-item">
                                            <div class="timeline-detail-label">Deskripsi Tindakan:</div>
                                            <div class="timeline-detail-value">
                                                <?php echo htmlspecialchars($r['deskripsi_tindakan']); ?>
                                            </div>
                                        </div>
                                        
                                        <?php if (!empty($r['estimasi_selesai'])): ?>
                                            <div class="timeline-detail-item">
                                                <div class="timeline-detail-label">Estimasi Selesai:</div>
                                                <div class="timeline-detail-value">
                                                    <?php echo date('d M Y', strtotime($r['estimasi_selesai'])); ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($r['catatan_progress'])): ?>
                                            <div class="timeline-detail-item">
                                                <div class="timeline-detail-label">Keterangan:</div>
                                                <div class="timeline-detail-value">
                                                    <?php echo htmlspecialchars($r['catatan_progress']); ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
