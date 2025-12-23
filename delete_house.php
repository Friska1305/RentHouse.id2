<?php
include '../config.php';
cek_admin();

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT foto FROM houses WHERE id_house = '$id'");
$h = mysqli_fetch_assoc($data);
if ($h['foto'] != '') unlink("../assets/img/".$h['foto']);

mysqli_query($conn, "DELETE FROM houses WHERE id_house = '$id'");
header("Location: manage_houses.php");
?>