<?php
/**
 * FIX PASSWORD HASH
 * Script untuk memperbaiki password hash di database
 */

$conn = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');

if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}

// Password yang benar: admin123
$password = 'admin123';

// Generate hash yang valid
$password_hash = password_hash($password, PASSWORD_BCRYPT);

echo "Password: admin123<br>";
echo "Hash yang akan disimpan: " . $password_hash . "<br><br>";

// Update password untuk semua admin
$query = "UPDATE admin SET password = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $password_hash);

if ($stmt->execute()) {
    echo "✅ Password berhasil di-update untuk semua admin<br><br>";
    
    // Tampilkan data admin
    $query2 = "SELECT id_admin, username, nama_admin, password FROM admin";
    $result = $conn->query($query2);
    
    echo "Data Admin di Database:<br>";
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id_admin'] . "\n";
        echo "Username: " . $row['username'] . "\n";
        echo "Nama: " . $row['nama_admin'] . "\n";
        echo "Password Hash: " . $row['password'] . "\n";
        echo "---\n";
    }
    echo "</pre>";
    
    echo "<hr>";
    echo "<h3>TEST PASSWORD VERIFICATION:</h3>";
    
    // Coba verify password
    $test_password = 'admin123';
    if (password_verify($test_password, $password_hash)) {
        echo "✅ Password verify BERHASIL - password 'admin123' cocok dengan hash<br>";
    } else {
        echo "❌ Password verify GAGAL<br>";
    }
    
    echo "<hr>";
    echo "<h3>AKUN UNTUK LOGIN:</h3>";
    echo "Username: <strong>admin_sekolah</strong><br>";
    echo "Password: <strong>admin123</strong><br><br>";
    echo "Coba login di: <a href='auth/login.php'>http://localhost/pengaduan/auth/login.php</a>";
    
} else {
    echo "❌ Gagal update password: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
