<?php
/**
 * ========================================
 * FILE: test_form.php
 * ========================================
 * Deskripsi: Test form pengaduan
 * ========================================
 */

// Include koneksi database
include 'config/koneksi.php';

// Cek koneksi
echo "<h2>Test Koneksi Database</h2>";
echo "Status: Connected ✓<br>";

// Cek tabel siswa
echo "<h2>Data Siswa di Database</h2>";
$query = "SELECT * FROM siswa";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>NISN</th><th>Nama</th><th>Kelas</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id_siswa'] . "</td>";
        echo "<td>" . $row['nisn'] . "</td>";
        echo "<td>" . $row['nama_siswa'] . "</td>";
        echo "<td>" . $row['kelas'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data siswa";
}

// Test API Lookup
echo "<h2>Test API Lookup</h2>";
echo "URL: api/lookup_siswa.php?nisn=20241001<br>";
echo "<pre>";
$json_data = file_get_contents('http://localhost/pengaduan/api/lookup_siswa.php?nisn=20241001');
echo $json_data;
echo "</pre>";

// Test form submission (test data)
echo "<h2>Test Form Submission</h2>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<pre>";
    echo "POST Data:\n";
    print_r($_POST);
    echo "</pre>";
}

?>
<form method="POST">
    <input type="text" name="test" placeholder="Test field">
    <button type="submit">Test Submit</button>
</form>
