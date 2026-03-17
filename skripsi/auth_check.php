<?php
session_start();

// Waktu timeout dalam detik (misal: 900 detik = 15 menit)
$timeout = 900; 

// Cek apakah sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Cek waktu terakhir aktif
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}

// Perbarui waktu aktif terakhir
$_SESSION['last_activity'] = time();
?>
