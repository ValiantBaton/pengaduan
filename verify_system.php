<?php
/**
 * ========================================
 * FILE: verify_system.php
 * ========================================
 * Deskripsi: Verify semua sistem berjalan baik
 * ========================================
 */

echo "<!DOCTYPE html><html><head><title>Verify System</title><style>";
echo "body { font-family: Arial; margin: 20px; }";
echo "table { border-collapse: collapse; width: 100%; margin: 20px 0; }";
echo "th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }";
echo "th { background-color: #0f766e; color: white; }";
echo ".success { color: green; font-weight: bold; }";
echo ".error { color: red; font-weight: bold; }";
echo ".warning { color: orange; font-weight: bold; }";
echo "</style></head><body>";

echo "<h1>✓ System Verification</h1>";

// 1. Database Connection
echo "<h2>1. Database Connection</h2>";
include 'config/koneksi.php';
if ($conn->connect_error) {
    echo "<p class='error'>FAILED: " . $conn->connect_error . "</p>";
} else {
    echo "<p class='success'>✓ Connected to database</p>";
}

// 2. Check Database Exists
echo "<h2>2. Database & Tables</h2>";
$db_result = $conn->query("SHOW DATABASES LIKE 'pengaduan_sekolah'");
if ($db_result->num_rows > 0) {
    echo "<p class='success'>✓ Database 'pengaduan_sekolah' exists</p>";
} else {
    echo "<p class='error'>Database not found</p>";
}

// 3. Check Tables
$tables = ['admin', 'siswa', 'pengaduan', 'feedback'];
echo "<table><tr><th>Table</th><th>Status</th><th>Row Count</th></tr>";
foreach ($tables as $table) {
    $check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($check->num_rows > 0) {
        $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
        $count_row = $count_result->fetch_assoc();
        echo "<tr><td>$table</td><td class='success'>✓ Exists</td><td>" . $count_row['count'] . " rows</td></tr>";
    } else {
        echo "<tr><td>$table</td><td class='error'>✗ Missing</td><td>-</td></tr>";
    }
}
echo "</table>";

// 4. Check Siswa Data
echo "<h2>3. Data Siswa</h2>";
$siswa_result = $conn->query("SELECT * FROM siswa");
echo "<table><tr><th>ID</th><th>NISN</th><th>Nama</th><th>Kelas</th></tr>";
while ($row = $siswa_result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_siswa'] . "</td>";
    echo "<td>" . $row['nisn'] . "</td>";
    echo "<td>" . $row['nama_siswa'] . "</td>";
    echo "<td>" . $row['kelas'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 5. Check Foreign Key
echo "<h2>4. Foreign Key Constraint</h2>";
$fk_result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='pengaduan' AND COLUMN_NAME='nisn' AND REFERENCED_TABLE_NAME='siswa'");
if ($fk_result->num_rows > 0) {
    echo "<p class='success'>✓ Foreign Key constraint exists (nisn → siswa.nisn)</p>";
} else {
    echo "<p class='warning'>⚠ Foreign Key constraint NOT found</p>";
}

// 6. Check Files
echo "<h2>5. Application Files</h2>";
$files = [
    'siswa/form.php' => 'Form Pengaduan',
    'api/lookup_siswa.php' => 'API Lookup',
    'config/koneksi.php' => 'Database Config',
    'admin/dashboard.php' => 'Admin Dashboard'
];
echo "<table><tr><th>File</th><th>Description</th><th>Status</th></tr>";
foreach ($files as $file => $desc) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "<tr><td>$file</td><td>$desc</td><td class='success'>✓ Exists</td></tr>";
    } else {
        echo "<tr><td>$file</td><td>$desc</td><td class='error'>✗ Missing</td></tr>";
    }
}
echo "</table>";

// 7. Test Form Submission
echo "<h2>6. Test Form Submission</h2>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn = $_POST['test_nisn'] ?? '';
    if (!empty($nisn)) {
        $stmt = $conn->prepare("SELECT nama_siswa, kelas FROM siswa WHERE nisn = ?");
        $stmt->bind_param("s", $nisn);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            echo "<p class='success'>✓ NISN found: " . $data['nama_siswa'] . " (" . $data['kelas'] . ")</p>";
        } else {
            echo "<p class='error'>✗ NISN not found</p>";
        }
        $stmt->close();
    }
}

echo "<form method='POST'>";
echo "<label>Test NISN Lookup:</label>";
echo "<input type='text' name='test_nisn' placeholder='Ex: 20241001' value='20241001'>";
echo "<button type='submit'>Test</button>";
echo "</form>";

echo "<h2>7. Quick Links</h2>";
echo "<ul>";
echo "<li><a href='siswa/form.php' target='_blank'>✓ Open Form</a></li>";
echo "<li><a href='api/lookup_siswa.php?nisn=20241001' target='_blank'>✓ Test API</a></li>";
echo "<li><a href='admin/dashboard.php' target='_blank'>✓ Admin Dashboard</a></li>";
echo "</ul>";

echo "</body></html>";
?>
