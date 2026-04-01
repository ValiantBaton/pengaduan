<?php
/**
 * ========================================
 * FILE: config/koneksi.php
 * ========================================
 * Deskripsi: File koneksi ke database MySQL
 * Menggunakan MySQLi Object-Oriented
 * ========================================
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pengaduan_sekolah');

// Buat koneksi menggunakan MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Set charset ke utf8mb4
$conn->set_charset("utf8mb4");

// Cek koneksi
if ($conn->connect_error) {
    die("Gagal koneksi ke database: " . $conn->connect_error);
}

// Fungsi untuk cek tabel apakah ada
function check_table_exists($table_name) {
    global $conn;
    $query = "SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", DB_NAME, $table_name);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

// Cek tabel yang diperlukan
$required_tables = array('pengaduan', 'siswa', 'admin');
$missing_tables = array();

foreach ($required_tables as $table) {
    if (!check_table_exists($table)) {
        $missing_tables[] = $table;
    }
}

if (!empty($missing_tables)) {
    die("Tabel yang hilang: " . implode(", ", $missing_tables) . ". Silakan jalankan database import.");
}

// Fungsi untuk prepare statement (keamanan dari SQL Injection)
function prepare_query($query) {
    global $conn;
    return $conn->prepare($query);
}

// Fungsi untuk execute query dengan error handling
function execute_query($stmt) {
    if (!$stmt->execute()) {
        return array(
            'success' => false,
            'message' => 'Error: ' . $stmt->error
        );
    }
    return array(
        'success' => true,
        'message' => 'Query berhasil dieksekusi'
    );
}

// Fungsi untuk get result sebagai associative array
function get_result_array($stmt) {
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fungsi untuk get single row
function get_single_row($stmt) {
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk count rows
function get_row_count($stmt) {
    return $stmt->num_rows;
}

// Fungsi untuk generate nomor pengaduan unik
function generate_nomor_pengaduan() {
    global $conn;
    
    $tanggal = date('Ymd'); // Format: YYYYMMDD
    $prefix = 'ADU-' . $tanggal . '-';
    
    // Cari nomor urut hari ini
    $query = "SELECT COUNT(*) as count FROM pengaduan WHERE DATE(tanggal_pengaduan) = CURDATE()";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $urut = $row['count'] + 1;
    
    $nomor = $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
    
    return $nomor;
}

// Fungsi untuk sanitasi input
function sanitize_input($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Fungsi untuk cek apakah field kosong
function is_empty($value) {
    return empty(trim($value));
}

?>
