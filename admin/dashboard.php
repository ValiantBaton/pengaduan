<?php
/**
 * ========================================
 * FILE: admin/dashboard.php
 * ========================================
 * Deskripsi: Dashboard utama admin
 * Menampilkan statistik dan daftar pengaduan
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

// Ambil parameter filter
$filter_tanggal_dari = isset($_GET['tanggal_dari']) ? sanitize_input($_GET['tanggal_dari']) : '';
$filter_tanggal_sampai = isset($_GET['tanggal_sampai']) ? sanitize_input($_GET['tanggal_sampai']) : '';
$filter_bulan = isset($_GET['bulan']) ? sanitize_input($_GET['bulan']) : '';
$filter_siswa = isset($_GET['siswa']) ? sanitize_input($_GET['siswa']) : '';
$filter_kategori = isset($_GET['kategori']) ? sanitize_input($_GET['kategori']) : '';
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Build query dengan filter dinamis
$query = "SELECT * FROM pengaduan WHERE 1=1";
$params = array();
$types = '';

if (!empty($filter_tanggal_dari) && !empty($filter_tanggal_sampai)) {
    $query .= " AND DATE(tanggal_pengaduan) BETWEEN ? AND ?";
    $params[] = $filter_tanggal_dari;
    $params[] = $filter_tanggal_sampai;
    $types .= 'ss';
} elseif (!empty($filter_bulan)) {
    list($tahun, $bulan) = explode('-', $filter_bulan);
    $query .= " AND MONTH(tanggal_pengaduan) = ? AND YEAR(tanggal_pengaduan) = ?";
    $params[] = $bulan;
    $params[] = $tahun;
    $types .= 'ii';
}

if (!empty($filter_siswa)) {
    $query .= " AND nama_siswa LIKE ?";
    $params[] = '%' . $filter_siswa . '%';
    $types .= 's';
}

if (!empty($filter_kategori)) {
    $query .= " AND kategori = ?";
    $params[] = $filter_kategori;
    $types .= 's';
}

if (!empty($search)) {
    $query .= " AND (no_pengaduan LIKE ? OR deskripsi LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $types .= 'ss';
}

$query .= " ORDER BY tanggal_pengaduan DESC LIMIT 100";

// Execute query dengan parameter binding
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result_aspirasi = $stmt->get_result();
$data_aspirasi = $result_aspirasi->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Query untuk statistik
$query_stat = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status='Baru' THEN 1 ELSE 0 END) as baru,
    SUM(CASE WHEN status='Diproses' THEN 1 ELSE 0 END) as diproses,
    SUM(CASE WHEN status='Selesai' THEN 1 ELSE 0 END) as selesai
FROM pengaduan";

$stat = $conn->query($query_stat)->fetch_assoc();

// Query untuk daftar kategori
$query_kategori = "SELECT DISTINCT kategori FROM pengaduan ORDER BY kategori";
$hasil_kategori = $conn->query($query_kategori);
$daftar_kategori = $hasil_kategori->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Pengaduan Sarana Sekolah</title>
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
            background-color: #17a2b8;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 20px;
            font-weight: bold;
        }
        
        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background-color: rgba(255,255,255,0.2);
            border-radius: 4px;
            transition: background-color 0.3s;
            font-size: 14px;
        }
        
        .navbar a:hover {
            background-color: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
        }
        
        .filter-section {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .filter-section h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 16px;
        }
        
        .filter-form-simple {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .filter-form-inline {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-form-inline label {
            font-weight: 600;
            color: #333;
        }
        
        .filter-select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            min-width: 200px;
            background-color: white;
        }
        
        .btn-filter {
            padding: 8px 20px;
            background-color: #17a2b8;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .btn-filter:hover {
            background-color: #138496;
        }
        
        .complaint-list-section {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .complaint-list-section h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 16px;
        }
        
        .complaint-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .complaint-card {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            overflow: hidden;
            transition: box-shadow 0.3s;
        }
        
        .complaint-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background-color: #f8f9fa;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .card-title-section {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .nisn-badge {
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .anonymous-badge {
            background-color: #e0e0e0;
            color: #333;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .complaint-detail {
            margin-bottom: 15px;
        }
        
        .complaint-detail label {
            font-weight: 600;
            color: #333;
            font-size: 13px;
            display: block;
            margin-bottom: 5px;
        }
        
        .complaint-detail p {
            color: #666;
            font-size: 14px;
            margin: 0;
        }
        
        .card-footer {
            background-color: #f8f9fa;
            padding: 15px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            border-top: 1px solid #e0e0e0;
        }
        
        .btn-action {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.3s;
            display: inline-block;
        }
        
        .btn-ubah-status {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-ubah-status:hover {
            background-color: #138496;
        }
        
        .btn-riwayat {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-riwayat:hover {
            background-color: #5a6268;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-baru {
            background-color: #ffc107;
            color: #333;
        }
        
        .status-diproses {
            background-color: #fd7e14;
            color: white;
        }
        
        .status-selesai {
            background-color: #28a745;
            color: white;
        }
        
        .card-status {
            text-align: right;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .navbar .user-info {
                flex-direction: column;
                width: 100%;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .card-footer {
                flex-direction: column;
            }
            
            .btn-action {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📊 Admin Dashboard</h1>
        <div class="user-info">
            <span>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_admin']); ?></strong>!</span>
            <a href="../index.php">🏠 Halaman Utama</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <!-- Statistik -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Pengaduan</h3>
                <div class="number" style="color: #17a2b8;"><?php echo $stat['total'] ?? 0; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <div class="number" style="color: #ffc107;"><?php echo $stat['baru'] ?? 0; ?></div>
            </div>
            <div class="stat-card">
                <h3>Proses</h3>
                <div class="number" style="color: #fd7e14;"><?php echo $stat['diproses'] ?? 0; ?></div>
            </div>
            <div class="stat-card">
                <h3>Selesai</h3>
                <div class="number" style="color: #28a745;"><?php echo $stat['selesai'] ?? 0; ?></div>
            </div>
        </div>
        
        <!-- Filter -->
        <div class="filter-section">
            <h3>🔍 Filter Pengaduan</h3>
            <form method="GET" class="filter-form-simple">
                <div class="filter-form-inline">
                    <label>Filter Berdasarkan Kategori:</label>
                    <select name="kategori" class="filter-select">
                        <option value="">📋 Semua Kategori</option>
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <option value="<?php echo htmlspecialchars($kat['kategori']); ?>" 
                                <?php if ($filter_kategori === $kat['kategori']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($kat['kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <label style="margin-left: 20px;">Filter Berdasarkan Status:</label>
                    <select name="status" class="filter-select">
                        <option value="">📌 Semua Status</option>
                        <option value="Baru" <?php if (isset($_GET['status']) && $_GET['status'] === 'Baru') echo 'selected'; ?>>⚡ Baru</option>
                        <option value="Diproses" <?php if (isset($_GET['status']) && $_GET['status'] === 'Diproses') echo 'selected'; ?>>🔄 Diproses</option>
                        <option value="Selesai" <?php if (isset($_GET['status']) && $_GET['status'] === 'Selesai') echo 'selected'; ?>>✅ Selesai</option>
                    </select>
                    
                    <button type="submit" class="btn-filter">🔎 Terapkan Filter</button>
                    <a href="dashboard.php" class="btn-filter" style="background-color: #6c757d; text-decoration: none; text-align: center;">🔄 Reset</a>
                </div>
            </form>
        </div>
        
        <!-- Daftar Pengaduan Card View -->
        <div class="complaint-list-section">
            <h3>Daftar Pengaduan</h3>
            
            <?php if (empty($data_aspirasi)): ?>
                <div class="no-data">
                    Tidak ada data pengaduan.
                </div>
            <?php else: ?>
                <div class="complaint-cards">
                    <?php foreach ($data_aspirasi as $asp): ?>
                        <div class="complaint-card">
                            <div class="card-header">
                                <div class="card-title-section">
                                    <div class="nisn-badge">NISN: <?php echo htmlspecialchars($asp['no_pengaduan']); ?></div>
                                    <div class="anonymous-badge">Anonim</div>
                                </div>
                                <div class="card-status">
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $asp['status'])); ?>">
                                        <?php 
                                        $status = $asp['status'];
                                        if ($status === 'Baru') echo 'Pending';
                                        elseif ($status === 'Diproses') echo 'Proses';
                                        else echo $status;
                                        ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="complaint-detail">
                                    <label>Nama Siswa:</label>
                                    <p><?php echo htmlspecialchars($asp['nama_siswa']); ?></p>
                                </div>
                                
                                <div class="complaint-detail">
                                    <label>Kategori:</label>
                                    <p><?php echo htmlspecialchars($asp['kategori']); ?></p>
                                </div>
                                
                                <div class="complaint-detail">
                                    <label>Tanggal:</label>
                                    <p><?php echo date('d-m-Y', strtotime($asp['tanggal_pengaduan'])); ?></p>
                                </div>
                                
                                <div class="complaint-detail">
                                    <label>Isi Pengaduan:</label>
                                    <p><?php echo htmlspecialchars($asp['deskripsi']); ?></p>
                                </div>
                                
                                <div class="complaint-detail">
                                    <label>Keterangan:</label>
                                    <p><?php echo htmlspecialchars($asp['kelas']); ?></p>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <a href="aspirasi.php?id=<?php echo $asp['id_pengaduan']; ?>" class="btn-action btn-ubah-status">Ubah Status</a>
                                <a href="riwayat.php?id=<?php echo $asp['id_pengaduan']; ?>#feedback" class="btn-action btn-riwayat">Riwayat</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
