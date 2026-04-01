<?php
/**
 * ========================================
 * FILE: index.php
 * ========================================
 * Deskripsi: Landing page / halaman utama
 * ========================================
 */

// Include koneksi database
include 'config/koneksi.php';

// Query untuk mendapatkan pengaduan terbaru (5 data)
$query_pengaduan = "SELECT 
                        p.id_pengaduan,
                        p.no_pengaduan,
                        p.nisn,
                        p.nama_siswa,
                        p.kelas,
                        p.kategori,
                        p.status,
                        p.tanggal_pengaduan
                    FROM pengaduan p
                    ORDER BY p.tanggal_pengaduan DESC
                    LIMIT 5";

$stmt = $conn->prepare($query_pengaduan);
$stmt->execute();
$result = $stmt->get_result();
$pengaduan_terbaru = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Sarana Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --primary: #0f766e;
            --primary-light: #14b8a6;
            --secondary: #6366f1;
            --gray-50: #f9fafb;
            --gray-900: #111827;
        }

        body {
            background-color: var(--gray-50);
        }

        .landing-page {
            margin-top: 0;
            margin-bottom: 0;
        }

        .landing-hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 120px 20px 80px;
            text-align: center;
            border-bottom: 80px solid var(--gray-50);
            position: relative;
            overflow: hidden;
        }

        .landing-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(30px); }
        }

        .landing-hero .container {
            position: relative;
            z-index: 1;
        }

        .landing-hero h1 {
            font-size: 56px;
            margin-bottom: 16px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .landing-hero p {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.95;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .button-group {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            margin: 80px 0;
        }

        .feature-card {
            background: white;
            padding: 40px 28px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-light);
        }

        .feature-card .icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin: 0;
        }

        .section {
            background: white;
            padding: 60px 20px;
            margin: 0;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--gray-900);
            text-align: center;
            margin-bottom: 48px;
            letter-spacing: -0.5px;
        }

        .kategori-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 0 0 60px 0;
        }

        .kategori-card {
            padding: 20px 24px;
            border-radius: 12px;
            border-left: 4px solid;
            transition: all 0.3s;
            cursor: pointer;
        }

        .kategori-card:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .kategori-card strong {
            display: block;
            font-size: 16px;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .kategori-card small {
            font-size: 13px;
            line-height: 1.5;
            display: block;
        }

        .kategori-1 { background-color: #dbeafe; border-left-color: #3b82f6; color: #0c2d6b; }
        .kategori-2 { background-color: #e9d5ff; border-left-color: #a855f7; color: #581c87; }
        .kategori-3 { background-color: #ccfbf1; border-left-color: #14b8a6; color: #134e4a; }
        .kategori-4 { background-color: #fef08a; border-left-color: #eab308; color: #713f12; }
        .kategori-5 { background-color: #fed7aa; border-left-color: #f97316; color: #7c2d12; }
        .kategori-6 { background-color: #dcfce7; border-left-color: #22c55e; color: #166534; }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .steps {
            counter-reset: step-counter;
        }

        .steps h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 24px;
        }

        .steps ol {
            list-style: none;
            padding: 0;
            counter-reset: step-counter;
        }

        .steps li {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
            align-items: flex-start;
            counter-increment: step-counter;
        }

        .steps li::before {
            content: counter(step-counter);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border-radius: 50%;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .steps li p {
            margin: 0;
            font-size: 14px;
            color: #4b5563;
            line-height: 1.6;
            padding-top: 6px;
        }

        .latest-pengaduan {
            margin: 40px 0;
        }

        .latest-pengaduan h3 {
            color: var(--gray-900);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 24px;
            text-align: center;
        }

        .pengaduan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
        }

        .pengaduan-item {
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 16px;
            transition: all 0.3s;
        }

        .pengaduan-item:hover {
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.15);
            border-color: var(--primary);
        }

        .pengaduan-no {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            display: inline-block;
            background-color: #f0f9ff;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .pengaduan-siswa {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-900);
            margin-bottom: 4px;
        }

        .pengaduan-meta {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 12px;
            display: flex;
            gap: 12px;
        }

        .pengaduan-kategori {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            background-color: var(--gray-100);
            color: var(--gray-700);
            padding: 3px 6px;
            border-radius: 3px;
        }

        .pengaduan-status {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            margin-left: 8px;
        }

        .status-baru {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-diproses {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .no-pengaduan-msg {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }

        .demo-info {
            background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
            border: 2px solid var(--secondary);
            padding: 32px;
            border-radius: 12px;
            text-align: center;
            margin: 40px 0;
        }

        .demo-info h3 {
            color: #0c2d6b;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .demo-info p {
            color: #1e40af;
            margin: 8px 0;
            font-size: 14px;
        }

        .demo-info code {
            background-color: rgba(255, 255, 255, 0.6);
            padding: 4px 8px;
            border-radius: 4px;
            font-family: 'Monaco', 'Courier New', monospace;
            font-weight: 600;
        }

        footer {
            background-color: var(--gray-900);
            color: white;
            padding: 40px 20px;
            text-align: center;
            font-size: 14px;
        }

        footer p {
            margin: 8px 0;
        }

        @media (max-width: 1024px) {
            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .kategori-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .landing-hero h1 {
                font-size: 40px;
            }

            .landing-hero p {
                font-size: 16px;
            }

            .button-group {
                flex-direction: column;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .kategori-grid {
                grid-template-columns: 1fr;
            }

            .steps-container {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .section-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>🏫 Sistem Pengaduan Sarana Sekolah</h1>
            <nav>
                <a href="#fitur">Fitur</a>
                <a href="#kategori">Kategori</a>
                <a href="#panduan">Panduan</a>
            </nav>
        </div>
    </header>
    
    <div class="landing-page">
        <!-- Hero Section -->
        <div class="landing-hero">
            <div class="container">
                <h1>Platform Pengaduan Sarana Sekolah</h1>
                <p>Lapor masalah infrastruktur sekolah dengan mudah, transparan, dan terintegrasi</p>
                <div class="button-group">
                    <a href="siswa/form.php" class="btn-primary">📝 Ajukan Pengaduan</a>
                    <a href="siswa/cek_status.php" class="btn-primary">📊 Cek Status</a>
                    <a href="auth/login.php" class="btn-secondary">🔐 Login Admin</a>
                </div>
            </div>
        </div>
        
        <!-- Latest Pengaduan Section -->
        <div class="section">
            <div class="container">
                <div class="latest-pengaduan">
                    <h3>📋 Pengaduan Terbaru</h3>
                    <?php if (count($pengaduan_terbaru) > 0): ?>
                        <div class="pengaduan-grid">
                            <?php foreach ($pengaduan_terbaru as $item): 
                                $status_class = 'status-' . strtolower($item['status']);
                                $tgl = date('d/m/Y', strtotime($item['tanggal_pengaduan']));
                            ?>
                                <div class="pengaduan-item">
                                    <div class="pengaduan-no"><?php echo htmlspecialchars($item['no_pengaduan']); ?></div>
                                    <div class="pengaduan-siswa"><?php echo htmlspecialchars($item['nama_siswa']); ?></div>
                                    <div class="pengaduan-meta">
                                        <span><?php echo htmlspecialchars($item['kelas']); ?></span>
                                        <span>📅 <?php echo $tgl; ?></span>
                                    </div>
                                    <div>
                                        <span class="pengaduan-kategori"><?php echo htmlspecialchars($item['kategori']); ?></span>
                                        <span class="pengaduan-status <?php echo $status_class; ?>"><?php echo htmlspecialchars($item['status']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-pengaduan-msg">
                            <p>Belum ada pengaduan terbaru</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Features Section -->
        <div class="section" id="fitur">
            <div class="container">
                <h2 class="section-title">✨ Fitur Unggulan</h2>
                
                <div class="features">
                    <div class="feature-card">
                        <div class="icon">📝</div>
                        <h3>Pengaduan Mudah</h3>
                        <p>Form sederhana dan intuitif untuk mengajukan pengaduan infrastruktur sekolah</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="icon">🔍</div>
                        <h3>Tracking Real-time</h3>
                        <p>Lacak nomor pengaduan dan lihat status perbaikan secara real-time</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="icon">📊</div>
                        <h3>Dashboard Admin</h3>
                        <p>Dashboard lengkap dengan statistik dan filter pengaduan berdasarkan berbagai kriteria</p>
                    </div>
                </div>

                <div class="features">
                    <div class="feature-card">
                        <div class="icon">📋</div>
                        <h3>Riwayat Feedback</h3>
                        <p>Timeline lengkap yang menunjukkan setiap perubahan status dan feedback admin</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="icon">🔒</div>
                        <h3>Keamanan Login</h3>
                        <p>Autentikasi session yang aman dengan enkripsi password</p>
                    </div>
                    
                    <div class="feature-card">
                        <div class="icon">💬</div>
                        <h3>Komunikasi Terstruktur</h3>
                        <p>Feedback dua arah yang terstruktur antara siswa dan admin</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kategori Section -->
        <div class="section" id="kategori">
            <div class="container">
                <h2 class="section-title">📋 Kategori Pengaduan</h2>
                
                <div class="kategori-grid">
                    <div class="kategori-card kategori-1">
                        <strong>🚪 Ruang Kelas</strong>
                        <small>Kerusakan meja, kursi, pintu, jendela, dinding, lampu, AC, dll</small>
                    </div>
                    
                    <div class="kategori-card kategori-2">
                        <strong>🖥️ Lab & Peralatan</strong>
                        <small>Ruang lab komputer, lab IPA, peralatan rusak, proyektor, dll</small>
                    </div>
                    
                    <div class="kategori-card kategori-3">
                        <strong>🚽 Toilet & MCK</strong>
                        <small>Toilet rusak, bau, air tidak keluar, cermin pecah, dll</small>
                    </div>
                    
                    <div class="kategori-card kategori-4">
                        <strong>🍽️ Kantin</strong>
                        <small>Meja, kursi kantin, peralatan dapur rusak, dll</small>
                    </div>
                    
                    <div class="kategori-card kategori-5">
                        <strong>🚗 Area Parkir</strong>
                        <small>Area parkir becek, atap rusak, pagar rusak, garis parkir, dll</small>
                    </div>
                    
                    <div class="kategori-card kategori-6">
                        <strong>📌 Lainnya</strong>
                        <small>Kategori pengaduan lainnya yang tidak masuk kategori di atas</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Panduan Penggunaan -->
        <div class="section" id="panduan">
            <div class="container">
                <h2 class="section-title">🎯 Panduan Penggunaan</h2>
                
                <div class="steps-container">
                    <div class="steps">
                        <h3>👨‍🎓 Untuk Siswa</h3>
                        <ol>
                            <li>
                                <p>Klik tombol "Ajukan Pengaduan" di halaman utama</p>
                            </li>
                            <li>
                                <p>Isi form dengan data lengkap: nama, kelas, kategori, dan deskripsi pengaduan</p>
                            </li>
                            <li>
                                <p>Klik tombol "Submit Pengaduan" untuk mengirimkan</p>
                            </li>
                            <li>
                                <p>Catat nomor tracking yang ditampilkan sebagai referensi</p>
                            </li>
                            <li>
                                <p>Tunggu feedback dan update status dari admin</p>
                            </li>
                        </ol>
                    </div>

                    <div class="steps">
                        <h3>🔑 Untuk Admin</h3>
                        <ol>
                            <li>
                                <p>Login dengan username dan password yang diberikan</p>
                            </li>
                            <li>
                                <p>Lihat dashboard untuk melihat statistik dan daftar pengaduan</p>
                            </li>
                            <li>
                                <p>Gunakan filter untuk menemukan pengaduan tertentu</p>
                            </li>
                            <li>
                                <p>Klik pengaduan untuk melihat detail dan memberikan feedback</p>
                            </li>
                            <li>
                                <p>Lihat riwayat untuk tracking progres setiap pengaduan</p>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p style="font-size: 16px; font-weight: 600;">© 2026 Sistem Pengaduan Sarana Sekolah</p>
            <p>UKK Rekayasa Perangkat Lunak SMK Tahun Pelajaran 2025/2026</p>
            <p>Berbasis PHP Native & MySQL</p>
        </div>
    </footer>
</body>
</html>
