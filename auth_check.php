<?php
// File ini untuk mengecek apakah user sudah login
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Cek session timeout (optional - 2 jam)
$timeout_duration = 7200; // 2 jam dalam detik
if (isset($_SESSION['login_time'])) {
    $elapsed_time = time() - $_SESSION['login_time'];
    if ($elapsed_time > $timeout_duration) {
        session_unset();
        session_destroy();
        header('Location: login.php');
        exit;
    }
}

// Update waktu aktivitas terakhir
$_SESSION['login_time'] = time();
?>