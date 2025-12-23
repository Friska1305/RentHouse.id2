<?php
include '../config.php';
cek_admin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query = mysqli_query($conn, "UPDATE bookings SET status_bayar = 'lunas' WHERE id_booking = '$id'");

    if ($query) {
        echo "<script>alert('Pembayaran Berhasil Dikonfirmasi!'); window.location='report.php';</script>";
    } else {
        echo "<script>alert('Gagal konfirmasi.'); window.location='report.php';</script>";
    }
}
?>