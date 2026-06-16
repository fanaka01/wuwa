<?php
// ========================================
// KONEKSI DATABASE
// Database: db_wuwa
// ========================================

session_start();

$host = 'localhost';
$dbname = 'db_wuwa';  // ← DIGANTI MENJADI db_wuwa
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Fungsi cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi redirect jika belum login
function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: auth/login.php");
        exit();
    }
}

// Fungsi redirect jika sudah login
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header("Location: ../dashboard.php");
        exit();
    }
}
?>