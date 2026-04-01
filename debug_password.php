<?php
/**
 * DEBUG & FIX PASSWORD
 * Script untuk debug dan fix password issue
 */

// Direct koneksi (jangan pakai include)
$conn = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');

if ($conn->connect_error) {
    die('❌ Koneksi gagal: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

echo "<h1>🔧 DEBUG PASSWORD</h1>";

// 1. Cek data admin di database
echo "<h2>1. Data Admin di Database:</h2>";
$query = "SELECT id_admin, username, nama_admin, password FROM admin";
$result = $conn->query($query);

if ($result) {
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        echo "Username: " . $row['username'] . "\n";
        echo "Hash DB: " . substr($row['password'], 0, 20) . "...\n";
        echo "\n";
    }
    echo "</pre>";
} else {
    echo "❌ Error query: " . $conn->error;
}

// 2. Buat hash baru untuk admin123
echo "<h2>2. Buat Hash Baru untuk 'admin123':</h2>";
$new_password = 'admin123';
$new_hash = password_hash($new_password, PASSWORD_BCRYPT);

echo "<pre>";
echo "Password: admin123\n";
echo "Hash baru: " . $new_hash . "\n";
echo "</pre>";

// 3. Test verify
echo "<h2>3. Test Password Verify:</h2>";
if (password_verify('admin123', $new_hash)) {
    echo "✅ Password verify BERHASIL\n";
} else {
    echo "❌ Password verify GAGAL\n";
}

// 4. Update semua password ke hash baru
echo "<h2>4. Update Password di Database:</h2>";
$update_query = "UPDATE admin SET password = ?";
$stmt = $conn->prepare($update_query);

if (!$stmt) {
    echo "❌ Prepare error: " . $conn->error;
} else {
    $stmt->bind_param('s', $new_hash);
    
    if ($stmt->execute()) {
        echo "✅ Password berhasil di-update\n";
        echo "Rows affected: " . $stmt->affected_rows . "\n";
    } else {
        echo "❌ Execute error: " . $stmt->error;
    }
    
    $stmt->close();
}

// 5. Verifikasi update
echo "<h2>5. Verifikasi Update:</h2>";
$verify_query = "SELECT username, password FROM admin WHERE username = 'admin_sekolah'";
$verify_result = $conn->query($verify_query);

if ($verify_result) {
    $row = $verify_result->fetch_assoc();
    echo "Username: " . $row['username'] . "\n";
    echo "Hash sekarang: " . $row['password'] . "\n";
    echo "\nTest verify:\n";
    
    if (password_verify('admin123', $row['password'])) {
        echo "✅ VERIFY BERHASIL! Password 'admin123' cocok!\n";
    } else {
        echo "❌ VERIFY GAGAL\n";
    }
}

// 6. Informasi akun
echo "<h2>6. Informasi Login:</h2>";
echo "<pre>";
echo "URL: http://localhost/pengaduan/auth/login.php\n";
echo "Username: admin_sekolah\n";
echo "Password: admin123\n";
echo "</pre>";

echo "<hr>";
echo "<p><a href='auth/login.php'>👉 Ke halaman login</a></p>";

$conn->close();
?>
