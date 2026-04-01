<?php
/**
 * ========================================
 * FILE: auth/login.php
 * ========================================
 * Deskripsi: Halaman login admin
 * ========================================
 */

session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['id_admin'])) {
    header("Location: ../admin/dashboard.php");
    exit();
}

$error = '';
$debug = false; // Set ke true untuk debug

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    if ($debug) {
        echo "DEBUG MODE ON<br>";
        echo "Username: " . htmlspecialchars($username) . "<br>";
        echo "Password: " . htmlspecialchars($password) . "<br>";
    }
    
    // Validasi input
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        // Koneksi database
        $conn = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');
        
        // Check connection
        if ($conn->connect_error) {
            $error = 'Koneksi database gagal: ' . $conn->connect_error;
            if ($debug) echo "<div style='color:red;'>" . $error . "</div>";
        } else {
            $conn->set_charset('utf8mb4');
            
            // Query user
            $query = "SELECT id_admin, username, password, nama_admin FROM admin WHERE username = ?";
            $stmt = $conn->prepare($query);
            
            if (!$stmt) {
                $error = 'Database error: ' . $conn->error;
                if ($debug) echo "<div style='color:red;'>" . $error . "</div>";
            } else {
                $stmt->bind_param("s", $username);
                
                if (!$stmt->execute()) {
                    $error = 'Query error: ' . $stmt->error;
                    if ($debug) echo "<div style='color:red;'>" . $error . "</div>";
                } else {
                    $result = $stmt->get_result();
                    
                    if ($debug) echo "Rows found: " . $result->num_rows . "<br>";
                    
                    if ($result->num_rows === 1) {
                        $user = $result->fetch_assoc();
                        
                        if ($debug) {
                            echo "Username DB: " . $user['username'] . "<br>";
                            echo "Hash: " . substr($user['password'], 0, 20) . "...<br>";
                        }
                        
                        // Verify password
                        $verify = password_verify($password, $user['password']);
                        
                        if ($debug) {
                            echo "Password verify: " . ($verify ? 'TRUE' : 'FALSE') . "<br>";
                        }
                        
                        if ($verify) {
                            // Login berhasil
                            $_SESSION['id_admin'] = $user['id_admin'];
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['nama_admin'] = $user['nama_admin'];
                            
                            if ($debug) {
                                echo "Session set. Redirecting...";
                            }
                            
                            // Redirect ke dashboard
                            header("Location: ../admin/dashboard.php");
                            exit();
                        } else {
                            $error = 'Password salah!';
                        }
                    } else {
                        $error = 'Username tidak ditemukan!';
                    }
                }
                
                $stmt->close();
            }
            
            $conn->close();
        }
    }
    
    if ($debug && !empty($error)) {
        echo "<div style='color:red; font-weight:bold;'>" . $error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Pengaduan Sarana Sekolah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .login-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-login:hover {
            background-color: #45a049;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .info-demo {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 12px;
            border-radius: 4px;
            margin-top: 20px;
            border: 1px solid #bee5eb;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1 class="login-title">🔐 Login Admin</h1>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <hr style="margin: 20px 0; border: none; border-top: 1px solid #ddd;">
        
        <div style="text-align: center; margin-bottom: 15px;">
            <p style="color: #666; font-size: 14px; margin: 0 0 10px 0;">Atau gunakan tombol quick login:</p>
            <form method="POST" style="display: inline;">
                <input type="hidden" name="username" value="admin_sekolah">
                <input type="hidden" name="password" value="admin123">
                <button type="submit" style="background: #2196F3; padding: 10px 20px; cursor: pointer; width: auto;">⚡ Quick Login (admin123)</button>
            </form>
        </div>
        
        <div class="info-demo">
            <strong>📝 Demo Account:</strong><br>
            Username: <code>admin_sekolah</code><br>
            Password: <code>admin123</code><br><br>
            <strong>🔧 Debug Tools:</strong><br>
            <a href="../debug_login.php" style="color: #0c5460;">Cek dan Debug Login</a>
        </div>
    </div>
</body>
</html>
