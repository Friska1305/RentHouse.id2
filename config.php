<?php
$conn = mysqli_connect("localhost", "root", "", "renthouse_id");
if (!$conn) die("Koneksi Database Gagal!");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}


function cek_admin() {
    if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../login.php");
        exit;
    }
}
?>