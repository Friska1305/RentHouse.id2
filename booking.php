<?php
include 'config.php';

// Jika belum login, lempar ke login
if(!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silahkan login terlebih dahulu untuk menyewa!'); window.location='login.php';</script>";
    exit;
}

// Pastikan ada ID rumah yang dikirim melalui URL
if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_house = $_GET['id'];
$id_user = $_SESSION['id_user'];
$tgl_sewa = date('Y-m-d'); // Default sewa hari ini

// Ambil harga dari database
$house = mysqli_query($conn, "SELECT harga_per_bulan FROM houses WHERE id_house = '$id_house'");
$h = mysqli_fetch_assoc($house);

if(!$h) {
    echo "<script>alert('Data rumah tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$total = $h['harga_per_bulan'];


$query = "INSERT INTO bookings (user_id, house_id, tgl_mulai, total_bayar, status_bayar) 
          VALUES ('$id_user', '$id_house', '$tgl_sewa', '$total', 'pending')";

if(mysqli_query($conn, $query)) {

    $last_id = mysqli_insert_id($conn);
    

    echo "<script>
            alert('Berhasil dipesan! Silahkan cetak tiket pembayaran Anda.'); 
            window.location='invoice.php?id=$last_id';
          </script>";
} else {
    echo "<script>alert('Gagal melakukan pemesanan.'); window.location='index.php';</script>";
}
?>