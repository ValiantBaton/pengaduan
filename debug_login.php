<?php
/**
 * DEBUG LOGIN & CREATE NEW ADMIN
 * Script untuk debug error login dan membuat admin baru
 */

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<style>";
echo "body { font-family: Arial; margin: 20px; }";
echo ".box { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }";
echo ".success { background: #d4edda; color: #155724; }";
echo ".error { background: #f8d7da; color: #721c24; }";
echo ".info { background: #d1ecf1; color: #0c5460; }";
echo "pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }";
echo "button { padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }";
echo "button:hover { background: #45a049; }";
echo "</style>";
echo "</head>";
echo "<body>";

// 1. CEK KONEKSI DATABASE
echo "<div class='box'>";
echo "<h2>1️⃣ CEK KONEKSI DATABASE</h2>";

$conn = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');

if ($conn->connect_error) {
    echo "<div class='error'>❌ KONEKSI GAGAL: " . $conn->connect_error . "</div>";
    die();
} else {
    echo "<div class='success'>✅ KONEKSI BERHASIL</div>";
}

$conn->set_charset('utf8mb4');
echo "</div>";

// 2. CEK TABEL ADMIN
echo "<div class='box'>";
echo "<h2>2️⃣ CEK TABEL ADMIN</h2>";

$query = "SELECT COUNT(*) as total FROM admin";
$result = $conn->query($query);
$row = $result->fetch_assoc();

if ($row['total'] > 0) {
    echo "<div class='success'>✅ TABEL ADMIN ADA, Total record: " . $row['total'] . "</div>";
} else {
    echo "<div class='error'>❌ TABEL ADMIN KOSONG!</div>";
}

echo "</div>";

// 3. TAMPILKAN SEMUA ADMIN
echo "<div class='box'>";
echo "<h2>3️⃣ DATA ADMIN DI DATABASE</h2>";

$query = "SELECT id_admin, username, nama_admin, password FROM admin";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Nama</th><th>Password Hash (first 30 char)</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id_admin'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['nama_admin'] . "</td>";
        echo "<td>" . substr($row['password'], 0, 30) . "...</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<div class='error'>❌ Tidak ada data admin</div>";
}

echo "</div>";

// 4. TEST PASSWORD VERIFY
echo "<div class='box'>";
echo "<h2>4️⃣ TEST PASSWORD VERIFY</h2>";

$test_password = 'admin123';
$query = "SELECT password FROM admin WHERE username = 'admin_sekolah'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $stored_hash = $row['password'];
    
    echo "<pre>";
    echo "Password test: " . $test_password . "\n";
    echo "Stored hash: " . $stored_hash . "\n";
    echo "</pre>";
    
    if (password_verify($test_password, $stored_hash)) {
        echo "<div class='success'>✅ PASSWORD VERIFY BERHASIL - Password 'admin123' COCOK!</div>";
    } else {
        echo "<div class='error'>❌ PASSWORD VERIFY GAGAL - Password tidak cocok</div>";
    }
} else {
    echo "<div class='error'>❌ Username 'admin_sekolah' tidak ditemukan</div>";
}

echo "</div>";

// 5. HAPUS SEMUA ADMIN LAMA
echo "<div class='box'>";
echo "<h2>5️⃣ HAPUS ADMIN LAMA & BUAT BARU</h2>";

// Delete feedback records first (foreign key constraint)
$delete_feedback = "DELETE FROM feedback";
$conn->query($delete_feedback);

$delete_query = "DELETE FROM admin";
$conn->query($delete_query);
echo "<div class='success'>✅ Admin lama dihapus</div>";

// 6. BUAT ADMIN BARU
echo "<div class='box'>";
echo "<h2>6️⃣ BUAT ADMIN BARU</h2>";

$username = 'admin_sekolah';
$password = 'admin123';
$nama_admin = 'Admin Sekolah';
$email = 'admin@sekolah.sch.id';

// Hash password dengan PASSWORD_BCRYPT
$password_hash = password_hash($password, PASSWORD_BCRYPT);

echo "<pre>";
echo "Username: " . $username . "\n";
echo "Password: " . $password . "\n";
echo "Hash baru: " . $password_hash . "\n";
echo "</pre>";

// Insert ke database
$insert_query = "INSERT INTO admin (username, password, nama_admin, email) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($insert_query);

if (!$stmt) {
    echo "<div class='error'>❌ PREPARE ERROR: " . $conn->error . "</div>";
} else {
    $stmt->bind_param('ssss', $username, $password_hash, $nama_admin, $email);
    
    if ($stmt->execute()) {
        echo "<div class='success'>✅ ADMIN BARU BERHASIL DIBUAT!</div>";
        echo "<div class='info'>";
        echo "<strong>Informasi Admin Baru:</strong><br>";
        echo "Username: " . $username . "<br>";
        echo "Password: " . $password . "<br>";
        echo "Nama: " . $nama_admin . "<br>";
        echo "Email: " . $email . "<br>";
        echo "</div>";
        
        // Verify password baru
        if (password_verify($password, $password_hash)) {
            echo "<div class='success'>✅ VERIFY PASSWORD BERHASIL!</div>";
        }
    } else {
        echo "<div class='error'>❌ EXECUTE ERROR: " . $stmt->error . "</div>";
    }
    
    $stmt->close();
}

echo "</div>";

// 7. COBA LOGIN
echo "<div class='box'>";
echo "<h2>7️⃣ COBA LOGIN SEKARANG</h2>";

echo "<div class='info'>";
echo "<strong>URL Login:</strong> http://localhost/pengaduan/auth/login.php<br><br>";
echo "<strong>Informasi Login:</strong><br>";
echo "Username: admin_sekolah<br>";
echo "Password: admin123<br>";
echo "</div>";

echo "<form action='auth/login.php' method='POST' style='margin-top: 15px;'>";
echo "<input type='hidden' name='username' value='admin_sekolah'>";
echo "<input type='hidden' name='password' value='admin123'>";
echo "<button type='submit'>🔐 COBA LOGIN LANGSUNG</button>";
echo "</form>";

echo "</div>";

// 8. CEK ERROR LOG
echo "<div class='box'>";
echo "<h2>8️⃣ CEK FILE ERROR</h2>";

echo "<div class='info'>";
echo "<strong>File yang perlu dicek:</strong><br>";
echo "- auth/login.php (sudah di-update)<br>";
echo "- config/koneksi.php<br>";
echo "- admin/dashboard.php<br>";
echo "<br>";
echo "Jika masih error, cek error_log di XAMPP/php/logs/";
echo "</div>";

echo "</div>";

$conn->close();

echo "</body>";
echo "</html>";
?>
