<?php
/**
 * ========================================
 * FILE: api/get_pengaduan.php
 * ========================================
 * Deskripsi: API endpoint untuk get daftar pengaduan
 *            berdasarkan NISN
 * ========================================
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

// Include koneksi database
include '../config/koneksi.php';

// Ambil NISN dari parameter
$nisn = isset($_GET['nisn']) ? sanitize_input($_GET['nisn']) : '';

// Response array
$response = array(
    'success' => false,
    'data' => [],
    'message' => ''
);

if (empty($nisn)) {
    $response['message'] = 'NISN harus diisi';
    echo json_encode($response);
    exit();
}

// Query untuk mencari pengaduan berdasarkan NISN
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

if ($stmt) {
    $stmt->bind_param("s", $nisn);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $pengaduan_list = [];
        while ($row = $result->fetch_assoc()) {
            $pengaduan_list[] = $row;
        }
        $response['success'] = true;
        $response['data'] = $pengaduan_list;
        $response['message'] = 'Data pengaduan ditemukan (' . count($pengaduan_list) . ' item)';
    } else {
        $response['message'] = 'Tidak ada pengaduan untuk NISN ini';
    }
    
    $stmt->close();
} else {
    $response['message'] = 'Error: ' . $conn->error;
}

echo json_encode($response);
?>
