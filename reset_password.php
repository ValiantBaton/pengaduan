<?php
/**
 * RESET PASSWORD - File untuk reset password admin
 * PERHATIAN: Jangan commit file ini ke production!
 */

// Koneksi database
$koneksi = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');

// Check koneksi
if ($koneksi->connect_error) {
    die('Koneksi gagal: ' . $koneksi->connect_error);
}

// Set charset
$koneksi->set_charset('utf8mb4');

// Process form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password_baru = $_POST['password_baru'];
    
    // Validasi
    if (empty($username) || empty($password_baru)) {
        $error = 'Username dan password tidak boleh kosong!';
    } else {
        // Hash password
        $password_hash = password_hash($password_baru, PASSWORD_BCRYPT);
        
        // Update database
        $stmt = $koneksi->prepare("UPDATE admin SET password = ? WHERE username = ?");
        $stmt->bind_param('ss', $password_hash, $username);
        
        if ($stmt->execute()) {
            $success = "✅ Password berhasil di-reset! Username: $username, Password baru: $password_baru";
        } else {
            $error = 'Gagal update password: ' . $stmt->error;
        }
        
        $stmt->close();
    }
}

// Tampil form
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 400px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 24px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            color: #004085;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Reset Password Admin</h1>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="admin_sekolah" required>
            </div>
            
            <div class="form-group">
                <label for="password_baru">Password Baru:</label>
                <input type="text" id="password_baru" name="password_baru" value="admin123" required>
            </div>
            
            <button type="submit">Reset Password</button>
        </form>
        
        <div class="info">
            <strong>ℹ️ Akun Default:</strong><br>
            Username: admin_sekolah<br>
            Password: admin123<br><br>
            <strong>⚠️ Catatan:</strong><br>
            - File ini untuk development saja<br>
            - Jangan upload ke production<br>
            - Hapus setelah tidak digunakan
        </div>
    </div>
</body>
</html>
