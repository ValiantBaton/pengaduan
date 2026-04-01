<?php
/**
 * ========================================
 * FILE: auth/logout.php
 * ========================================
 * Deskripsi: Script logout dan hapus session
 * ========================================
 */

session_start();

// Hapus semua session
session_destroy();

// Redirect ke login
header("Location: login.php");
exit();
?>
