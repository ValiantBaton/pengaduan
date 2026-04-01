<?php
/**
 * VERIFIKASI PASSWORD FINAL
 */

$conn = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');
$conn->set_charset('utf8mb4');

echo "<h1>✅ VERIFIKASI DATABASE BARU</h1>";

// Cek password hash
$query = "SELECT username, password FROM admin WHERE username = 'admin_sekolah'";
$result = $conn->query($query);
$row = $result->fetch_assoc();

echo "<h2>Data di Database:</h2>";
echo "Username: " . $row['username'] . "<br>";
echo "Hash: " . substr($row['password'], 0, 30) . "...<br><br>";

// Test password
echo "<h2>Test Password 'admin123':</h2>";

$test_password = 'admin123';
$verify_result = password_verify($test_password, $row['password']);

if ($verify_result) {
    echo "✅ <strong>BERHASIL! Password 'admin123' COCOK!</strong><br><br>";
} else {
    echo "❌ <strong>GAGAL! Password tidak cocok!</strong><br><br>";
    
    // Jika gagal, create hash baru
    echo "Membuat hash baru...<br>";
    $new_hash = password_hash('admin123', PASSWORD_BCRYPT);
    echo "Hash baru: " . $new_hash . "<br>";
    
    // Update
    $update = $conn->prepare("UPDATE admin SET password = ? WHERE username = 'admin_sekolah'");
    $update->bind_param('s', $new_hash);
    $update->execute();
    $update->close();
    
    // Verify lagi
    if (password_verify('admin123', $new_hash)) {
        echo "✅ <strong>HASH BARU BERHASIL!</strong>";
    }
}

echo "<hr>";
echo "<h2>📝 INFORMASI LOGIN:</h2>";
echo "<pre>";
echo "URL: http://localhost/pengaduan/auth/login.php\n";
echo "Username: admin_sekolah\n";
echo "Password: admin123\n";
echo "</pre>";

echo "<hr>";
echo "<a href='auth/login.php' style='padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;'>👉 COBA LOGIN SEKARANG</a>";

$conn->close();
?>
