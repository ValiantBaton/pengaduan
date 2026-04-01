<?php
/**
 * ========================================
 * FILE: admin/aspirasi.php
 * ========================================
 * Deskripsi: Detail pengaduan & feedback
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

$success = '';
$error = '';

// Proses form ubah status & feedback
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status_baru = sanitize_input($_POST['status_baru'] ?? '');
    $deskripsi_tindakan = sanitize_input($_POST['deskripsi_tindakan'] ?? '');
    $estimasi_selesai = sanitize_input($_POST['estimasi_selesai'] ?? '');
    $catatan_progress = sanitize_input($_POST['catatan_progress'] ?? '');
    
    // Validasi
    if (empty($status_baru) || empty($deskripsi_tindakan)) {
        $error = 'Status dan deskripsi tindakan harus diisi!';
    } else {
        // Update status pengaduan
        $update_fields = [];
        $update_fields[] = "status = ?";
        $update_fields[] = "id_admin = ?";
        
        if ($pengaduan['status'] === 'Baru' && $status_baru === 'Diproses') {
            $update_fields[] = "tanggal_diproses = NOW()";
        }
        
        if ($status_baru === 'Selesai') {
            $update_fields[] = "tanggal_selesai = NOW()";
        }
        
        $query_update = "UPDATE pengaduan SET " . implode(", ", $update_fields) . " WHERE id_pengaduan = ?";
        
        $stmt = $conn->prepare($query_update);
        $id_admin = $_SESSION['id_admin'];
        $stmt->bind_param("sii", $status_baru, $id_admin, $id_pengaduan);
        
        if ($stmt->execute()) {
            // Insert feedback
            $query_feedback = "INSERT INTO feedback (id_pengaduan, id_admin, deskripsi_tindakan, estimasi_selesai, catatan_progress, tanggal_feedback) 
                              VALUES (?, ?, ?, ?, ?, NOW())";
            $stmt_fb = $conn->prepare($query_feedback);
            $stmt_fb->bind_param("iisss", $id_pengaduan, $id_admin, $deskripsi_tindakan, $estimasi_selesai, $catatan_progress);
            
            if ($stmt_fb->execute()) {
                $success = 'Status dan feedback berhasil diupdate!';
                // Refresh data
                $query = "SELECT * FROM pengaduan WHERE id_pengaduan = ?";
                $stmt_refresh = $conn->prepare($query);
                $stmt_refresh->bind_param("i", $id_pengaduan);
                $stmt_refresh->execute();
                $pengaduan = $stmt_refresh->get_result()->fetch_assoc();
                $stmt_refresh->close();
            } else {
                $error = 'Gagal menyimpan feedback: ' . $stmt_fb->error;
            }
            $stmt_fb->close();
        } else {
            $error = 'Gagal update status: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Query feedback
$query_feedback = "SELECT f.*, a.nama_admin FROM feedback f 
                   JOIN admin a ON f.id_admin = a.id_admin 
                   WHERE f.id_pengaduan = ? 
                   ORDER BY f.tanggal_feedback DESC";
$stmt_fb = $conn->prepare($query_feedback);
$stmt_fb->bind_param("i", $id_pengaduan);
$stmt_fb->execute();
$result_fb = $stmt_fb->get_result();
$data_feedback = $result_fb->fetch_all(MYSQLI_ASSOC);
$stmt_fb->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - Sistem Pengaduan Sarana Sekolah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }
        
        .navbar {
            background-color: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
        }
        
        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .detail-section {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .detail-section h2 {
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .detail-item {
            margin-bottom: 10px;
        }
        
        .detail-item label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }
        
        .detail-item span {
            color: #333;
        }
        
        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin-top: 5px;
        }
        
        .status-baru {
            background-color: #3498db;
            color: white;
        }
        
        .status-diproses {
            background-color: #f39c12;
            color: white;
        }
        
        .status-selesai {
            background-color: #27ae60;
            color: white;
        }
        
        .timeline {
            margin-top: 15px;
            padding: 15px;
            background-color: #ecf0f1;
            border-radius: 4px;
            font-size: 13px;
        }
        
        .timeline-item {
            margin-bottom: 10px;
            padding-left: 20px;
            border-left: 3px solid #3498db;
            padding-bottom: 10px;
        }
        
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        
        .timeline-item strong {
            display: block;
            color: #2c3e50;
        }
        
        .feedback-form {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 4px;
            margin-top: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }
        
        .btn-submit {
            background-color: #27ae60;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn-submit:hover {
            background-color: #229954;
        }
        
        .btn-back {
            background-color: #95a5a6;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
        }
        
        .btn-back:hover {
            background-color: #7f8c8d;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
        
        .feedback-item {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
        }
        
        .feedback-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 13px;
            color: #666;
        }
        
        .feedback-header strong {
            color: #2c3e50;
        }
        
        .no-feedback {
            text-align: center;
            color: #999;
            padding: 20px;
        }
        
        @media (max-width: 768px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📋 Detail Pengaduan</h1>
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
    
    <div class="container">
        <?php if (!empty($success)): ?>
            <div class="success-message">✅ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <!-- Detail Pengaduan -->
        <div class="detail-section">
            <h2>📝 Informasi Pengaduan</h2>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <label>No. Pengaduan:</label>
                    <span><strong><?php echo htmlspecialchars($pengaduan['no_pengaduan']); ?></strong></span>
                </div>
                
                <div class="detail-item">
                    <label>Tanggal Pengaduan:</label>
                    <span><?php echo date('d-m-Y H:i', strtotime($pengaduan['tanggal_pengaduan'])); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Nama Siswa:</label>
                    <span><?php echo htmlspecialchars($pengaduan['nama_siswa']); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Kelas:</label>
                    <span><?php echo htmlspecialchars($pengaduan['kelas']); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Kategori:</label>
                    <span><?php echo htmlspecialchars($pengaduan['kategori']); ?></span>
                </div>
                
                <div class="detail-item">
                    <label>Status:</label>
                    <span>
                        <div class="status-badge status-<?php echo strtolower(str_replace(' ', '', $pengaduan['status'])); ?>">
                            <?php echo htmlspecialchars($pengaduan['status']); ?>
                        </div>
                    </span>
                </div>
            </div>
            
            <div class="detail-item" style="margin-top: 15px;">
                <label>Deskripsi Pengaduan:</label>
                <div style="background-color: #f9f9f9; padding: 15px; border-radius: 4px; margin-top: 5px;">
                    <?php echo nl2br(htmlspecialchars($pengaduan['deskripsi'])); ?>
                </div>
            </div>
            
            <div class="timeline">
                <strong>📅 Timeline Pengaduan:</strong>
                <div style="margin-top: 10px;">
                    <div class="timeline-item">
                        <strong>✓ Dibuat:</strong>
                        <?php echo date('d-m-Y H:i', strtotime($pengaduan['tanggal_pengaduan'])); ?>
                    </div>
                    
                    <?php if (!empty($pengaduan['tanggal_diproses'])): ?>
                        <div class="timeline-item">
                            <strong>⚙️ Mulai Diproses:</strong>
                            <?php echo date('d-m-Y H:i', strtotime($pengaduan['tanggal_diproses'])); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($pengaduan['tanggal_selesai'])): ?>
                        <div class="timeline-item">
                            <strong>✅ Selesai:</strong>
                            <?php echo date('d-m-Y H:i', strtotime($pengaduan['tanggal_selesai'])); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Feedback Sebelumnya -->
        <div class="detail-section">
            <h2 id="feedback">💬 Feedback & Progres</h2>
            
            <?php if (empty($data_feedback)): ?>
                <div class="no-feedback">Belum ada feedback untuk pengaduan ini.</div>
            <?php else: ?>
                <?php foreach ($data_feedback as $fb): ?>
                    <div class="feedback-item">
                        <div class="feedback-header">
                            <span><strong><?php echo htmlspecialchars($fb['nama_admin']); ?></strong> - <?php echo date('d-m-Y H:i', strtotime($fb['tanggal_feedback'])); ?></span>
                        </div>
                        
                        <div style="margin-bottom: 10px;">
                            <label style="font-weight: bold; color: #333;">Deskripsi Tindakan:</label>
                            <p><?php echo nl2br(htmlspecialchars($fb['deskripsi_tindakan'])); ?></p>
                        </div>
                        
                        <?php if (!empty($fb['estimasi_selesai'])): ?>
                            <div style="margin-bottom: 10px;">
                                <label style="font-weight: bold; color: #333;">Estimasi Selesai:</label>
                                <p><?php echo date('d-m-Y', strtotime($fb['estimasi_selesai'])); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($fb['catatan_progress'])): ?>
                            <div>
                                <label style="font-weight: bold; color: #333;">Catatan Progress:</label>
                                <p><?php echo nl2br(htmlspecialchars($fb['catatan_progress'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Form Tambah/Edit Feedback -->
        <div class="detail-section">
            <h2>➕ Tambah/Update Feedback</h2>
            
            <form method="POST" class="feedback-form">
                <div class="form-group">
                    <label for="status_baru">Status Pengaduan *</label>
                    <select id="status_baru" name="status_baru" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Baru" <?php if ($pengaduan['status'] === 'Baru') echo 'selected'; ?>>Baru</option>
                        <option value="Diproses" <?php if ($pengaduan['status'] === 'Diproses') echo 'selected'; ?>>Diproses</option>
                        <option value="Selesai" <?php if ($pengaduan['status'] === 'Selesai') echo 'selected'; ?>>Selesai</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi_tindakan">Deskripsi Tindakan *</label>
                    <textarea id="deskripsi_tindakan" name="deskripsi_tindakan" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="estimasi_selesai">Estimasi Tanggal Selesai</label>
                    <input type="date" id="estimasi_selesai" name="estimasi_selesai">
                </div>
                
                <div class="form-group">
                    <label for="catatan_progress">Catatan Progress</label>
                    <textarea id="catatan_progress" name="catatan_progress"></textarea>
                </div>
                
                <button type="submit" class="btn-submit">💾 Simpan Feedback</button>
                <a href="dashboard.php" class="btn-back">← Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>
