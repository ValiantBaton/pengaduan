<?php
/**
 * ========================================
 * FILE: api/lookup_siswa.php
 * ========================================
 * Deskripsi: API endpoint untuk lookup data siswa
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
    'data' => null,
    'message' => ''
);

if (empty($nisn)) {
    $response['message'] = 'NISN harus diisi';
    echo json_encode($response);
    exit();
}

// Query untuk mencari siswa berdasarkan NISN
$query = "SELECT id_siswa, nisn, nama_siswa, kelas FROM siswa WHERE nisn = ?";
$stmt = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("s", $nisn);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $siswa = $result->fetch_assoc();
        $response['success'] = true;
        $response['data'] = $siswa;
        $response['message'] = 'Data siswa ditemukan';
    } else {
        $response['message'] = 'NISN tidak ditemukan';
    }
    
    $stmt->close();
} else {
    $response['message'] = 'Error: ' . $conn->error;
}

echo json_encode($response);
?>
